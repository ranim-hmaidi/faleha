<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
session_start_once(); require_auth();
render_head('Fields'); render_navbar('fields');
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">
<div class="fields-wrap">
  <!-- SIDEBAR -->
  <aside class="fields-sidebar">
    <h2>Field Manager</h2>
    <div class="step">
      <p><strong>Step 1:</strong> Draw your field on the map using the polygon or rectangle tool.</p>
    </div>
    <div class="step" id="step2" style="display:none">
      <p><strong>Step 2:</strong> Enter crop details and save.</p>
      <input type="text" id="f-crop" placeholder="Crop type (e.g. Wheat)">
      <input type="text" id="f-area" placeholder="Area (auto-calculated ha)" readonly style="opacity:.6">
      <div class="status-msg" id="area-msg"></div>
      <button onclick="saveField()">Save Field</button>
    </div>
    <div class="step">
      <p><strong>Saved Fields:</strong></p>
      <div class="stat-box"><span id="total-ha">0</span><small>Total Hectares</small></div>
      <div id="fields-list" style="margin-top:12px"></div>
    </div>
    <div class="status-msg" id="field-status"></div>
  </aside>
  <!-- MAP -->
  <div id="map"></div>
</div>
<?php render_footer(); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
<script>
const map = L.map('map').setView([33.8,9.5],6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'OpenStreetMap'}).addTo(map);

const drawnItems = new L.FeatureGroup().addTo(map);
new L.Control.Draw({edit:{featureGroup:drawnItems},draw:{circle:false,circlemarker:false,marker:false,polyline:false}}).addTo(map);

let lastArea = 0, lastCenter = null;

map.on(L.Draw.Event.CREATED, e=>{
  drawnItems.clearLayers();
  drawnItems.addLayer(e.layer);
  const latlngs = e.layer.getLatLngs ? e.layer.getLatLngs()[0] : null;
  if(latlngs){
    const ha = L.GeometryUtil?.geodesicArea?.(latlngs) || (calculateArea(latlngs));
    lastArea = (ha/10000).toFixed(3);
    const bounds = e.layer.getBounds();
    lastCenter = bounds.getCenter();
    document.getElementById('f-area').value = lastArea + ' ha';
    document.getElementById('area-msg').textContent = 'Area: ' + lastArea + ' ha';
    document.getElementById('step2').style.display='block';
  }
});

function calculateArea(pts){
  if(!pts||pts.length<3) return 0;
  let a=0;
  for(let i=0;i<pts.length;i++){
    const j=(i+1)%pts.length;
    a+=pts[i].lng*pts[j].lat - pts[j].lng*pts[i].lat;
  }
  return Math.abs(a/2)*111320*111320*0.8;
}

async function saveField(){
  const crop = document.getElementById('f-crop').value.trim();
  if(!crop){ document.getElementById('field-status').textContent='Enter a crop type.'; return; }
  const r = await fetch('/api/fields.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({
    crop, area: lastArea+' ha',
    lat: lastCenter?.lat.toFixed(5)||'',
    lng: lastCenter?.lng.toFixed(5)||'',
    date: new Date().toLocaleDateString('fr-TN')
  })}).then(x=>x.json());
  if(r.ok){ document.getElementById('f-crop').value=''; document.getElementById('step2').style.display='none'; loadFields(); }
}

async function loadFields(){
  const r = await fetch('/api/fields.php').then(x=>x.json());
  if(!r.ok) return;
  const list = document.getElementById('fields-list');
  let total = 0;
  list.innerHTML = r.fields.map(f=>{
    total += parseFloat(f.area)||0;
    return `<div class="saved-field-item"><div><div class="fi-name">${esc(f.crop)}</div><div class="fi-info">${esc(f.area)} &nbsp;·&nbsp; ${esc(f.saved_date||'')}</div></div><button onclick="deleteField(${f.id})">Delete</button></div>`;
  }).join('');
  document.getElementById('total-ha').textContent = total.toFixed(2);
}
loadFields();

function esc(s){ const d=document.createElement('div'); d.textContent=String(s||''); return d.innerHTML; }

async function deleteField(id){
  await fetch('/api/fields.php?id='+id,{method:'DELETE',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
  loadFields();
}
</script>
</body></html>
