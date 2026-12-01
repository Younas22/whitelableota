<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Shared bits for the admin list pages (customers, jobs, demo requests, orders):
 * date-range filter, rows-per-page, safe LIKE search and CSV export.
 */
trait AdminListHelpers
{
    protected array $dateRanges = ['today' => 'Today', '7d' => 'Last 7 days', '30d' => 'Last 30 days', 'this_month' => 'This month', 'last_month' => 'Last month', 'this_year' => 'This year', 'custom' => 'Custom range'];
    protected array $perPageOptions = [10, 25, 50, 100];

    protected function perPage(Request $request, int $default = 25): int
    {
        return in_array((int) $request->get('per_page'), $this->perPageOptions, true) ? (int) $request->get('per_page') : $default;
    }

    /** ['date' => key|'' , 'from' => Y-m-d|null, 'to' => Y-m-d|null] */
    protected function dateFilter(Request $request): array
    {
        $date = array_key_exists((string) $request->get('date'), $this->dateRanges) ? $request->get('date') : '';
        $from = $to = null;
        if ($date === 'custom') {
            try {
                $from = $request->filled('from') ? Carbon::parse($request->get('from'))->toDateString() : null;
                $to = $request->filled('to') ? Carbon::parse($request->get('to'))->toDateString() : null;
            } catch (\Throwable $e) {
                $from = $to = null;
            }
        }
        return ['date' => $date, 'from' => $from, 'to' => $to];
    }

    protected function applyDateFilter($query, array $f, string $column = 'created_at'): void
    {
        $now = now();
        match ($f['date']) {
            'today'      => $query->where($column, '>=', $now->copy()->startOfDay()),
            '7d'         => $query->where($column, '>=', $now->copy()->subDays(7)),
            '30d'        => $query->where($column, '>=', $now->copy()->subDays(30)),
            'this_month' => $query->where($column, '>=', $now->copy()->startOfMonth()),
            'last_month' => $query->whereBetween($column, [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()]),
            'this_year'  => $query->where($column, '>=', $now->copy()->startOfYear()),
            'custom'     => $query->when($f['from'], fn ($q) => $q->whereDate($column, '>=', $f['from']))
                                  ->when($f['to'], fn ($q) => $q->whereDate($column, '<=', $f['to'])),
            default      => null,
        };
    }

    protected function likeTerm(string $term): string
    {
        return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $term) . '%';
    }

    /** New-this-month vs last-month change in %, or null when last month had none. */
    protected function monthGrowth($baseQuery, string $column = 'created_at'): array
    {
        $now = now();
        $this_ = (clone $baseQuery)->where($column, '>=', $now->copy()->startOfMonth())->count();
        $last = (clone $baseQuery)->whereBetween($column, [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()])->count();
        return ['this_month' => $this_, 'growth' => $last > 0 ? round(($this_ - $last) / $last * 100, 1) : null];
    }

    /** Stream a CSV; $rows is a query, $map turns one model into a row of cells. */
    protected function csvDownload(string $filename, array $header, $query, callable $map)
    {
        return response()->streamDownload(function () use ($header, $query, $map) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, $header);
            $query->chunk(500, function ($chunk) use ($out, $map) {
                foreach ($chunk as $row) {
                    fputcsv($out, array_map(function ($v) {
                        $v = (string) $v;
                        return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v; // no spreadsheet formulas
                    }, $map($row)));
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
