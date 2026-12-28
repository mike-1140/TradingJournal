<?php

namespace Tests\Unit;

use App\Livewire\Campaigns\CampaignDetail;
use App\Livewire\Campaigns\GlobalSymbolDetail;
use App\Livewire\Stats\ActivityLog;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Regressionstest (2026-12-28): Die Ledger-Buchung STOCK_MERGER (Uebernahme gegen Aktien, z. B.
 * CHMI -> MITT) erschien als roher Text "STOCK_MERGER MITT". Reine Logik, keine Datenbank.
 */
class LedgerNarrativeTest extends TestCase
{
    private function mergerEntry(): object
    {
        return (object) [
            'action' => 'STOCK_MERGER', 'assetCategory' => 'STK', 'symbol' => 'MITT',
            'inventory_delta' => -92.9558, 'netcash' => 124.62, 'buySell' => null,
            'tradePrice' => 0, 'strike' => 0, 'putCall' => null, 'expiry' => null,
        ];
    }

    public static function components(): array
    {
        return [[CampaignDetail::class], [GlobalSymbolDetail::class], [ActivityLog::class]];
    }

    #[DataProvider('components')]
    public function test_uebernahme_hat_eigenen_text_und_badge(string $class): void
    {
        $component = new $class();

        $this->assertSame('Übernahme → MITT (93 Aktien), Barausgleich 124,62',
            $component->buildNarrative($this->mergerEntry()));
        $this->assertSame('bg-dark text-white', $component->getActionBadgeClass('STOCK_MERGER'));
    }
}
