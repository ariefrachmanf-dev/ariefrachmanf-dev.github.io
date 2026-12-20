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
- Bonus per admin melalui kode/link `?ref=ADM01` dan seterusnya; dihitung dari tamu check-in.
- Daftar tamu, CSV, laporan harian, template WhatsApp termasuk info grup admin.
- Pengaturan usaha, titik temu, toleransi DP hangus, bonus, unit, harga, dan admin.

## Batas jujur

- Data tersimpan di `localStorage` perangkat/browser ini saja.
- Belum ada payment gateway, WhatsApp API resmi, OTP, login server, atau database bersama.
- Booking dari perangkat tamu tidak otomatis sinkron ke perangkat admin; ringkasan dikirim via WhatsApp.
- Harga Primovia tidak diubah: Pilot Otomatisasi Rp500.000/14 hari,
  Website Starter mulai Rp1.500.000, Website + Otomatisasi Rp5.900.000 + Rp750.000/bulan.
- Hanya untuk pengelola resmi/berizin yang mencatat identitas tamu dan mematuhi aturan gedung.
