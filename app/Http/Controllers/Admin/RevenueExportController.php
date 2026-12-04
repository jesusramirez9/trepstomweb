<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RevenueReport;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RevenueExportController extends Controller
{
    /**
     * Descarga los pagos del año como CSV para abrir en Excel.
     */
    public function __invoke(Request $request, RevenueReport $report): Response
    {
        $year = (int) $request->validate(['anio' => ['nullable', 'integer', 'between:2000,2100']])['anio'] ?: today()->year;

        return response($report->csv($report->entries($year)), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="ingresos-trepstom-'.$year.'.csv"',
        ]);
    }
}
