<?php

declare(strict_types=1);

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\AiRequestRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AiUsageController extends Controller
{
    /** Page sizes offered for the recent calls table. */
    private const PER_PAGE = [25, 50, 100, 200];

    public function __construct(private readonly AiRequestRepositoryInterface $requests) {}

    public function index(Request $request): View
    {
        $days = (int) $request->query('days', 30);
        $since = Carbon::now()->subDays(max($days, 1));

        // Raw values go back into the form; the parsed copy goes to the query.
        $filters = [
            'feature' => $this->text($request->query('feature')),
            'provider' => $this->text($request->query('provider')),
            'model' => $this->text($request->query('model')),
            'status' => $this->text($request->query('status')),
            'user_id' => $this->text($request->query('user_id')),
            'q' => $this->text($request->query('q')),
            'from' => $this->text($request->query('from')),
            'to' => $this->text($request->query('to')),
        ];

        $from = $this->dateTime($filters['from']);
        $to = $this->dateTime($filters['to'], endOfDay: true);

        $perPage = (int) $request->query('per_page', 25);
        if (! in_array($perPage, self::PER_PAGE, true)) {
            $perPage = 25;
        }

        return view('admin.pages.ai.usage.index', [
            'days' => $days,
            'since' => $since,
            'total' => $this->requests->spend($since),
            'byFeature' => $this->requests->spendByFeature($since),
            // Near zero means prompt caching is not working and input is
            // costing roughly ten times what it should.
            'cacheHitRate' => $this->requests->cacheHitRate($since),
            'recent' => $this->requests->paginated([
                'feature' => $filters['feature'],
                'provider' => $filters['provider'],
                'model' => $filters['model'],
                'status' => $filters['status'],
                'user_id' => $filters['user_id'],
                'q' => $filters['q'],
                // An explicit range wins; with none, the table follows the
                // same window as the numbers above it.
                'from' => $from ?? ($to ? null : $since),
                'to' => $to,
            ], $perPage),
            'filters' => $filters,
            'hasFilters' => collect($filters)->filter()->isNotEmpty(),
            'options' => $this->requests->filterOptions(),
            'users' => $this->requests->usersWithCalls(),
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE,
        ]);
    }

    private function text(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : null;

        return $value === '' ? null : $value;
    }

    /**
     * Accepts what the form sends: a datetime-local value, or a plain date,
     * which on the upper bound means the whole of that day.
     */
    private function dateTime(?string $value, bool $endOfDay = false): ?Carbon
    {
        if ($value === null) {
            return null;
        }

        try {
            $date = Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }

        return $endOfDay && ! str_contains($value, ':') ? $date->endOfDay() : $date;
    }
}
