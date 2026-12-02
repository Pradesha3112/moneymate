<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<h1 class="page-title">Admin Dashboard</h1>
<p class="page-sub">System overview.</p>

<section class="grid-cards">
    <div class="card stat"><span class="stat-label">Total Users</span><span class="stat-value"><?= number_format($stats['users']) ?></span></div>
    <div class="card stat"><span class="stat-label">Active Posts</span><span class="stat-value"><?= number_format($stats['posts']) ?></span></div>
    <div class="card stat"><span class="stat-label">Pending Reports</span><span class="stat-value"><?= number_format($stats['reports']) ?></span></div>
    <div class="card stat"><span class="stat-label">All Income</span><span class="stat-value amount-income"><?= e(inr($stats['income'])) ?></span></div>
    <div class="card stat"><span class="stat-label">All Expense</span><span class="stat-value amount-expense"><?= e(inr($stats['expense'])) ?></span></div>
</section>

<section class="card">
    <h2 class="card-title">Recent Signups</h2>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th></tr></thead>
            <tbody>
            <?php foreach ($recentUsers as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><?= e($u['name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="pill pill-<?= $u['role'] === 'admin' ? 'income' : 'private' ?>"><?= e($u['role']) ?></span></td>
                    <td><span class="pill <?= $u['status'] === 'active' ? 'pill-income' : 'pill-expense' ?>"><?= e($u['status']) ?></span></td>
                    <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="card chart-card" style="margin-top:20px">
    <h2 class="card-title">New Signups — Last 6 Months</h2>
    <canvas id="signupChart" height="200"></canvas>
</section>

<script>
window.__ADMIN_CHART__ = {
    labels: <?= json_encode($chartLabels) ?>,
    values: <?= json_encode($chartSignups) ?>
};
</script>
<script>
(function(){
    if (!window.__ADMIN_CHART__) return;
    function draw() {
        const c = document.getElementById('signupChart');
        if (!c) return;
        const dpr = window.devicePixelRatio || 1;
        const w = c.clientWidth, h = 200;
        c.width = w * dpr; c.height = h * dpr;
        c.style.height = h + 'px';
        const ctx = c.getContext('2d');
        ctx.setTransform(dpr,0,0,dpr,0,0);
        ctx.clearRect(0,0,w,h);
        const d = window.__ADMIN_CHART__;
        const padL=36,padR=12,padT=14,padB=28;
        const pw = w - padL - padR, ph = h - padT - padB;
        const max = Math.max(1, ...d.values);
        const step = d.values.length>1 ? pw/(d.values.length-1) : pw;
        const cs = getComputedStyle(document.documentElement);
        const primary = cs.getPropertyValue('--primary').trim() || '#4f46e5';
        const border  = cs.getPropertyValue('--border').trim() || '#e2e8f0';
        const muted   = cs.getPropertyValue('--text-muted').trim() || '#888';

        ctx.strokeStyle = border; ctx.lineWidth = 1;
        ctx.font = '11px system-ui,sans-serif'; ctx.fillStyle = muted;
        ctx.textBaseline = 'middle'; ctx.textAlign = 'right';
        for (let i = 0; i <= 4; i++) {
            const y = padT + ph * (i / 4);
            ctx.beginPath(); ctx.moveTo(padL, y); ctx.lineTo(w - padR, y); ctx.stroke();
            ctx.fillText(Math.round(max * (1 - i/4)), padL - 6, y);
        }
        ctx.textAlign = 'center'; ctx.textBaseline = 'top';
        d.labels.forEach((l, i) => {
            const x = padL + step * i;
            ctx.fillText(l, x, h - padB + 8);
        });
        ctx.strokeStyle = primary; ctx.lineWidth = 2;
        ctx.beginPath();
        d.values.forEach((v, i) => {
            const x = padL + step * i;
            const y = padT + ph * (1 - v / max);
            if (i === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
        });
        ctx.stroke();
        ctx.fillStyle = primary;
        d.values.forEach((v, i) => {
            const x = padL + step * i;
            const y = padT + ph * (1 - v / max);
            ctx.beginPath(); ctx.arc(x, y, 3, 0, Math.PI*2); ctx.fill();
        });
    }
    draw();
    window.addEventListener('resize', () => { clearTimeout(window.__r); window.__r = setTimeout(draw, 120); });
    new MutationObserver(draw).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
})();
</script>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>