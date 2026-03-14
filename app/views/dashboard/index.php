<?php
$stats    = $data['stats'];
$customers= $data['customers'];
$activity = $data['activity'];
$sources  = $data['sources'];
$h        = date('H');
$greeting = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');
$icon     = $h < 12 ? '☀️' : ($h < 17 ? '🌤️' : '🌙');
?>
<div class="date-row">
  <div class="greeting"><?php echo $greeting; ?>, <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span> <?php echo $icon; ?></div>
  <div class="date-pill">📅 &nbsp;<?php echo date('M j') . ' – ' . date('M t, Y'); ?> &nbsp;▾</div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card animate-in delay-1">
    <div class="stat-header"><div class="stat-label">Total Revenue</div><div class="stat-icon purple">💰</div></div>
    <div class="stat-value">$<?php echo number_format($stats['revenue'],0); ?></div>
    <div class="stat-trend trend-up">▲ 12.4% <span class="period">vs last month</span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:72%;background:var(--gradient)"></div></div>
  </div>
  <div class="stat-card animate-in delay-2">
    <div class="stat-header"><div class="stat-label">Active Users</div><div class="stat-icon green">👤</div></div>
    <div class="stat-value"><?php echo number_format($stats['active_users']); ?></div>
    <div class="stat-trend trend-up">▲ 8.1% <span class="period">vs last month</span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:61%;background:var(--gradient2)"></div></div>
  </div>
  <div class="stat-card animate-in delay-3">
    <div class="stat-header"><div class="stat-label">Churn Rate</div><div class="stat-icon pink">📉</div></div>
    <div class="stat-value"><?php echo $stats['churn_rate']; ?>%</div>
    <div class="stat-trend trend-down">▼ 0.8% <span class="period">vs last month</span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:<?php echo $stats['churn_rate']*3;?>%;background:var(--gradient3)"></div></div>
  </div>
  <div class="stat-card animate-in delay-4">
    <div class="stat-header"><div class="stat-label">Avg. Session</div><div class="stat-icon blue">⏱️</div></div>
    <div class="stat-value">4m 38s</div>
    <div class="stat-trend trend-up">▲ 5.3% <span class="period">vs last month</span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:54%;background:linear-gradient(135deg,#38bdf8,#818cf8)"></div></div>
  </div>
</div>

<!-- Charts row -->
<div class="charts-row animate-in delay-5">
  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Revenue Overview</div><div class="card-sub">Monthly breakdown</div></div>
      <div class="chip-group" id="revenueChipGroup">
        <div class="chip active" data-months="6">6M</div>
        <div class="chip" data-months="12">1Y</div>
      </div>
    </div>
    <div class="chart-wrap"><canvas id="revenueChart"></canvas></div>
  </div>
  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Traffic Sources</div><div class="card-sub">This month</div></div>
    </div>
    <div class="donut-wrap">
      <div class="donut-chart">
        <canvas id="donutChart" width="160" height="160"></canvas>
        <div class="donut-center"><div class="val">68%</div><div class="lbl">Organic</div></div>
      </div>
      <div class="donut-legend" style="width:100%">
        <?php foreach ($sources as $s): ?>
        <div class="legend-item">
          <div class="legend-left"><div class="legend-dot" style="background:<?php echo $s['color'];?>"></div><?php echo $s['label'];?></div>
          <div class="legend-right"><span class="legend-val"><?php echo $s['value'];?>%</span><span class="legend-pct"><?php echo $s['count'];?></span></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- Bottom row -->
<div class="bottom-row animate-in delay-6">
  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Recent Customers</div><div class="card-sub">Latest subscriptions</div></div>
      <a href="<?php echo URLROOT;?>/customers" class="chip">View All →</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Customer</th><th>Plan</th><th>MRR</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($customers as $c):
            $init  = strtoupper(($c->first_name[0]??'').($c->last_name[0]??''));
            $grads = ['active'=>'#43e97b,#38bdf8','trial'=>'#f9ca24,#ff6584','churned'=>'#ff6584,#a78bfa','paused'=>'#818cf8,#38bdf8'];
            $grad  = $grads[$c->status] ?? '#6c63ff,#a78bfa';
            $pill  = ['active'=>'● Active','trial'=>'◐ Trial','churned'=>'✕ Churned','paused'=>'⏸ Paused'];
          ?>
          <tr>
            <td><div class="flex-cell">
              <div class="avatar sm" style="background:linear-gradient(135deg,<?php echo $grad;?>)"><?php echo $init;?></div>
              <div><div class="fw6"><?php echo htmlspecialchars($c->first_name.' '.$c->last_name);?></div>
              <div class="text-muted text-sm"><?php echo htmlspecialchars($c->email);?></div></div>
            </div></td>
            <td class="text-muted"><?php echo $c->plan;?></td>
            <td><strong>$<?php echo number_format($c->mrr,0);?></strong></td>
            <td><span class="status-pill <?php echo $c->status;?>"><?php echo $pill[$c->status]??$c->status;?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Recent Activity</div><div class="card-sub">System events</div></div>
      <button class="chip" id="dashMarkAllRead">Mark all read</button>
    </div>
    <div class="activity-list">
      <?php foreach ($activity as $a): ?>
      <div class="activity-item" data-id="<?php echo $a->id;?>">
        <div class="activity-icon <?php echo $a->icon_color;?>"><?php echo $a->icon;?></div>
        <div class="activity-body">
          <div class="activity-text"><?php echo htmlspecialchars($a->title);?></div>
          <div class="activity-time"><?php echo date('M j, Y · g:i A', strtotime($a->created_at));?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
(function(){
  const rLabels = <?php echo $data['revenueLabels']; ?>;
  const rData   = <?php echo $data['revenueData']; ?>;
  const expData = rData.map(v => Math.round(v * 0.46));

  Chart.defaults.color = '#8b8fa8';
  Chart.defaults.font.family = "'Sora', sans-serif";

  // Revenue chart
  const rCtx = document.getElementById('revenueChart').getContext('2d');
  const g1 = rCtx.createLinearGradient(0,0,0,220);
  g1.addColorStop(0,'rgba(108,99,255,0.85)'); g1.addColorStop(1,'rgba(167,139,250,0.3)');
  const g2 = rCtx.createLinearGradient(0,0,0,220);
  g2.addColorStop(0,'rgba(56,189,248,0.7)');  g2.addColorStop(1,'rgba(56,189,248,0.1)');

  window._revenueChart = new Chart(rCtx, {
    type: 'bar',
    data: {
      labels: rLabels.slice(-6),
      datasets: [
        { label:'Revenue', data:rData.slice(-6), backgroundColor:g1, borderRadius:8, borderSkipped:false, barPercentage:0.55, categoryPercentage:0.65 },
        { label:'Expenses',data:expData.slice(-6),backgroundColor:g2, borderRadius:8, borderSkipped:false, barPercentage:0.55, categoryPercentage:0.65 }
      ]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins: {
        legend:{ position:'top', align:'end', labels:{ boxWidth:10,boxHeight:10,borderRadius:5,useBorderRadius:true,padding:14 }},
        tooltip:{ backgroundColor:'#1e212c', borderColor:'rgba(255,255,255,0.08)', borderWidth:1, padding:12, callbacks:{ label:c=>' $'+c.raw.toLocaleString() }}
      },
      scales: {
        x:{ grid:{display:false}, border:{display:false} },
        y:{ grid:{color:'rgba(255,255,255,0.05)'}, border:{display:false}, ticks:{callback:v=>'$'+(v>=1000?(v/1000).toFixed(0)+'k':v)}}
      }
    }
  });

  // Chip toggle for revenue period
  document.querySelectorAll('#revenueChipGroup .chip').forEach(chip => {
    chip.addEventListener('click', () => {
      document.querySelectorAll('#revenueChipGroup .chip').forEach(c=>c.classList.remove('active'));
      chip.classList.add('active');
      const n = parseInt(chip.dataset.months);
      window._revenueChart.data.labels   = rLabels.slice(-n);
      window._revenueChart.data.datasets[0].data = rData.slice(-n);
      window._revenueChart.data.datasets[1].data = expData.slice(-n);
      window._revenueChart.update();
    });
  });

  // Donut chart
  new Chart(document.getElementById('donutChart').getContext('2d'), {
    type:'doughnut',
    data:{ labels:['Organic','Direct','Social','Referral'], datasets:[{ data:[68,18,9,5], backgroundColor:['#6c63ff','#38bdf8','#ff6584','#f9ca24'], borderWidth:3, borderColor:'#16181f', hoverOffset:6 }] },
    options:{ responsive:false, cutout:'72%', plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1e212c',borderColor:'rgba(255,255,255,0.08)',borderWidth:1,padding:10,callbacks:{label:c=>` ${c.label}: ${c.raw}%`}} }}
  });

  // Mark all read (activity)
  document.getElementById('dashMarkAllRead')?.addEventListener('click', () => {
    ajaxPost(URLROOT+'/notifications/markAllRead', {}, () => {
      document.getElementById('notifDot')?.remove();
      showToast('All notifications marked as read','success');
    });
  });
})();
</script>
