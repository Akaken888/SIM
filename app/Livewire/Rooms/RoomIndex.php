<?php

namespace App\Livewire\Rooms;

use App\Enums\RoomType;
use App\Livewire\Forms\RoomForm;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Ruangan')]
class RoomIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $type = '';

    public RoomForm $form;

    public bool $showForm = false;

    public function mount(): void
    {
        $this->authorize('viewAny', Room::class);
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'type'], true)) {
            $this->resetPage();
        }
    }

    public function create(): void
    {
        $this->authorize('create', Room::class);

        $this->form->reset();
        $this->form->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $room = Room::findOrFail($id);
        $this->authorize('update', $room);

        $this->form->resetValidation();
        $this->form->fillFrom($room);
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->form->validate();

        if ($this->form->roomId === null) {
            $this->authorize('create', Room::class);
            Room::create($data);
            $message = 'Ruangan berhasil ditambahkan.';
        } else {
            $room = Room::findOrFail($this->form->roomId);
            $this->authorize('update', $room);
            $room->update($data);
            $message = 'Ruangan berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->form->reset();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $room = Room::findOrFail($id);
        $this->authorize('delete', $room);

        $room->delete();
        $this->dispatch('notify', message: 'Ruangan berhasil dihapus.');
    }

    public function render(): View
    {
        $rooms = Room::query()
            ->search($this->search)
            ->when($this->type !== '', fn ($query) => $query->where('type', $this->type))
            ->orderBy('code')
            ->paginate(15);

        return view('livewire.rooms.room-index', [
            'rooms' => $rooms,
            'typeOptions' => RoomType::options(),
        ]);
    }
}
