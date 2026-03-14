<?php $stats = $data['stats']; ?>
<div class="stats-grid">
  <div class="stat-card animate-in delay-1">
    <div class="stat-header"><div class="stat-label">Total Visitors</div><div class="stat-icon purple">🌐</div></div>
    <div class="stat-value"><?php echo number_format($stats['visitors']); ?></div>
    <div class="stat-trend trend-up">▲ 14.2% <span class="period">this week</span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:68%;background:var(--gradient)"></div></div>
  </div>
  <div class="stat-card animate-in delay-2">
    <div class="stat-header"><div class="stat-label">New Signups</div><div class="stat-icon green">✍️</div></div>
    <div class="stat-value"><?php echo number_format($stats['signups']); ?></div>
    <div class="stat-trend trend-up">▲ 9.4% <span class="period">this week</span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:52%;background:var(--gradient2)"></div></div>
  </div>
  <div class="stat-card animate-in delay-3">
    <div class="stat-header"><div class="stat-label">Bounce Rate</div><div class="stat-icon pink">↩️</div></div>
    <div class="stat-value"><?php echo $stats['bounce_rate']; ?>%</div>
    <div class="stat-trend trend-down">▼ 4.1% <span class="period">this week</span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:<?php echo $stats['bounce_rate'];?>%;background:var(--gradient3)"></div></div>
  </div>
  <div class="stat-card animate-in delay-4">
    <div class="stat-header"><div class="stat-label">Conversion</div><div class="stat-icon blue">🎯</div></div>
    <div class="stat-value"><?php echo $stats['conversion']; ?>%</div>
    <div class="stat-trend trend-up">▲ 0.3% <span class="period">this week</span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:<?php echo min(100,$stats['conversion']*10);?>%;background:linear-gradient(135deg,#38bdf8,#818cf8)"></div></div>
  </div>
</div>

<div class="charts-row animate-in delay-5">
  <div class="card">
    <div class="card-header">
      <div><div class="card-title">Visitors & Signups</div><div class="card-sub">Daily trend</div></div>
      <div class="chip-group" id="analyticsChipGroup">
        <div class="chip active" data-days="7">7D</div>
        <div class="chip" data-days="30">30D</div>
      </div>
    </div>
    <div class="chart-wrap-tall"><canvas id="visitorsChart"></canvas></div>
  </div>
  <div class="card">
    <div class="card-header"><div><div class="card-title">Bounce Rate Trend</div><div class="card-sub">Weekly avg</div></div></div>
    <div class="chart-wrap-sm"><canvas id="bounceChart"></canvas></div>
    <div style="margin-top:18px;display:flex;flex-direction:column;gap:12px">
      <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px"><span>Mobile</span><span class="text-danger fw6">38%</span></div><div class="progress-bar"><div class="progress-fill" style="width:38%;background:var(--gradient3)"></div></div></div>
      <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px"><span>Desktop</span><span style="color:var(--accent5);font-weight:600">22%</span></div><div class="progress-bar"><div class="progress-fill" style="width:22%;background:linear-gradient(135deg,#38bdf8,#818cf8)"></div></div></div>
      <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px"><span>Tablet</span><span class="text-green fw6">15%</span></div><div class="progress-bar"><div class="progress-fill" style="width:15%;background:var(--gradient2)"></div></div></div>
    </div>
  </div>
</div>

<div class="bottom-row animate-in delay-6">
  <div class="card">
    <div class="card-header"><div><div class="card-title">Top Pages</div><div class="card-sub">By views this month</div></div></div>
    <div class="chart-wrap"><canvas id="pagesChart"></canvas></div>
  </div>
  <div class="card">
    <div class="card-header"><div><div class="card-title">Geo Breakdown</div><div class="card-sub">Top countries</div></div></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Country</th><th>Customers</th><th>Share</th></tr></thead>
        <tbody>
          <?php
          $geo   = $data['geo'];
          $total = array_sum(array_column((array)$geo, 'cnt'));
          foreach ($geo as $i => $g):
            $pct = $total > 0 ? round($g->cnt / $total * 100) : 0;
            $colors = ['var(--gradient)','var(--gradient2)','var(--gradient3)','linear-gradient(135deg,#38bdf8,#818cf8)','linear-gradient(135deg,#f9ca24,#ff6584)'];
          ?>
          <tr>
            <td><?php echo $g->country_flag ?? ''; ?> <?php echo htmlspecialchars($g->country ?? ''); ?></td>
            <td><strong><?php echo $g->cnt; ?></strong></td>
            <td><div style="display:flex;align-items:center;gap:8px">
              <div class="progress-bar" style="flex:1;height:5px"><div class="progress-fill" style="width:<?php echo $pct;?>%;background:<?php echo $colors[$i%5];?>"></div></div>
              <span class="text-muted text-sm"><?php echo $pct;?>%</span>
            </div></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
(function(){
  Chart.defaults.color='#8b8fa8'; Chart.defaults.font.family="'Sora',sans-serif";
  const vLabels = <?php echo $data['chartLabels']; ?>;
  const vVisit  = <?php echo $data['chartVisitors']; ?>;
  const vSign   = <?php echo $data['chartSignups']; ?>;
  const bLabels = <?php echo $data['bounceLabels']; ?>;
  const bRates  = <?php echo $data['bounceRates']; ?>;
  const pages   = <?php echo json_encode($data['topPages']); ?>;

  const vCtx = document.getElementById('visitorsChart').getContext('2d');
  const ag1  = vCtx.createLinearGradient(0,0,0,280); ag1.addColorStop(0,'rgba(108,99,255,0.35)'); ag1.addColorStop(1,'rgba(108,99,255,0)');
  const ag2  = vCtx.createLinearGradient(0,0,0,280); ag2.addColorStop(0,'rgba(56,189,248,0.25)'); ag2.addColorStop(1,'rgba(56,189,248,0)');

  window._visitorsChart = new Chart(vCtx, {
    type:'line',
    data:{ labels:vLabels, datasets:[
      { label:'Visitors', data:vVisit, borderColor:'#6c63ff', backgroundColor:ag1, fill:true, tension:0.4, pointRadius:4, pointHoverRadius:6, pointBackgroundColor:'#6c63ff', borderWidth:2.5 },
      { label:'Signups',  data:vSign,  borderColor:'#38bdf8', backgroundColor:ag2, fill:true, tension:0.4, pointRadius:4, pointHoverRadius:6, pointBackgroundColor:'#38bdf8', borderWidth:2.5 }
    ]},
    options:{ responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{position:'top',align:'end',labels:{boxWidth:10,boxHeight:10,borderRadius:5,useBorderRadius:true,padding:14}}, tooltip:{backgroundColor:'#1e212c',borderColor:'rgba(255,255,255,0.08)',borderWidth:1,padding:12,mode:'index',intersect:false} },
      scales:{ x:{grid:{display:false},border:{display:false}}, y:{grid:{color:'rgba(255,255,255,0.05)'},border:{display:false}} }
    }
  });

  new Chart(document.getElementById('bounceChart').getContext('2d'), {
    type:'line',
    data:{ labels:bLabels, datasets:[{ label:'Bounce Rate', data:bRates, borderColor:'#ff6584', backgroundColor:'rgba(255,101,132,0.15)', fill:true, tension:0.4, pointRadius:5, pointBackgroundColor:'#ff6584', borderWidth:2.5 }]},
    options:{ responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1e212c',borderColor:'rgba(255,255,255,0.08)',borderWidth:1,padding:10,callbacks:{label:c=>` ${c.raw}%`}} },
      scales:{ x:{grid:{display:false},border:{display:false}}, y:{grid:{color:'rgba(255,255,255,0.05)'},border:{display:false},ticks:{callback:v=>v+'%'}} }
    }
  });

  new Chart(document.getElementById('pagesChart').getContext('2d'), {
    type:'bar',
    data:{ labels:pages.map(p=>p.page), datasets:[{ label:'Views', data:pages.map(p=>p.views), backgroundColor:['#6c63ff','#a78bfa','#38bdf8','#43e97b','#f9ca24'], borderRadius:6, borderSkipped:false }]},
    options:{ indexAxis:'y', responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1e212c',borderColor:'rgba(255,255,255,0.08)',borderWidth:1,padding:10} },
      scales:{ x:{grid:{color:'rgba(255,255,255,0.05)'},border:{display:false},ticks:{callback:v=>v.toLocaleString()}}, y:{grid:{display:false},border:{display:false}} }
    }
  });

  // Chip toggle
  document.querySelectorAll('#analyticsChipGroup .chip').forEach(chip => {
    chip.addEventListener('click', () => {
      document.querySelectorAll('#analyticsChipGroup .chip').forEach(c=>c.classList.remove('active'));
      chip.classList.add('active');
      const days = chip.dataset.days;
      ajaxGet(URLROOT+'/analytics/chartData?days='+days, d => {
        if (!d.success) return;
        window._visitorsChart.data.labels = d.data.labels;
        window._visitorsChart.data.datasets[0].data = d.data.visitors;
        window._visitorsChart.data.datasets[1].data = d.data.signups;
        window._visitorsChart.update();
      });
    });
  });
})();
</script>
