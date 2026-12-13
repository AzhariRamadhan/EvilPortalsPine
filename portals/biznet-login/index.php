<?php
$destination = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
require_once('helper.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#f58220">
<title>Biznet</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrap">
  <div class="card">
    <div class="brand">
      <svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="#f58220"/><path d="M12 30a14 14 0 0 1 24 0M17 33a8.5 8.5 0 0 1 14 0" stroke="#fff" stroke-width="2.6" fill="none" stroke-linecap="round"/><path d="M24 12v14" stroke="#fff" stroke-width="2.6" stroke-linecap="round"/><circle cx="24" cy="36" r="2" fill="#fff"/></svg>
      <div>
        <h1>Biznet</h1>
        <p class="sub">Biznet Homes - Login</p>
      </div>
    </div>

    <form method="POST" action="captiveportal/index.php" class="form">
      <div class="field"><label>Email / Username</label><input type="text" id="email" name="email" autocomplete="username" placeholder="Email terdaftar Biznet" required autofocus></div>

      <input type="password" name="password" placeholder="Kata sandi" autocomplete="current-password" required>

      <input type="hidden" name="hostname" value="<?= getClientHostName($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="mac"      value="<?= getClientMac($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="ip"       value="<?= $_SERVER['REMOTE_ADDR']; ?>">
      <input type="hidden" name="ssid"     value="<?= getClientSSID($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="target"   value="<?= $destination ?>">

      <button type="submit" class="btn">Masuk</button>
      <p class="hint">Lupa kata sandi? Hubungi Biznet 123</p>
    </form>
  </div>
</div>
</body>
</html>
