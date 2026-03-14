<?php $s = $data['stats']; ?>
<div class="stats-grid">
  <div class="stat-card animate-in delay-1"><div class="stat-header"><div class="stat-label">Total Customers</div><div class="stat-icon purple">👥</div></div><div class="stat-value"><?php echo number_format($s['total']);?></div><div class="stat-trend trend-up">▲ 6.2% <span class="period">this month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:62%;background:var(--gradient)"></div></div></div>
  <div class="stat-card animate-in delay-2"><div class="stat-header"><div class="stat-label">Active</div><div class="stat-icon green">✅</div></div><div class="stat-value"><?php echo number_format($s['active']);?></div><div class="stat-trend trend-up">▲ 4.8% <span class="period">this month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:<?php echo $s['total']>0?round($s['active']/$s['total']*100):0;?>%;background:var(--gradient2)"></div></div></div>
  <div class="stat-card animate-in delay-3"><div class="stat-header"><div class="stat-label">Trial</div><div class="stat-icon yellow">⏳</div></div><div class="stat-value"><?php echo number_format($s['trial']);?></div><div class="stat-trend trend-up">▲ 12.1% <span class="period">this month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:40%;background:var(--gradient3)"></div></div></div>
  <div class="stat-card animate-in delay-4"><div class="stat-header"><div class="stat-label">Churned</div><div class="stat-icon pink">❌</div></div><div class="stat-value"><?php echo number_format($s['churned']);?></div><div class="stat-trend trend-down">▼ 2.3% <span class="period">this month</span></div><div class="mini-bar"><div class="mini-bar-fill" style="width:18%;background:linear-gradient(135deg,#ff6584,#a78bfa)"></div></div></div>
</div>

<div class="card animate-in delay-5">
  <div class="card-header">
    <div><div class="card-title">All Customers</div><div class="card-sub" id="custCount"><?php echo count($data['customers']);?> total</div></div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <input type="text" class="form-input" style="width:200px;padding:7px 12px;font-size:13px" placeholder="🔍 Search…" id="custSearch">
      <div class="chip-group" id="custFilterGroup">
        <div class="chip active" data-status="all">All</div>
        <div class="chip" data-status="active">Active</div>
        <div class="chip" data-status="trial">Trial</div>
        <div class="chip" data-status="churned">Churned</div>
      </div>
      <button class="btn btn-sm" onclick="openAddCustomer()">＋ Add</button>
    </div>
  </div>
  <div class="table-wrap">
    <table id="customersTable">
      <thead><tr>
        <th>Customer</th><th>Plan</th><th>MRR</th><th>Location</th><th>Joined</th><th>Status</th><th>Actions</th>
      </tr></thead>
      <tbody id="customersTbody">
        <?php foreach ($data['customers'] as $c):
          $init = strtoupper(($c->first_name[0]??'').($c->last_name[0]??''));
          $grads = ['active'=>'#43e97b,#38bdf8','trial'=>'#f9ca24,#ff6584','churned'=>'#ff6584,#a78bfa','paused'=>'#818cf8,#38bdf8'];
          $grad  = $grads[$c->status] ?? '#6c63ff,#a78bfa';
          $pill  = ['active'=>'● Active','trial'=>'◐ Trial','churned'=>'✕ Churned','paused'=>'⏸ Paused'];
        ?>
        <tr data-status="<?php echo $c->status;?>" data-id="<?php echo $c->id;?>">
          <td><div class="flex-cell"><div class="avatar sm" style="background:linear-gradient(135deg,<?php echo $grad;?>)"><?php echo $init;?></div><div><div class="fw6"><?php echo htmlspecialchars($c->first_name.' '.$c->last_name);?></div><div class="text-muted text-sm"><?php echo htmlspecialchars($c->email);?></div></div></div></td>
          <td><?php echo $c->plan;?></td>
          <td><strong>$<?php echo number_format($c->mrr,0);?></strong></td>
          <td class="text-muted"><?php echo $c->country_flag??''; ?> <?php echo htmlspecialchars($c->country??'-');?></td>
          <td class="text-muted text-sm"><?php echo date('M j, Y',strtotime($c->joined_at));?></td>
          <td><span class="status-pill <?php echo $c->status;?>"><?php echo $pill[$c->status]??$c->status;?></span></td>
          <td>
            <button class="btn btn-outline btn-sm" onclick="openEditCustomer(<?php echo $c->id;?>)">Edit</button>
            <button class="btn btn-ghost btn-sm text-danger" onclick="deleteCustomer(<?php echo $c->id;?>)">Del</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Customer Modal -->
<div class="modal-backdrop" id="customerModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="customerModalTitle">Add Customer</div>
      <span class="modal-close" onclick="closeModal('customerModal')">✕</span>
    </div>
    <div id="customerFormAlert" class="auth-alert" style="display:none"></div>
    <form id="customerForm">
      <input type="hidden" id="customerId" name="id">
      <div class="form-row">
        <div class="form-group"><label class="form-label">First Name</label><input type="text" class="form-input" name="first_name" id="cfFirstName" placeholder="Jane"><div class="field-error" id="err-first_name"></div></div>
        <div class="form-group"><label class="form-label">Last Name</label><input type="text" class="form-input" name="last_name" id="cfLastName" placeholder="Doe"><div class="field-error" id="err-last_name"></div></div>
      </div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-input" name="email" id="cfEmail" placeholder="jane@example.com"><div class="field-error" id="err-email"></div></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Plan</label><select class="form-select" name="plan" id="cfPlan"><option>Starter</option><option>Pro</option><option>Business</option></select></div>
        <div class="form-group"><label class="form-label">Status</label><select class="form-select" name="status" id="cfStatus"><option value="trial">Trial</option><option value="active">Active</option><option value="churned">Churned</option><option value="paused">Paused</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Country</label><input type="text" class="form-input" name="country" id="cfCountry" placeholder="e.g. Philippines"></div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('customerModal')">Cancel</button>
      <button class="btn" id="customerSaveBtn">Save Customer</button>
    </div>
  </div>
</div>
<script>
(function(){
  let searchTimer;
  const search = document.getElementById('custSearch');
  search?.addEventListener('input', () => { clearTimeout(searchTimer); searchTimer = setTimeout(loadCustomers, 350); });
  document.querySelectorAll('#custFilterGroup .chip').forEach(chip => {
    chip.addEventListener('click', () => {
      document.querySelectorAll('#custFilterGroup .chip').forEach(c=>c.classList.remove('active'));
      chip.classList.add('active');
      loadCustomers();
    });
  });
  function loadCustomers() {
    const status = document.querySelector('#custFilterGroup .chip.active')?.dataset.status || 'all';
    const q      = search?.value || '';
    ajaxGet(URLROOT+'/customers/search?status='+status+'&q='+encodeURIComponent(q), d => {
      if (d.success) {
        document.getElementById('customersTbody').innerHTML = d.html;
        document.getElementById('custCount').textContent    = d.count + ' total';
      }
    });
  }
  window.openAddCustomer = function() {
    document.getElementById('customerModalTitle').textContent = 'Add Customer';
    document.getElementById('customerForm').reset();
    document.getElementById('customerId').value = '';
    document.querySelectorAll('.field-error').forEach(e=>e.textContent='');
    document.getElementById('customerFormAlert').style.display='none';
    openModal('customerModal');
  };
  window.openEditCustomer = function(id) {
    document.getElementById('customerModalTitle').textContent = 'Edit Customer';
    document.querySelectorAll('.field-error').forEach(e=>e.textContent='');
    document.getElementById('customerFormAlert').style.display='none';
    ajaxGet(URLROOT+'/customers/show?id='+id, d => {
      if (!d.success) return;
      const c = d.data;
      document.getElementById('customerId').value  = c.id;
      document.getElementById('cfFirstName').value = c.first_name;
      document.getElementById('cfLastName').value  = c.last_name;
      document.getElementById('cfEmail').value     = c.email;
      document.getElementById('cfPlan').value      = c.plan;
      document.getElementById('cfStatus').value    = c.status;
      document.getElementById('cfCountry').value   = c.country || '';
      openModal('customerModal');
    });
  };
  window.deleteCustomer = function(id) {
    showConfirm('Delete Customer', 'This will permanently delete the customer. Are you sure?', () => {
      ajaxPost(URLROOT+'/customers/destroy', {id}, d => {
        if (d.success) { showToast(d.message,'success'); loadCustomers(); }
        else showToast(d.message||'Error','error');
      });
    });
  };
  document.getElementById('customerSaveBtn')?.addEventListener('click', () => {
    const id  = document.getElementById('customerId').value;
    const url = id ? URLROOT+'/customers/update' : URLROOT+'/customers/store';
    const fd  = new FormData(document.getElementById('customerForm'));
    document.querySelectorAll('.field-error').forEach(e=>e.textContent='');
    ajaxPostForm(url, fd, d => {
      if (d.success) { closeModal('customerModal'); showToast(d.message,'success'); loadCustomers(); }
      else if (d.errors) { Object.entries(d.errors).forEach(([k,v]) => { const el=document.getElementById('err-'+k); if(el) el.textContent=v; }); }
      else showFormAlert('customerFormAlert', d.message||'Error');
    });
  });
})();
</script>
