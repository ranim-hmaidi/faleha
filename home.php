<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
session_start_once();
require_auth();
$u = current_user();
render_head('Home');
render_navbar('home');
?>
<div style="max-width:1400px;margin:16px auto 0;padding:0 5%;position:relative;z-index:1;width:100%">
  <div class="stats-bar">
    <div class="stat-pill"><span class="stat-number" id="st-f">0</span><span class="stat-label">Farmers</span></div>
    <div class="stat-pill"><span class="stat-number" id="st-p">0</span><span class="stat-label">Products</span></div>
    <div class="stat-pill"><span class="stat-number" id="st-h">0</span><span class="stat-label">Hectares</span></div>
    <div class="stat-pill"><span class="stat-number" id="st-a">0</span><span class="stat-label">Alerts</span></div>
  </div>
</div>

<div class="layout-container">
  <!-- LEFT SIDEBAR -->
  <aside class="sidebar-aside">
    <div class="card weather-widget" id="weather-card">
      <h3>Live Weather</h3>
      <p style="opacity:0.5;font-size:0.82rem">Loading weather...</p>
    </div>
    <div class="card">
      <h3>Quick Links</h3>
      <p onclick="location='/market.php'">Buy Equipment</p>
      <p onclick="location='/rent.php'">Rent Tools</p>
      <p onclick="location='/fields.php'">My Fields</p>
      <p onclick="location='/alerts.php'">Farm Alerts</p>
    </div>
  </aside>

  <!-- MAIN FEED -->
  <section class="main-feed">
    <div class="fb-post-trigger card">
      <div class="trigger-top">
        <div class="user-avatar-small" style="width:38px;height:38px;border-radius:50%;background:rgba(45,140,45,0.2);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem;color:var(--mint);flex-shrink:0">
          <?= strtoupper(substr($u['full_name'],0,1)) ?>
        </div>
        <div class="trigger-bar" onclick="openModal()">What's growing today, <?= htmlspecialchars(explode(' ',$u['full_name'])[0]) ?>?</div>
      </div>
      <hr class="divider">
      <div class="trigger-bottom">
        <div class="action-item" onclick="openModal()">Live video</div>
        <div class="action-item" onclick="openModal()">Photo / video</div>
        <div class="action-item" onclick="openModal()">Activity</div>
      </div>
    </div>
    <div id="news-feed"></div>
  </section>

  <!-- RIGHT SIDEBAR -->
  <aside class="sidebar-aside">
    <div class="card">
      <h3>Trending</h3>
      <p>#OliveSeason</p><p>#TunisiaFarms</p><p>#IrrigationTips</p><p>#WheatHarvest</p><p>#DroughtAlert</p>
    </div>
    <div class="card">
      <h3>Harvest Calendar</h3>
      <p style="color:var(--sun)">April — Barley</p>
      <p style="color:var(--leaf-bright)">May — Wheat</p>
      <p style="color:rgba(172,210,152,0.5)">Oct — Olives</p>
      <p style="color:rgba(172,210,152,0.5)">Nov — Dates</p>
    </div>
  </aside>
</div>

<!-- POST MODAL -->
<div class="modal-overlay" id="modal" onclick="closeModal(event)">
  <div class="modal-content card" onclick="event.stopPropagation()">
    <div class="modal-header">
      <h3>Create Post</h3>
      <button class="close-modal" onclick="closeModal()">&times;</button>
    </div>
    <hr class="divider">
    <div class="modal-user-info">
      <div class="user-avatar-small" style="width:38px;height:38px;border-radius:50%;background:rgba(45,140,45,0.2);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem;color:var(--mint)"><?= strtoupper(substr($u['full_name'],0,1)) ?></div>
      <div style="margin-left:12px;color:var(--mint);font-size:0.9rem;font-weight:600"><?= htmlspecialchars($u['full_name']) ?></div>
    </div>
    <textarea id="modal-textarea" placeholder="What's growing today? Share your harvest, tips, or questions..."></textarea>
    <div style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap">
      <?php foreach(['Harvest','Irrigation','Weather','Equipment'] as $tag): ?>
      <button class="tab-btn" onclick="addTag('<?= $tag ?>')"><?= $tag ?></button>
      <?php endforeach; ?>
    </div>
    <button class="post-submit-btn" onclick="submitPost()">Publish Post</button>
  </div>
</div>

<?php render_footer(); ?>
<script>
const ME = <?= json_encode($u['full_name']) ?>;
const REGION = <?= json_encode($u['region'] ?? '') ?>;

// Stats
setTimeout(()=>{
  animCount(document.getElementById('st-f'),2847);
  animCount(document.getElementById('st-p'),1204);
  animCount(document.getElementById('st-h'),18500);
  animCount(document.getElementById('st-a'),4);
},800);

// Weather
(async()=>{
  const r = await fetch('/api/weather.php?region='+encodeURIComponent(REGION||'Tunis')).then(x=>x.json());
  const card = document.getElementById('weather-card');
  if(r.ok){
    card.innerHTML = `<h3>Live Weather</h3><span class="weather-temp">${r.temp}°C</span>
      <p style="margin:4px 0 10px;font-size:.85rem;color:var(--parchment);opacity:.75">${r.description}<br>
      <span style="opacity:.5;font-size:.78rem">${r.region} Region</span></p>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <span style="background:rgba(45,140,45,.12);border:1px solid rgba(45,140,45,.22);border-radius:6px;padding:4px 8px;font-size:.72rem;color:var(--mint)">${r.humidity}% Humidity</span>
        <span style="background:rgba(229,191,80,.1);border:1px solid rgba(229,191,80,.2);border-radius:6px;padding:4px 8px;font-size:.72rem;color:var(--sun)">${r.wind_speed} km/h Wind</span>
      </div>`;
  } else {
    card.innerHTML = '<h3>Live Weather</h3><p style="opacity:.45;font-size:.82rem">Weather unavailable.</p>';
  }
})();

// Posts
async function loadPosts(){
  const r = await fetch('/api/posts.php').then(x=>x.json());
  if(!r.ok) return;
  const feed = document.getElementById('news-feed');
  feed.innerHTML = r.posts.map(p=>`
    <div class="post card" id="post-${p.id}">
      <div class="post-header">
        <div style="width:38px;height:38px;border-radius:50%;background:rgba(45,140,45,.2);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1rem;color:var(--mint);flex-shrink:0">${p.full_name.charAt(0)}</div>
        <div style="flex:1"><strong>${esc(p.full_name)}</strong>
          <div style="font-size:.72rem;color:rgba(172,210,152,.35);margin-top:1px">${esc(p.time)}${p.region?' · '+esc(p.region):''}</div>
        </div>
        ${p.is_mine?`<button onclick="deletePost(${p.id})" style="background:none;border:none;color:rgba(172,210,152,.3);cursor:pointer;font-size:1rem;padding:2px 6px">&times;</button>`:''}
      </div>
      <p>${esc(p.text)}</p>
      <div class="post-actions">
        <button class="post-action-btn${p.liked?' liked':''}" id="like-${p.id}" onclick="likePost(${p.id})">Like <span id="lc-${p.id}">${p.likes}</span></button>
        <button class="post-action-btn">Comment ${p.comment_count}</button>
        <button class="post-action-btn">Share</button>
      </div>
    </div>`).join('');
}
loadPosts();

function esc(s){ const d=document.createElement('div'); d.textContent=s; return d.innerHTML; }

function openModal(){ document.getElementById('modal').classList.add('open'); }
function closeModal(e){ if(!e||e.target===document.getElementById('modal')) document.getElementById('modal').classList.remove('open'); }
function addTag(t){ document.getElementById('modal-textarea').value += ' #'+t+' '; }

async function submitPost(){
  const text = document.getElementById('modal-textarea').value.trim();
  if(!text) return;
  await fetch('/api/posts.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({text})});
  document.getElementById('modal-textarea').value='';
  closeModal();
  loadPosts();
}

async function likePost(id){
  const r = await fetch('/api/posts.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'like',id})}).then(x=>x.json());
  if(r.ok){
    const btn = document.getElementById('like-'+id);
    btn.classList.toggle('liked',r.liked);
    const cnt = document.getElementById('lc-'+id);
    cnt.textContent = parseInt(cnt.textContent)+(r.liked?1:-1);
  }
}

async function deletePost(id){
  await fetch('/api/posts.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'delete',id})});
  document.getElementById('post-'+id)?.remove();
}
</script>
</body></html>
