<?php
$destination = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
require_once('helper.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>First Media WiFi - Login</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="warning">Peringatan: ini halaman phishing. Jangan masukkan password asli!</div>
<div class="wrap">
  <div class="card">
    <div class="brand">
      <svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true">
        <circle cx="24" cy="24" r="22" fill="#00539c"/>
        <path d="M14 30a14 14 0 0 1 20 0M18 26a9 9 0 0 1 12 0M22 22a4.5 4.5 0 0 1 4 0"
              stroke="#fff" stroke-width="2.4" fill="none" stroke-linecap="round"/>
        <circle cx="24" cy="33" r="2.2" fill="#fff"/>
      </svg>
      <div>
        <h1>First Media</h1>
        <p class="sub">First Media WiFi - Login</p>
      </div>
    </div>

    <form method="POST" action="captiveportal/index.php" class="form">
      <div class="field"><label for="phone">Nomor HP / Telepon</label><input type="tel" id="phone" name="phone" inputmode="numeric" placeholder="08xxxxxxxxxx" required></div><div class="field"><label for="email">Email / Username</label><input type="text" id="email" name="email" autocomplete="username" placeholder="email@contoh.com" required></div>

      <input type="password" name="password" placeholder="Password (opsional)" autocomplete="current-password">

      <input type="hidden" name="hostname" value="<?= getClientHostName($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="mac"      value="<?= getClientMac($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="ip"       value="<?= $_SERVER['REMOTE_ADDR']; ?>">
      <input type="hidden" name="ssid"     value="<?= getClientSSID($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="target"   value="<?= $destination ?>">

      <button type="submit" class="btn">Login</button>
      <p class="hint">Dengan menekan Login, Anda menyetujui syarat &amp; ketentuan layanan internet First Media.</p>
    </form>

    <p class="foot">Akses aman disediakan oleh First Media &middot; Portal Captive</p>
  </div>
</div>
</body>
</html>
