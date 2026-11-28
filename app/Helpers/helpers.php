<?php

if (! function_exists('convertToInt')) {
    function convertToInt($value): int
    {
        return (int) round($value);
    }
}

if (! function_exists('numberToWords')) {
    function numberToWords($num): string
    {
        $num = (float) ($num ?? 0);
        if ($num == 0) return 'Zero Taka Only';

        $negative = '';
        if ($num < 0) {
            $negative = 'Minus ';
            $num = abs($num);
        }

        $whole = floor($num);
        $fraction = round(($num - $whole) * 100);

        $words = numberToWordsConvert($whole);
        $words .= ' Taka';

        if ($fraction > 0) {
            $words .= ' and ' . numberToWordsConvert($fraction) . ' Paisa';
        }

        $words .= ' Only';

        return $negative . $words;
    }
}

if (! function_exists('numberToWordsConvert')) {
    function numberToWordsConvert($number)
    {
        $ones = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven',
            'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen',
            'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'
        ];

        $tens = [
            '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty',
            'Sixty', 'Seventy', 'Eighty', 'Ninety'
        ];

        if ($number < 20) {
            return $ones[$number];
        }

        if ($number < 100) {
            return $tens[intval($number / 10)] . (($number % 10) ? ' ' . $ones[$number % 10] : '');
        }

        if ($number < 1000) {
            return $ones[intval($number / 100)] . ' Hundred' .
                (($number % 100) ? ' ' . numberToWordsConvert($number % 100) : '');
        }

        if ($number < 100000) {
            return numberToWordsConvert(intval($number / 1000)) . ' Thousand' .
                (($number % 1000) ? ' ' . numberToWordsConvert($number % 1000) : '');
        }

        if ($number < 10000000) {
            return numberToWordsConvert(intval($number / 100000)) . ' Lakh' .
                (($number % 100000) ? ' ' . numberToWordsConvert($number % 100000) : '');
        }

        if ($number < 1000000000) {
            return numberToWordsConvert(intval($number / 10000000)) . ' Crore' .
                (($number % 10000000) ? ' ' . numberToWordsConvert($number % 10000000) : '');
        }

        return numberToWordsConvert(intval($number / 1000000000)) . ' Arab' .
            (($number % 1000000000) ? ' ' . numberToWordsConvert($number % 1000000000) : '');
    }
}

if (! function_exists('media_url')) {
    /**
     * Display-ready URL for an image column backed by the S3 file manager.
     *
     * The HasS3Upload accessors return one of two shapes: an absolute signed
     * S3 URL for a migrated row, or the raw legacy column value (a path
     * relative to the app origin) for one that has not been migrated yet.
     * Prefixing the origin onto an absolute URL yields
     * "https://suadmin…https://s3…" and the image silently fails to load, so
     * every view has to branch on that. This centralises the branch.
     *
     * @param  string|null  $value     Value read off the model accessor.
     * @param  string|null  $fallback  Returned when $value is empty.
     */
    function media_url(?string $value, ?string $fallback = null): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return $fallback;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return rtrim(url('/'), '/') . '/' . ltrim($value, '/');
    }
}

if (! function_exists('html_to_plain_text')) {
    /**
     * Readable plain text from a value that may hold editor HTML.
     *
     * Fields such as specifications used to be Redactor editors and are now
     * plain textareas, so older rows still carry <p>/<br>/<li> markup that
     * would otherwise show up in the box as literal tags. Block ends become
     * line breaks so the text keeps its lines.
     */
    function html_to_plain_text(?string $value): string
    {
        $value = (string) $value;

        if (! preg_match('/<[a-z][\s\S]*>/i', $value)) {
            return html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        $value = preg_replace('/<br\s*\/?>/i', "\n", $value);
        $value = preg_replace('/<\/(p|div|li|h[1-6]|tr)>/i', "$0\n", $value);
        $value = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = str_replace("\u{00A0}", ' ', $value);
        $value = preg_replace("/[ \t]+\n/", "\n", $value);

        return trim(preg_replace("/\n{3,}/", "\n\n", $value));
    }
}

if (! function_exists('record_activity')) {
    /**
     * Global shortcut for the invokable RecordActivityLog service.
     */
    function record_activity(
        string $event,
        string $description,
        ?\Illuminate\Database\Eloquent\Model $subject = null,
        ?string $logName = null,
        array $old = [],
        array $attributes = [],
        array $extra = [],
        ?\Illuminate\Database\Eloquent\Model $causer = null,
        ?string $subjectType = null,
        int|string|null $subjectId = null,
    ): ?\App\Models\ActivityLog {
        return app(\App\Services\ActivityLog\RecordActivityLog::class)(
            event: $event,
            description: $description,
            subject: $subject,
            logName: $logName,
            old: $old,
            attributes: $attributes,
            extra: $extra,
            causer: $causer,
            subjectType: $subjectType,
            subjectId: $subjectId,
        );
    }
}
