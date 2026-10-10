<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Arr;

/**
 * Records create/update/delete events of a model in the audit_logs table.
 *
 * A model may define `protected array $auditExclude` to keep attributes
 * (e.g. passwords) out of the log. Changes made through mass query-builder
 * updates bypass model events, so write important data through models.
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model): void {
            AuditLog::record($model, 'created', null, $model->auditableValues($model->getAttributes()));
        });

        static::updated(function (Model $model): void {
            $changes = $model->auditableValues($model->getChanges());

            if ($changes === []) {
                return;
            }

            $original = Arr::only($model->getRawOriginal(), array_keys($changes));

            AuditLog::record($model, 'updated', $original, $changes);
        });

        static::deleted(function (Model $model): void {
            AuditLog::record($model, 'deleted', $model->auditableValues($model->getRawOriginal()), null);
        });
    }

    /**
     * @return MorphMany<AuditLog, $this>
     */
    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    protected function auditableValues(array $values): array
    {
        $excluded = [...($this->auditExclude ?? []), 'created_at', 'updated_at'];

        return Arr::except($values, $excluded);
    }
}
