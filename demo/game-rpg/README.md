# Penguasa Makam Arkanum — Prototipe Map RPG 3D

Game RPG 3D original terinspirasi konsep penguasa makam dengan bawahan setia dan reputasi wilayah. Semua nama, map, dan aset dibuat sendiri; tidak memakai nama/aset Overlord.

Tahap ini fokus **cek map dulu**: Makam Arkanum, Desa Luma, Kota Kecil Briven, Hutan Rimbun, sungai + jembatan, jalan, pegunungan, NPC warga, 3 bawahan yang mengikuti, minimap, label lokasi, dan quest pertama 3 tahap.

## Cara main

Buka `index.html` di browser laptop atau HP. Butuh internet untuk memuat Three.js dari CDN jsDelivr.

### PC
- **WASD** — jalan
- **Shift** — lari
- **Spasi** — lompat
- **Drag mouse** — putar kamera
- **Scroll** — zoom kamera
- **F** — interaksi / lanjut quest di penanda emas

### HP
- **Joystick virtual kiri bawah** — jalan
- **Geser layar sisi kanan** — putar kamera
- **LOMPAT** — lompat
- **AKSI** — interaksi / lanjut quest
- **LARI** — tahan untuk lari
- **Multi-touch** — joystick, geser kamera, dan tombol LOMPAT/AKSI/LARI bisa ditekan bersamaan dengan banyak jari; dua jari di area kamera untuk pinch zoom

Quest pertama: Desa Luma → Kota Kecil Briven → kembali ke Makam Arkanum. Reputasi naik tiap tahap.

## Performa mobile
Mode sentuh otomatis: antialias dan shadow dimatikan, pixel ratio dibatasi 1.5, pohon dan petak rumput memakai InstancedMesh. Dunia hidup: pohon bergoyang, air sungai bergerak, awan melayang, burung terbang, kupu-kupu, daun jatuh, asap cerobong, bendera berkibar, lampu dan jendela menyala, NPC/bawahan/pemain beranimasi jalan.

## Tahap berikutnya (belum dibuat)
Level/HP, combat, inventory, toko, skill, boss, save game, dialog bercabang, dungeon.
