<?php $s = $data['stats']; ?>
<div class="stats-grid">
  <div class="stat-card animate-in delay-1"><div class="stat-header"><div class="stat-label">Total Orders</div><div class="stat-icon purple">🛒</div></div><div class="stat-value"><?php echo number_format($s['total']);?></div><div class="stat-trend trend-up">▲ 7.3% <span class="period">this month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:60%;background:var(--gradient)"></div></div></div>
  <div class="stat-card animate-in delay-2"><div class="stat-header"><div class="stat-label">Delivered</div><div class="stat-icon green">📬</div></div><div class="stat-value"><?php echo number_format($s['delivered']);?></div><div class="stat-trend trend-up">▲ 5.8% <span class="period">this month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:88%;background:var(--gradient2)"></div></div></div>
  <div class="stat-card animate-in delay-3"><div class="stat-header"><div class="stat-label">Pending</div><div class="stat-icon yellow">⏳</div></div><div class="stat-value"><?php echo number_format($s['pending']);?></div><div class="stat-trend trend-up">▲ 12 <span class="period">new today</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:35%;background:var(--gradient3)"></div></div></div>
  <div class="stat-card animate-in delay-4"><div class="stat-header"><div class="stat-label">Cancelled</div><div class="stat-icon pink">🚫</div></div><div class="stat-value"><?php echo number_format($s['cancelled']);?></div><div class="stat-trend trend-down">▼ 1.2% <span class="period">this month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:12%;background:var(--gradient3)"></div></div></div>
</div>

<div class="card animate-in delay-5">
  <div class="card-header">
    <div><div class="card-title">Orders</div><div class="card-sub" id="orderCount"><?php echo count($data['orders']);?> total</div></div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <div class="chip-group" id="orderTabGroup">
        <div class="chip order-tab active" data-status="all">All</div>
        <div class="chip order-tab" data-status="pending">Pending</div>
        <div class="chip order-tab" data-status="shipped">Shipped</div>
        <div class="chip order-tab" data-status="delivered">Delivered</div>
        <div class="chip order-tab" data-status="cancelled">Cancelled</div>
      </div>
      <input type="text" class="form-input" style="width:160px;padding:7px 12px;font-size:13px" id="orderSearch" placeholder="🔍 Search…">
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Order #</th><th>Customer</th><th>Amount</th><th>Date</th><th>Items</th><th>Status</th><th>Action</th></tr></thead>
      <tbody id="ordersTbody">
        <?php
        $statusMap = ['pending'=>'● Pending','shipped'=>'🚚 Shipped','delivered'=>'✓ Delivered','cancelled'=>'✕ Cancelled'];
        foreach ($data['orders'] as $o): ?>
        <tr>
          <td class="mono text-accent5"><?php echo $o->order_number;?></td>
          <td><?php echo htmlspecialchars($o->customer_name);?></td>
          <td><strong>$<?php echo number_format($o->amount,2);?></strong></td>
          <td class="text-muted"><?php echo date('M j, Y',strtotime($o->ordered_at));?></td>
          <td class="text-muted"><?php echo $o->items;?> item<?php echo $o->items>1?'s':'';?></td>
          <td><span class="status-pill <?php echo $o->status;?>"><?php echo $statusMap[$o->status]??$o->status;?></span></td>
          <td><button class="btn btn-ghost btn-sm" onclick="viewOrder(<?php echo $o->id;?>)">Details</button></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function(){
  let searchTimer;
  function loadOrders(){
    const status = document.querySelector('#orderTabGroup .chip.active')?.dataset.status||'all';
    const q      = document.getElementById('orderSearch')?.value||'';
    ajaxGet(URLROOT+'/orders/filter?status='+status+'&q='+encodeURIComponent(q), d=>{
      if(d.success){ document.getElementById('ordersTbody').innerHTML=d.html; document.getElementById('orderCount').textContent=d.count+' total'; }
    });
  }
  document.querySelectorAll('#orderTabGroup .chip').forEach(chip=>{
    chip.addEventListener('click',()=>{
      document.querySelectorAll('#orderTabGroup .chip').forEach(c=>c.classList.remove('active'));
      chip.classList.add('active'); loadOrders();
    });
  });
  document.getElementById('orderSearch')?.addEventListener('input',()=>{ clearTimeout(searchTimer); searchTimer=setTimeout(loadOrders,350); });

  window.viewOrder = function(id){
    ajaxGet(URLROOT+'/orders/show?id='+id, d=>{
      if(!d.success) return;
      const o = d.data;
      const statusMap = {pending:'● Pending',shipped:'🚚 Shipped',delivered:'✓ Delivered',cancelled:'✕ Cancelled'};
      document.getElementById('genericModalTitle').textContent = 'Order '+o.order_number;
      document.getElementById('genericModalBody').innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:14px">
          <div><div class="text-muted text-sm">Customer</div><div class="fw6">${o.customer_name}</div></div>
          <div><div class="text-muted text-sm">Product</div><div class="fw6">${o.product_name||'-'}</div></div>
          <div><div class="text-muted text-sm">Amount</div><div class="fw6">$${parseFloat(o.amount).toFixed(2)}</div></div>
          <div><div class="text-muted text-sm">Items</div><div class="fw6">${o.items}</div></div>
          <div><div class="text-muted text-sm">Status</div><div><span class="status-pill ${o.status}">${statusMap[o.status]||o.status}</span></div></div>
          <div><div class="text-muted text-sm">Date</div><div class="text-muted">${new Date(o.ordered_at).toLocaleDateString()}</div></div>
        </div>
        <div style="margin-top:18px">
          <div class="form-label" style="margin-bottom:6px">Update Status</div>
          <select class="form-select" id="orderStatusSelect">
            ${['pending','shipped','delivered','cancelled'].map(s=>`<option value="${s}" ${s===o.status?'selected':''}>${statusMap[s]||s}</option>`).join('')}
          </select>
        </div>`;
      document.getElementById('genericModalFooter').innerHTML = `
        <button class="btn btn-outline" onclick="closeModal('genericModal')">Close</button>
        <button class="btn" onclick="updateOrderStatus(${o.id})">Update Status</button>`;
      openModal('genericModal');
    });
  };
  window.updateOrderStatus = function(id){
    const status = document.getElementById('orderStatusSelect').value;
    ajaxPost(URLROOT+'/orders/updateStatus',{id,status},d=>{
      if(d.success){ closeModal('genericModal'); showToast(d.message,'success'); loadOrders(); }
      else showToast(d.message||'Error','error');
    });
  };
})();
</script>
