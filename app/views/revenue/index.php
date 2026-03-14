<?php $s = $data['stats']; ?>
<div class="stats-grid">
  <div class="stat-card animate-in delay-1"><div class="stat-header"><div class="stat-label">MRR</div><div class="stat-icon purple">📈</div></div><div class="stat-value">$<?php echo number_format($s['mrr'],0);?></div><div class="stat-trend trend-up">▲ 12.4% <span class="period">vs last month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:72%;background:var(--gradient)"></div></div></div>
  <div class="stat-card animate-in delay-2"><div class="stat-header"><div class="stat-label">ARR</div><div class="stat-icon green">🏦</div></div><div class="stat-value">$<?php echo number_format($s['arr']/1000,1);?>k</div><div class="stat-trend trend-up">▲ 18.6% <span class="period">YoY</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:82%;background:var(--gradient2)"></div></div></div>
  <div class="stat-card animate-in delay-3"><div class="stat-header"><div class="stat-label">ARPU</div><div class="stat-icon blue">💲</div></div><div class="stat-value">$<?php echo number_format($s['arpu'],2);?></div><div class="stat-trend trend-up">▲ 3.2% <span class="period">vs last month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:55%;background:linear-gradient(135deg,#38bdf8,#818cf8)"></div></div></div>
  <div class="stat-card animate-in delay-4"><div class="stat-header"><div class="stat-label">Outstanding</div><div class="stat-icon pink">🧾</div></div><div class="stat-value">$<?php echo number_format($s['outstanding'],0);?></div><div class="stat-trend trend-down"><?php echo $s['overdue_count'];?> invoices overdue</div><div class="mini-bar"><div class="mini-bar-fill" style="width:18%;background:var(--gradient3)"></div></div></div>
</div>

<div class="charts-row animate-in delay-5">
  <div class="card">
    <div class="card-header"><div><div class="card-title">MRR Growth</div><div class="card-sub">Monthly Recurring Revenue — full year</div></div></div>
    <div class="chart-wrap-tall"><canvas id="mrrChart"></canvas></div>
  </div>
  <div class="card">
    <div class="card-header"><div><div class="card-title">Revenue by Plan</div><div class="card-sub">This month</div></div></div>
    <div class="donut-wrap">
      <div class="donut-chart">
        <canvas id="revDonut" width="160" height="160"></canvas>
        <div class="donut-center"><div class="val">$<?php echo number_format($s['mrr']/1000,0);?>k</div><div class="lbl">Total</div></div>
      </div>
      <div class="donut-legend" style="width:100%">
        <?php foreach ($data['invoices'] as $inv): break; endforeach; ?>
        <?php
        $planColors = ['Business'=>'#6c63ff','Pro'=>'#38bdf8','Starter'=>'#f9ca24'];
        $planPct    = ['Business'=>'58%','Pro'=>'30%','Starter'=>'12%'];
        foreach ($planColors as $plan => $color):
        ?>
        <div class="legend-item">
          <div class="legend-left"><div class="legend-dot" style="background:<?php echo $color;?>"></div><?php echo $plan;?></div>
          <div class="legend-right"><span class="legend-val"><?php echo $planPct[$plan];?></span></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<div class="card animate-in delay-6">
  <div class="card-header">
    <div><div class="card-title">Invoices</div><div class="card-sub">Recent billing records</div></div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <div class="chip-group" id="invFilterGroup">
        <div class="chip active" data-status="all">All</div>
        <div class="chip" data-status="paid">Paid</div>
        <div class="chip" data-status="pending">Pending</div>
        <div class="chip" data-status="overdue">Overdue</div>
      </div>
      <button class="btn btn-sm btn-outline">⬇ Export</button>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Invoice</th><th>Customer</th><th>Amount</th><th>Issued</th><th>Due</th><th>Status</th></tr></thead>
      <tbody id="invoicesTbody">
        <?php foreach ($data['invoices'] as $inv):
          $statusText = ['paid'=>'✓ Paid','pending'=>'● Pending','overdue'=>'⚠ Overdue','cancelled'=>'✕ Cancelled'];
        ?>
        <tr>
          <td class="mono text-accent"><?php echo $inv->invoice_number;?></td>
          <td><?php echo htmlspecialchars($inv->customer_name);?></td>
          <td><strong>$<?php echo number_format($inv->amount,2);?></strong></td>
          <td class="text-muted"><?php echo date('M j, Y',strtotime($inv->issued_at));?></td>
          <td class="<?php echo $inv->status==='overdue'?'text-danger':'text-muted';?>"><?php echo date('M j, Y',strtotime($inv->due_at));?></td>
          <td><span class="status-pill <?php echo $inv->status;?>"><?php echo $statusText[$inv->status]??$inv->status;?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function(){
  Chart.defaults.color='#8b8fa8'; Chart.defaults.font.family="'Sora',sans-serif";
  const mLabels = <?php echo $data['mrrLabels']; ?>;
  const mData   = <?php echo $data['mrrData']; ?>;
  const mCtx    = document.getElementById('mrrChart').getContext('2d');
  const mg = mCtx.createLinearGradient(0,0,0,280); mg.addColorStop(0,'rgba(108,99,255,0.3)'); mg.addColorStop(1,'rgba(108,99,255,0)');
  new Chart(mCtx, {
    type:'line',
    data:{ labels:mLabels, datasets:[
      { label:'MRR', data:mData, borderColor:'#6c63ff', backgroundColor:mg, fill:true, tension:0.4, pointRadius:4, pointHoverRadius:6, pointBackgroundColor:'#6c63ff', borderWidth:2.5 },
      { label:'ARR Goal', data:Array(12).fill(90000), borderColor:'rgba(249,202,36,0.5)', borderDash:[6,4], borderWidth:2, pointRadius:0, fill:false }
    ]},
    options:{ responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{position:'top',align:'end',labels:{boxWidth:10,boxHeight:10,borderRadius:5,useBorderRadius:true,padding:14}}, tooltip:{backgroundColor:'#1e212c',borderColor:'rgba(255,255,255,0.08)',borderWidth:1,padding:12,mode:'index',intersect:false,callbacks:{label:c=>' $'+c.raw.toLocaleString()}} },
      scales:{ x:{grid:{display:false},border:{display:false}}, y:{grid:{color:'rgba(255,255,255,0.05)'},border:{display:false},ticks:{callback:v=>'$'+(v/1000).toFixed(0)+'k'}} }
    }
  });

  const pLabels = <?php echo $data['planLabels']; ?>;
  const pData   = <?php echo $data['planData']; ?>;
  const pColors = <?php echo $data['planColors']; ?>;
  new Chart(document.getElementById('revDonut').getContext('2d'), {
    type:'doughnut',
    data:{ labels:pLabels, datasets:[{ data:pData, backgroundColor:pColors, borderWidth:3, borderColor:'#16181f', hoverOffset:6 }]},
    options:{ responsive:false, cutout:'70%', plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1e212c',borderColor:'rgba(255,255,255,0.08)',borderWidth:1,padding:10,callbacks:{label:c=>` ${c.label}: $${c.raw.toLocaleString()}`}} }}
  });

  // Invoice filter
  document.querySelectorAll('#invFilterGroup .chip').forEach(chip => {
    chip.addEventListener('click', () => {
      document.querySelectorAll('#invFilterGroup .chip').forEach(c=>c.classList.remove('active'));
      chip.classList.add('active');
      ajaxGet(URLROOT+'/revenue/filterInvoices?status='+chip.dataset.status, d => {
        if (d.success) document.getElementById('invoicesTbody').innerHTML = d.html;
      });
    });
  });
})();
</script>
