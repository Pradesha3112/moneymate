<?php
declare(strict_types=1);

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();

        $ui = new UiSetting();
        
        // Check if dashboard is enabled
        if ($ui->get('module_dashboard_enabled', '1') === '0') {
            $this->redirect('/income');
        }

        $trendMonths = (int)$ui->get('dash_trend_months', '6');
        $recentCount = (int)$ui->get('dash_recent_count', '8');

        $incomeM   = new Income();
        $expenseM  = new Expense();

        $totalIncome  = $incomeM->totalForUser($userId);
        $totalExpense = $expenseM->totalForUser($userId);
        $balance      = $totalIncome - $totalExpense;
        $savingsPct   = $totalIncome > 0
            ? max(0, min(100, round(($balance / $totalIncome) * 100)))
            : 0;

        // Monthly trend
        $incMonthly = $incomeM->monthlyTotalsLast6($userId);
        $expMonthly = $expenseM->monthlyTotalsLast6($userId);

        $labels = [];
        $incData = [];
        $expData = [];
        for ($i = $trendMonths - 1; $i >= 0; $i--) {
            $ts    = strtotime("first day of -$i month");
            $ym    = date('Y-m', $ts);
            $labels[]  = date('M Y', $ts);
            $incData[] = $incMonthly[$ym] ?? 0;
            $expData[] = $expMonthly[$ym] ?? 0;
        }

        // Expense breakdown
        $byCategory = $expenseM->byCategory($userId);
        $catLabels  = array_map(fn($r) => $r['cat'], $byCategory);
        $catTotals  = array_map(fn($r) => (float)$r['total'], $byCategory);

        // Recent transactions
        $recentIncome  = array_slice($incomeM->forUser($userId, $recentCount), 0, $recentCount);
        $recentExpense = array_slice($expenseM->forUser($userId, $recentCount), 0, $recentCount);

        $recent = [];
        foreach ($recentIncome as $r) {
            $recent[] = [
                'type'   => 'income',
                'title'  => $r['source'],
                'cat'    => $r['category_name'] ?? '—',
                'date'   => $r['date'],
                'amount' => (float)$r['amount'],
            ];
        }
        foreach ($recentExpense as $r) {
            $recent[] = [
                'type'   => 'expense',
                'title'  => $r['title'],
                'cat'    => $r['category_name'] ?? '—',
                'date'   => $r['date'],
                'amount' => (float)$r['amount'],
            ];
        }
        usort($recent, fn($a, $b) => strcmp($b['date'], $a['date']));
        $recent = array_slice($recent, 0, $recentCount);

        $this->view('app.dashboard', [
            'title'        => 'Dashboard',
            'user'         => Auth::user(),
            'totalIncome'  => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance'      => $balance,
            'savingsPct'   => $savingsPct,
            'chartLabels'  => $labels,
            'chartIncome'  => $incData,
            'chartExpense' => $expData,
            'catLabels'    => $catLabels,
            'catTotals'    => $catTotals,
            'recent'       => $recent,
            'ui'           => [
                'show_trend'   => $ui->get('dash_show_trend', '1') === '1',
                'show_cat'     => $ui->get('dash_show_category', '1') === '1',
                'show_recent'  => $ui->get('dash_show_recent', '1') === '1',
                'show_actions' => $ui->get('dash_show_actions', '1') === '1',
                'chart_type'   => $ui->get('dash_chart_type', 'doughnut'),
                'card_order'   => explode(',', $ui->get('dash_card_order', 'income,expense,balance,savings')),
                'hidden_cards' => explode(',', $ui->get('dash_hidden_cards', '')),
            ]
        ]);
    }
}