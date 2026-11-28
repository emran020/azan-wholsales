<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\ProductOrder;
use App\Services\ActivityLog\RecordActivityLog;

class ProductOrderObserver
{
    private const ORDER_STATUS_LABELS = [
        0 => 'Canceled',
        1 => 'Pending',
        2 => 'Confirm',
        3 => 'Hold',
        4 => 'Shipped',
        5 => 'Delivered',
        6 => 'Partial-Delivered',
    ];

    private const PAYMENT_STATUS_LABELS = [
        '0' => 'Due',
        '1' => 'Paid',
        '2' => 'Partial',
    ];

    public function created(ProductOrder $order): void
    {
        record_activity(
            event: 'created',
            description: sprintf(
                'Order #%d created (Status: %s, Grand Total: %s)',
                $order->id,
                self::orderStatusLabel($order->order_status),
                number_format((float) $order->grand_total, 2)
            ),
            subject: $order,
            logName: 'order',
            attributes: [
                'order_status'   => self::orderStatusLabel($order->order_status),
                'payment_status' => self::paymentStatusLabel($order->payment_status),
                'total_qty'      => $order->total_qty,
                'grand_total'    => $order->grand_total,
                'paid'           => $order->paid,
                'due'            => $order->due,
                'warehouse_id'   => $order->warehouse_id,
            ],
            extra: [
                'order_id'       => $order->id,
                'order_status'   => $order->order_status,
                'payment_status' => $order->payment_status,
            ],
        );
    }

    public function updated(ProductOrder $order): void
    {
        $changes = $order->getChanges();
        $before = [];
        $after = [];

        foreach ($changes as $field => $newValue) {
            $before[$field] = $order->getOriginal($field);
            $after[$field] = $newValue;
        }

        $diff = RecordActivityLog::diff($before, $after);

        if ($diff['attributes'] === []) {
            return;
        }

        $old = $diff['old'];
        $attributes = $diff['attributes'];
        $changedFields = array_keys($attributes);
        $statusChanged = array_key_exists('order_status', $attributes);
        $paymentChanged = array_key_exists('payment_status', $attributes)
            || array_key_exists('paid', $attributes)
            || array_key_exists('due', $attributes);

        $extra = ['order_id' => $order->id];

        if ($statusChanged) {
            $oldStatusLabel = self::orderStatusLabel($old['order_status'] ?? null);
            $newStatusLabel = self::orderStatusLabel($attributes['order_status'] ?? null);
            $extra['old_order_status'] = $old['order_status'] ?? null;
            $extra['new_order_status'] = $attributes['order_status'] ?? null;
            $old['order_status'] = $oldStatusLabel;
            $attributes['order_status'] = $newStatusLabel;

            $event = 'status_changed';
            $description = sprintf(
                'Order #%d status changed from %s to %s',
                $order->id,
                $oldStatusLabel,
                $newStatusLabel
            );
            $otherFields = array_values(array_diff($changedFields, ['order_status', 'updated_by']));
            if ($otherFields !== []) {
                $description .= ' (+ ' . implode(', ', array_slice($otherFields, 0, 5)) . ')';
            }
        } elseif ($paymentChanged) {
            $event = 'payment_updated';
            $parts = [];
            if (array_key_exists('payment_status', $attributes)) {
                $oldPayLabel = self::paymentStatusLabel($old['payment_status'] ?? null);
                $newPayLabel = self::paymentStatusLabel($attributes['payment_status'] ?? null);
                $old['payment_status'] = $oldPayLabel;
                $attributes['payment_status'] = $newPayLabel;
                $parts[] = "Payment: {$oldPayLabel} → {$newPayLabel}";
            }
            if (array_key_exists('paid', $attributes)) {
                $parts[] = sprintf(
                    'Paid: %s → %s',
                    number_format((float) ($old['paid'] ?? 0), 2),
                    number_format((float) ($attributes['paid'] ?? 0), 2)
                );
            }
            $description = sprintf('Order #%d %s', $order->id, implode(' | ', $parts) ?: 'payment updated');
        } else {
            $event = 'updated';
            $visibleFields = array_values(array_diff($changedFields, ['updated_by']));
            $description = sprintf(
                'Order #%d updated (%s)',
                $order->id,
                implode(', ', array_slice($visibleFields ?: $changedFields, 0, 6))
            );
        }

        record_activity(
            event: $event,
            description: $description,
            subject: $order,
            logName: 'order',
            old: $old,
            attributes: $attributes,
            extra: $extra,
        );
    }

    public function deleted(ProductOrder $order): void
    {
        record_activity(
            event: 'deleted',
            description: sprintf('Order #%d deleted', $order->id),
            subject: $order,
            logName: 'order',
            old: [
                'order_status' => self::orderStatusLabel($order->order_status),
                'grand_total'  => $order->grand_total,
            ],
            extra: ['order_id' => $order->id],
        );
    }

    private static function orderStatusLabel(mixed $status): string
    {
        if ($status === null || $status === '') {
            return '-';
        }

        return self::ORDER_STATUS_LABELS[(int) $status] ?? (string) $status;
    }

    private static function paymentStatusLabel(mixed $status): string
    {
        if ($status === null || $status === '') {
            return '-';
        }

        return self::PAYMENT_STATUS_LABELS[(string) $status] ?? (string) $status;
    }
}
