<?php

namespace App\Livewire\Announcements;

use App\Enums\AnnouncementTarget;
use App\Enums\Permission;
use App\Enums\Role;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\SchoolClass;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Pengumuman')]
class AnnouncementIndex extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $title = '';

    public string $content = '';

    public string $targetType = 'semua';

    public string $targetValue = '';

    public string $publishedAt = '';

    public function mount(): void
    {
        // Anyone can view; only those with permission can create.
        if (! auth()->user()->can(Permission::AnnouncementsCreate->value)
            && ! auth()->user()->can(Permission::DashboardView->value)
        ) {
            abort(403);
        }
    }

    public function create(): void
    {
        $this->authorize(Permission::AnnouncementsCreate->value);
        $this->reset(['title', 'content', 'targetType', 'targetValue', 'publishedAt']);
        $this->targetType = 'semua';
        $this->publishedAt = now()->toDateTimeString();
        $this->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $this->authorize(Permission::AnnouncementsCreate->value);
        $ann = Announcement::findOrFail($id);
        $this->editingId = $ann->id;
        $this->title = $ann->title;
        $this->content = $ann->content;
        $this->targetType = $ann->target_type;
        $this->targetValue = (string) $ann->target_value;
        $this->publishedAt = $ann->published_at?->format('Y-m-d\TH:i') ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize(Permission::AnnouncementsCreate->value);

        $rules = [
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'targetType' => ['required', 'in:'.implode(',', array_keys(AnnouncementTarget::options()))],
            'publishedAt' => ['nullable', 'date'],
        ];

        if ($this->targetType === 'role') {
            $rules['targetValue'] = ['required', 'in:'.implode(',', array_keys(Role::options()))];
        } elseif ($this->targetType === 'class') {
            $rules['targetValue'] = ['required', 'exists:school_classes,id'];
        } else {
            $rules['targetValue'] = ['nullable'];
        }

        $this->validate($rules, [], [
            'title' => 'judul',
            'content' => 'isi',
            'targetType' => 'target',
            'targetValue' => 'target',
            'publishedAt' => 'tanggal publikasi',
        ]);

        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'target_type' => $this->targetType,
            'target_value' => $this->targetValue ?: null,
            'published_at' => $this->publishedAt ?: now(),
            'created_by' => auth()->id(),
        ];

        if ($this->editingId === null) {
            Announcement::create($data);
            $message = 'Pengumuman dibuat.';
        } else {
            Announcement::findOrFail($this->editingId)->update($data);
            $message = 'Pengumuman diperbarui.';
        }

        $this->showForm = false;
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $this->authorize(Permission::AnnouncementsCreate->value);
        Announcement::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Pengumuman dihapus.');
    }

    public function render(): View
    {
        $user = auth()->user();
        $activeYear = AcademicYear::active()->first();

        // Filter announcements visible to this user.
        $query = Announcement::with('creator')
            ->where(function ($q) use ($user) {
                $q->where('target_type', 'semua')
                    ->orWhere(function ($q) use ($user) {
                        $q->where('target_type', 'role')
                            ->whereIn('target_value', $user->roles->pluck('name'));
                    });

                // Class-based announcements — check if user's student is in that class.
                if ($user->can(Permission::StudentsView->value)) {
                    $q->orWhere('target_type', 'class');
                }

                // Admin / kepsek / tu can see all.
                if ($user->can(Permission::AnnouncementsCreate->value)) {
                    // no extra filter needed — already visible via 'semua'
                }
            });

        // Those who can create can see all (including drafts).
        if (! $user->can(Permission::AnnouncementsCreate->value)) {
            $query->where('published_at', '<=', now())
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                });
        }

        $announcements = $query->latest()->paginate(15);

        $classOptions = $activeYear
            ? SchoolClass::where('academic_year_id', $activeYear->id)
                ->orderBy('grade_level')->orderBy('parallel')
                ->pluck('name', 'id')->all()
            : [];

        return view('livewire.announcements.announcement-index', [
            'announcements' => $announcements,
            'targetOptions' => AnnouncementTarget::options(),
            'roleOptions' => Role::options(),
            'classOptions' => $classOptions,
            'canCreate' => $user->can(Permission::AnnouncementsCreate->value),
        ]);
    }
}
