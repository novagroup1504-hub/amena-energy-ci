<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\ExpenseCategory;
use App\Models\User;
use App\Models\Transport;
use App\Models\Expense;

class SettingsController extends Controller
{
    public function index()
    {
        $stats = [
            'stations'           => Station::count(),
            'stations_active'    => Station::where('active', true)->count(),
            'expense_categories' => ExpenseCategory::count(),
            'users'              => User::count(),
            'transports_total'   => Transport::count(),
            'expenses_total'     => Expense::count(),
        ];

        return view('settings.index', compact('stats'));
    }
}
