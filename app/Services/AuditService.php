<?php

namespace App\Services;

use App\Models\AuditoriaEvento;

class AuditService
{
    public function log(?int $userId, string $table, int $recordId, string $action, ?string $detail = null): AuditoriaEvento
    {
        return AuditoriaEvento::query()->create([
            'usuario_id' => $userId,
            'tabla_afectada' => $table,
            'registro_id' => $recordId,
            'accion' => $action,
            'detalle' => $detail,
            'fecha_evento' => now(),
        ]);
    }
}
