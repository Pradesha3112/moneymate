/* Custom Canvas charts — no libraries.
   Reads window.__CHART__ populated by dashboard.php
   Redraws on resize + theme change. */
(function () {
    'use strict';
    if (!window.__CHART__) return;

    function cssVar(name) {
        return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    }

    function drawLineChart(canvas) {
        const dpr = window.devicePixelRatio || 1;
        const w = canvas.clientWidth, h = 220;
        canvas.width = w * dpr; canvas.height = h * dpr;
        canvas.style.height = h + 'px';
        const ctx = canvas.getContext('2d');
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, w, h);

        const data = window.__CHART__;
        const labels = data.labels, inc = data.income, exp = data.expense;
        const padL = 44, padR = 12, padT = 16, padB = 30;
        const plotW = w - padL - padR;
        const plotH = h - padT - padB;

        const maxVal = Math.max(1, ...inc, ...exp);
        const yMax = niceMax(maxVal);
        const step = inc.length > 1 ? plotW / (inc.length - 1) : plotW;

        const textMuted = cssVar('--text-muted') || '#888';
        const border    = cssVar('--border') || '#e2e8f0';
        const primary   = cssVar('--primary') || '#4f46e5';
        const danger    = cssVar('--danger')  || '#dc2626';

        // Grid lines + y-labels
        ctx.font = '11px system-ui, sans-serif';
        ctx.textBaseline = 'middle';
        ctx.fillStyle = textMuted;
        for (let i = 0; i <= 4; i++) {
            const y = padT + plotH * (i / 4);
            ctx.strokeStyle = border;
            ctx.lineWidth = 1;
            ctx.beginPath(); ctx.moveTo(padL, y); ctx.lineTo(w - padR, y); ctx.stroke();
            const val = yMax * (1 - i / 4);
            ctx.fillText(shortNum(val), 6, y);
        }

        // X labels
        ctx.textAlign = 'center';
        ctx.textBaseline = 'top';
        labels.forEach((lbl, i) => {
            const x = padL + step * i;
            ctx.fillText(lbl, x, h - padB + 8);
        });

        function plotSeries(values, color) {
            ctx.strokeStyle = color; ctx.lineWidth = 2;
            ctx.beginPath();
            values.forEach((v, i) => {
                const x = padL + step * i;
                const y = padT + plotH * (1 - v / yMax);
                if (i === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
            });
            ctx.stroke();

            // dots
            values.forEach((v, i) => {
                const x = padL + step * i;
                const y = padT + plotH * (1 - v / yMax);
                ctx.fillStyle = color;
                ctx.beginPath(); ctx.arc(x, y, 3, 0, Math.PI * 2); ctx.fill();
            });
        }

        plotSeries(inc, primary);
        plotSeries(exp, danger);

        // Legend
        ctx.textAlign = 'left'; ctx.textBaseline = 'middle';
        const ly = 8;
        ctx.fillStyle = primary; ctx.fillRect(padL, ly - 5, 10, 10);
        ctx.fillStyle = textMuted; ctx.fillText('Income', padL + 16, ly);
        ctx.fillStyle = danger;  ctx.fillRect(padL + 90, ly - 5, 10, 10);
        ctx.fillStyle = textMuted; ctx.fillText('Expense', padL + 106, ly);
    }

      function drawPieChart(canvas) {
        const dpr = window.devicePixelRatio || 1;
        const w = canvas.clientWidth, h = 220;
        canvas.width = w * dpr; canvas.height = h * dpr;
        canvas.style.height = h + 'px';
        const ctx = canvas.getContext('2d');
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, w, h);

        const labels = window.__CHART__.catLabels || [];
        const values = window.__CHART__.catTotals || [];
        const chartType = window.__CHART__.catType || 'doughnut';
        const total = values.reduce((a, b) => a + b, 0);

        if (total === 0) {
            ctx.fillStyle = cssVar('--text-muted');
            ctx.font = '13px system-ui, sans-serif';
            ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            ctx.fillText('No expense data yet', w / 2, h / 2);
            return;
        }

        const palette = ['#6366f1','#f59e0b','#10b981','#ef4444','#8b5cf6','#06b6d4','#ec4899','#84cc16'];

        if (chartType === 'bar') {
            // Draw Horizontal Bar Chart
            const padL = 80, padR = 20, padT = 10, padB = 10;
            const barH = Math.min(24, (h - padT - padB) / labels.length - 6);
            const max = Math.max(...values);
            
            labels.forEach((lbl, i) => {
                const y = padT + i * (barH + 6);
                const barW = (values[i] / max) * (w - padL - padR);
                ctx.fillStyle = palette[i % palette.length];
                ctx.fillRect(padL, y, barW, barH);
                
                ctx.fillStyle = cssVar('--text');
                ctx.font = '12px system-ui, sans-serif';
                ctx.textAlign = 'right'; ctx.textBaseline = 'middle';
                ctx.fillText(lbl, padL - 10, y + barH/2);
            });
        } else {
            // Draw Pie/Doughnut Chart
            const cx = Math.min(w * 0.32, 130), cy = h / 2;
            const outer = Math.min(cy - 12, 90);
            const inner = chartType === 'pie' ? 0 : outer * 0.6;

            let angle = -Math.PI / 2;
            values.forEach((v, i) => {
                const slice = (v / total) * Math.PI * 2;
                ctx.beginPath();
                ctx.fillStyle = palette[i % palette.length];
                ctx.arc(cx, cy, outer, angle, angle + slice);
                if (inner > 0) {
                    ctx.arc(cx, cy, inner, angle + slice, angle, true);
                } else {
                    ctx.lineTo(cx, cy);
                }
                ctx.closePath();
                ctx.fill();
                angle += slice;
            });

            // Legend
            ctx.font = '12px system-ui, sans-serif';
            ctx.textAlign = 'left'; ctx.textBaseline = 'middle';
            const lx = cx + outer + 20;
            const lineH = 20;
            const startY = cy - (labels.length * lineH) / 2 + lineH / 2;
            labels.forEach((lbl, i) => {
                const y = startY + i * lineH;
                ctx.fillStyle = palette[i % palette.length];
                ctx.fillRect(lx, y - 5, 10, 10);
                ctx.fillStyle = cssVar('--text') || '#000';
                const pct = ((values[i] / total) * 100).toFixed(0);
                ctx.fillText(lbl + ' · ' + pct + '%', lx + 16, y);
            });
        }
    }

    function niceMax(v) {
        const exp = Math.pow(10, Math.floor(Math.log10(v)));
        const f = v / exp;
        let nice;
        if (f <= 1) nice = 1; else if (f <= 2) nice = 2;
        else if (f <= 5) nice = 5; else nice = 10;
        return nice * exp;
    }

    function shortNum(v) {
        if (v >= 1e7) return (v / 1e7).toFixed(1) + 'Cr';
        if (v >= 1e5) return (v / 1e5).toFixed(1) + 'L';
        if (v >= 1e3) return (v / 1e3).toFixed(1) + 'k';
        return Math.round(v).toString();
    }

    function drawAll() {
        const lc = document.getElementById('lineChart');
        const pc = document.getElementById('pieChart');
        if (lc) drawLineChart(lc);
        if (pc) drawPieChart(pc);
    }

    // Debounced resize
    let t = null;
    window.addEventListener('resize', () => {
        clearTimeout(t);
        t = setTimeout(drawAll, 120);
    });

    // Redraw on theme toggle
    const observer = new MutationObserver(drawAll);
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });

    // First draw after fonts
    if (document.readyState === 'complete') drawAll();
    else window.addEventListener('load', drawAll);
})();