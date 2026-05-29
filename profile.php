<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
session_start_once(); require_auth();
$u   = current_user();
$db  = get_db();
$row = $db->prepare('SELECT * FROM users WHERE id=?'); $row->execute([$u['id']]); $user = $row->fetch();
$avatar_files = glob(__DIR__ . '/uploads/avatar_' . $u['id'] . '.*');
$avatar = $avatar_files ? '/uploads/'.basename($avatar_files[0]) : null;
render_head('Profile'); render_navbar('profile');
?>
<div class="profile-page">
  <div class="card profile-card">
    <div class="profile-header">
      <div class="profile-avatar-wrapper" onclick="document.getElementById('avatar-input').click()">
        <?php if($avatar): ?>
          <img src="<?= htmlspecialchars($avatar) ?>" style="width:100%;height:100%;object-fit:cover">
        <?php else: ?>
          <div class="profile-avatar-placeholder"><?= strtoupper(substr($user['full_name'],0,1)) ?></div>
        <?php endif; ?>
        <div class="profile-avatar-overlay">Change Photo</div>
      </div>
      <input type="file" id="avatar-input" accept="image/*" style="display:none" onchange="uploadAvatar(this)">
      <h1 class="profile-name" id="p-name"><?= htmlspecialchars($user['full_name']) ?></h1>
      <p class="profile-username">@<?= htmlspecialchars($user['username']) ?></p>
    </div>

    <div class="profile-fields" id="view-mode">
      <?php
        $fields = [
          'Full Name' => $user['full_name'],
          'Username'  => '@'.$user['username'],
          'Email'     => $user['email'],
          'Phone'     => $user['phone'] ?: '—',
          'Region'    => $user['region'] ?: '—',
        ];
        foreach($fields as $label => $val): ?>
      <div class="profile-field">
        <label><?= $label ?></label>
        <span><?= htmlspecialchars($val) ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- EDIT FORM (hidden initially) -->
    <form id="edit-form" style="display:none" onsubmit="event.preventDefault(); saveProfile()">
      <div class="profile-fields">
        <div class="profile-field">
          <label>Full Name</label>
          <input type="text" id="e-name" class="profile-field" value="<?= htmlspecialchars($user['full_name']) ?>">
        </div>
        <div class="profile-field">
          <label>Email</label>
          <input type="email" id="e-email" class="profile-field" value="<?= htmlspecialchars($user['email']) ?>">
        </div>
        <div class="profile-field">
          <label>Phone</label>
          <input type="tel" id="e-phone" class="profile-field" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
        </div>
        <div class="profile-field">
          <label>Region</label>
          <select id="e-region" class="profile-field" style="padding:12px 16px;border:1px solid rgba(45,140,45,.22);border-radius:10px;background:rgba(6,15,7,.72);color:var(--cream);font-family:'DM Sans',sans-serif;font-size:.95rem;outline:none;width:100%">
            <?php foreach(['Tunis','Mateur','Béja','Nabeul','Bizerte','Sousse','Sfax','Gabès','Gafsa','Kasserine','Kairouan','Jendouba','Siliana','Kef','Zaghouan','Monastir','Mahdia','Tataouine','Médenine'] as $r): ?>
            <option <?= $user['region']===$r?'selected':'' ?>><?= $r ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="profile-actions">
        <button type="submit" class="profile-save-btn">Save Changes</button>
        <button type="button" class="profile-cancel-btn" onclick="toggleEdit(false)">Cancel</button>
      </div>
    </form>

    <div class="profile-actions" id="action-btns">
      <button class="profile-edit-btn" onclick="toggleEdit(true)">Edit Profile</button>
    </div>

    <div style="margin-top:18px;text-align:center">
      <a href="/logout.php" class="logout-btn" style="display:inline-block;text-decoration:none;padding:8px 20px">Sign Out</a>
    </div>
    <div class="field-error" id="p-err" style="text-align:center;margin-top:10px"></div>
    <div id="p-ok" style="text-align:center;color:var(--leaf-bright);font-size:.82rem;margin-top:8px;display:none">Profile updated successfully.</div>
  </div>
</div>
<?php render_footer(); ?>
<script>
function toggleEdit(on){
  document.getElementById('view-mode').style.display=on?'none':'flex';
  document.getElementById('edit-form').style.display=on?'block':'none';
  document.getElementById('action-btns').style.display=on?'none':'flex';
}

async function saveProfile(){
  const fd = new FormData();
  fd.append('full_name', document.getElementById('e-name').value.trim());
  fd.append('email',     document.getElementById('e-email').value.trim());
  fd.append('phone',     document.getElementById('e-phone').value.trim());
  fd.append('region',    document.getElementById('e-region').value);
  const r = await fetch('/api/profile.php',{method:'POST',body:fd}).then(x=>x.json());
  if(!r.ok){ document.getElementById('p-err').textContent=r.msg; document.getElementById('p-err').classList.add('show'); return; }
  document.getElementById('p-err').classList.remove('show');
  document.getElementById('p-ok').style.display='block';
  document.getElementById('p-name').textContent = document.getElementById('e-name').value.trim();
  toggleEdit(false);
  setTimeout(()=>{location.reload();},1200);
}

async function uploadAvatar(input){
  const file = input.files[0];
  if(!file) return;
  const fd = new FormData();
  fd.append('full_name', <?= json_encode($user['full_name']) ?>);
  fd.append('email',     <?= json_encode($user['email']) ?>);
  fd.append('phone',     <?= json_encode($user['phone']??'') ?>);
  fd.append('region',    <?= json_encode($user['region']??'') ?>);
  fd.append('avatar', file);
  const r = await fetch('/api/profile.php',{method:'POST',body:fd}).then(x=>x.json());
  if(r.ok && r.avatar) setTimeout(()=>{location.reload();},400);
}
</script>
</body></html>
