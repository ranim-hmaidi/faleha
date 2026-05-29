<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
session_start_once(); require_auth();
render_head('Market'); render_navbar('market');
$products = [
  'tractors'   => [['name'=>'John Deere 5075E','price'=>'45,000 DT','label'=>'Tractor','sub'=>'john deere'],['name'=>'New Holland TD5','price'=>'52,000 DT','label'=>'Tractor','sub'=>'new holland'],['name'=>'Massey Ferguson','price'=>'48,500 DT','label'=>'Tractor','sub'=>'massey']],
  'irrigation' => [['name'=>'Drip Kit 1Ha','price'=>'1,200 DT','label'=>'Irrigation','sub'=>'drip'],['name'=>'Water Pump 5HP','price'=>'850 DT','label'=>'Pump','sub'=>'pump']],
  'seeds'      => [['name'=>'Durum Wheat 50kg','price'=>'110 DT','label'=>'Seeds','sub'=>'grains'],['name'=>'Barley Seeds','price'=>'95 DT','label'=>'Seeds','sub'=>'grains']],
];
?>
<div class="layout-container market-layout">
  <aside class="sidebar-aside">
    <div class="card">
      <h3>Search &amp; Filter</h3>
      <input type="text" id="mq" class="market-search" placeholder="Search products..." oninput="filterProducts()">
      <div class="category-tree">
        <details open><summary onclick="setCat('tractors')">Tractors</summary>
          <ul><li><a href="#" onclick="setCat('tractors','john deere');return false">– John Deere</a></li>
              <li><a href="#" onclick="setCat('tractors','new holland');return false">– New Holland</a></li></ul>
        </details>
        <details><summary onclick="setCat('seeds')">Seeds &amp; Grains</summary>
          <ul><li><a href="#" onclick="setCat('seeds','grains');return false">– Durum Wheat</a></li></ul>
        </details>
        <details><summary onclick="setCat('irrigation')">Irrigation</summary>
          <ul><li><a href="#" onclick="setCat('irrigation','drip');return false">– Drip Kits</a></li>
              <li><a href="#" onclick="setCat('irrigation','pump');return false">– Pumps</a></li></ul>
        </details>
      </div>
    </div>
  </aside>
  <section>
    <div class="market-header-tabs">
      <button class="tab-btn active" onclick="setCat('tractors')">Tractors</button>
      <button class="tab-btn" onclick="setCat('irrigation')">Irrigation</button>
      <button class="tab-btn" onclick="setCat('seeds')">Seeds</button>
    </div>
    <div class="product-grid" id="pgrid"></div>
  </section>
</div>
<?php render_footer(); ?>
<script>
const ALL = <?= json_encode($products) ?>;
let curCat='tractors', curSub=null;
function setCat(c,s=null){ curCat=c; curSub=s; filterProducts(); document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active')); document.querySelectorAll('.tab-btn')[['tractors','irrigation','seeds'].indexOf(c)]?.classList.add('active'); }
function filterProducts(){
  const q = document.getElementById('mq').value.toLowerCase();
  const items = (ALL[curCat]||[]).filter(i=>(!curSub||i.sub===curSub)&&(!q||i.name.toLowerCase().includes(q)));
  document.getElementById('pgrid').innerHTML = items.map((i,idx)=>`
    <div class="card product-card" style="animation-delay:${idx*.08}s">
      <div class="prod-img" style="font-size:.8rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--mint);opacity:.7">${i.label}</div>
      <h4>${i.name}</h4>
      <p style="font-weight:700;color:var(--sun);font-size:.95rem">${i.price}</p>
      <button class="tab-btn" style="width:100%;margin-top:12px">View Details</button>
    </div>`).join('');
}
filterProducts();
</script>
</body></html>
