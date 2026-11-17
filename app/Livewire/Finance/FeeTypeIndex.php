<?php

namespace App\Livewire\Finance;

use App\Enums\FeeCategory;
use App\Enums\FeePeriod;
use App\Enums\Permission;
use App\Models\FeeType;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Jenis Tagihan')]
class FeeTypeIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    #[Rule(['required', 'string', 'max:100'])]
    public string $name = '';

    #[Rule(['required', 'string'])]
    public string $category = '';

    #[Rule(['required', 'numeric', 'min:0'])]
    public string $amount = '';

    #[Rule(['required', 'string'])]
    public string $period = '';

    #[Rule(['nullable', 'string', 'max:500'])]
    public string $description = '';

    public bool $is_active = true;

    public function mount(): void
    {
        $this->authorize(Permission::FinanceView->value);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->authorize(Permission::FinanceManage->value);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $this->authorize(Permission::FinanceManage->value);
        $ft = FeeType::findOrFail($id);
        $this->editingId = $ft->id;
        $this->name = $ft->name;
        $this->category = $ft->category instanceof FeeCategory ? $ft->category->value : $ft->category;
        $this->amount = (string) $ft->amount;
        $this->period = $ft->period instanceof FeePeriod ? $ft->period->value : $ft->period;
        $this->description = (string) $ft->description;
        $this->is_active = $ft->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize(Permission::FinanceManage->value);
        $this->validate();

        $data = [
            'name' => $this->name,
            'category' => $this->category,
            'amount' => (float) $this->amount,
            'period' => $this->period,
            'description' => $this->description ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId === null) {
            FeeType::create($data);
            $message = 'Jenis tagihan berhasil ditambahkan.';
        } else {
            FeeType::findOrFail($this->editingId)->update($data);
            $message = 'Jenis tagihan berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $this->authorize(Permission::FinanceManage->value);
        FeeType::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Jenis tagihan berhasil dihapus.');
    }

    public function render(): View
    {
        $feeTypes = FeeType::search($this->search)
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.finance.fee-type-index', [
            'feeTypes' => $feeTypes,
            'categoryOptions' => FeeCategory::options(),
            'periodOptions' => FeePeriod::options(),
        ]);
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->category = '';
        $this->amount = '';
        $this->period = '';
        $this->description = '';
        $this->is_active = true;
        $this->resetValidation();
    }
}
