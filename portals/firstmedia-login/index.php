<?php
$destination = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
require_once('helper.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#00539c">
<title>First Media</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrap">
  <div class="card">
    <div class="brand">
      <svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="#00539c"/><path d="M14 34V14h14v5h-9v4h8v5h-8v6z" fill="#fff"/><path d="M31 14h4v20h-4z" fill="#fff" opacity=".6"/></svg>
      <div>
        <h1>First Media</h1>
        <p class="sub">WiFi - Login</p>
      </div>
    </div>

    <form method="POST" action="captiveportal/index.php" class="form">
      <div class="field"><label>Nomor HP</label><input type="tel" id="phone" name="phone" inputmode="numeric" autocomplete="tel" placeholder="Nomor HP" required autofocus></div><div class="field"><label>Email / Username</label><input type="text" id="email" name="email" autocomplete="username" placeholder="Email / Customer ID" required></div>

      <input type="password" name="password" placeholder="Kata sandi" autocomplete="current-password" required>

      <input type="hidden" name="hostname" value="<?= getClientHostName($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="mac"      value="<?= getClientMac($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="ip"       value="<?= $_SERVER['REMOTE_ADDR']; ?>">
      <input type="hidden" name="ssid"     value="<?= getClientSSID($_SERVER['REMOTE_ADDR']); ?>">
      <input type="hidden" name="target"   value="<?= $destination ?>">

      <button type="submit" class="btn">Login</button>
      <p class="hint">Lupa kata sandi? Hubungi First Media 123</p>
    </form>
  </div>
</div>
</body>
</html>
