# Evil Portals Indonesia — WifiPineapple Mk7

Koleksi evil portal captive untuk modul **Evil Portal** di WiFi Pineapple Mk7,
branding khusus provider internet Indonesia.

## Portal yang tersedia (15)

| # | Folder | Provider | Form |
|---|--------|----------|------|
| 1 | `portals/indihome-login` | IndiHome (Telkom) | Nomor HP |
| 2 | `portals/telkomsel-login` | Telkomsel / byu | Nomor HP |
| 3 | `portals/xl-axiata-login` | XL Axiata / XL Home | Nomor HP |
| 4 | `portals/indosat-login` | Indosat Ooredoo / dompetku | Nomor HP |
| 5 | `portals/tri-login` | Tri (3) / Always ON | Nomor HP |
| 6 | `portals/smartfren-login` | Smartfren / OTSA | Nomor HP |
| 7 | `portals/biznet-login` | Biznet Homes | Email |
| 8 | `portals/myrepublic-login` | MyRepublic | Email + HP |
| 9 | `portals/firstmedia-login` | First Media | Email + HP |
| 10 | `portals/iconnet-login` | ICONNET (PLN) | Email + meter |
| 11 | `portals/cbn-login` | CBN Fiber | Nomor HP / ID |
| 12 | `portals/mncplay-login` | MNC Play | Email + HP |
| 13 | `portals/neta-login` | NPNNeta / Medium | Nomor HP |
| 14 | `portals/link11-login` | Link11 (Lintasarta) | Email + ID |
| 15 | `portals/starlink-login` | Starlink | Email |

Semua portal mengikuti struktur Evil Portal Mk7 yang sama dengan portal bawaan repo:

- `index.php` — halaman login (Bahasa Indonesia, brand color asli tiap provider,
  icon/logo brand provider sebagai inline SVG — bebas lisensi & offline-safe,
  TANPA warning banner; field identitas `autofocus`, password `required`)
- `MyPortal.php` — capture POST (`phone`, `email`, `password`, `hostname`, `mac`,
  `ip`, `ssid`, `target`) ke `.logs` + trigger `notify` di web UI Pineapple
- `helper.php` — `getClientMac()` / `getClientSSID()` / `getClientHostName()`
- `<slug>-login.ep` — manifest `{"name":"<slug>-login","type":"basic"}`
- `.enable` / `.disable` — hook bash activate/deactivate
- `assets/css/style.css` — styling mobile-first

## Cara deploy ke Pineapple Mk7

Install modul Evil Portal dulu (Modules -> Manage Modules -> Get Modules from
Hak5 Community Repositories -> Evil Portal).

Copy portal yang diinginkan (Tetra: `/root/portals/`, Nano: `/sd/portals/`):

    scp -r portals/indihome-login root@172.16.42.1:/root/portals/
    scp -r portals/telkomsel-login root@172.16.42.1:/root/portals/
    # atau semua sekaligus:
    scp -r portals/*-login root@172.16.42.1:/root/portals/

Alternatif via FileZilla: host `sftp://172.16.42.1`, user `root`,
password `lamepassword`, port `22`.

Lalu di web UI Pineapple: Modules -> Evil Portal -> start -> pilih portal.
Kredensial yang tertangkap muncul sebagai notifikasi di web UI, dan log ada di
Modules -> Evil Portal -> Logs -> View (file `.logs` di folder portal).

## Catatan desain

- Field `ssid` di-hidden pakai `getClientSSID()` (baca dari pineap.log) supaya
  portal nge-render nama SSID korban — persis pola portal `wifi-access` bawaan.
- Logo/icon tiap provider digambar sebagai inline SVG (brand mark disederhanakan,
  bukan raster trademark) — bebas lisensi, tidak fetch aset eksternal, penting
  untuk captive portal yang offline.
- Tanpa warning banner (berbeda dari konvensi repo induk) — desain fokus ke
  konversi: identitas autofocus, password required, hint "Lupa kata sandi?"
  meniru portal asli.
- Semua form submit ke `captiveportal/index.php` (kontrak Evil Portal Mk7).
- `php -l` clean untuk semua `index.php` + `MyPortal.php`; render diuji via PHP
  CLI dengan env mock (15/15 form OK, HTML closed).

## Lisensi

GNU GPL v3 (mengikuti repo induk).