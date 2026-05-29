# Faleha - Tunisia's Agricultural Platform
## PHP/HTML/CSS/JS Version

### Requirements
- PHP 8.0+ with SQLite3 and PDO_SQLite extensions enabled
- A web server: Apache (with mod_rewrite) or Nginx
- No database server needed — SQLite is file-based

### Quick Start with PHP built-in server
```bash
cd faleha
php -S localhost:8000
```
Open http://localhost:8000 in your browser.

### Apache Virtual Host (.htaccess included)
Place in any web root and ensure `AllowOverride All` is set.

### Nginx config (minimal)
```nginx
location / { try_files $uri $uri/ /index.php; }
location ~ \.php$ { fastcgi_pass unix:/var/run/php/php8.x-fpm.sock; fastcgi_index index.php; include fastcgi_params; fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; }
```

### File Structure
```
faleha/
  index.php          Redirects to welcome or home
  welcome.php        Landing page
  login.php          Sign in / Register
  home.php           Social feed + weather widget
  market.php         Product marketplace
  rent.php           Equipment rental listings
  fields.php         Leaflet map field manager
  alerts.php         Farm alerts + live weather
  profile.php        User profile editor
  logout.php         Session terminator
  css/style.css      Dark green agricultural theme
  js/background.js   Particle canvas animation
  js/app.js          Shared utilities + ripple effects
  api/auth.php       Register / Login / Logout
  api/posts.php      Posts CRUD + likes
  api/rentals.php    Rental listings CRUD + file upload
  api/fields.php     Field records CRUD
  api/weather.php    Open-Meteo proxy (no API key needed)
  api/profile.php    Profile update + avatar upload
  includes/db.php    SQLite init, schema, PDO helper
  includes/auth.php  PHP session helpers
  includes/layout.php Navbar, header, footer templates
  data/              SQLite database (auto-created)
  uploads/           Uploaded images (auto-created)
```

### Features
- User registration and login with PHP sessions
- SQLite database — no server setup required
- Live weather via Open-Meteo API (free, no key)
- Social post feed with likes
- Equipment rental listings with image upload
- Leaflet map for drawing and saving farm fields
- Real-time weather-based farm alerts
- Editable user profile with avatar upload
- Full dark green agricultural CSS theme

### Security Notes
- Passwords are hashed with password_hash() / bcrypt
- All user output is escaped with htmlspecialchars()
- SQL uses prepared statements throughout
- File uploads are validated by extension
