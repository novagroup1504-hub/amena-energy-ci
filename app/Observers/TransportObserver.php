<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Transport;

class TransportObserver
{
    public function created(Transport $transport): void
    {
        AuditLog::record('created', $transport, [], $transport->toArray(), 'Transport créé');
    }

    public function updated(Transport $transport): void
    {
        $dirty = $transport->getDirty();
        if (empty($dirty)) return;

        $old = array_intersect_key($transport->getOriginal(), $dirty);

        if (isset($dirty['status']) && $dirty['status'] === 'validated') {
            AuditLog::record('validated', $transport, $old, $dirty, 'Transport validé');
        } elseif (isset($dirty['status']) && $dirty['status'] === 'cancelled') {
            AuditLog::record('cancelled', $transport, $old, $dirty, 'Transport annulé');
        } else {
            AuditLog::record('updated', $transport, $old, $dirty);
        }
    }

    public function deleted(Transport $transport): void
    {
        AuditLog::record('deleted', $transport, $transport->toArray(), [], 'Transport supprimé');
    }
}
