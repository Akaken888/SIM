<?php

namespace App\Livewire\Grades;

use App\Actions\Grades\CalculateGrades;
use App\Enums\Permission;
use App\Enums\ReportCardStatus;
use App\Models\AcademicYear;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Semester;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Rapor Siswa')]
class ReportCardIndex extends Component
{
    use WithPagination;

    #[Url]
    public ?int $classId = null;

    #[Url(except: '')]
    public string $status = '';

    // For the detail / edit modal.
    public ?int $viewingId = null;

    public string $homeroomNotes = '';

    public function mount(): void
    {
        $this->authorize(Permission::ReportCardsManage->value);
    }

    public function updatingClassId(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    /**
     * Trigger grade calculation then create/refresh all report card headers
     * for the selected class.
     */
    public function calculate(CalculateGrades $calculator): void
    {
        $this->authorize(Permission::ReportCardsManage->value);

        $class = SchoolClass::findOrFail($this->classId);
        $semester = Semester::where('is_active', true)->firstOrFail();

        $calculator->forClass($class, $semester);

        $this->dispatch('notify', message: 'Nilai akhir berhasil dihitung ulang.');
    }

    public function viewReportCard(int $id): void
    {
        $rc = ReportCard::findOrFail($id);
        $this->viewingId = $id;
        $this->homeroomNotes = (string) $rc->homeroom_notes;
    }

    public function saveNotes(): void
    {
        $this->authorize(Permission::ReportCardsManage->value);

        $rc = ReportCard::findOrFail($this->viewingId);
        $rc->update(['homeroom_notes' => $this->homeroomNotes ?: null]);

        $this->viewingId = null;
        $this->dispatch('notify', message: 'Catatan wali kelas disimpan.');
    }

    public function finalize(int $id): void
    {
        $this->authorize(Permission::ReportCardsManage->value);

        ReportCard::findOrFail($id)->update(['status' => ReportCardStatus::Finalized->value]);
        $this->dispatch('notify', message: 'Rapor ditandai selesai.');
    }

    public function approve(int $id): void
    {
        $this->authorize(Permission::ReportCardsApprove->value);

        ReportCard::findOrFail($id)->update([
            'status' => ReportCardStatus::Approved->value,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        $this->dispatch('notify', message: 'Rapor disetujui.');
    }

    public function render(): View
    {
        $activeYear = AcademicYear::active()->first();

        $classOptions = $activeYear
            ? SchoolClass::where('academic_year_id', $activeYear->id)
                ->orderBy('grade_level')->orderBy('parallel')
                ->pluck('name', 'id')->all()
            : [];

        $reportCards = ReportCard::with(['student', 'details.subject'])
            ->when($this->classId, fn ($q) => $q->where('school_class_id', $this->classId))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->orderBy('id')
            ->paginate(20);

        $viewingRc = $this->viewingId
            ? ReportCard::with(['student', 'details.subject', 'semester.academicYear', 'schoolClass.homeroomEmployee'])->find($this->viewingId)
            : null;

        return view('livewire.grades.report-card-index', [
            'classOptions' => $classOptions,
            'reportCards' => $reportCards,
            'statusOptions' => ReportCardStatus::options(),
            'viewingRc' => $viewingRc,
        ]);
    }
}
