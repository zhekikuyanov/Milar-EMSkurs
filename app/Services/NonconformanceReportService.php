<?php

namespace App\Services;

use App\Models\NonconformanceReport;

class NonconformanceReportService
{
    public function generateNumber(): string
    {
        $last = NonconformanceReport::orderByDesc('id')->first();
        $num = $last ? (int) preg_replace('/\D/', '', $last->number) + 1 : 1;
        return 'NCR-' . str_pad((string) $num, 6, '0', STR_PAD_LEFT);
    }
}
