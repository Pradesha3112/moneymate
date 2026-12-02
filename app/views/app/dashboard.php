<?php require VIEW_PATH . '/layouts/header.php'; ?>
<?php require VIEW_PATH . '/layouts/navbar.php'; ?>

<main class="page">
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

    <section class="hero">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1 class="hero-title">Hi, <?= e($user['name']) ?> 👋</h1>
            <p class="hero-sub">Here's your financial overview.</p>
        </div>
        <?php if ($ui['show_actions']): ?>
        <div class="hero-actions">
            <a class="btn btn-primary" href="<?= url('/income') ?>">+ Income</a>
            <a class="btn btn-ghost" href="<?= url('/expense') ?>">+ Expense</a>
        </div>
        <?php endif; ?>
    </section>

    <!-- Dynamic Summary Cards -->
    <section class="grid-cards">
        <?php 
        $cardData = [
            'income' => ['label' => 'Total Income', 'val' => e(inr($totalIncome)), 'class' => 'amount-income'],
            'expense' => ['label' => 'Total Expense', 'val' => e(inr($totalExpense)), 'class' => 'amount-expense'],
            'balance' => ['label' => 'Balance', 'val' => e(inr($balance)), 'class' => ''],
            'savings' => ['label' => 'Savings', 'val' => (int)$savingsPct . '%', 'class' => '', 'progress' => $savingsPct],
        ];
        
        foreach ($ui['card_order'] as $cardKey): 
            if (in_array($cardKey, $ui['hidden_cards']) || !isset($cardData[$cardKey])) continue;
            $c = $cardData[$cardKey];
        ?>
            <div class="card stat">
                <span class="stat-label"><?= e($c['label']) ?></span>
                <span class="stat-value <?= $c['class'] ?>"><?= $c['val'] ?></span>
                <?php if (isset($c['progress'])): ?>
                    <div class="progress"><span style="width:<?= (int)$c['progress'] ?>%"></span></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- Charts Section -->
    <?php if ($ui['show_trend'] || $ui['show_cat']): ?>
        <section class="grid-charts">
            <?php if ($ui['show_trend']): ?>
                <div class="card chart-card" style="<?= !$ui['show_cat'] ? 'grid-column: 1 / -1;' : '' ?>">
                    <div class="chart-head">
                        <h2 class="card-title">Monthly Trend</h2>
                        <span class="muted">Last <?= count($chartLabels) ?> months</span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="lineChart" height="220"></canvas>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($ui['show_cat']): ?>
                <div class="card chart-card" style="<?= !$ui['show_trend'] ? 'grid-column: 1 / -1;' : '' ?>">
                    <div class="chart-head">
                        <h2 class="card-title">Expense by Category</h2>
                        <span class="muted">All time</span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="pieChart" height="220"></canvas>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <!-- Recent Transactions Section -->
    <?php if ($ui['show_recent']): ?>
        <section class="card">
            <div class="chart-head">
                <h2 class="card-title">Recent Transactions</h2>
            </div>
            <?php if (!$recent): ?>
                <p class="muted">No transactions yet. Add income or expense to get started.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Date</th><th>Type</th><th>Title</th><th>Category</th><th class="right">Amount</th></tr></thead>
                        <tbody>
                        <?php foreach ($recent as $r): ?>
                            <tr>
                                <td><?= e(date('d M Y', strtotime($r['date']))) ?></td>
                                <td><span class="pill pill-<?= e($r['type']) ?>"><?= e(ucfirst($r['type'])) ?></span></td>
                                <td><?= e($r['title']) ?></td>
                                <td><?= e($r['cat']) ?></td>
                                <td class="right <?= $r['type'] === 'income' ? 'amount-income' : 'amount-expense' ?>">
                                    <?= $r['type'] === 'income' ? '+' : '−' ?> <?= e(inr($r['amount'])) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<script>
window.__CHART__ = {
    labels:  <?= json_encode($chartLabels) ?>,
    income:  <?= json_encode($chartIncome) ?>,
    expense: <?= json_encode($chartExpense) ?>,
    catLabels: <?= json_encode($catLabels) ?>,
    catTotals: <?= json_encode($catTotals) ?>,
    catType: <?= json_encode($ui['chart_type']) ?>
};
</script>
<script src="<?= asset('js/charts.js') ?>"></script>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>