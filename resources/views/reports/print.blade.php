<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pocketa - Financial Report</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px;
            background: #f8fafc;
            color: #1e293b;
            font-family: Arial, sans-serif;
            font-size: 13px;
            line-height: 1.6;
        }

        .report {
            max-width: 1000px;
            margin: auto;
            padding: 36px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
        }

        .toolbar {
            max-width: 1000px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        button {
            padding: 12px 20px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .primary-button {
            background: #244e85;
            color: white;
        }

        .secondary-button {
            background: #e8eff8;
            color: #244e85;
        }

        .brand {
            color: #244e85;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: -1px;
        }

        .muted {
            color: #64748b;
        }

        .income {
            color: #16a34a;
        }

        .expense {
            color: #dc2626;
        }

        .primary {
            color: #244e85;
        }

        h1 {
            margin: 24px 0 4px;
            font-size: 25px;
        }

        h2 {
            margin: 28px 0 12px;
            font-size: 17px;
            color: #244e85;
        }

        .report-info {
            margin: 20px 0;
            padding: 16px;
            background: #e8eff8;
            border-radius: 8px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .summary-card {
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .summary-value {
            margin-top: 6px;
            font-size: 20px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }

        th {
            background: #e8eff8;
            color: #244e85;
            text-align: left;
            font-weight: bold;
        }

        th, td {
            padding: 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            overflow-wrap: anywhere;
        }

        .right {
            text-align: right;
        }

        .total-row {
            background: #f8fafc;
            font-weight: bold;
        }

        .footer {
            margin-top: 32px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 11px;
        }

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {

            body {
                padding: 0;
                margin: 0;
                background: white;
                font-size: 11px;
                line-height: 1.4;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .toolbar {
                display: none;
            }

            .report {
                max-width: none;
                padding: 0;
                border: none;
                border-radius: 0;
            }

            .brand {
                font-size: 26px;
            }

            h1 {
                margin: 12px 0 4px;
                font-size: 22px;
            }

            h2 {
                margin: 16px 0 8px;
                font-size: 14px;
                break-after: avoid;
            }

            .report-info {
                margin: 12px 0;
                padding: 10px;
            }

            .summary {
                gap: 8px;
            }

            .summary-card {
                padding: 10px;
                break-inside: avoid;
            }

            .summary-value {
                font-size: 16px;
            }

            table {
                font-size: 10px;
                margin-bottom: 12px;
            }

            th, td {
                padding: 6px;
            }

            tr {
                break-inside: avoid;
            }

            thead {
                display: table-header-group;
            }

            .footer {
                margin-top: 16px;
                padding-top: 10px;
                font-size: 9px;
            }
    }
    
        @media screen and (max-width: 640px) {

            body {
                padding: 12px;
            }

            .report {
                padding: 18px;
                overflow-x: auto;
            }

            .summary {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

    <!-- Print Controls -->
    <div class="toolbar">

        <button class="secondary-button"
                onclick="window.close()">
            Close
        </button>

        <button class="primary-button"
                onclick="window.print()">
            Print / Save as PDF
        </button>

    </div>

    <main class="report">

        <!-- Branding -->
        <div class="brand">
            pocketa.
        </div>

        <div class="muted">
            Small habits. Big goals.
        </div>

        <h1>Financial Report</h1>

        <p class="muted">
            Personal financial activity and performance summary.
        </p>

        <!-- Report Information -->
        <div class="report-info">

            <div>
                <strong>Account:</strong>
                {{ auth()->user()->name }}
            </div>

            <div>
                <strong>Period:</strong>
                {{ $periodLabel }}
            </div>

            <div>
                <strong>Date Range:</strong>

                {{ \Illuminate\Support\Carbon::parse($dateFrom)->format('d M Y') }}

                —

                {{ \Illuminate\Support\Carbon::parse($dateTo)->format('d M Y') }}

            </div>

            <div>
                <strong>Generated:</strong>
                {{ now()->format('d M Y, H:i') }}
            </div>

            <div>
                <strong>Total Transactions:</strong>
                {{ $totalTransactions }}
            </div>

        </div>

        <!-- Financial Summary -->
        <h2>Financial Summary</h2>

        <div class="summary">

            <div class="summary-card">

                <div class="muted">Total Income</div>

                <div class="summary-value income">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </div>

            </div>

            <div class="summary-card">

                <div class="muted">Total Expense</div>

                <div class="summary-value expense">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </div>

            </div>

            <div class="summary-card">

                <div class="muted">Net Cash Flow</div>

                <div class="summary-value {{ $netCashFlow < 0 ? 'expense' : 'primary' }}">
                    Rp {{ number_format($netCashFlow, 0, ',', '.') }}
                </div>

            </div>

            <div class="summary-card">

                <div class="muted">Savings Rate</div>

                <div class="summary-value primary">

                    {{ $savingsRate !== null
                        ? number_format($savingsRate, 1, ',', '.') . '%'
                        : 'N/A' }}

                </div>

            </div>

        </div>

        <!-- Category Breakdown -->
        @foreach ([
            [
                'title' => 'Income Breakdown',
                'items' => $incomeBreakdown,
                'total' => $totalIncome,
            ],
            [
                'title' => 'Expense Breakdown',
                'items' => $expenseBreakdown,
                'total' => $totalExpense,
            ],
        ] as $group)

            <h2>{{ $group['title'] }}</h2>

            <table>

                <thead>

                    <tr>
                        <th>Category</th>
                        <th class="right">Transactions</th>
                        <th class="right">Amount</th>
                        <th class="right">Percentage</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($group['items'] as $item)

                        <tr>

                            <td>{{ $item['name'] }}</td>

                            <td class="right">
                                {{ $item['count'] }}
                            </td>

                            <td class="right">
                                Rp {{ number_format($item['amount'], 0, ',', '.') }}
                            </td>

                            <td class="right">
                                {{ number_format($item['percentage'], 1, ',', '.') }}%
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="muted">
                                No data available.
                            </td>
                        </tr>

                    @endforelse

                    <tr class="total-row">

                        <td colspan="2">Total</td>

                        <td class="right">
                            Rp {{ number_format($group['total'], 0, ',', '.') }}
                        </td>

                        <td class="right">
                            {{ $group['total'] > 0 ? '100%' : '0%' }}
                        </td>

                    </tr>

                </tbody>

            </table>

        @endforeach

        <!-- Monthly Summary -->
        <h2>Monthly Summary</h2>

        <table>

            <thead>

                <tr>
                    <th>Month</th>
                    <th class="right">Income</th>
                    <th class="right">Expense</th>
                    <th class="right">Net Cash Flow</th>
                    <th class="right">Transactions</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($monthlySummary as $month)

                    <tr>

                        <td>{{ $month['month'] }}</td>

                        <td class="right income">
                            Rp {{ number_format($month['income'], 0, ',', '.') }}
                        </td>

                        <td class="right expense">
                            Rp {{ number_format($month['expense'], 0, ',', '.') }}
                        </td>

                        <td class="right">
                            Rp {{ number_format($month['net'], 0, ',', '.') }}
                        </td>

                        <td class="right">
                            {{ $month['count'] }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="muted">
                            No monthly data available.
                        </td>
                    </tr>

                @endforelse

                <tr class="total-row">

                    <td>Total</td>

                    <td class="right income">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </td>

                    <td class="right expense">
                        Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($netCashFlow, 0, ',', '.') }}
                    </td>

                    <td class="right">
                        {{ $totalTransactions }}
                    </td>

                </tr>

            </tbody>

        </table>

        <!-- Transaction Details -->
        <h2>Transaction Details</h2>

        <table>

            <thead>

                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th class="right">Amount</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($transactions as $transaction)

                    @php
                        $isIncome = $transaction->category->type === 'income';
                    @endphp

                    <tr>

                        <td>
                            {{ $transaction->transaction_date->format('d M Y') }}
                        </td>

                        <td>
                            {{ $transaction->description ?: '-' }}
                        </td>

                        <td>
                            {{ $transaction->category->name }}
                        </td>

                        <td>
                            {{ $isIncome ? 'Income' : 'Expense' }}
                        </td>

                        <td class="right {{ $isIncome ? 'income' : 'expense' }}">

                            {{ $isIncome ? '+' : '-' }}

                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="muted">
                            No transactions for this period.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <!-- Footer -->
        <div class="footer">

            <strong>
                Pocketa — Personal Finance Management & Analytics
            </strong>

            <br>

            Small habits. Big goals.

            <br>

            This report is generated from recorded transactions.

        </div>

    </main>

</body>

</html>
