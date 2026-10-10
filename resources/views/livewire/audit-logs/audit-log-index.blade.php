<div>
    <x-page-header title="Log Audit" description="Riwayat perubahan data penting: siapa, kapan, dan apa yang diubah." />

    <div class="mb-4 grid gap-3 sm:grid-cols-3">
        <x-select name="modelType" wire:model.live="modelType" :options="$modelOptions" placeholder="Semua data" aria-label="Filter jenis data" />
        <x-select name="event" wire:model.live="event" :options="$eventOptions" placeholder="Semua aktivitas" aria-label="Filter aktivitas" />
    </div>

    <x-card class="divide-y divide-slate-100">
        @forelse ($logs as $log)
            <div wire:key="audit-{{ $log->id }}" x-data="{ open: false }" class="p-4">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <div class="text-sm">
                        <span class="font-medium text-slate-900">{{ $log->user?->name ?? 'Sistem' }}</span>
                        <span class="text-slate-500">—</span>
                        <x-badge color="teal">{{ $log->eventLabel() }}</x-badge>
                        <span class="text-slate-700">{{ $log->modelLabel() }} #{{ $log->auditable_id }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-slate-500">
                        <span>{{ \App\Support\Format::dateTime($log->created_at) }}</span>
                        @if ($log->old_values || $log->new_values)
                            <button type="button" x-on:click="open = ! open" class="font-medium text-teal-700 hover:underline" x-text="open ? 'Tutup' : 'Detail'"></button>
                        @endif
                    </div>
                </div>

                @if ($log->old_values || $log->new_values)
                    <div x-show="open" x-cloak class="mt-3 overflow-x-auto">
                        <table class="min-w-full text-xs">
                            <thead class="text-left text-slate-500">
                                <tr><th class="py-1 pr-4">Kolom</th><th class="py-1 pr-4">Sebelum</th><th class="py-1">Sesudah</th></tr>
                            </thead>
                            <tbody class="font-mono">
                                @foreach (array_unique([...array_keys($log->old_values ?? []), ...array_keys($log->new_values ?? [])]) as $field)
                                    <tr wire:key="audit-{{ $log->id }}-{{ $field }}">
                                        <td class="py-1 pr-4 text-slate-600">{{ $field }}</td>
                                        <td class="py-1 pr-4 text-red-700">{{ json_encode($log->old_values[$field] ?? null, JSON_UNESCAPED_UNICODE) }}</td>
                                        <td class="py-1 text-green-700">{{ json_encode($log->new_values[$field] ?? null, JSON_UNESCAPED_UNICODE) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @empty
            <p class="p-8 text-center text-sm text-slate-500">Belum ada catatan audit.</p>
        @endforelse
    </x-card>

    <div class="mt-4">{{ $logs->links() }}</div>
</div>
