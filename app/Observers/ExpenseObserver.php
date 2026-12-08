<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Expense;

class ExpenseObserver
{
    public function created(Expense $expense): void
    {
        AuditLog::record('created', $expense, [], $expense->toArray(), 'Dépense enregistrée');
    }

    public function updated(Expense $expense): void
    {
        $dirty = $expense->getDirty();
        if (empty($dirty)) return;
        AuditLog::record('updated', $expense, array_intersect_key($expense->getOriginal(), $dirty), $dirty);
    }

    public function deleted(Expense $expense): void
    {
        AuditLog::record('deleted', $expense, $expense->toArray(), [], 'Dépense supprimée');
    }
}
