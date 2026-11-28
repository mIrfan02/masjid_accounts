<?php

if (!function_exists('month_name')) {
    /**
     * Get full month name from month number (1-12).
     * Replaces Carbon::create()->month($m)->format('F') which broke in Carbon v3.
     */
    function month_name(int|string $month, string $format = 'F'): string
    {
        $m = (int) $month;
        if ($m < 1 || $m > 12) return '';
        return date($format, mktime(0, 0, 0, $m, 1));
    }
}

if (!function_exists('org_name')) {
    /**
     * Official name of the organization: 'masjid', 'madrassa', or null/anything else for both.
     */
    function org_name(?string $type = null): string
    {
        // Fallbacks keep pages working even if the config is cached/outdated on the server
        $masjid   = config('app.masjid_name')   ?: 'Jamia Masjid Anwar-e-Madina';
        $madrassa = config('app.madrassa_name') ?: 'Jamia Zahidia Asrar-ul-Uloom';

        return match ($type) {
            'masjid'   => $masjid,
            'madrassa' => $madrassa,
            default    => $masjid . ' & ' . $madrassa,
        };
    }
}

if (!function_exists('current_year_only')) {
    /**
     * True when the logged-in user may only see / enter records of the current year (data-entry operators).
     */
    function current_year_only(): bool
    {
        $user = auth()->user();
        return $user !== null && !$user->can('view previous_years');
    }
}

if (!function_exists('can_see_secret_donors')) {
    // Real names of secret donors need Super Admin approval ("view secret_donors")
    function can_see_secret_donors(): bool
    {
        return (bool) auth()->user()?->can('view secret_donors');
    }
}

if (!function_exists('payment_methods')) {
    /**
     * Single list of payment methods used by every payment dropdown in the system.
     */
    function payment_methods(): array
    {
        return [
            'cash'          => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'jazzcash'      => 'JazzCash',
            'easypaisa'     => 'Easypaisa',
            'cheque'        => 'Cheque',
            'other'         => 'Other',
        ];
    }
}

if (!function_exists('payment_method_label')) {
    function payment_method_label(?string $method): string
    {
        if (!$method) return '—';
        return payment_methods()[$method] ?? ucfirst(str_replace('_', ' ', $method));
    }
}

if (!function_exists('whatsapp_url')) {
    /**
     * Build a wa.me link that opens the chat with the message pre-filled.
     * Local Pakistani numbers (03xx...) are converted to international format (923xx...).
     */
    function whatsapp_url(?string $phone, string $message = ''): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if ($digits === '') return null;
        if (str_starts_with($digits, '00')) $digits = substr($digits, 2);
        elseif (str_starts_with($digits, '0')) $digits = '92' . substr($digits, 1);
        elseif (strlen($digits) === 10 && str_starts_with($digits, '3')) $digits = '92' . $digits;

        return 'https://wa.me/' . $digits . ($message !== '' ? '?text=' . rawurlencode($message) : '');
    }
}

if (!function_exists('paginate_collection')) {
    /**
     * Paginate an already-loaded collection (used where a service returns all rows for a PDF
     * but the web page should show them page by page).
     */
    function paginate_collection(\Illuminate\Support\Collection $items, int $perPage = 25, string $pageName = 'page'): \Illuminate\Pagination\LengthAwarePaginator
    {
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage($pageName);
        return (new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(), $items->count(), $perPage, $page,
            ['path' => request()->url(), 'pageName' => $pageName]
        ))->withQueryString();
    }
}
