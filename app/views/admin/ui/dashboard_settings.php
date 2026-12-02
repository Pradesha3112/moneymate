<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>
<h1 class="page-title">Dashboard Layout</h1>
<p class="page-sub">Control which widgets users see on their main dashboard.</p>

<div class="card">
    <form method="post" action="<?= url('/admin/ui/dashboard') ?>">
        <?= Auth::csrfField() ?>
        
      
        
        <label class="field">
            <span>Trend Chart Duration (Months)</span>
            <input type="number" name="trend_months" value="<?= (int)$settings['trend_months'] ?>" min="1" max="12">
        </label>
        
        
        <label class="field">
            <span>Category Chart Type</span>
            <select name="chart_type">
                <option value="doughnut" <?= $settings['chart_type'] === 'doughnut' ? 'selected' : '' ?>>Doughnut (Default)</option>
                <option value="pie" <?= $settings['chart_type'] === 'pie' ? 'selected' : '' ?>>Pie Chart</option>
                <option value="bar" <?= $settings['chart_type'] === 'bar' ? 'selected' : '' ?>>Horizontal Bar</option>
            </select>
        </label>

        
        <label class="field">
            <span>Number of Recent Transactions</span>
            <input type="number" name="recent_count" value="<?= (int)$settings['recent_count'] ?>" min="1" max="50">
        </label>
        
        <button class="btn btn-primary" type="submit" style="margin-top: 20px;">Save Settings</button>
    </form>
</div>
<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>