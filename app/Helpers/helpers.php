<?php

if (!function_exists('formatFcfa')) {
    function formatFcfa(int $amount): string
    {
        return number_format($amount, 0, ',', ' ') . ' FCFA';
    }
}

if (!function_exists('formatDate')) {
    function formatDate(?string $date): string
    {
        if (!$date) return '—';
        return \Carbon\Carbon::parse($date)->format('d/m/Y');
    }
}
