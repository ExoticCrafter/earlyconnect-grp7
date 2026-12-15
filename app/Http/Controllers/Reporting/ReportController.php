<?php

namespace App\Http\Controllers\Reporting;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function dashboard(): View
    {
        $stats = DemoData::reportingStats();

        return view('reporting.dashboard', compact('stats'));
    }

    public function filterByRisk(Request $request): View
    {
        $selectedRisk = $request->query('riskLevel', 'All');
        $records = DemoData::screeningRecords();

        if (in_array($selectedRisk, ['Low', 'Moderate', 'High'], true)) {
            $records = array_values(array_filter(
                $records,
                fn (array $row): bool => $row['riskLevel'] === $selectedRisk
            ));
        } else {
            $selectedRisk = 'All';
        }

        return view('reporting.records', compact('records', 'selectedRisk'));
    }

    public function generateReport(string $format): RedirectResponse
    {
        abort_unless(in_array(strtolower($format), ['pdf', 'excel'], true), 404);

        $label = strtoupper($format);

        return redirect()
            ->back()
            ->with('status', "Prototype only: {$label} report export is disabled until Phase 1.");
    }
}