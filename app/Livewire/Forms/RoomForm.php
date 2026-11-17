<?php

namespace App\Livewire\Forms;

use App\Enums\RoomType;
use App\Models\Room;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Form;

class RoomForm extends Form
{
    #[Locked]
    public ?int $roomId = null;

    public string $code = '';

    public string $name = '';

    public ?int $capacity = null;

    public string $type = '';

    public function fillFrom(Room $room): void
    {
        $this->roomId = $room->id;
        $this->code = $room->code;
        $this->name = $room->name;
        $this->capacity = $room->capacity;
        $this->type = $room->type;
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:20',
                Rule::unique('rooms', 'code')->ignore($this->roomId),
            ],
            'name' => ['required', 'string', 'max:100'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:999'],
            'type' => ['required', 'string', Rule::in(array_keys(RoomType::options()))],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'code' => 'kode ruangan',
            'name' => 'nama ruangan',
            'capacity' => 'kapasitas',
            'type' => 'jenis ruangan',
        ];
    }
}
