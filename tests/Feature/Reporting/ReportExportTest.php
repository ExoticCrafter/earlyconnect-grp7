<?php

namespace Tests\Feature\Reporting;

use Tests\TestCase;

class ReportExportTest extends TestCase
{
    public function test_dashboard_only_offers_pdf_export(): void
    {
        $this->get(route('reporting.dashboard'))
            ->assertOk()
            ->assertSee('Export PDF')
            ->assertDontSee('Export Excel')
            ->assertSee(route('reporting.export', 'pdf'), false);
    }

    public function test_records_only_offer_pdf_export(): void
    {
        $this->get(route('reporting.records'))
            ->assertOk()
            ->assertSee('Export PDF')
            ->assertDontSee('Export Excel')
            ->assertSee(route('reporting.export', 'pdf'), false);
    }

    public function test_excel_export_returns_not_found(): void
    {
        $this->get(route('reporting.export', 'excel'))
            ->assertNotFound();
    }
}
