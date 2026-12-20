# CRS Room — Demo Transit Apartemen by Primovia

CRS Room adalah nama demo dua tampilan untuk broker/pengelola transit apartemen resmi di Depok.
Tampilan memakai bahasa desain yang sama persis dengan company profile Arunika Karya (demo Primovia):
paper hangat #f6f1e8, ink #1d1a16, clay #a84a24, olive #5c6650, garis #ddd2c2,
kartu #fffaf2, Georgia serif editorial, kicker berjarak, section lega, header blur paper,
tombol radius 6px, footer blok ink, plus mode gelap hangat Arunika (terang/gelap).
Data contoh fiktif, bukan usaha atau klien nyata.
Pola UI/UX diambil dari riset lodging/booking pemenang penghargaan
(Awwwards, CSS Design Awards, Webby, FWA, Baymard): booking satu klik dari
layar pertama, sticky booking bar mobile, harga transparan sejak hero,
katalog kamar terbanding + filter, alur berlangkah, motion tenang,
aksesibilitas. Laporan lengkap: RISET-UIUX-CRS-ROOM.md di folder proyek.

## Tampilan pengguna

- Company profile, fasilitas, galeri placeholder, katalog unit dan paket 3/6/12/24 jam.
- Booking dengan pilihan DP, lunas, bayar di tempat, atau tanya dulu.
- Hold sementara anti booking fiktif/spam, anti double-booking, saringan kelengkapan tamu.
- Tiket digital: kode booking, titik temu tetap, patokan, tombol Maps, admin penjemput,
  status berangkat/sudah sampai, chat WhatsApp dan arahan share live location sementara bila nyasar.
- KTP fisik asli diserahkan ke satpam. Foto KTP tidak diunggah atau disimpan di website.

## Tampilan admin

- Masuk dengan PIN demo `1234`. PIN hanya penghalang tampilan, bukan keamanan server.
- Dashboard okupansi dan jadwal unit.
- Booking/hold/kedaluwarsa, DP lunas, ketemu/antar, KTP ke satpam, check-in/out,
  tidak datang sehingga DP hangus.
- Pembukuan 30 hari: pemasukan kamar, DP diterima, pelunasan, DP hangus,
  sewa bulanan ke pemilik unit, bonus admin, untung bersih demo.
- Bonus karyawan diatur Owner di tab Kinerja/Pengaturan: jumlah per tamu check-in, per karyawan per bulan, dan hari raya (nama, tanggal, nominal), termasuk jumlah khusus per karyawan. Bonus per tamu melalui kode/link `?ref=ADM01`; hari raya masuk hitungan 30 hari bila tanggalnya sudah lewat dalam 30 hari terakhir.
- Daftar tamu, CSV, laporan harian, template WhatsApp termasuk info grup admin.
- Pengaturan usaha, titik temu, toleransi DP hangus, bonus, unit, harga, dan admin.

## Batas jujur

- Data tersimpan di `localStorage` perangkat/browser ini saja.
- Belum ada payment gateway, WhatsApp API resmi, OTP, login server, atau database bersama.
- Booking dari perangkat tamu tidak otomatis sinkron ke perangkat admin; ringkasan dikirim via WhatsApp.
- Harga Primovia tidak diubah: Pilot Otomatisasi Rp500.000/14 hari,
  Website Starter mulai Rp1.500.000, Website + Otomatisasi Rp5.900.000 + Rp750.000/bulan.
- Hanya untuk pengelola resmi/berizin yang mencatat identitas tamu dan mematuhi aturan gedung.

## Operasi dari HP (mobile-first)

Kebanyakan tamu/admin membuka dari HP, jadi tampilan 360–430px dibuat
mobile-first tanpa mengubah token Arunika Karya dan logika fitur:
target sentuh minimal 48–58px, tombol utama besar selebar layar di zona
jempol, sticky booking bar bawah dengan padding bawah agar tidak menutupi
konten, form satu kolom label di atas field, font input 16px (iOS tidak
zoom otomatis), paket jam sebagai chip besar yang tersinkron dengan pilihan
paket, katalog kamar kartu vertikal dengan harga/status/tombol Pilih jelas,
penanda langkah 1-2-3 booking melekat di atas form, header ringkas,
navigasi tampilan selebar layar, tanpa scroll horizontal. Di admin, aksi
booking (DP lunas, ketemu/antar, KTP ke satpam, check-in/out, tidak
datang/DP hangus, batal, template WA) jadi tombol besar bertumpuk, dan
tabel daftar tamu/bonus berubah menjadi kartu baris berlabel di HP.
Dialog PIN admin tampil sebagai lembar bawah yang mudah dijangkau jempol.

## Tentang CRS Room

CRS diambil dari nama tiga bersaudara: Cynthia, Raynaldi, dan Satria.
Usaha ini peninggalan ayah mereka, diteruskan untuk usaha mereka bertiga.
Cerita singkat ini tampil di bagian "Tentang CRS Room" dan footer
(Cynthia · Raynaldi · Satria), tanpa detail karangan lain.

Teks tampilan tamu disederhanakan (header satu baris: CRS ROOM + badge
DEMO + tombol Tamu/Admin + toggle terang/gelap ringkas; hero judul pendek,
harga satu baris, maksimal 3 chip; section, form, dan FAQ ringkas).
PIN demo hanya disebut kecil di dialog admin.

## Data contoh dari Google Maps (20 Des 2026)

Tautan persis dari Arief: https://share.google/LnOdYE7AelOC11ROo
Listing publik: **crs room_id Apartemen Margonda Residence 3 depok**,
Jl. Margonda Raya No.Kav. 88, Kemiri Muka, Kecamatan Beji, Kota Depok,
Jawa Barat 16423 (belakang D'Mall), telepon/WA publik +62 857-1949-4023,
rating 5,0 dari 9 ulasan online (tampil pada listing magicpin yang
terhubung ke data Google), Instagram @crsroom_id menyebut staycation di
Margonda Residence 3 belakang D'Mall dengan fasilitas full, Facebook
Crs Room menyebut akses 24 jam dan sewa harian. Koordinat listing dipakai
untuk tombol rute Maps. Fasilitas gedung (akses 24 jam, belakang D'Mall,
kolam renang, keamanan 24 jam, access card, laundry, ATM center) dari
listing publik Margonda Residence 3.

BELUM TERVerifikasi dari listing CRS Room: harga/tipe kamar khusus CRS,
jam operasional lengkap per hari, dan foto. Harga kamar di demo tetap
contoh fiktif. Foto listing tampil di magicpin
(https://img.magicpin.com/lh3/lZ8KprQ4e8SYKJvbjjXPJYJhbYzUfPLno7Kr0FLRhpYqpg7s5licEsLP_XaRSyIpgezMydYvtYxwo22AgW5VBgGZRw)
tetapi tidak diunduh/rehost karena hak pakai tidak jelas; galeri tetap
placeholder berlabel dengan tautan share.google di atas.

## Perbaikan overflow HP + foto galeri (20 Des 2026 malam)

Screenshot HP Arief menunjukkan halaman bisa digeser kiri-kanan dan galeri
masih placeholder. Akar overflow: honeypot anti-spam `.hp{left:-9999px}`
tanpa ancestor berposisi memperluas area gulir ke kiri; ditambah grid `1fr`
tanpa `minmax(0,…)`, anak flex/grid tanpa `min-width:0`, dan header mobile
yang anaknya tidak boleh menyusut. Perbaikan: honeypot jadi kotak 1px
ter-clip, `html,body{overflow-x:clip;max-width:100%}` di semua ukuran,
semua grid `minmax(0,1fr)`, anak grid/flex `min-width:0`, sticky booking
bar `max-width:calc(100vw - 24px)`, kata panjang `overflow-wrap:break-word`.

Galeri sekarang tayang: foto pertama dari listing CRS Room di Google Maps
(URL img.magicpin.com/lh3/… yang tercatat di atas, hotlink dengan label
"Foto listing Google Maps · DEMO contoh", tidak diunduh/rehost), tiga foto
berikutnya foto contoh apartemen Unsplash (photo-1522708323590-d24dbb6b0267,
photo-1595526114035-0d45ed16cfbf, photo-1620626011761-996317b8d101) berlabel
jelas "Foto contoh (Unsplash), bukan CRS Room". Semua `loading=lazy`,
`aspect-ratio:4/3`, alt text, fallback "Foto belum termuat" bila gagal.

## Seni lukisan + Golden Ratio (20 Des 2026 malam)

Atas permintaan Arief, demo CRS Room diubah jadi komposisi seni lukisan /
katalog pameran, bukan website biasa, dengan golden ratio phi = 1,618 di
keseluruhan halaman. Token warna Arunika Karya (paper/clay/olive/ink)
tetap, fitur booking/admin dan kemudahan HP tidak diubah.

Token golden ratio yang dipakai:
- Skala tipografi modular phi: 10 / 16 / 26 / 42 / 68 / 110 px
  (kicker 10, teks 16, lead/judul kecil 26, judul section 42,
  judul besar 68, judul hero sampai 110).
- Spacing Fibonacci: 8 / 13 / 21 / 34 / 55 / 89 px
  (--s1..--s6; ritme section 89 desktop, 55 mobile).
- Kolom 61,8% / 38,2%: hero foto dominan 61,8% vs teks 38,2%,
  langkah, katalog kamar, form reservasi, dan galeri memakai
  proporsi yang sama.
- Foto aspect-ratio 1,618/1, object-fit cover: foto listing CRS Room
  jadi lukisan hero besar berbingkai mat + caption katalog; galeri
  asimetris satu karya dominan (karya-1, span 2 baris desktop,
  selebar layar di HP) + foto pendamping, karya-3 digeser turun 21px
  di desktop untuk ritme editorial.
- Rasa galeri seni: whitespace lega, judul Georgia serif besar,
  nomor karya/section "No. 01 ·" pada kicker, garis halus, bingkai
  foto radius 2px + bayangan lembut, caption kecil huruf berjarak,
  motion pelan senyap (mati di prefers-reduced-motion).
- HP tetap: tanpa overflow horizontal, tombol besar zona jempol,
  sticky booking, form ringkas; foto hero/galeri besar selebar layar.

## Foto CRS Room + logo (20 Des 2026 malam)

Arief mengirim 8 foto CRS Room + logo. Foto disimpan di `img/`
(kamar-biru, studio-oranye, gedung, kamar-mandi, kamar-motif,
studio-krem, kamar-balkon, kamar-hitam; maks lebar 1600px, JPEG
kualitas 82) dan menggantikan foto listing/Unsplash sebelumnya:
hero lukisan besar memakai kamar biru lukisan kuda putih, galeri
golden-ratio asimetris memakai kedelapan foto, katalog kamar memakai
foto studio oranye / studio krem / kamar balkon. Caption jujur
"Foto CRS Room · DEMO contoh". Galeri lama yang tersimpan di
localStorage perangkat otomatis dimigrasi ke foto baru.

Logo CRS Room (huruf C hijau dengan awan batik mega mendung di
lingkaran putih, dari Arief) disimpan `img/logo-crs.jpg` (crop
persegi tengah 512px, desain tidak diubah), tampil bulat di header
di samping CRS ROOM, di footer, dan sebagai favicon/apple-touch-icon.

Catatan teknis push: connector GitHub snapshot hanya menerima file
teks UTF-8 (JPEG biner ditolak), jadi foto yang dipush ke repo adalah
bungkus SVG teks `img/*.svg` berisi data URI JPEG yang sama
(lebar maks 1200px, kualitas 76); file `img/*.jpg` sumber tetap ada
di folder proyek lokal. Di browser foto tampil normal sebagai gambar.

## Perapihan 20 Des 2026 (screenshot HP)
- Logo CRS dipotong tepat lingkaran putihnya dari foto logo (512x512, sudut transparan), tampil bulat penuh di header/footer/favicon.
- Header mobile satu baris muat 360px; kartu kamar sama rata selebar layar; form reservasi label di atas input; footer bertumpuk tombol Admin ukuran normal.
- Fasilitas dari poster CRS Fasilitas (6 Maret 2025): full furnished, FREE WiFi, FREE kopi gula & teh, TV Android Netflix & YouTube, handuk & sabun, peralatan makan, air mineral, kulkas & kompor; kontak Adm 1 0812-8275-9493 dan Adm 2 0857-1949-4023.

## Desktop rapi + pintasan sosmed + aksen hijau logo (20 Des 2026 malam)
- Desktop >1020px: container maks 1240px di tengah (konten 1172px sejajar
  header/footer), hero teks 38,2% + lukisan foto dominan 61,8%, langkah 2x2
  rata, galeri asimetris 61,8/38,2 sejajar tanpa geser, kartu kamar 3 kolom
  sejajar sama rata (foto aspect phi, tombol sejajar bawah), form reservasi
  dua kolom label-input maks 1000px, FAQ maks 880px, footer grid
  61,8/38,2 dengan aksi+sosmed rata kanan, spacing Fibonacci, tanpa
  overflow horizontal, baris teks dibatasi 65ch.
- Pintasan sosmed (ikon SVG, label aksesibel, target _blank rel noopener):
  Instagram @crsroom_id https://www.instagram.com/crsroom_id/ ,
  WhatsApp Adm 2 https://wa.me/6285719494023 dan Adm 1
  https://wa.me/6281282759493 , Facebook Crs Room — URL persis halaman
  Facebook BELUM TERVerifikasi (tidak ada di README/pencarian publik),
  sementara memakai tautan pencarian
  https://www.facebook.com/search/top?q=Crs%20Room%20Margonda%20Residence%203%20Depok
  ganti bila Arief memberi URL persisnya. Penempatan: ikon kecil di header
  desktop saja, pil berlabel di bagian Fasilitas/kontak, ikon di footer;
  mobile header tetap ringkas (sosmed di kontak + footer).
- Warna aksen hijau logo CRS: sampel piksel logo-crs.png, hijau dominan
  #406030 (median piksel hijau #456035). Aksen clay diganti hijau ini di
  tombol utama, kicker, harga aksen, chip/filter aktif, tautan hover,
  fokus, badge, gradien hero. Tema 3 warna: hijau logo #406030 + paper
  #f6f1e8 + ink #1d1a16, gradasi hanya hijau (#5a7350, #cfe0c2; mode gelap
  #a8c69a/#b5d1a6). Kontras AA: putih di atas #406030 = 7,16:1,
  #406030 di atas paper = 6,36:1, di atas kartu #fffaf2 = 6,89:1;
  mode gelap #a8c69a di atas #171310 = 9,86:1.

## Urutan rapi + fasilitas/kontak menarik + palet poster (20 Des 2026 malam)
- Screenshot HP 21.11: Empat langkah zigzag 61,8/38,2 di lebar menengah
  (breakpoint 860px) terlihat berantakan. Sekarang di ≤1020px langkah
  bertumpuk 1 kolom sama rata selebar layar nomor 1-2-3-4 berurutan,
  hero juga 1 kolom; 2x2 rata hanya desktop >1020px. Urutan section
  Hero, Cara pesan (No.01), Fasilitas (02), Galeri (03), Kamar (04),
  Reservasi (05), Aturan (06), Tentang (07), FAQ (08).
- Fasilitas bukan chip pil abu-abu lagi: grid katalog berikon SVG garis
  hijau logo, kelompok Di kamar (8: full furnished, FREE WiFi, FREE kopi
  gula & teh, TV Android Netflix & YouTube, handuk & sabun, peralatan
  makan, air mineral, kulkas & kompor) dan Di gedung (7: akses 24 jam,
  belakang D'Mall, kolam renang, keamanan 24 jam, access card, laundry,
  ATM center). Mobile 2 kolom rata, desktop 4 kolom.
- Hubungi kami jadi kartu besar berikon: Instagram @crsroom_id, Facebook
  Crs Room, WhatsApp Adm 2 (utama, hijau logo penuh), WhatsApp Adm 1;
  mobile 2 kolom rata, desktop sebaris 4 kolom, hover/aktif jelas.
- Palet brand dari poster CRS Room (sampel piksel terukur dari file
  poster Arief): hijau tua #25371f (latar poster), hijau logo #456236
  (kotak CRS ROOM/Start 100K), cokelat tanah #755842, krem #dbd0c6,
  peach #dbceac (swatch bawah poster). Tema: latar krem hangat
  #f6efe1 (tint krem), tombol aksen hijau logo #456236, band
  Fasilitas+Hubungi dan footer hijau tua #25371f teks krem,
  cokelat/peach aksen sekunder kicker/badge/garis/bintang.
  Kontras AA: putih/hijau logo 6,88:1, krem/hijau tua 10,4:1,
  peach/hijau tua 8,17:1, cokelat/paper 5,68:1.
- Poster "Start 100K" + bintang lima: katalog kamar contoh disesuaikan
  mulai Rp100.000 (A102 100rb, A101 110rb, B205 140rb per 3 jam; harga
  lama tersimpan <100rb dimigrasi), hero menampilkan ★★★★★ 5,0 ·
  Mulai Rp100.000 · DEMO contoh. Harga tetap contoh fiktif berlabel DEMO.

## Storytelling, marketing & SEO (20 Des 2026 malam)

Konsep Arief dibungkus halus seperti produk, tidak ditulis mentah:
warisan ayah untuk Cynthia (C), Raynaldi (R), Satria (S) diterjemahkan
jadi rasa hangat rumah/keluarga/pasangan — hero "Pulang sebentar, ke
hangatnya rumah", keunggulan "Hangat seperti rumah / Real picture,
nyaman & bersih / Mulai Rp100.000", bagian Tentang dengan aksara
C-R-S dan penutup puitis singkat, CTA halus Lihat Kamar / Tanya via
WhatsApp. Tanpa klaim/testimoni palsu, label DEMO tetap, kalimat
konsep mentah tidak ditampilkan apa adanya.

SEO teknis: title/description/keywords wajar (staycation Depok,
transit apartemen Margonda, Margonda Residence 3, belakang D'Mall),
canonical, robots, Open Graph + Twitter card gambar absolut, JSON-LD
LodgingBusiness (alamat Kav. 88 Kemiri Muka Beji Depok 16423, geo
listing, telepon Adm 2, priceRange Rp100.000+, rating 5,0 dari 9
ulasan, fasilitas, sameAs Instagram @crsroom_id, hasMap share.google),
heading hierarchy rapi, alt foto deskriptif natural. Tanpa keyword
stuffing. Ejaan nama mengikuti Arief terbaru: Raynaldi.

## Footer rapih seimbang (20 Des 2026 malam)

Footer hijau tua tidak lagi kosong sebelah kanan: tiga kolom — brand
(logo pas, CRS ROOM BY PRIMOVIA, Cynthia · Raynaldi · Satria — hangat
seperti rumah, Margonda Residence 3 Depok), tautan cepat (Kamar,
Galeri, Fasilitas, Reservasi), hubungi kami berikon (Instagram
@crsroom_id, Facebook Crs Room, WhatsApp Adm 1/2). Baris bawah kecil
"Demo by Primovia · data contoh fiktif, tersimpan di perangkat ini"
dengan tombol Admin ukuran normal sejajar kanan. Mobile bertumpuk rata
kiri jarak Fibonacci (560–1020px brand penuh + dua kolom), desktop
grid golden ratio 1,618fr/1fr/1,618fr. Palet poster hijau tua/krem/
peach, kontras AA (krem/hijau tua 10,4:1, peach/hijau tua 8,17:1).
Ejaan Raynaldi di seluruh halaman (screenshot lama masih ejaan lama dari
salinan publik lama).

## Checkbox form + galeri mobile rapih (20 Des 2026 malam)

Checkbox persetujuan reservasi diperbaiki: akar masalahnya aturan
input form width:100% ikut meregangkan kotak centang sehingga teks
terdorong jauh ke kanan. Sekarang kotak centang terkunci 26px di kiri,
teks di samping kanan satu baris flex align-start gap Fibonacci,
target sentuh min 56px. Form mobile label di atas input, jarak
Fibonacci, ringkasan harga rata kanan, tombol Kirim via WhatsApp
hijau logo selebar penuh. Galeri mobile: foto pertama selebar layar
sebagai pembuka, sisanya grid 2 kolom sama rata aspect phi sama,
caption sejajar bawah, gap Fibonacci, tanpa celah kosong (karya-4/8
tidak lagi span di mobile); layar ≤360px 1 kolom. Desktop asimetris
golden ratio tetap dengan figure stretch sejajar.

## Dashboard admin familiar + kelola kamar (20 Des 2026 malam)

Admin muda yang paham Instagram/TikTok/Facebook/Traveloka: dashboard
admin memakai pola aplikasi yang familiar, bukan tabel teknis.
Tab bawah di HP dan tab atas di desktop: **Hari Ini, Pesanan, Kamar,
Uang, Konten** (ikon + kata, badge jumlah yang perlu ditangani di Pesanan).
Pengaturan lewat tombol roda gigi, keluar lewat tombol Keluar.

- **Hari Ini:** ringkasan angka besar kamar kosong, tamu datang hari
  ini, uang masuk hari ini (DP + sisa, deposit tidak dihitung),
  lalu feed kartu tamu yang perlu ditangani.
- **Pesanan:** pencarian besar nama/nomor HP/kode booking, filter
  Hari Ini / Semua Pesanan, kartu seperti feed media sosial (avatar
  inisial, foto kamar, status berwarna + ikon + kata: kuning
  Menunggu DP, hijau DP Sudah Masuk, merah Tamu di Kamar, abu
  Selesai), langkah bernomor, dan **satu tombol hijau utama** per
  kartu (DP Sudah Masuk → Tamu Sudah Datang → KTP Sudah ke Satpam →
  Tamu Masuk Kamar → Tamu Sudah Pulang). Pilihan lain (tambah waktu
  tunggu, batal, tidak datang, kode kamar) di lipatan "Pilihan lain".
  Semua tindakan penting minta konfirmasi sederhana Ya/Batal dan
  diakhiri pesan sukses besar. Pesan WhatsApp siap kirim dibuka
  sebagai lembar bawah seperti media sosial.
- **Kamar:** kartu listing seperti Traveloka (foto, status, tipe,
  lantai, maksimal tamu, deskripsi, fasilitas, jadwal hari ini,
  harga mulai). Tombol besar **+ Tambah Kamar** dan **Edit Kamar**:
  form sederhana nama/nomor, tipe, lantai, maksimal tamu, fasilitas,
  deskripsi, harga 3/6/12/24 jam, sewa bulanan opsional, dan unggah
  foto dari HP dengan pratinjau besar seperti posting Instagram.
  Foto dikompres di perangkat (maks sisi 900px, JPEG, target
  <±420KB) lalu disimpan sebagai data URL di `localStorage` bersama
  konfigurasi kamar; kamar baru/edit langsung tampil di katalog
  tamu. Hapus kamar dengan konfirmasi; kamar dengan pesanan aktif
  tidak bisa dihapus. Validasi bahasa sederhana.
  **Batas jujur DEMO:** foto dan kamar tambahan tersimpan di
  HP/perangkat ini saja, belum otomatis tampil di HP admin lain;
  penyimpanan bersama/backend menyusul paket berbayar. Bila memori
  perangkat penuh, penyimpanan dibatalkan dan admin diberi tahu.
- **Konten:** bagian **Fasilitas** (daftar Di kamar + Di gedung,
  tombol **+ Tambah Fasilitas** dengan nama, pilihan kelompok, dan
  pilihan ikon sederhana; hapus dengan konfirmasi) dan **Galeri**
  (grid foto seperti Instagram, tombol **+ Tambah Foto** unggah dari
  HP dengan pratinjau + caption, hapus foto dengan konfirmasi).
  Perubahan langsung tampil/hilang di halaman tamu. Foto galeri
  dikompres dan disimpan di perangkat ini saja (label DEMO jujur);
  fasilitas tersimpan sebagai nama + kelompok + ikon di
  `localStorage`.
- **Uang:** uang masuk hari ini, ringkasan 30 hari bahasa sederhana,
  kartu bonus admin + salin tautan khusus, daftar tamu, tombol
  **Unduh Laporan** dan **Salin Laporan** (istilah CSV/hold/template
  tidak tampil ke admin).
- Bahasa Indonesia sederhana, tombol utama min 60px, target sentuh
  besar, bantuan "Bingung? Ikuti tombol hijau", palet poster CRS,
  label DEMO, PIN admin, dan logika booking/DP/tiket/bonus/
  pembukuan/anti-spam lama dipertahankan. Tindakan admin mencatat
  waktu DP masuk/datang/KTP/masuk/pulang untuk ringkasan uang
  hari ini; data lama memakai jam mulai sebagai perkiraan.

## Anti berkedip saat scroll (20 Des 2026, 22.01)

Arief melaporkan bagian bawah berkedip-kedip saat scroll ke bawah.
Audit: tidak ada scroll handler/interval. Akar kedip di HP kelas
bawah adalah gabungan (1) reveal section opacity+transform via
IntersectionObserver (isi bawah memudar/bergerak tiap section masuk
layar, dan transform mengacaukan elemen sticky di dalamnya),
(2) `backdrop-filter` blur pada header sticky dan tab bawah admin
yang memaksa repaint besar tiap frame scroll, dan (3) bayangan
sangat besar pada sticky booking bar, galeri, dan band fasilitas.

Perbaikan: reveal scroll dimatikan total (isi tampil diam sejak
awal, observer dihapus), blur dimatikan di mobile dengan latar
solid paper/card, bayangan mobile diperkecil, sticky booking bar
dan tab bawah admin dipromosikan ke layer sendiri
(`translateZ(0)` + `will-change: transform`) agar tetap diam saat
bilah alamat browser muncul/hilang, dan efek hover angkat
dimatikan pada perangkat sentuh. Tampilan akhir dan semua fitur
tidak berubah; `prefers-reduced-motion` tetap dihormati.

## 3 tingkatan akun, jobdesk terpisah (20 Des 2026, 22.05)

Login Admin memilih tingkat akun dulu; nama tingkat + jobdesk singkat
dinyatakan di layar login dan header dashboard. Menu/tab tiap tingkat
hanya jobdesknya, tidak tumpang tindih, dan tindakan di luar jobdesk
ditolak di UI.

- **Tingkat 1 — Karyawan** (PIN contoh DEMO `1111`): operasional tamu,
  kamar, dan konten harian. Tab Hari Ini (termasuk uang masuk hari ini
  sebatas operasional), Pesanan, Kamar (tambah/edit/hapus + foto +
  deskripsi), Konten (fasilitas + galeri). Tidak bisa melihat total
  pembukuan owner, bonus semua karyawan, atau mengubah tampilan web.
- **Tingkat 2 — Owner** (PIN contoh DEMO `2222`): kinerja karyawan,
  pembukuan, bonus, dan hasil tamu, plus operasional ringkas.
  Tab Ringkasan, Kinerja (pesanan, tamu masuk, pendapatan, DP, bonus,
  tidak datang, batal per karyawan 30 hari + hari ini), Pembukuan
  (semua uang 30 hari), Laporan (bonus & hasil tamu tiap karyawan,
  daftar tamu, unduh/salin laporan). Pengaturan usaha + PIN ketiga
  tingkat hanya di Owner. Tidak mengedit tampilan web.
  Karyawan contoh berlabel DEMO: Adm 1 dan Adm 2; angka dihitung dari
  pesanan tercatat per admin pengantar di `localStorage`, tidak
  dikarang di luar data demo.
- **Tingkat 3 — Pengurus Web** (PIN contoh DEMO `3333`): logo, tulisan,
  dan tampilan web tamu, plus pratinjau. Tab Logo & Foto (unggah logo
  baru + foto utama dengan pratinjau), Tulisan (judul hero, lead,
  keunggulan, heading section, cerita kami, footer; pratinjau langsung),
  Tampilan (4 pilihan palet warna sederhana, tampil/sembunyi + urutan
  section naik/turun, tombol kembali ke tampilan awal), Pratinjau.
  Bahasa sederhana, tombol besar, simpan di perangkat ini (DEMO).

PIN contoh wajib diganti owner (ketiganya berbeda) di versi
berbayar/backend. Batas jujur DEMO: hak akses ditegakkan di UI dan
data tersimpan di `localStorage` perangkat ini; akun sungguhan
multi-perangkat menyusul backend.

## Akun per orang + pemulihan tertinggi (20 Des 2026, 22.14)

Sistem akun sekarang **per orang**, bukan PIN bersama per tingkat.
PIN disimpan sebagai **hash sederhana + salt di perangkat demo**
(bukan PIN mentah); akun sungguhan multi-perangkat menyusul backend.

- **Login:** pilih tingkat → pilih nama → masukkan PIN sendiri.
  Akun awal DEMO: Karyawan Adm 1/Adm 2 PIN awal `1111`; Owner
  Cynthia/Raynaldi/Satria PIN awal `2222`; Pengurus Web PIN awal
  `3333`. Semua **wajib ganti PIN saat login pertama** sebelum masuk
  dashboard. Tombol **PIN Saya** di header untuk ganti PIN sendiri.
- **Buat akun tangga:** Pengurus Web → tab **Akun Owner** → buat akun
  Owner (nama + HP + PIN sementara). Owner → tab **Karyawan** → buat
  akun Karyawan (nama + HP + PIN sementara; otomatis dapat kode bonus
  admin). PIN sementara wajib diganti pemiliknya saat login pertama.
- **Lupa PIN:** Owner reset Karyawan (tab Karyawan → Reset PIN);
  Pengurus Web reset Owner (tab Akun Owner → Reset PIN). Sesudah
  reset, orangnya wajib ganti PIN lagi.
- **Nonaktifkan:** Owner menonaktifkan Karyawan (tidak bisa login,
  data pesanan/bonus lama tetap tersimpan); Pengurus Web dapat
  menonaktifkan Owner. Akun bisa diaktifkan lagi.
- **Pengurus Web lupa PIN (tertinggi):** saat setup/login pertama
  Pengurus Web sesudah ganti PIN, sistem membuat **kode cadangan
  sekali pakai** `CRS-XXXX-XXXX-XXXX` yang **hanya ditampilkan
  sekali** untuk dicetak/ditulis dan disimpan **amplop tertutup**
  di tempat aman owner bertiga. Login pemulihan memakai kode itu,
  kode langsung hangus, lalu wajib ganti PIN + membuat kode cadangan
  baru untuk amplop baru. Jangan foto/simpan kode di HP/chat.
- Hak akses ditegakkan di UI sesuai jobdesk; batas jujur DEMO tetap:
  data akun di `localStorage` perangkat ini, backend menyusul.

## Editor visual Pengurus Web (20 Des 2026, 22.18)

Tab **Edit Web** khusus Pengurus Web menampilkan pratinjau asli web tamu
keseluruhan (header, hero, semua section, footer) di dalam halaman admin,
dengan pilihan ukuran **HP / Desktop** dan **Mode Edit / Pratinjau Bersih**
(tanpa garis edit). Mengeditnya seperti edit posting media sosial:

- Ketuk tulisan untuk mengganti langsung di tempat (contenteditable
  terkendali, tempel teks polos saja), tombol **Hapus Tulisan** untuk
  menghilangkan tulisan.
- Ketuk foto untuk memilihnya, lalu **Ganti Gambar** (unggah dari HP,
  dikompres di perangkat) atau **Hapus Gambar**.
- Tombol tambah berkerangka: **+ Judul, + Paragraf, + Tombol WA, + Foto,
  + Kartu Fasilitas, + Bagian Baru**, ditambah ke bagian tujuan yang
  dipilih (atau tombol "+ Tambah di Sini" di bar tiap bagian). Elemen
  tambahan memakai palet poster, tipografi, spacing Fibonacci, dan
  aspect-ratio golden yang sama; layout bebas tidak dibuka sehingga
  admin tidak bisa merusak kerangka web.
- **Hapus Elemen** dengan konfirmasi Ya/Batal (form reservasi dikunci
  agar booking tidak rusak; menyembunyikan section Reservasi tetap bisa
  dari bar section).
- Bar tiap bagian: **↑ Naik / ↓ Turun** urutan section dan
  **Sembunyikan / Tampilkan** section, termasuk bagian baru.
- Perubahan masuk draft dulu: **Terapkan Perubahan** menyimpan ke
  `cfg.tampilan.editVisual` di `localStorage` perangkat ini (DEMO,
  label jujur di UI), **Batal** membuang draft, **Kembali ke Tampilan
  Awal** mengembalikan pratinjau ke tampilan semula sebelum diterapkan.
- Hak akses hanya Pengurus Web; tab tidak tampil dan tindakan edit
  ditolak untuk Karyawan/Owner. Anti-kedip dipertahankan (tanpa reveal
  scroll/animasi editor), SEO/storytelling dasar tidak berubah.

## Editor Pengurus Web sesuai riset (20 Des 2026, 22.34)

Sesuai `riset-pengurus-web.md`: satu pintu **Edit Web** berbasis kartu
tugas (Ganti Foto Utama, Buat Promo, Ubah Tulisan, Atur Galeri,
Logo & Warna, Judul di Google) — tab Logo/Tulisan/Tampilan lama
dihapus agar tidak tumpang tindih. Pratinjau asli ketuk tulisan/foto,
bilah aksi bawah dekat jempol (Ganti/Hapus/Urungkan/Selesai),
**draft tersimpan otomatis** di perangkat + status waktu tersimpan,
**Urungkan/Ulangi** per tindakan, lompat ke bagian, daftar isi
tersembunyi + tampilkan lagi, **Periksa Perubahan** (daftar perubahan
bahasa manusia + pemeriksaan tulisan kosong/foto tanpa caption-alt/
tombol WA/reservasi tersembunyi/SEO), **Terbitkan/Jadwalkan**
(jadwal DEMO perangkat ini, tayang saat halaman dibuka sesudah
waktunya; backend nanti otomatis dari server), **riwayat versi**
10 terakhir + kembalikan ke draft, template promo bertanggal
(otomatis sembunyi sesudah selesai di web tamu), caption/alt foto +
pilih dari galeri, layar **Judul di Google** dengan pratinjau hasil
pencarian dan tautan samakan manual Google Maps/Instagram/Facebook
(tidak diklaim tersinkron otomatis). Kerangka terkunci palet poster/
golden ratio, form reservasi dikunci, hak akses hanya Pengurus Web,
anti-kedip, label DEMO data perangkat.

## Owner gabungan: Pengurus Web jadi Owner (21 Des 2026)

Keputusan Arief: dashboard Owner dipindah ke Pengurus Web dan Pengurus
Web dijadikan Owner, jadi sekarang hanya ada **2 tingkat akun**:

- **Owner**: Ringkasan, Kinerja, Pembukuan, Laporan, **Edit Web**
  (Logo, Hero, No 1–8, Footer; fasilitas No 2 dan galeri No 3 di sini),
  dan tab **Akun** (akun Karyawan + akun Owner lain), plus Pengaturan
  usaha. Semua guard editor web sekarang memeriksa tingkat Owner.
- **Karyawan**: Hari Ini, Pesanan, Kamar (operasional tamu saja).

Migrasi data perangkat: akun tingkat `pengurus` lama otomatis menjadi
`owner` dengan PIN yang sama (nama contoh berubah jadi "Owner (contoh
DEMO)"), dan kode cadangan lama (`pemulihanPengurus`) dipindah ke
`pemulihanOwner` tetap sekali pakai, terikat akun pembuatnya. Akun
Owner tidak bisa menonaktifkan/mereset dirinya sendiri dari tab Akun,
dan Owner aktif terakhir tidak bisa dinonaktifkan. Instalasi baru tidak
lagi membuat akun Pengurus Web/PIN 3333; Cynthia/Raynaldi/Satria adalah
Owner dengan PIN awal DEMO 2222. Draft/terbit Edit Web dan akun masih
DEMO per perangkat, backend bersama menyusul.

## Panel Akun Owner dihapus (21 Des 2026)

Keputusan Arief: bagian **Akun Owner** (daftar akun Owner + form Buat
Akun Owner Baru) dihapus dari tab Akun dashboard Owner. Tab Akun
sekarang hanya mengelola **Akun Karyawan**. Akun Owner yang sudah ada
(Cynthia/Raynaldi/Satria) tetap bisa login seperti biasa; yang hilang
hanya panel pengelolaannya di UI.
