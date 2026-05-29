<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
session_start_once(); require_auth();
$u = current_user();
render_head('Alerts'); render_navbar('alerts');
?>
<div class="alert-page-wrap">
  <div class="alert-page-inner">
    <h1 class="alert-page-title">Farm Alerts</h1>
    <p class="alert-page-sub">Live advisories for <?= htmlspecialchars($u['region'] ?: 'your region') ?></p>

    <!-- STATIC ALERTS -->
    <div class="card alert-card" style="margin-bottom:14px">
      <div class="alert-icon" style="font-size:1.5rem;color:var(--sun)">W</div>
      <div><strong>Irrigation Window</strong><p>Optimal soil moisture for wheat and barley. Consider irrigating in early morning to reduce evaporation.</p><small id="alert-time-1">Loading...</small></div>
    </div>
    <div class="card alert-card" style="margin-bottom:14px">
      <div class="alert-icon" style="font-size:1.5rem;color:var(--leaf-bright)">P</div>
      <div><strong>Pest Advisory</strong><p>Aphid activity reported in the northern regions. Inspect undersides of leaves on cereal crops.</p><small>3 hours ago</small></div>
    </div>
    <div class="card alert-card" style="margin-bottom:14px">
      <div class="alert-icon" style="font-size:1.5rem;color:var(--amber)">H</div>
      <div><strong>Harvest Window</strong><p>Durum wheat maturity index reaching optimal level. Harvest conditions favorable for next 5 days.</p><small>8 hours ago</small></div>
    </div>

    <!-- LIVE WEATHER ALERT -->
    <div id="weather-alert"></div>

    <div class="card alert-card" style="margin-bottom:14px">
      <div class="alert-icon" style="font-size:1.5rem;color:var(--mint)">M</div>
      <div><strong>Market Price Update</strong><p>Durum wheat prices rose 4.2% this week. Current farm-gate price: 680 DT/tonne.</p><small>Yesterday</small></div>
    </div>
    <div class="card alert-card" style="margin-bottom:14px">
      <div class="alert-icon" style="font-size:1.5rem;color:rgba(239,100,100,.8)">D</div>
      <div><strong>Drought Watch</strong><p>Soil moisture deficit detected in southern zones. Activate supplemental irrigation if available.</p><small>2 days ago</small></div>
    </div>
    <div class="card alert-card" style="margin-bottom:14px">
      <div class="alert-icon" style="font-size:1.5rem;color:var(--sun)">F</div>
      <div><strong>Subsidy Notice</strong><p>New APIA subsidy program open for irrigation equipment (up to 50%). Application deadline: June 15.</p><small>3 days ago</small></div>
    </div>
  </div>
</div>
<?php render_footer(); ?>
<script>
const REGION = <?= json_encode($u['region'] ?? 'Tunis') ?>;
document.getElementById('alert-time-1').textContent = new Date().toLocaleTimeString('en-TN',{hour:'2-digit',minute:'2-digit'});

(async()=>{
  const r = await fetch('/api/weather.php?region='+encodeURIComponent(REGION||'Tunis')).then(x=>x.json());
  const el = document.getElementById('weather-alert');
  if(!r.ok) return;
  const {temp, humidity, wind_speed, description} = r;
  let advice = '';
  if(temp > 36) advice = 'Extreme heat — avoid fieldwork between 11:00–15:00. Ensure livestock water supply.';
  else if(temp > 30) advice = 'High temperature — water crops in early morning and late evening.';
  else if(temp < 8) advice = 'Cold snap — protect sensitive seedlings with covering.';
  else if(wind_speed > 45) advice = 'High wind advisory — delay pesticide or fertilizer application.';
  else if(humidity > 80) advice = 'High humidity — increased risk of fungal disease. Inspect crops.';
  else advice = 'Conditions are favorable. Good day for fieldwork and irrigation.';
  el.innerHTML = `<div class="card alert-card" style="margin-bottom:14px;border-color:rgba(45,140,45,.35)">
    <div class="alert-icon" style="font-size:1.5rem;color:var(--mint)">W</div>
    <div><strong>Live Weather — ${r.region}</strong><p>${temp}°C, ${description}. ${advice}</p>
    <small>Humidity ${humidity}% &nbsp;·&nbsp; Wind ${wind_speed} km/h &nbsp;·&nbsp; Updated now</small></div>
  </div>`;
})();
</script>
</body></html>
