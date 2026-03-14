<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
  <div><div style="font-size:20px;font-weight:700;letter-spacing:-0.5px">Product Catalog</div><div class="text-muted text-sm" style="margin-top:2px" id="productCount"><?php echo count($data['products']);?> products</div></div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
    <div class="chip-group" id="productFilterGroup">
      <div class="chip product-filter-btn active" data-cat="all">All</div>
      <div class="chip product-filter-btn" data-cat="subscription">Subscription</div>
      <div class="chip product-filter-btn" data-cat="addon">Add-ons</div>
      <div class="chip product-filter-btn" data-cat="one-time">One-time</div>
    </div>
    <button class="btn btn-sm" onclick="openAddProduct()">＋ Add Product</button>
  </div>
</div>

<div class="product-grid animate-in" id="productGrid">
  <?php foreach ($data['products'] as $p):
    $iconBg = ['subscription'=>'rgba(108,99,255,0.15)','addon'=>'rgba(249,202,36,0.15)','one-time'=>'rgba(56,189,248,0.15)'];
    $bg     = $iconBg[$p->category] ?? 'rgba(108,99,255,0.15)';
    $sText  = ['active'=>'● Active','paused'=>'⏸ Paused','archived'=>'✕ Archived'];
    $pct    = min(100, ($p->subscribers / 30));
  ?>
  <div class="card product-card" data-category="<?php echo $p->category;?>" data-id="<?php echo $p->id;?>">
    <div class="product-card-header">
      <div class="product-icon" style="background:<?php echo $bg;?>"><?php echo $p->icon;?></div>
      <span class="status-pill <?php echo $p->status;?>"><?php echo $sText[$p->status]??$p->status;?></span>
    </div>
    <div class="product-name"><?php echo htmlspecialchars($p->name);?></div>
    <div class="product-desc"><?php echo htmlspecialchars($p->description??'');?></div>
    <div class="product-price">$<?php echo number_format($p->price,0);?><span class="product-billing">/<?php echo $p->billing;?></span></div>
    <div class="mini-bar"><div class="mini-bar-fill" style="width:<?php echo $pct;?>%;background:var(--gradient)"></div></div>
    <div class="product-footer">
      <span class="text-muted"><?php echo number_format($p->subscribers);?> subscribers</span>
      <span class="text-green text-sm">▲ active</span>
    </div>
    <div class="product-actions">
      <button class="btn btn-outline btn-sm" onclick="editProduct(<?php echo $p->id;?>)">Edit</button>
      <button class="btn btn-ghost btn-sm text-danger" onclick="deleteProduct(<?php echo $p->id;?>)">Delete</button>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Add/Edit Product Modal -->
<div class="modal-backdrop" id="productModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="productModalTitle">Add Product</div>
      <span class="modal-close" onclick="closeModal('productModal')">✕</span>
    </div>
    <div id="productFormAlert" class="auth-alert" style="display:none"></div>
    <form id="productForm">
      <input type="hidden" id="productId" name="id">
      <div class="form-group"><label class="form-label">Product Name</label><input type="text" class="form-input" name="name" id="pfName" placeholder="e.g. Enterprise Plan"><div class="field-error" id="err-name"></div></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Category</label><select class="form-select" name="category" id="pfCategory"><option value="subscription">Subscription</option><option value="addon">Add-on</option><option value="one-time">One-time</option></select><div class="field-error" id="err-category"></div></div>
        <div class="form-group"><label class="form-label">Icon (emoji)</label><input type="text" class="form-input" name="icon" id="pfIcon" placeholder="📦" maxlength="4"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Price ($)</label><input type="number" class="form-input" name="price" id="pfPrice" placeholder="99" min="0" step="0.01"><div class="field-error" id="err-price"></div></div>
        <div class="form-group"><label class="form-label">Billing</label><select class="form-select" name="billing" id="pfBilling"><option value="monthly">Monthly</option><option value="annual">Annual</option><option value="one-time">One-time</option></select></div>
      </div>
      <div class="form-group" id="pfStatusGroup" style="display:none"><label class="form-label">Status</label><select class="form-select" name="status" id="pfStatus"><option value="active">Active</option><option value="paused">Paused</option><option value="archived">Archived</option></select></div>
      <div class="form-group"><label class="form-label">Description</label><textarea class="form-textarea" name="description" id="pfDesc" placeholder="Brief description…" style="min-height:70px"></textarea></div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('productModal')">Cancel</button>
      <button class="btn" id="productSaveBtn">Save Product</button>
    </div>
  </div>
</div>

<script>
(function(){
  document.querySelectorAll('#productFilterGroup .chip').forEach(chip=>{
    chip.addEventListener('click',()=>{
      document.querySelectorAll('#productFilterGroup .chip').forEach(c=>c.classList.remove('active'));
      chip.classList.add('active');
      ajaxGet(URLROOT+'/products/filter?category='+chip.dataset.cat, d=>{
        if(d.success) document.getElementById('productGrid').innerHTML = d.html;
      });
    });
  });
  window.openAddProduct = function(){
    document.getElementById('productModalTitle').textContent='Add Product';
    document.getElementById('productForm').reset();
    document.getElementById('productId').value='';
    document.getElementById('pfStatusGroup').style.display='none';
    document.querySelectorAll('.field-error').forEach(e=>e.textContent='');
    document.getElementById('productFormAlert').style.display='none';
    openModal('productModal');
  };
  window.editProduct = function(id){
    document.getElementById('productModalTitle').textContent='Edit Product';
    document.getElementById('pfStatusGroup').style.display='block';
    document.querySelectorAll('.field-error').forEach(e=>e.textContent='');
    ajaxGet(URLROOT+'/products/show?id='+id, d=>{
      if(!d.success) return;
      const p = d.data;
      document.getElementById('productId').value    = p.id;
      document.getElementById('pfName').value       = p.name;
      document.getElementById('pfCategory').value   = p.category;
      document.getElementById('pfIcon').value       = p.icon||'📦';
      document.getElementById('pfPrice').value      = p.price;
      document.getElementById('pfBilling').value    = p.billing;
      document.getElementById('pfStatus').value     = p.status;
      document.getElementById('pfDesc').value       = p.description||'';
      openModal('productModal');
    });
  };
  window.deleteProduct = function(id){
    showConfirm('Delete Product','Are you sure you want to delete this product?',()=>{
      ajaxPost(URLROOT+'/products/destroy',{id},d=>{
        if(d.success){ showToast(d.message,'success'); document.querySelector('[data-id="'+id+'"]')?.remove(); }
        else showToast(d.message||'Error','error');
      });
    });
  };
  document.getElementById('productSaveBtn')?.addEventListener('click',()=>{
    const id  = document.getElementById('productId').value;
    const url = id ? URLROOT+'/products/update' : URLROOT+'/products/store';
    const fd  = new FormData(document.getElementById('productForm'));
    document.querySelectorAll('.field-error').forEach(e=>e.textContent='');
    ajaxPostForm(url, fd, d=>{
      if(d.success){ closeModal('productModal'); showToast(d.message,'success'); location.reload(); }
      else if(d.errors){ Object.entries(d.errors).forEach(([k,v])=>{ const el=document.getElementById('err-'+k); if(el) el.textContent=v; }); }
      else showFormAlert('productFormAlert', d.message||'Error');
    });
  });
})();
</script>
