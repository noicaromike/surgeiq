<?php
$notifications = $data['notifications'];
$unread        = $data['unread'];
$iconColorMap  = ['purple'=>'purple','green'=>'green','pink'=>'pink','blue'=>'blue','yellow'=>'yellow'];
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
  <div>
    <div style="font-size:20px;font-weight:700;letter-spacing:-0.5px">Notifications</div>
    <div class="text-muted text-sm" id="notifPageCount">
      <?php echo $unread; ?> unread of <?php echo count($notifications); ?>
    </div>
  </div>
  <div style="display:flex;gap:8px;align-items:center">
    <div class="chip-group" id="notifFilterGroup">
      <div class="chip active" data-filter="all">All</div>
      <div class="chip" data-filter="unread">Unread</div>
    </div>
    <button class="btn btn-outline btn-sm" id="markAllReadPageBtn">✓ Mark all read</button>
  </div>
</div>

<div style="display:flex;flex-direction:column;gap:10px" id="notifList">
  <?php foreach ($notifications as $n):
    $borderColor = ['success'=>'var(--accent3)','warning'=>'var(--accent4)','error'=>'var(--accent2)','info'=>'var(--accent)'][$n->type] ?? 'var(--accent)';
  ?>
  <div class="card notif-card <?php echo !$n->is_read ? 'unread' : ''; ?>"
       data-id="<?php echo $n->id; ?>"
       data-read="<?php echo $n->is_read; ?>"
       style="border-left:3px solid <?php echo !$n->is_read ? $borderColor : 'var(--border)'; ?>;cursor:pointer;transition:opacity .2s"
       onclick="markNotifRead(<?php echo $n->id; ?>, this)">
    <div style="display:flex;gap:14px;align-items:flex-start">
      <div class="activity-icon <?php echo htmlspecialchars($n->icon_color); ?>"><?php echo $n->icon; ?></div>
      <div style="flex:1;min-width:0">
        <div style="font-weight:600;font-size:14px;margin-bottom:4px"><?php echo htmlspecialchars($n->title); ?></div>
        <div style="font-size:13px;color:var(--muted)"><?php echo htmlspecialchars($n->message); ?></div>
        <div style="font-size:11.5px;color:var(--muted);margin-top:6px"><?php echo date('M j, Y · g:i A', strtotime($n->created_at)); ?></div>
      </div>
      <?php if (!$n->is_read): ?>
        <div style="width:8px;height:8px;border-radius:50%;background:var(--accent);margin-top:5px;flex-shrink:0" class="unread-dot"></div>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<script>
(function(){
  window.markNotifRead = function(id, el) {
    if (el.dataset.read === '1') return;
    ajaxPost(URLROOT + '/notifications/markRead', { id }, d => {
      if (d.success) {
        el.dataset.read = '1';
        el.classList.remove('unread');
        el.style.borderLeftColor = 'var(--border)';
        el.querySelector('.unread-dot')?.remove();
        // Update counts
        const cnt = document.getElementById('notifPageCount');
        const badge = document.getElementById('notifDot');
        document.getElementById('notifPageCount').textContent =
          d.unread + ' unread of <?php echo count($notifications); ?>';
        if (d.unread === 0) badge?.remove();
      }
    });
  };

  document.getElementById('markAllReadPageBtn')?.addEventListener('click', () => {
    ajaxPost(URLROOT + '/notifications/markAllRead', {}, d => {
      if (d.success) {
        document.querySelectorAll('.notif-card.unread').forEach(card => {
          card.classList.remove('unread');
          card.dataset.read = '1';
          card.style.borderLeftColor = 'var(--border)';
          card.querySelector('.unread-dot')?.remove();
        });
        document.getElementById('notifPageCount').textContent =
          '0 unread of <?php echo count($notifications); ?>';
        document.getElementById('notifDot')?.remove();
        showToast('All notifications marked as read', 'success');
      }
    });
  });

  // Filter toggle
  document.querySelectorAll('#notifFilterGroup .chip').forEach(chip => {
    chip.addEventListener('click', () => {
      document.querySelectorAll('#notifFilterGroup .chip').forEach(c => c.classList.remove('active'));
      chip.classList.add('active');
      const filter = chip.dataset.filter;
      document.querySelectorAll('.notif-card').forEach(card => {
        if (filter === 'unread') {
          card.style.display = card.dataset.read === '0' ? '' : 'none';
        } else {
          card.style.display = '';
        }
      });
    });
  });
})();
</script>
