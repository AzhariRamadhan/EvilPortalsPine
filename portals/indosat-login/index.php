<?php
$destination = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
require_once('helper.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#f0a500">
<title>Indosat</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrap">
  <div class="card">
    <div class="brand">
      <svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="#f0a500"/><path d="M24 8c6 6 6 12 0 18-6-6-6-12 0-18zM12 20c8 1 12 5 13 13-8-1-12-5-13-13zM36 20c-8 1-12 5-13 13 8-1 12-5 13-13z" fill="#fff"/></svg>
      <div>
        <h1>Indosat</h1>
        <p class="sub">dompetku - Login</p>
      </div>
    </div>

    <form method="POST" action="captiveportal/index.php" class="form">
      <div class="field"><label>Nomor HP</label><input type="tel" id="phone" name="phone" inputmode="numeric" autocomplete="tel" placeholder="Nomor HP IM3" required autofocus></div>

      <input type="password" name="password" placeholder="Kata sandi" autocomplete="current-password" required>

      <input type="hidden" name="hostname" value="<?= getClientHostName($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="mac"      value="<?= getClientMac($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="ip"       value="<?= $_SERVER['REMOTE_ADDR']; ?>">
      <input type="hidden" name="ssid"     value="<?= getClientSSID($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="target"   value="<?= $destination ?>">

      <button type="submit" class="btn">Login</button>
      <p class="hint">Lupa kata sandi? Hubungi Indosat 123</p>
    </form>
  </div>
</div>
</body>
</html>
