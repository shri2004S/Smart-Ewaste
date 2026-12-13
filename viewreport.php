<?php include "cofig.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales & Pickup Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{ font-family: Arial, sans-serif; background:#eef6ec; margin:0; }
        .report-box{ max-width: 1100px; margin:30px auto; background:#fff; padding:22px; border-radius:14px; border:1px solid #bcd8b4; box-shadow:0 4px 14px rgba(0,0,0,0.08); }
        h2{ text-align:center; background:#2d6c1f; color:#fff; padding:14px; border-radius:10px; margin:-22px -22px 20px -22px; }
        .grid{ display:grid; grid-template-columns: repeat(4,1fr); gap:14px; }
        .card{ background:#f7fff5; border-left:6px solid #2d6c1f; border-radius:10px; padding:14px 16px; transition:0.25s; }
        .card:hover{ background:#e7fbdc; }
        .card .label{ font-size:13px; color:#2a4a23; margin-bottom:6px; }
        .card .value{ font-size:26px; font-weight:700; color:#2d6c1f; }
        .section{ margin-top:20px; background:#fbfffa; border:1px solid #d5eccf; border-radius:10px; padding:16px; }
        .section h3{ margin:0 0 12px; color:#23451c; }
        .charts{ display:grid; grid-template-columns: 1fr 2fr; gap:16px; }
        canvas{ background:#fff; border:1px solid #e6f2e2; border-radius:10px; padding:10px; }
        table{ width:100%; border-collapse:collapse; margin-top:12px; background:#fff; border:1px solid #e6f2e2; border-radius:10px; overflow:hidden; }
        th,td{ padding:10px 12px; border-bottom:1px solid #eef5eb; text-align:left; }
        th{ background:#d5eccf; }
        .note{ margin-top:8px; font-size:13px; color:#3a5c30; text-align:center; }
        .actions{ margin-top:16px; display:flex; gap:10px; justify-content:space-between; flex-wrap:wrap; }
        .btn{ background:#2d6c1f; color:#fff; text-decoration:none; padding:10px 14px; border-radius:8px; display:inline-block; }
        .btn:hover{ background:#1f4d16; }
        .pill{ font-size:12px; padding:6px 10px; border-radius:999px; background:#e6f7e0; color:#1f4d16; }
        @media (max-width: 980px){
            .grid{ grid-template-columns: repeat(2,1fr); }
            .charts{ grid-template-columns: 1fr; }
        }
        @media (max-width: 520px){
            .grid{ grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="report-box">
    <h2>📊 Sales & Pickup Analytics (Real-Time)</h2>

    <!-- KPI CARDS -->
    <div class="grid" id="kpi-grid">
        <div class="card">
            <div class="label">Total Completed Pickups</div>
            <div class="value" id="kpi-completed">--</div>
        </div>
        <div class="card">
            <div class="label">Pending Pickups</div>
            <div class="value" id="kpi-pending">--</div>
        </div>
        <div class="card">
            <div class="label">Total Sales Revenue</div>
            <div class="value">₹ <span id="kpi-revenue">--</span></div>
        </div>
        <div class="card">
            <div class="label">This Month Revenue</div>
            <div class="value">₹ <span id="kpi-month">--</span></div>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="section charts">
        <div>
            <h3>🟢 Completed vs Pending</h3>
            <canvas id="pieChart" height="300"></canvas>
        </div>
        <div>
            <h3>📈 Monthly Sales Revenue</h3>
            <canvas id="barChart" height="300"></canvas>
        </div>
    </div>

    <!-- MONTHLY TABLE -->
    <div class="section">
        <div class="actions">
            <h3>📅 Monthly Sales Summary</h3>
            <span class="pill">Auto-refresh: 15s</span>
        </div>
        <table id="month-table">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Total Orders</th>
                    <th>Total Revenue (₹)</th>
                </tr>
            </thead>
            <tbody>
                <!-- rows injected by JS -->
            </tbody>
        </table>
        <div class="note">* Prices may vary depending on the condition and quality of the item.</div>
        <div class="actions">
            <a href="javascript:history.back()" class="btn">⬅ Back</a>
            <a href="#" class="btn" onclick="refreshNow();return false;">⟳ Refresh Now</a>
        </div>
    </div>
</div>

<script>
let pieChart, barChart;

function formatInr(x){
    // simple formatter without locale dependency
    if(x === null || x === undefined) return "--";
    return Number(x).toFixed(0);
}

async function fetchStats(){
    const res = await fetch('stats_api.php', {cache:'no-store'});
    if(!res.ok){ throw new Error('API error'); }
    return await res.json();
}

function applyKPIs(d){
    document.getElementById('kpi-completed').textContent = d.completed ?? 0;
    document.getElementById('kpi-pending').textContent   = d.pending ?? 0;
    document.getElementById('kpi-revenue').textContent   = formatInr(d.total_revenue ?? 0);
    document.getElementById('kpi-month').textContent     = formatInr(d.this_month ?? 0);
}

function renderPie(d){
    const ctx = document.getElementById('pieChart').getContext('2d');
    const data = {
        labels: ['Completed','Pending'],
        datasets: [{
            data: [d.completed ?? 0, d.pending ?? 0]
            // no colors specified by instruction
        }]
    };
    if(pieChart){ pieChart.data = data; pieChart.update(); return; }
    pieChart = new Chart(ctx, { type: 'pie', data });
}

function renderBar(d){
    const ctx = document.getElementById('barChart').getContext('2d');
    const data = {
        labels: d.labels ?? [],
        datasets: [{
            label: 'Revenue (₹)',
            data: d.revenues ?? []
            // no colors specified
        }]
    };
    const options = {
        scales:{ y:{ beginAtZero:true } },
        plugins:{ legend:{ display:true } }
    };
    if(barChart){ barChart.data = data; barChart.update(); return; }
    barChart = new Chart(ctx, { type: 'bar', data, options });
}

function renderTable(d){
    const tbody = document.querySelector('#month-table tbody');
    tbody.innerHTML = '';
    const labels = d.labels || [];
    const orders = d.orders || [];
    const revenues = d.revenues || [];
    for(let i=0;i<labels.length;i++){
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${labels[i]}</td>
            <td>${orders[i] ?? 0}</td>
            <td>₹ ${formatInr(revenues[i] ?? 0)}</td>
        `;
        tbody.appendChild(tr);
    }
    if(labels.length === 0){
        const tr = document.createElement('tr');
        tr.innerHTML = `<td colspan="3">No data yet</td>`;
        tbody.appendChild(tr);
    }
}

async function refreshNow(){
    try{
        const data = await fetchStats();
        applyKPIs(data);
        renderPie(data);
        renderBar(data);
        renderTable(data);
    }catch(e){
        console.error(e);
        // Optionally show a toast
    }
}

refreshNow();                        // initial load
setInterval(refreshNow, 15000);      // real-time refresh every 15s
</script>
</body>
</html>
