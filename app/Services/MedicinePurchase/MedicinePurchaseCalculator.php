<?php

namespace App\Services\MedicinePurchase;

/**
 * Pricing rules for a medicine (pharma) purchase invoice.
 *
 * Per line:
 *   TP amount  = TP x qty
 *   F.Disc     = TP amount x F.Disc%           (discount is taken from TP)
 *   R.Disc     = flat line discount, capped so total discount <= TP amount
 *   VAT        = TP x (qty [+ free qty when "VAT on free" is on]) x VAT%
 *   Amount     = TP amount - R.Disc - F.Disc + VAT
 *
 * Invoice:
 *   MPO discount is taken from net TP (TP amount - item discounts, VAT excluded)
 *   Grand total = sum(Amount) - MPO discount
 *
 * resources/views/admin/pages/purchases/medicine/create.blade.php mirrors these
 * rules in JS for live totals; this class stays the source of truth on save.
 */
class MedicinePurchaseCalculator
{
    public const MPO_PERCENT = 'percent';
    public const MPO_FLAT = 'flat';

    public function line(array $item): array
    {
        $quantity = max(0, (int) ($item['quantity'] ?? 0));
        $freeQty = max(0, (int) ($item['free_qty'] ?? 0));
        $tp = max(0.0, (float) ($item['tp'] ?? 0));
        $fDiscountPercent = $this->percent($item['f_discount_percent'] ?? 0);
        $vatPercent = $this->percent($item['vat_percent'] ?? 0);
        $vatOnFree = filter_var($item['vat_on_free'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $tpAmount = $this->money($tp * $quantity);
        $fDiscountAmount = $this->money($tpAmount * $fDiscountPercent / 100);
        $rDiscount = min(
            $this->money(max(0.0, (float) ($item['r_discount'] ?? 0))),
            $this->money($tpAmount - $fDiscountAmount)
        );

        $vatQty = $quantity + ($vatOnFree ? $freeQty : 0);
        $vatAmount = $this->money($tp * $vatQty * $vatPercent / 100);

        $amount = $this->money($tpAmount - $rDiscount - $fDiscountAmount + $vatAmount);
        $receivedQty = $quantity + $freeQty;

        return [
            'quantity' => $quantity,
            'free_qty' => $freeQty,
            'received_qty' => $receivedQty,
            // Kept at 6 decimals so a box/strip price entered with 2 decimals still
            // produces the exact line amount (see the purchase_items.tp migration).
            'tp' => round($tp, 6),
            'tp_amount' => $tpAmount,
            'r_discount' => $rDiscount,
            'f_discount_percent' => $fDiscountPercent,
            'f_discount_amount' => $fDiscountAmount,
            'vat_percent' => $vatPercent,
            'vat_on_free' => $vatOnFree,
            'vat_amount' => $vatAmount,
            'amount' => $amount,
            // Free units dilute the landed cost, so stock is valued per received unit.
            'unit_cost' => $receivedQty > 0 ? $this->money($amount / $receivedQty) : 0.0,
        ];
    }

    /**
     * @param  array<int|string, array>  $items  Raw item inputs, keyed however the caller likes.
     * @return array<int|string, array>
     */
    public function lines(array $items): array
    {
        return array_map(fn (array $item) => $this->line($item) + $item, $items);
    }

    /**
     * @param  array<int|string, array>  $lines  Output of line()/lines().
     */
    public function totals(array $lines, ?string $mpoType, mixed $mpoValue): array
    {
        $totals = [
            'total_quantity' => 0,
            'total_free_qty' => 0,
            'total_received_qty' => 0,
            'total_tp_amount' => 0.0,
            'total_r_discount' => 0.0,
            'total_f_discount' => 0.0,
            'total_vat_amount' => 0.0,
            'sub_total' => 0.0,
        ];

        foreach ($lines as $line) {
            $totals['total_quantity'] += $line['quantity'];
            $totals['total_free_qty'] += $line['free_qty'];
            $totals['total_received_qty'] += $line['received_qty'];
            $totals['total_tp_amount'] += $line['tp_amount'];
            $totals['total_r_discount'] += $line['r_discount'];
            $totals['total_f_discount'] += $line['f_discount_amount'];
            $totals['total_vat_amount'] += $line['vat_amount'];
            $totals['sub_total'] += $line['amount'];
        }

        foreach (['total_tp_amount', 'total_r_discount', 'total_f_discount', 'total_vat_amount', 'sub_total'] as $key) {
            $totals[$key] = $this->money($totals[$key]);
        }

        $totals['total_item_discount'] = $this->money($totals['total_r_discount'] + $totals['total_f_discount']);
        $totals['mpo_base'] = $this->money($totals['total_tp_amount'] - $totals['total_item_discount']);

        $mpoType = $mpoType === self::MPO_FLAT ? self::MPO_FLAT : self::MPO_PERCENT;
        $mpoValue = max(0.0, (float) $mpoValue);
        $mpoAmount = $mpoType === self::MPO_PERCENT
            ? $this->money($totals['mpo_base'] * $this->percent($mpoValue) / 100)
            : $this->money($mpoValue);

        $totals['mpo_discount_type'] = $mpoType;
        $totals['mpo_discount_value'] = $mpoType === self::MPO_PERCENT ? $this->percent($mpoValue) : $this->money($mpoValue);
        $totals['mpo_discount_amount'] = min($mpoAmount, max(0.0, $totals['mpo_base']));
        $totals['grand_total'] = round($totals['sub_total'] - $totals['mpo_discount_amount']);

        return $totals;
    }

    private function percent(mixed $value): float
    {
        return $this->money(min(100.0, max(0.0, (float) $value)));
    }

    private function money(float $value): float
    {
        return round($value, 2);
    }
}
