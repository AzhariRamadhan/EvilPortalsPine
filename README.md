## Evil Portals WifiPineapple Mk7

![](https://img.shields.io/github/license/claytoncasey01/EvilPortalsPine.svg?style=flat-square)

[Evil Portals](https://github.com/claytoncasey01/EvilPortalsPine) is a collection of portals that can be loaded into the Evil Portal module and can be used for phishing attacks against WiFi clients in order to obtain credentials or infect the victims with malware using the [Hak5](https://hak5.org/) [WiFi Pineapple](https://wifipineapple.com/) MK7. This is an updated version of [Kleos Evil Portals](https://github.com/kbef/evilportals) to work with the Mk7.

This project requires you to install the Evil Portal captive portal module. To install on the Pineapple, go to Modules -> Manage Modules -> Get Modules from Hak5 Community Repositories -> Evil Portal..

---

## 🇮🇩 Evil Portals Indonesia (provider lokal)

Fork ini dilengkapi **15 evil portal captive khusus provider internet / ISP Indonesia**
— fokus ke layanan internet rumahan & hotspot (bukan provider SIM card):
IndiHome, Biznet, MyRepublic, First Media, ICONNET (PLN), CBN Fiber, MNC Play,
NPNNeta, Link11 (Lintasarta), Starlink, serta portal WiFi Seluler
(Telkomsel byu, XL Home, IM3/Indosat, Smartfren, Tri 3).

Desain tiap portal meniru portal login asli provider-nya:

- **Logo asli provider** (`assets/img/logo.png`, konversi dari aset logo publik,
  96px, ringkes ~12 KB) untuk 11 portal; sisanya icon SVG brand mark offline-safe
- **Tanpa banner warning** — halaman terlihat seperti portal captive asli
- **Password-first**: field identitas ter-fokus otomatis (`autofocus`), field
  **kata sandi `required`**, hint "Lupa kata sandi?" — target langsung diajak
  input password, kredensial langsung tertangkap saat submit
- **UI Bahasa Indonesia**, mobile-first, tanpa aset eksternal

### Daftar Portal

| #  | Portal                  | Provider                          | Logo   | Form input              |
|----|-------------------------|-----------------------------------|----------|-------------------------|
| 1  | `indihome-login`        | IndiHome (Telkom)                 | webp→png | Nomor HP          |
| 2  | `telkomsel-login`       | Telkomsel / byu                   | webp→png | Nomor HP          |
| 3  | `xl-axiata-login`       | XL Axiata / XL Home               | webp→png | Nomor HP          |
| 4  | `indosat-login`         | Indosat Ooredoo / dompetku        | webp→png | Nomor HP          |
| 5  | `tri-login`             | Tri (3) / Always ON               | SVG angka 3 | Nomor HP          |
| 6  | `smartfren-login`       | Smartfren / OTSA                  | webp→png | Nomor HP          |
| 7  | `biznet-login`          | Biznet Homes                      | webp→png | Email             |
| 8  | `myrepublic-login`      | MyRepublic                        | webp→png | Email + HP        |
| 9  | `firstmedia-login`      | First Media                       | webp→png | Email + HP        |
| 10 | `iconnet-login`         | ICONNET (PLN)                     | webp→png | Email / nomor meter|
| 11 | `cbn-login`             | CBN Fiber                         | webp→png | Nomor HP / ID    |
| 12 | `mncplay-login`         | MNC Play                          | SVG huruf W | Email + HP        |
| 13 | `neta-login`            | NPNNeta / Medium                  | SVG huruf N | Nomor HP          |
| 14 | `link11-login`          | Link11 (Lintasarta)               | 🔴 double-bar| Email + ID       |
| 15 | `starlink-login`        | Starlink                          | webp→png | Email       |

Detail teknis dan cara deploy: [INDONESIA.md](INDONESIA.md)

### Screenshot Portal Indonesia

Seluruh 15 portal (viewport mobile 390x844, tanpa warning banner):

![Gallery 15 portal Indonesia](docs/screenshots/indonesia-portals-gallery.png)

Per portal (klik untuk ukuran penuh):

<table>
  <tr>
    <td align="center"><a href="docs/screenshots/indihome.png"><img src="docs/screenshots/indihome.png" width="180"/></a><br/><b>IndiHome</b></td>
    <td align="center"><a href="docs/screenshots/telkomsel.png"><img src="docs/screenshots/telkomsel.png" width="180"/></a><br/><b>Telkomsel</b></td>
    <td align="center"><a href="docs/screenshots/xl-axiata.png"><img src="docs/screenshots/xl-axiata.png" width="180"/></a><br/><b>XL Axiata</b></td>
    <td align="center"><a href="docs/screenshots/indosat.png"><img src="docs/screenshots/indosat.png" width="180"/></a><br/><b>Indosat</b></td>
    <td align="center"><a href="docs/screenshots/tri.png"><img src="docs/screenshots/tri.png" width="180"/></a><br/><b>Tri</b></td>
  </tr>
  <tr>
    <td align="center"><a href="docs/screenshots/smartfren.png"><img src="docs/screenshots/smartfren.png" width="180"/></a><br/><b>Smartfren</b></td>
    <td align="center"><a href="docs/screenshots/biznet.png"><img src="docs/screenshots/biznet.png" width="180"/></a><br/><b>Biznet</b></td>
    <td align="center"><a href="docs/screenshots/myrepublic.png"><img src="docs/screenshots/myrepublic.png" width="180"/></a><br/><b>MyRepublic</b></td>
    <td align="center"><a href="docs/screenshots/firstmedia.png"><img src="docs/screenshots/firstmedia.png" width="180"/></a><br/><b>First Media</b></td>
    <td align="center"><a href="docs/screenshots/iconnet.png"><img src="docs/screenshots/iconnet.png" width="180"/></a><br/><b>ICONNET</b></td>
  </tr>
  <tr>
    <td align="center"><a href="docs/screenshots/cbn.png"><img src="docs/screenshots/cbn.png" width="180"/></a><br/><b>CBN Fiber</b></td>
    <td align="center"><a href="docs/screenshots/mncplay.png"><img src="docs/screenshots/mncplay.png" width="180"/></a><br/><b>MNC Play</b></td>
    <td align="center"><a href="docs/screenshots/neta.png"><img src="docs/screenshots/neta.png" width="180"/></a><br/><b>NPNNeta</b></td>
    <td align="center"><a href="docs/screenshots/link11.png"><img src="docs/screenshots/link11.png" width="180"/></a><br/><b>Link11</b></td>
    <td align="center"><a href="docs/screenshots/starlink.png"><img src="docs/screenshots/starlink.png" width="180"/></a><br/><b>Starlink</b></td>
  </tr>
</table>

### Deploy

Copy portal yang diinginkan ke Pineapple (Tetra: `/root/portals/`, Nano: `/sd/portals/`):

    scp -r portals/indihome-login root@172.16.42.1:/root/portals/

Atau semua portal Indonesia sekaligus:

    scp -r portals/*-login root@172.16.42.1:/root/portals/

Lalu di web UI Pineapple: Modules -> Evil Portal -> start -> pilih portal.
Kredensial yang tertangkap (`phone`/`email` + `password` + MAC/IP/SSID/hostname
korban) muncul sebagai notifikasi, dan log lengkap ada di
Modules -> Evil Portal -> Logs -> View.

---

#### Usage

Clone the repository

    git clone https://github.com/claytoncasey01/EvilPortalsPine.git

Change directory to evilportals/portals/

    cd evilportals/portals/

Copy the portals you wish to use on the Tetra at `/root/portals/` or on the Nano at `/sd/portals/`

    scp -r portal-login root@172.16.42.1:/root/portals/

Alternatively you can use [Filezilla](https://filezilla-project.org/) to copy the portals

    Host: sftp://172.16.42.1 Username: root Password: lamepassword Port: 22

Finally on the WiFi Pineapple web interface, start the Evil Portal module and then activate the portal you wish to use.

After gathering credentials, captured data will be shown as a notification on the WiFi Pineapple web interface. Logs are found at Modules > Evil Portal > Logs > View.

---

#### Screenshots

<img src="https://user-images.githubusercontent.com/13497504/88472836-bc7b9780-cf49-11ea-986e-9ff6c05abc01.png" width="200"/> <img src="https://user-images.githubusercontent.com/13497504/34363975-1d4b32ca-eabc-11e7-8532-2105a160c5c1.png" width="200"/> <img src="https://user-images.githubusercontent.com/13497504/34363977-1e8f4ca2-eabc-11e7-885e-e7dbd845e217.png" width="200"/>

<img src="https://user-images.githubusercontent.com/13497504/34363979-1f66e108-eabc-11e7-8dbb-39fa8b22c3a7.png" width="200"/> <img src="https://user-images.githubusercontent.com/13497504/34363982-20258324-eabc-11e7-93e0-b775fa1bcc25.png" width="200"/> <img src="https://user-images.githubusercontent.com/13497504/34366525-bba03dc4-ead7-11e7-8bea-a3fa9ae33ef4.png" width="200"/>

##### Warnings

Portals show a warning that indeed it is a phishing page.

<img src="https://user-images.githubusercontent.com/13497504/88474126-4f223380-cf56-11ea-97fa-64c3e8fdf514.png" width="200">

---

#### License

Evil Portals is distributed under the GNU GENERAL PUBLIC LICENSE v3. See [LICENSE](https://github.com/claytoncasey01/EvilPortalsPine/blob/master/LICENSE) for more information.

#### Disclaimer

- Usage of Evil Portals for attacking infrastructures without prior mutual consistency can be considered as an illegal activity. It is the final user's responsibility to obey all applicable local, state and federal laws. Authors assume no liability and are not responsible for any misuse or damage caused by this program.

---

Some of the portals here are also available for [Wifiphisher](https://github.com/wifiphisher/wifiphisher), available here [wifiphisher/extra-phishing-pages](https://github.com/wifiphisher/extra-phishing-pages)

Credit for the orignial project goes to [Kleo Bercero](https://kbeflo.github.io/)

Evil Portals Indonesia additions: [AzhariRamadhan](https://github.com/AzhariRamadhan)