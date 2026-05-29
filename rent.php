<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
session_start_once(); require_auth();
$u = current_user();
render_head('Rent'); render_navbar('rent');
?>
<div class="layout-container market-layout">
  <!-- FORM SIDEBAR -->
  <aside class="sidebar-aside">
    <div class="card">
      <h3 style="font-family:'Playfair Display',serif;color:var(--sun);margin:0 0 18px;font-size:1.1rem;letter-spacing:1px">List Equipment</h3>
      <form id="rent-form">
        <div class="field-group">
          <label>Equipment Name</label>
          <div class="field-wrap"><input type="text" id="r-name" class="auth-input" placeholder="John Deere 5075E"></div>
        </div>
        <div class="field-group">
          <label>Price per Day (DT)</label>
          <div class="field-wrap"><input type="text" id="r-price" class="auth-input" placeholder="120"></div>
        </div>
        <div class="field-group">
          <label>Description</label>
          <div class="field-wrap"><input type="text" id="r-details" class="auth-input" placeholder="Condition, region, availability..."></div>
        </div>
        <div class="field-group">
          <label>Photo (optional)</label>
          <div class="field-wrap"><input type="file" id="r-image" accept="image/*" style="background:transparent;border:1px solid rgba(45,140,45,.22);border-radius:10px;padding:10px 14px;color:var(--parchment);width:100%;font-family:'DM Sans',sans-serif;font-size:.85rem;cursor:pointer"></div>
        </div>
        <div class="field-error" id="e-rent" style="margin-bottom:10px"></div>
        <button type="button" class="post-btn" style="width:100%;padding:13px" onclick="submitRental()">Post Listing</button>
      </form>
    </div>
  </aside>

  <!-- LISTINGS -->
  <section>
    <h2 style="font-family:'Playfair Display',serif;color:var(--sun);margin:0 0 20px;font-size:1.6rem;letter-spacing:2px;text-shadow:0 0 28px rgba(229,191,80,.4)">Available Equipment</h2>
    <div id="rentals-list" class="product-grid"></div>
  </section>
</div>
<?php render_footer(); ?>
<script>
async function loadRentals(){
  const r = await fetch('/api/rentals.php').then(x=>x.json());
  if(!r.ok) return;
  const el = document.getElementById('rentals-list');
  if(!r.rentals.length){ el.innerHTML='<p style="color:rgba(172,210,152,.4);padding:20px">No listings yet. Be the first!</p>'; return; }
  el.innerHTML = r.rentals.map((item,i)=>`
    <div class="card product-card" style="animation-delay:${i*.07}s;text-align:left">
      ${item.image_path?`<img src="${item.image_path}" style="width:100%;height:140px;object-fit:cover;border-radius:10px;margin-bottom:12px" alt="">`:
        `<div style="width:100%;height:100px;border-radius:10px;background:rgba(45,140,45,.1);margin-bottom:12px;display:flex;align-items:center;justify-content:center;font-size:.7rem;color:rgba(172,210,152,.3);letter-spacing:2px;text-transform:uppercase">No Photo</div>`}
      <h4 style="margin:0 0 6px;font-size:.95rem">${esc(item.name)}</h4>
      <p style="margin:0 0 6px;color:var(--sun);font-weight:700;font-size:1rem">${esc(item.price)}</p>
      <p style="margin:0 0 8px;font-size:.8rem;opacity:.6;color:var(--parchment)">${esc(item.details||'')}</p>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
        <span style="font-size:.72rem;color:rgba(172,210,152,.35)">${esc(item.owner_name)} &nbsp;·&nbsp; ${esc(item.time)}</span>
        ${item.is_mine?`<button onclick="deleteRental(${item.id})" style="background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#ef4444;border-radius:6px;padding:4px 10px;font-size:.72rem;cursor:pointer;font-family:'DM Sans',sans-serif">Remove</button>`:''}
      </div>
    </div>`).join('');
}
loadRentals();

function esc(s){ const d=document.createElement('div'); d.textContent=String(s||''); return d.innerHTML; }

async function submitRental(){
  const name    = document.getElementById('r-name').value.trim();
  const price   = document.getElementById('r-price').value.trim();
  const details = document.getElementById('r-details').value.trim();
  const image   = document.getElementById('r-image').files[0];
  const errEl   = document.getElementById('e-rent');
  if(!name||!price){ errEl.textContent='Name and price are required.'; errEl.classList.add('show'); return; }
  errEl.classList.remove('show');
  const fd = new FormData();
  fd.append('name',name); fd.append('price',price); fd.append('details',details);
  if(image) fd.append('image',image);
  const r = await fetch('/api/rentals.php',{method:'POST',body:fd}).then(x=>x.json());
  if(!r.ok){ errEl.textContent=r.msg||'Error.'; errEl.classList.add('show'); return; }
  document.getElementById('r-name').value='';
  document.getElementById('r-price').value='';
  document.getElementById('r-details').value='';
  document.getElementById('r-image').value='';
  loadRentals();
}

async function deleteRental(id){
  await fetch('/api/rentals.php?id='+id,{method:'DELETE',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
  loadRentals();
}
</script>
</body></html>
