<?php

namespace App\Livewire\Imports;

use App\Enums\Permission;
use App\Imports\EmployeesImport;
use App\Imports\StudentsImport;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Import Data')]
class ImportIndex extends Component
{
    use WithFileUploads;

    public string $importType = 'students';

    public $file = null;

    public ?int $imported = null;

    public ?int $skipped = null;

    public string $errorMessage = '';

    public function mount(): void
    {
        // Need students.manage or employees.manage to use this page.
        if (! auth()->user()->can(Permission::StudentsManage->value)
            && ! auth()->user()->can(Permission::EmployeesManage->value)
        ) {
            abort(403);
        }
    }

    public function import(): void
    {
        $this->errorMessage = '';
        $this->imported = null;
        $this->skipped = null;

        if ($this->importType === 'students') {
            $this->authorize(Permission::StudentsManage->value);
        } else {
            $this->authorize(Permission::EmployeesManage->value);
        }

        $this->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        try {
            $import = $this->importType === 'students'
                ? new StudentsImport
                : new EmployeesImport;

            Excel::import($import, $this->file);

            $this->imported = $import->imported;
            $this->skipped = $import->skipped;
            $this->file = null;

            $this->dispatch('notify', message: "Import selesai: {$this->imported} data masuk, {$this->skipped} dilewati.");
        } catch (\Throwable $e) {
            $this->errorMessage = 'Gagal import: '.$e->getMessage();
        }
    }

    public function render(): View
    {
        $canImportStudents = auth()->user()->can(Permission::StudentsManage->value);
        $canImportEmployees = auth()->user()->can(Permission::EmployeesManage->value);

        $columns = $this->importType === 'students'
            ? ['nis', 'nisn', 'nama', 'jenis_kelamin (L/P)', 'tempat_lahir', 'tanggal_lahir (Y-m-d)', 'agama', 'alamat', 'no_hp', 'tanggal_masuk', 'asal_sekolah']
            : ['nip', 'nuptk', 'nama', 'jenis_kelamin (L/P)', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'no_hp', 'email', 'jabatan (guru/tendik)', 'status_kepegawaian (pns/honorer/gtt/ptt)', 'tanggal_bergabung'];

        return view('livewire.imports.import-index', [
            'columns' => $columns,
            'canImportStudents' => $canImportStudents,
            'canImportEmployees' => $canImportEmployees,
        ]);
    }
}
