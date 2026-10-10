<?php

namespace App\Livewire\AuditLogs;

use App\Enums\Permission;
use App\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Log Audit')]
class AuditLogIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $modelType = '';

    #[Url(except: '')]
    public string $event = '';

    public function mount(): void
    {
        $this->authorize(Permission::AuditLogsView->value);
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['modelType', 'event'], true)) {
            $this->resetPage();
        }
    }

    public function render(): View
    {
        $logs = AuditLog::query()
            ->with('user')
            ->when($this->modelType !== '', fn ($query) => $query->where('auditable_type', $this->modelType))
            ->when($this->event !== '', fn ($query) => $query->where('event', $this->event))
            ->latest('created_at')
            ->latest('id')
            ->paginate(20);

        return view('livewire.audit-logs.audit-log-index', [
            'logs' => $logs,
            'modelOptions' => AuditLog::MODEL_LABELS,
            'eventOptions' => AuditLog::EVENT_LABELS,
        ]);
    }
}
