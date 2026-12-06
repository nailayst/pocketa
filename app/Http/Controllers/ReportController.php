<?php

namespace App\Http\Controllers;

use App\Services\FinancialReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private FinancialReportService $reportService
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = $this->reportService
            ->resolvePeriod($request, $user);

        $report = $this->reportService
            ->generate($user, $filters);

        $transactions = $this->reportService
            ->transactionQuery($user, $filters)
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', array_merge(
            $report,
            compact('transactions')
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();

        $filters = $this->reportService
            ->resolvePeriod($request, $user);

        $filename = 'pocketa-report-'
            . $filters['dateFrom']
            . '-to-'
            . $filters['dateTo']
            . '.csv';

        $query = $this->reportService
            ->transactionQuery($user, $filters)
            ->with('category');

        return response()->streamDownload(
            function () use ($query) {
                $handle = fopen('php://output', 'w');

                fputcsv($handle, [
                    'Date',
                    'Type',
                    'Category',
                    'Description',
                    'Amount (IDR)',
                ], ',', '"', '');

                foreach ($query->lazyById(500) as $transaction) {
                    $isIncome =
                        $transaction->category->type === 'income';

                    $amount = $isIncome
                        ? $transaction->amount
                        : '-' . $transaction->amount;

                    fputcsv($handle, [
                        $transaction->transaction_date
                            ->format('Y-m-d'),

                        ucfirst($transaction->category->type),

                        $this->sanitizeCsv(
                            $transaction->category->name
                        ),

                        $this->sanitizeCsv(
                            $transaction->description ?? ''
                        ),

                        $amount,
                    ], ',', '"', '');
                }

                fclose($handle);
            },
            $filename,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'no-store, private',
            ]
        );
    }

    public function print(Request $request): View
    {
        $user = $request->user();

        $filters = $this->reportService
            ->resolvePeriod($request, $user);

        $report = $this->reportService
            ->generate($user, $filters);

        $transactions = $this->reportService
            ->transactionQuery($user, $filters)
            ->with('category')
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        return view('reports.print', array_merge(
            $report,
            compact('transactions')
        ));
    }

    private function sanitizeCsv(string $value): string
    {
        if (preg_match(
            '/^[\s\x{FEFF}]*[=+\-@]|^[\t\r\n]/u',
            $value
        )) {
            return "'" . $value;
        }

        return $value;
    }
}
