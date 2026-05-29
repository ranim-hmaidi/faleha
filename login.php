<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
session_start_once();
if (current_user()) { header('Location: /home.php'); exit; }
$tab = $_GET['tab'] ?? 'login';
render_head('Sign In');
?>
<div class="auth-page">
  <div class="auth-wrapper">
    <div class="auth-logo">
      <span class="auth-logo-text">FALEHA</span>
      <span class="auth-logo-sub">Tunisia's Farming Community</span>
    </div>
    <div class="auth-card">
      <div class="auth-tabs">
        <button class="auth-tab <?= $tab==='login'?'active':'' ?>" onclick="switchTab('login')">Sign In</button>
        <button class="auth-tab <?= $tab==='register'?'active':'' ?>" onclick="switchTab('register')">Create Account</button>
      </div>

      <!-- LOGIN FORM -->
      <form id="form-login" style="display:<?= $tab==='login'?'block':'none' ?>">
        <div class="field-group">
          <label>Email or Username</label>
          <div class="field-wrap"><input type="text" id="l-id" class="auth-input" placeholder="your@email.com"></div>
          <div class="field-error" id="e-lid"></div>
        </div>
        <div class="field-group">
          <label>Password</label>
          <div class="field-wrap">
            <input type="password" id="l-pwd" class="auth-input" placeholder="Your password">
            <button type="button" class="password-toggle" onclick="togglePwd('l-pwd',this)">Show</button>
          </div>
          <div class="field-error" id="e-lpwd"></div>
        </div>
        <div class="field-error" id="e-lgen" style="text-align:center;margin-bottom:12px"></div>
        <button type="button" class="auth-btn" onclick="doLogin()">Sign In to Faleha</button>
        <div class="auth-footer-text" style="margin-top:16px">
          Don't have an account? <span class="auth-link" onclick="switchTab('register')">Create one</span>
        </div>
      </form>

      <!-- REGISTER FORM -->
      <form id="form-register" style="display:<?= $tab==='register'?'block':'none' ?>">
        <div class="field-group"><label>Full Name</label>
          <div class="field-wrap"><input type="text" id="r-name" class="auth-input" placeholder="Ahmed Ben Ali"></div>
          <div class="field-error" id="e-rname"></div>
        </div>
        <div class="field-group"><label>Username</label>
          <div class="field-wrap"><input type="text" id="r-user" class="auth-input" placeholder="ahmed_farmer"></div>
          <div class="field-error" id="e-ruser"></div>
        </div>
        <div class="field-group"><label>Email</label>
          <div class="field-wrap"><input type="email" id="r-email" class="auth-input" placeholder="your@email.com"></div>
          <div class="field-error" id="e-remail"></div>
        </div>
        <div class="field-group"><label>Phone Number</label>
          <div class="field-wrap"><input type="tel" id="r-phone" class="auth-input" placeholder="+216 XX XXX XXX"></div>
          <div class="field-error" id="e-rphone"></div>
        </div>
        <div class="field-group"><label>Region</label>
          <div class="field-wrap">
            <select id="r-region" class="auth-select">
              <option value="">Select your region...</option>
              <?php foreach(['Tunis','Mateur','Béja','Nabeul','Bizerte','Sousse','Sfax','Gabès','Gafsa','Kasserine','Kairouan','Jendouba','Siliana','Kef','Zaghouan','Monastir','Mahdia','Tataouine','Médenine'] as $r): ?>
              <option><?= $r ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field-error" id="e-rregion"></div>
        </div>
        <div class="field-group"><label>Password</label>
          <div class="field-wrap">
            <input type="password" id="r-pwd" class="auth-input" placeholder="Minimum 6 characters" oninput="checkStrength(this.value)">
            <button type="button" class="password-toggle" onclick="togglePwd('r-pwd',this)">Show</button>
          </div>
          <div class="strength-bar"><div class="strength-seg" id="ss0"></div><div class="strength-seg" id="ss1"></div><div class="strength-seg" id="ss2"></div><div class="strength-seg" id="ss3"></div></div>
          <div class="strength-label" id="s-label"></div>
          <div class="field-error" id="e-rpwd"></div>
        </div>
        <div class="field-group"><label>Confirm Password</label>
          <div class="field-wrap">
            <input type="password" id="r-confirm" class="auth-input" placeholder="Repeat your password">
            <button type="button" class="password-toggle" onclick="togglePwd('r-confirm',this)">Show</button>
          </div>
          <div class="field-error" id="e-rconfirm"></div>
        </div>
        <div class="field-error" id="e-rgen" style="text-align:center;margin-bottom:12px"></div>
        <button type="button" class="auth-btn" onclick="doRegister()">Create My Account</button>
        <div class="auth-footer-text" style="margin-top:16px">
          Already a farmer? <span class="auth-link" onclick="switchTab('login')">Sign in</span>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- SUCCESS OVERLAY -->
<div class="welcome-overlay" id="w-overlay">
  <div class="welcome-content">
    <div class="welcome-emoji" style="font-size:2rem;font-weight:700;color:var(--leaf-bright);margin-bottom:8px">FALEHA</div>
    <h1 class="welcome-title">Welcome</h1>
    <p class="welcome-name" id="w-name"></p>
    <div class="welcome-bar"><div class="welcome-bar-fill" id="w-bar"></div></div>
  </div>
</div>

<script src="/js/app.js"></script>
<script>
function switchTab(t){
  document.getElementById('form-login').style.display = t==='login'?'block':'none';
  document.getElementById('form-register').style.display = t==='register'?'block':'none';
  document.querySelectorAll('.auth-tab').forEach((b,i)=>b.classList.toggle('active',(i===0&&t==='login')||(i===1&&t==='register')));
}
function togglePwd(id,btn){ const el=document.getElementById(id); el.type=el.type==='password'?'text':'password'; btn.textContent=el.type==='password'?'Show':'Hide'; }
function showErr(id,msg){ const el=document.getElementById(id); el.textContent=msg; el.classList.toggle('show',!!msg); }
function clearErrs(...ids){ ids.forEach(id=>showErr(id,'')); }

function checkStrength(val){
  let s=0;
  if(val.length>=6) s++;
  if(val.length>=10) s++;
  if(/[A-Z]/.test(val)||/[0-9]/.test(val)) s++;
  if(/[^a-zA-Z0-9]/.test(val)) s++;
  const cols=['','#ef4444','#f5a623','#72d672','#2d8c2d'];
  const labs=['','Weak','Fair','Good','Strong'];
  for(let i=0;i<4;i++) document.getElementById('ss'+i).style.background = i<s?cols[s]:'rgba(45,140,45,0.12)';
  document.getElementById('s-label').textContent = val?labs[s]:'';
  document.getElementById('s-label').style.color  = cols[s];
}

function showWelcome(name, cb){
  document.getElementById('w-name').textContent = name;
  const ov = document.getElementById('w-overlay');
  ov.classList.add('show');
  setTimeout(()=>{ document.getElementById('w-bar').style.width='100%'; },100);
  setTimeout(()=>{ ov.classList.remove('show'); cb(); },2400);
}

async function doLogin(){
  clearErrs('e-lid','e-lpwd','e-lgen');
  const id=document.getElementById('l-id').value.trim();
  const pwd=document.getElementById('l-pwd').value;
  if(!id) return showErr('e-lid','Please enter your email or username.');
  if(!pwd) return showErr('e-lpwd','Password is required.');
  const fd=new FormData();
  fd.append('action','login'); fd.append('identifier',id); fd.append('password',pwd);
  const r=await fetch('/api/auth.php',{method:'POST',body:fd}).then(x=>x.json());
  if(!r.ok) return showErr('e-lgen', r.msg);
  showWelcome('Welcome back, '+r.name+'!', ()=>{ window.location='/home.php'; });
}

async function doRegister(){
  clearErrs('e-rname','e-ruser','e-remail','e-rphone','e-rregion','e-rpwd','e-rconfirm','e-rgen');
  const name=document.getElementById('r-name').value.trim();
  const user=document.getElementById('r-user').value.trim();
  const email=document.getElementById('r-email').value.trim();
  const phone=document.getElementById('r-phone').value.trim();
  const region=document.getElementById('r-region').value;
  const pwd=document.getElementById('r-pwd').value;
  const confirm=document.getElementById('r-confirm').value;
  let ok=true;
  if(name.length<2){showErr('e-rname','Full name must be at least 2 characters.');ok=false;}
  if(!/^[a-zA-Z0-9_]{3,20}$/.test(user)){showErr('e-ruser','3-20 chars, letters/numbers/underscores.');ok=false;}
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){showErr('e-remail','Enter a valid email.');ok=false;}
  if(!phone){showErr('e-rphone','Phone number required.');ok=false;}
  if(!region){showErr('e-rregion','Select your region.');ok=false;}
  if(pwd.length<6){showErr('e-rpwd','At least 6 characters.');ok=false;}
  if(pwd!==confirm){showErr('e-rconfirm','Passwords do not match.');ok=false;}
  if(!ok) return;
  const fd=new FormData();
  fd.append('action','register');
  fd.append('full_name',name); fd.append('username',user); fd.append('email',email);
  fd.append('phone',phone); fd.append('region',region); fd.append('password',pwd); fd.append('confirm',confirm);
  const r=await fetch('/api/auth.php',{method:'POST',body:fd}).then(x=>x.json());
  if(!r.ok) return showErr('e-rgen', r.msg);
  showWelcome('Welcome, '+name.split(' ')[0]+'!', ()=>{ window.location='/home.php'; });
}
</script>
</body></html>
