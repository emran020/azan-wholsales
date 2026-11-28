<?php

namespace Tests\Unit;

use App\Services\MedicinePurchase\MedicinePurchaseCalculator;
use PHPUnit\Framework\TestCase;

class MedicinePurchaseCalculatorTest extends TestCase
{
    private MedicinePurchaseCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new MedicinePurchaseCalculator();
    }

    public function test_discounts_and_vat_are_taken_from_tp(): void
    {
        $line = $this->calculator->line([
            'quantity' => 10, 'free_qty' => 2, 'tp' => 100,
            'r_discount' => 20, 'f_discount_percent' => 5, 'vat_percent' => 17.4,
        ]);

        $this->assertSame(1000.0, $line['tp_amount']);
        $this->assertSame(50.0, $line['f_discount_amount']);
        $this->assertSame(20.0, $line['r_discount']);
        $this->assertSame(174.0, $line['vat_amount']); // VAT on full TP, not on the discounted price
        $this->assertSame(1104.0, $line['amount']);   // 1000 - 20 - 50 + 174
        $this->assertSame(12, $line['received_qty']);
        $this->assertSame(92.0, $line['unit_cost']);   // 1104 / 12 received units
    }

    public function test_vat_on_free_qty_toggle(): void
    {
        $item = ['quantity' => 10, 'free_qty' => 2, 'tp' => 100, 'vat_percent' => 10];

        $this->assertSame(100.0, $this->calculator->line($item + ['vat_on_free' => false])['vat_amount']);
        $this->assertSame(120.0, $this->calculator->line($item + ['vat_on_free' => '1'])['vat_amount']);
    }

    public function test_r_discount_is_capped_at_tp_after_f_discount(): void
    {
        $line = $this->calculator->line([
            'quantity' => 2, 'tp' => 50, 'f_discount_percent' => 10, 'r_discount' => 500, 'vat_percent' => 0,
        ]);

        $this->assertSame(90.0, $line['r_discount']);
        $this->assertSame(0.0, $line['amount']);
    }

    public function test_mpo_percent_is_taken_from_net_tp(): void
    {
        $lines = $this->calculator->lines([
            ['quantity' => 10, 'tp' => 100, 'r_discount' => 50, 'vat_percent' => 15], // 1000 - 50 + 150 = 1100
            ['quantity' => 5, 'tp' => 40, 'f_discount_percent' => 10, 'free_qty' => 1],   // 200 - 20 = 180
        ]);

        $totals = $this->calculator->totals($lines, 'percent', 10);

        $this->assertSame(1200.0, $totals['total_tp_amount']);
        $this->assertSame(70.0, $totals['total_item_discount']);
        $this->assertSame(150.0, $totals['total_vat_amount']);
        $this->assertSame(1280.0, $totals['sub_total']);
        $this->assertSame(113.0, $totals['mpo_discount_amount']); // 10% of (1200 - 70)
        $this->assertSame(1167.0, $totals['grand_total']);
        $this->assertSame(15, $totals['total_quantity']);
        $this->assertSame(1, $totals['total_free_qty']);
        $this->assertSame(16, $totals['total_received_qty']);
    }

    public function test_mpo_flat_is_capped_at_net_tp(): void
    {
        $lines = $this->calculator->lines([['quantity' => 1, 'tp' => 100, 'vat_percent' => 10]]);

        $flat = $this->calculator->totals($lines, 'flat', 25);
        $this->assertSame(25.0, $flat['mpo_discount_amount']);
        $this->assertSame(85.0, $flat['grand_total']);

        $tooMuch = $this->calculator->totals($lines, 'flat', 500);
        $this->assertSame(100.0, $tooMuch['mpo_discount_amount']);
        $this->assertSame(10.0, $tooMuch['grand_total']); // VAT stays payable
    }

    public function test_grand_total_is_rounded_to_nearest_whole_amount(): void
    {
        $lines = $this->calculator->lines([['quantity' => 1, 'tp' => 100.55, 'vat_percent' => 0]]);
        $this->assertSame(101.0, $this->calculator->totals($lines, 'flat', 0)['grand_total']);

        $linesDown = $this->calculator->lines([['quantity' => 1, 'tp' => 100.44, 'vat_percent' => 0]]);
        $this->assertSame(100.0, $this->calculator->totals($linesDown, 'flat', 0)['grand_total']);
    }

    public function test_tp_keeps_six_decimals_so_a_two_decimal_box_price_stays_exact(): void
    {
        // 1234.56 per box of 250 units => 4.93824 per base unit.
        $line = $this->calculator->line(['quantity' => 250, 'tp' => 4.93824]);

        $this->assertSame(4.93824, $line['tp']);
        $this->assertSame(1234.56, $line['tp_amount']);
    }
}
