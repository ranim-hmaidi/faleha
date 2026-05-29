<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
session_start_once();
if (current_user()) { header('Location: /home.php'); exit; }
render_head('Welcome');
?>
<div class="welcome-topbar">
  <div class="welcome-brand">FALEHA</div>
  <div class="welcome-auth-btns">
    <a href="/login.php?tab=login" class="btn-login">Sign In</a>
    <a href="/login.php?tab=register" class="btn-signup">Sign Up</a>
  </div>
</div>

<section class="welcome-hero">
  <p class="hero-eyebrow">Tunisia's Agricultural Platform</p>
  <h1 class="hero-title">Farm Smarter,<br>Grow <span class="accent">Together</span></h1>
  <p class="hero-sub">The digital home for Tunisian farmers — buy equipment, rent tools, manage your fields, and stay ahead of every season.</p>
  <div class="hero-cta-group">
    <a href="/login.php?tab=register" class="cta-primary">Start Farming</a>
    <a href="/login.php?tab=login"    class="cta-secondary">Sign In</a>
  </div>
  <div class="scroll-hint"><span>Explore</span><div class="scroll-arrow"></div></div>
</section>

<div class="stats-row">
  <div class="stat-item"><span class="stat-num" id="s-farmers">2,847</span><span class="stat-lbl">Farmers</span></div>
  <div class="stat-item"><span class="stat-num" id="s-products">1,204</span><span class="stat-lbl">Products Listed</span></div>
  <div class="stat-item"><span class="stat-num" id="s-ha">18,500</span><span class="stat-lbl">Hectares Managed</span></div>
  <div class="stat-item"><span class="stat-num">24</span><span class="stat-lbl">Regions Covered</span></div>
</div>

<div class="features-section">
  <p class="section-label">Everything you need</p>
  <h2 class="section-title">One Platform, Every Season</h2>
  <div class="features-grid">
    <div class="feature-card"><h3 class="feature-title">Marketplace</h3><p class="feature-desc">Buy and sell tractors, seeds, irrigation kits, and more.</p></div>
    <div class="feature-card"><h3 class="feature-title">Equipment Rental</h3><p class="feature-desc">Rent idle equipment from neighbors or list your own gear.</p></div>
    <div class="feature-card"><h3 class="feature-title">Field Manager</h3><p class="feature-desc">Draw and track land boundaries on satellite maps, calculate hectares.</p></div>
    <div class="feature-card"><h3 class="feature-title">Smart Alerts</h3><p class="feature-desc">Real-time advisories on weather, pests, and irrigation windows.</p></div>
  </div>
</div>

<div class="final-cta">
  <h2>Ready to grow?</h2>
  <p>Join thousands of farmers already cultivating smarter with Faleha.</p>
  <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
    <a href="/login.php?tab=register" class="cta-primary">Create Free Account</a>
    <a href="/login.php?tab=login"    class="cta-secondary">Already a member? Sign In</a>
  </div>
</div>

<footer class="footer"><p>&copy; 2026 Faleha &nbsp;&middot;&nbsp; Cultivating Community &nbsp;&middot;&nbsp; Tunisia</p></footer>
<script src="/js/app.js"></script>
<script>
  setTimeout(()=>{
    animCount(document.getElementById('s-farmers'),2847);
    animCount(document.getElementById('s-products'),1204);
    animCount(document.getElementById('s-ha'),18500);
  },600);
</script>
</body></html>
