/* Ruang Klaim — Medical Go
   Panel Input Kode Manual dan AI demo.
   Semua bersifat demo: tidak ada data pasien asli yang dikirim. */
(function () {
    'use strict';

    var csrf = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrf ? csrf.getAttribute('content') : '';

    /* ---------- Panel Input Kode Manual ---------- */
    var codeForm = document.querySelector('[data-code-panel]');
    if (codeForm) {
        var mode = 'ina-cbg';
        var toggle = codeForm.querySelectorAll('[data-mode]');
        var result = codeForm.querySelector('[data-code-result]');
        var input = codeForm.querySelector('[data-code-input]');
        var kindSelect = codeForm.querySelector('[data-code-kind]');

        toggle.forEach(function (btn) {
            btn.addEventListener('click', function () {
                mode = btn.getAttribute('data-mode');
                toggle.forEach(function (b) { b.classList.toggle('active', b === btn); });
                if (input.value.trim()) { check(); }
            });
        });

        codeForm.querySelectorAll('[data-example]').forEach(function (chip) {
            chip.addEventListener('click', function () {
                input.value = chip.getAttribute('data-example');
                kindSelect.value = chip.getAttribute('data-kind') || 'icd10';
                check();
            });
        });

        function localCheck(code, kind) {
            // Cadangan bila endpoint server tidak terjangkau.
            var notes = [], valid, symbol = null;
            if (kind === 'icd10') {
                valid = /^[A-Z][0-9]{2}(\.[0-9A-Z]{1,4})?[†*]?$/u.test(code);
                if (code.endsWith('†')) { symbol = 'dagger'; notes.push('Dagger (†) = etiologi. Wajib berpasangan dengan asterisk (*) manifestasi, dagger ditulis lebih dulu.'); }
                if (code.endsWith('*')) { symbol = 'asterisk'; notes.push('Asterisk (*) = manifestasi. Tidak boleh berdiri sendiri; pasangkan dengan dagger (†).'); }
                if (!valid) { notes.push('Format ICD-10: 1 huruf + 2 angka, contoh J18.9 atau E11.65†. Tanpa spasi.'); }
            } else {
                valid = /^[0-9]{2}(\.[0-9]{1,2})?$/.test(code);
                if (!valid) { notes.push('Format ICD-9-CM: 2 angka, contoh 93.90. Tanpa huruf.'); }
            }
            notes.push(mode === 'idrg'
                ? 'Mode iDRG: pengelompokan mengikuti kaidah iDRG.'
                : 'Mode INA-CBG: diagnosis utama menentukan CBG, sekunder memengaruhi severity level.');
            return { code: code, valid: valid, symbol: symbol, notes: notes,
                     disclaimer: 'Pemeriksaan format saja — kebenaran klinis kode tetap tanggung jawab koder & DPJP.' };
        }

        function render(data) {
            result.className = 'code-result show ' + (data.valid ? 'valid' : 'invalid');
            var title = data.valid
                ? '✓ Format ' + data.code + ' valid' + (data.symbol ? ' (' + data.symbol + ')' : '')
                : '✕ Format "' + data.code + '" belum benar';
            var items = (data.notes || []).map(function (n) { return '<li>' + n + '</li>'; }).join('');
            result.innerHTML = '<strong></strong><ul>' + items + '</ul>' +
                '<p class="disclaimer"></p>';
            result.querySelector('strong').textContent = title;
            result.querySelector('.disclaimer').textContent = data.disclaimer || '';
        }

        function check() {
            var code = input.value.trim().toUpperCase();
            if (!code) { return; }
            fetch(codeForm.getAttribute('data-check-url'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ code: code, kind: kindSelect.value, mode: mode })
            })
                .then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.json(); })
                .then(render)
                .catch(function () { render(localCheck(code, kindSelect.value)); });
        }

        codeForm.addEventListener('submit', function (e) { e.preventDefault(); check(); });
    }

    /* ---------- Manual book: cari bab ---------- */
    var manualCari = document.querySelector('[data-manual-cari]');
    if (manualCari) {
        var manualBab = Array.prototype.slice.call(document.querySelectorAll('[data-manual-bab]'));
        var manualHasil = document.querySelector('[data-manual-hasil]');
        manualCari.addEventListener('input', function () {
            var q = manualCari.value.trim().toLowerCase(), cocok = 0;
            manualBab.forEach(function (bab) {
                var tampil = !q || bab.textContent.toLowerCase().indexOf(q) !== -1;
                bab.style.display = tampil ? '' : 'none';
                if (tampil) { cocok++; if (q) { bab.open = true; } }
            });
            if (manualHasil) {
                manualHasil.textContent = q
                    ? cocok + ' bab memuat "' + manualCari.value.trim() + '". Kosongkan pencarian untuk melihat semua bab.'
                    : '';
            }
        });
    }

    /* ---------- AI demo (simulasi lokal, berlabel demo) ---------- */
    var aiForm = document.querySelector('[data-ai-demo]');
    if (aiForm) {
        var output = aiForm.querySelector('[data-ai-output]');
        aiForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var text = aiForm.querySelector('textarea').value.trim();
            var findings = [];
            if (text.length < 40) {
                findings.push({ warn: true, title: 'Ringkasan terlalu singkat',
                    body: 'Tambahkan keluhan, temuan pemeriksaan, dan tindakan agar pencocokan regulasi bermakna. (Simulasi demo)' });
            } else {
                findings.push({ warn: false, title: 'Struktur berkas terbaca',
                    body: 'Ringkasan memuat unsur klinis yang cukup untuk ditinjau verifikator. (Simulasi demo)' });
            }
            if (!/lab|darah|crp|leukosit|foto|rontgen/i.test(text)) {
                findings.push({ warn: true, title: 'Bukti penunjang belum disebut',
                    body: 'Tidak ditemukan penyebutan hasil laboratorium/penunjang. Bila pemeriksaan dilewati, pastikan alasan dokter tercatat di tahap 03 Keputusan pemeriksaan lab.' });
            }
            if (!/[A-Z][0-9]{2}(\.[0-9]+)?/.test(text)) {
                findings.push({ warn: true, title: 'Kode klasifikasi belum tercantum',
                    body: 'Belum ada kode ICD-10 pada ringkasan. Koder mengunci kode di tahap 07 Pencocokan regulasi; cek formatnya di Panel Input Kode Manual.' });
            }
            findings.push({ warn: false, title: 'Keputusan tetap pada petugas',
                body: 'Temuan AI demo ini hanya penanda untuk ditinjau. Penetapan kelas dan pengajuan klaim dilakukan petugas berwenang, bukan otomatis.' });

            output.innerHTML = '<span class="badge warn">Hasil simulasi demo — bukan penetapan</span>' +
                findings.map(function (f) {
                    return '<div class="ai-finding' + (f.warn ? ' warn' : '') + '"><strong></strong><p></p></div>';
                }).join('');
            output.querySelectorAll('.ai-finding').forEach(function (el, i) {
                el.querySelector('strong').textContent = findings[i].title;
                el.querySelector('p').textContent = findings[i].body;
            });
            output.className = 'ai-output show';
        });
    }
})();

/* ---------- Verifikasi KYC dokumen (tahap 01) ----------
   Foto dokumen -> OCR lokal gratis (Tesseract.js/pdf.js di browser,
   foto tidak dikirim ke layanan AI) -> kolom hasil baca editable ->
   banding live per field -> gerbang valid. Server tetap menegakkan. */
(function () {
    'use strict';
    var form = document.querySelector('[data-kyc-form]');
    if (!form) return;
    var fileEl = form.querySelector('[data-kyc-file]');
    var teksEl = form.querySelector('[data-kyc-teks]');
    var statusEl = form.querySelector('[data-kyc-status]');
    var preview = form.querySelector('[data-kyc-preview]');
    var lanjut = form.querySelector('[data-kyc-lanjut]');
    var gerbang = form.querySelector('[data-kyc-gerbang]');
    /* Mata per kolom: lihat/sembunyi NIK & BPJS, jalan walau data terkunci (tanpa klik Edit). */
    function terapkanSensor(){
        form.querySelectorAll('[data-eye]').forEach(function(btn){
            var el = document.getElementById(btn.getAttribute('data-eye'));
            if (el) el.type = btn.getAttribute('aria-pressed') === 'true' ? 'text' : 'password';});}
    form.querySelectorAll('[data-eye]').forEach(function(btn){
        btn.addEventListener('click', function(){
            var el = document.getElementById(btn.getAttribute('data-eye')); if (!el) return;
            var lihat = el.type === 'password';
            el.type = lihat ? 'text' : 'password';
            btn.setAttribute('aria-pressed', lihat ? 'true' : 'false');
            btn.textContent = lihat ? '🙈' : '👁';
            var nama = btn.getAttribute('data-eye') === 'dok_nik' ? 'NIK' : 'Nomor kartu';
            btn.setAttribute('aria-label', (lihat ? 'Sembunyikan ' : 'Lihat ') + nama);
            btn.title = (lihat ? 'Sembunyikan ' : 'Lihat / sembunyikan ') + nama;});});
    var adaDokumen = !!(statusEl && /^\s*Dokumen( contoh)?( terunggah| terupload)?:/.test(statusEl.textContent));
    var modeEl = form.querySelector('[data-mode-dokumen]');
    var modeNotice = form.querySelector('[data-mode-notice]');
    function modeDokumen(){return modeEl?modeEl.value:'lengkap';}
    function segarkanMode(){
        var m=modeDokumen();
        if(modeNotice){modeNotice.hidden=m==='lengkap';
            modeNotice.innerHTML=m==='umum'
              ?'Mode <b>pasien umum / mandiri</b>: tidak ada BPJS sama sekali, jadi <b>bukan klaim BPJS</b>. Nomor kartu, kepesertaan, rujukan, dan SEP BPJS tidak dipaksakan; berkas tetap lanjut dengan label <b>Umum / non-BPJS</b>.'
              :'Mode <b>KTP saja</b>: nomor kartu BPJS boleh kosong, dicari dari <b>NIK</b>; status kepesertaan juga dicek dari NIK. Demo ini <b>belum terhubung ke BPJS/VClaim</b> — hasil kepesertaan simulasi isian petugas, wajib dicek ke kanal resmi BPJS sebelum SEP diterbitkan.';}}
    if(modeEl)modeEl.addEventListener('change',function(){segarkanMode();render();});
    var BULAN = {januari:1,februari:2,maret:3,april:4,mei:5,juni:6,juli:7,agustus:8,september:9,oktober:10,november:11,desember:12};
    var FIELDS = [
        {key:'nomor_kartu', labels:['nomor kartu','no kartu','nomor peserta bpjs','no peserta','nomor bpjs','bpjs','peserta'], jenis:'nomor', wajib:true},
        {key:'nama_lengkap', labels:['nama lengkap','nama'], jenis:'teks', wajib:true},
        {key:'alamat', labels:['alamat'], jenis:'teks', wajib:true},
        {key:'tanggal_lahir', labels:['tanggal lahir','tgl lahir','lahir'], jenis:'tanggal', wajib:true},
        {key:'nik', labels:['nik','no ktp','nomor ktp'], jenis:'nomor', wajib:true},
        {key:'faskes_tingkat', labels:['faskes tingkat','tingkat faskes'], jenis:'teks', wajib:true},
        {key:'nama_faskes', labels:['nama faskes','fasilitas'], jenis:'teks', wajib:true},
        {key:'tanggal_kunjungan', labels:['tanggal kunjungan','kunjungan'], jenis:'tanggal', wajib:true}
    ];
    function segarkanFaskes(){
        var tingkat = fieldEl('faskes_tingkat'), namaEl = fieldEl('nama_faskes');
        var label = form.querySelector('[data-label-nama-faskes]');
        if (!tingkat || !namaEl) return;
        var t1 = tingkat.value === 'Faskes Tingkat 1';
        namaEl.placeholder = t1 ? 'Nama klinik / puskesmas' : 'Nama rumah sakit';
        if (label) label.textContent = t1 ? 'Nama klinik / puskesmas' : 'Nama rumah sakit';}
    function norm(t){return String(t||'').toLowerCase().replace(/[^a-z0-9]+/g,' ').replace(/\s+/g,' ').trim();}
    function digit(t){return String(t||'').replace(/\D/g,'');}
    function pasien(key){
        /* Referensi pasien tersimpan (satu set field menyatu di layar). */
        var el=fieldEl(key);return el?(el.getAttribute('data-pasien-ref')||''):'';}
    function fieldEl(key){return form.querySelector('[data-kyc-field="'+key+'"]');}
    function varianTanggal(v){
        var out=[norm(v)],m=String(v||'').match(/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/),d,bl,th;
        if(m&&BULAN[m[2].toLowerCase()]){d=+m[1];bl=BULAN[m[2].toLowerCase()];th=m[3];}
        else{var m2=String(v||'').match(/(\d{4})-(\d{1,2})-(\d{1,2})/);
            if(m2){th=m2[1];bl=+m2[2];d=+m2[3];}
            else{var m3=String(v||'').match(/(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})/);if(m3){d=+m3[1];bl=+m3[2];th=m3[3];}}}
        if(d&&bl&&th){var dd=('0'+d).slice(-2),bb=('0'+bl).slice(-2);
            [d+' '+bl+' '+th,dd+' '+bb+' '+th,th+' '+bb+' '+dd].forEach(function(x){if(out.indexOf(x)<0)out.push(x);});}
        return out;}
    function nilaiLabel(teks,labels){
        var baris=String(teks||'').split(/\n+/);
        for(var i=0;i<baris.length;i++){var nb=norm(baris[i]);
            for(var j=0;j<labels.length;j++){
                if(nb.indexOf(labels[j])===0||nb.indexOf(labels[j]+' ')>=0){
                    var sisa=baris[i].replace(/^[^:：\-]*[:：\-]\s*/,'').trim();
                    if(sisa&&norm(sisa)!==nb)return sisa;}}}
        return '';}
    function statusField(pv,teks,labels,jenis){
        if(!String(teks||'').trim())return{status:'belum',dokumen:'—'};
        var nd=' '+norm(teks)+' ',lv=nilaiLabel(teks,labels);
        if(jenis==='tanggal'){
            var ok=varianTanggal(pv).some(function(x){return x&&nd.indexOf(x)>=0;});
            if(ok)return{status:'sama',dokumen:lv||pv};
            return{status:lv?'beda':'belum',dokumen:lv||'tidak terbaca'};}
        if(jenis==='nomor'){
            var pd=digit(pv),tersamar=/[•*]/.test(String(pv));
            var urutan=String(teks).match(/[\d][\d\s.\-•·*]{4,}\d/g)||[];
            for(var i=0;i<urutan.length;i++){var dd=digit(urutan[i]);
                if(dd&&pd&&(dd===pd||dd.indexOf(pd)>=0||(pd.indexOf(dd)>=0&&dd.length>=6)))
                    return{status:'sama',dokumen:urutan[i].trim()};
                if(tersamar&&dd.length>pd.length&&dd.slice(0,4)===pd.slice(0,4)&&dd.slice(-2)===pd.slice(-2))
                    return{status:'sama',dokumen:urutan[i].trim()};}
            if(lv&&digit(lv))return{status:'beda',dokumen:lv};
            return{status:'belum',dokumen:'tidak terbaca'};}
        var np=norm(pv);
        if(np&&nd.indexOf(' '+np+' ')>=0)return{status:'sama',dokumen:lv||pv};
        if(lv)return{status:norm(lv)===np?'sama':'beda',dokumen:lv};
        return{status:'belum',dokumen:'tidak terbaca'};}
    function hasil(f){
        /* Satu set field: cocok dokumen='sama'; terisi tetapi tidak
           terbaca dari dokumen='manual' (terverifikasi petugas, tidak
           menghalangi); dokumen memuat nilai lain='beda'; kosong='belum'. */
        var fv=fieldEl(f.key)?fieldEl(f.key).value.trim():'';
        if(f.key==='nomor_kartu'&&modeDokumen()==='umum')
            return{status:'umum',dokumen:'pasien umum / non-BPJS'};
        if(f.key==='nomor_kartu'&&modeDokumen()==='ktp'&&!fv){
            var nikEl=fieldEl('nik');
            return nikEl&&nikEl.value.trim()
              ?{status:'nik',dokumen:'dicari dari NIK'}
              :{status:'belum',dokumen:'NIK kosong'};}
        if(fv){
            var cocokDok=statusField(fv,teksEl?teksEl.value:'',f.labels,f.jenis);
            if(cocokDok.status==='sama')return{status:'sama',dokumen:fv};
            if(cocokDok.status==='beda')return{status:'beda',dokumen:cocokDok.dokumen};
            return{status:'manual',dokumen:fv};}
        return{status:'belum',dokumen:'tidak terisi'};}
    var editing=false;
    var editBtn=form.querySelector('[data-kyc-edit]');
    var simpanBtn=form.querySelector('[data-kyc-simpan]');
    var kunciStatus=form.querySelector('[data-kyc-kunci-status]');
    var kepEls=form.querySelectorAll('[data-kepesertaan-field]');
    function kepVal(nama){
        var el=form.querySelector('[data-kepesertaan-field="'+nama+'"]');
        return el?String(el.value||'').trim():'';}
    /* Cermin VerifikasiDokumen::nilaiKepesertaan di server. */
    function alasanKepesertaan(dokumenCocok){
        var alasan=[];
        if(modeDokumen()==='umum'){
            if(!dokumenCocok)alasan.push('Ada kolom identitas yang beda dengan dokumen atau belum terisi (atau dokumen belum diunggah).');
            if(!kepVal('poli_tujuan'))alasan.push('Poli tujuan belum diisi.');
            if(!kepVal('keluhan_awal'))alasan.push('Keluhan awal belum diisi.');
            return alasan;}
        if(!dokumenCocok)alasan.push('Ada kolom yang beda dengan dokumen atau belum terisi (atau dokumen belum diunggah).');
        var status=kepVal('status_kepesertaan');
        if(status==='Tidak aktif')alasan.push(modeDokumen()==='ktp'?'Kepesertaan tidak aktif (dicek dari NIK).':'Kepesertaan tidak aktif.');
        else if(status!=='Aktif')alasan.push(modeDokumen()==='ktp'
            ?'Status kepesertaan dari NIK belum diketahui — cek NIK ke kanal resmi BPJS (demo belum terhubung).'
            :'Status kepesertaan belum diketahui.');
        var bulan=parseInt(kepVal('tunggakan_bulan'),10)||0,tunggakan=kepVal('tunggakan');
        if(tunggakan==='Ada tunggakan')
            alasan.push('Ada tunggakan iuran'+(bulan>0?' selama '+bulan+' bulan':'')+'.');
        else if(tunggakan!=='Tidak ada tunggakan')alasan.push('Status tunggakan belum diketahui.');
        else if(bulan>0)alasan.push('Tunggakan tercatat '+bulan+' bulan, tetapi statusnya \'Tidak ada tunggakan\' — betulkan salah satunya.');
        var rujukan=kepVal('status_rujukan');
        if(rujukan==='Ada tapi tidak sesuai')alasan.push('Rujukan ada, tetapi tidak sesuai.');
        else if(rujukan==='Tidak ada')alasan.push('Tidak ada rujukan.');
        else if(rujukan==='Ada & sesuai'){
            if(!kepVal('nomor_rujukan'))alasan.push('Nomor rujukan belum terisi.');
            if(!kepVal('asal_rujukan'))alasan.push('Asal rujukan belum terisi.');}
        else if(rujukan!=='Tidak perlu — IGD/emergensi')alasan.push('Status rujukan belum diketahui.');
        var sep=kepVal('status_sep');
        if(sep==='Belum terbit')alasan.push('SEP belum terbit.');
        else if(sep==='Bermasalah')alasan.push('SEP bermasalah.');
        else if(sep!=='Sudah terbit')alasan.push('Status SEP belum diketahui.');
        if(!kepVal('nomor_sep'))alasan.push('Nomor SEP belum terisi.');
        if(['Kelas 1','Kelas 2','Kelas 3'].indexOf(kepVal('kelas_rawat'))<0)
            alasan.push('Kelas rawat belum terisi.');
        if(!kepVal('poli_tujuan'))alasan.push('Poli tujuan belum terisi.');
        if(!kepVal('keluhan_awal'))alasan.push('Keluhan awal belum terisi.');
        return alasan;}
    /* Cermin KunjunganDuplikat di server: identitas sama (NIK /
       nomor kartu / nama+tanggal lahir ternormalisasi) DAN (SEP
       sama ATAU tanggal kunjungan + poli sama) = duplikat.
       SEP + tanggal baru = kunjungan berikutnya, boleh lanjut.
       Mode umum tanpa SEP: tanggal + poli saja. Registri sidik
       kunjungan terkirim datang dari sesi server. */
    function escHtml(t){return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
    function tanggalKanonik(v){
        v=String(v||'').trim(); if(!v)return '';
        var m=v.match(/(\d{1,2})\s+([A-Za-z]+)\.?\s+(\d{4})/),d,bl,th;
        if(m&&BULAN[m[2].toLowerCase()]){d=+m[1];bl=BULAN[m[2].toLowerCase()];th=+m[3];}
        else{var m2=v.match(/(\d{4})-(\d{1,2})-(\d{1,2})/);
            if(m2){th=+m2[1];bl=+m2[2];d=+m2[3];}
            else{var m3=v.match(/(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})/);
                if(m3){d=+m3[1];bl=+m3[2];th=+m3[3];}}}
        if(d&&bl&&th&&bl>=1&&bl<=12&&d>=1&&d<=31)
            return th+'-'+('0'+bl).slice(-2)+'-'+('0'+d).slice(-2);
        return norm(v);}
    function normPoli(v){return norm(v).replace(/^(poli|unit)\s+/,'').trim();}
    function normSep(v){return String(v||'').toUpperCase().replace(/[^A-Z0-9]/g,'');}
    var kunjunganTerkirim=[];
    try{kunjunganTerkirim=JSON.parse(form.getAttribute('data-kunjungan-terkirim')||'[]')||[];}
    catch(e){kunjunganTerkirim=[];}
    function pesanDuplikat(){
        if(!kunjunganTerkirim.length)return '';
        function fv(key){var el=fieldEl(key);return el?String(el.value||'').trim():'';}
        var nama=norm(fv('nama_lengkap')),lahir=tanggalKanonik(fv('tanggal_lahir'));
        var kandidat={
            nik:digit(fv('nik')),kartu:digit(fv('nomor_kartu')),
            nama_lahir:(nama&&lahir)?nama+'|'+lahir:'',
            sep:modeDokumen()==='umum'?'':normSep(kepVal('nomor_sep')),
            tanggal:tanggalKanonik(fv('tanggal_kunjungan')),
            poli:normPoli(kepVal('poli_tujuan'))};
        for(var i=0;i<kunjunganTerkirim.length;i++){
            var t=kunjunganTerkirim[i]||{};
            var identitas=(kandidat.nik.length>=6&&kandidat.nik===t.nik)||
                (kandidat.kartu.length>=4&&kandidat.kartu===t.kartu)||
                (!!kandidat.nama_lahir&&kandidat.nama_lahir===t.nama_lahir);
            if(!identitas)continue;
            if(kandidat.sep&&kandidat.sep===t.sep)
                return 'Kunjungan duplikat — pasien ini sudah terkirim dari tahap 01'+
                    (t.sep_tampil?' dengan nomor SEP yang sama ('+t.sep_tampil+')':' dengan nomor SEP yang sama')+
                    '. Pengiriman ulang diblokir agar tidak terjadi duplikat/spam. '+
                    'Pasien yang sama boleh kembali pada kunjungan berikutnya '+
                    '(penyakit yang sama pun boleh) dengan SEP baru dan tanggal kunjungan baru.';
            if(kandidat.tanggal&&kandidat.tanggal===t.tanggal&&kandidat.poli&&kandidat.poli===t.poli)
                return 'Kunjungan duplikat — pasien ini sudah terkirim dari tahap 01'+
                    (t.tanggal_tampil?' untuk tanggal kunjungan '+t.tanggal_tampil:'')+
                    (t.poli_tampil?' di '+t.poli_tampil:'')+
                    '. Pengiriman ulang diblokir agar tidak terjadi duplikat/spam. '+
                    'Pasien yang sama boleh kembali pada kunjungan berikutnya '+
                    '(penyakit yang sama pun boleh) dengan tanggal kunjungan baru'+
                    ' dan SEP baru untuk pasien BPJS.';}
        return '';}
    function setKunci(ed){
        editing=!!ed;
        FIELDS.forEach(function(f){var el=fieldEl(f.key);if(!el)return;
            if(el.tagName==='SELECT')el.disabled=!editing;else el.readOnly=!editing;});
        kepEls.forEach(function(el){
            if(el.tagName==='SELECT')el.disabled=!editing;else el.readOnly=!editing;});
        segarkanFaskes();
        if(editBtn)editBtn.disabled=editing;
        if(simpanBtn)simpanBtn.disabled=!editing;
        if(kunciStatus){kunciStatus.textContent=editing?'✎ Mode edit':'🔒 Terkunci';
            kunciStatus.classList.toggle('editing',editing);
            kunciStatus.title=editing?'Data bisa diubah. Klik Simpan bila sudah pas.':'Klik Edit untuk mengubah data.';}
        terapkanSensor();render();}
    if(editBtn)editBtn.addEventListener('click',function(){
        setKunci(true);var el=fieldEl('nomor_kartu');if(el)el.focus();});
    form.addEventListener('submit',function(){
        /* Select terkunci (disabled) tidak terkirim; buka sesaat agar
           nilai faskes + kepesertaan ikut submit Simpan/serah-terima. */
        form.querySelectorAll('select[disabled]').forEach(function(el){el.disabled=false;});});
    kepEls.forEach(function(el){
        el.addEventListener('input',render);el.addEventListener('change',render);});
    var tingkatEl=fieldEl('faskes_tingkat');
    if(tingkatEl)tingkatEl.addEventListener('change',function(){segarkanFaskes();render();});
    function render(){
        var dokumenCocok=adaDokumen,cocokN=0;
        FIELDS.forEach(function(f,i){
            var r=hasil(f);
            if(r.status==='sama'||r.status==='manual'||r.status==='nik'||r.status==='umum')cocokN++;
            if(f.wajib&&r.status!=='sama'&&r.status!=='manual'&&r.status!=='nik'&&r.status!=='umum')dokumenCocok=false;
            var c=form.querySelector('[data-cocok="'+f.key+'"]');
            if(c){c.className='cocok '+r.status;
                c.textContent=r.status==='sama'?'✓ cocok dengan dokumen':
                r.status==='manual'?'✓ terverifikasi petugas — diisi manual':
                r.status==='nik'?'◐ nomor kartu dicari dari NIK — kepesertaan dicek dari NIK':
                r.status==='umum'?'◐ pasien umum / mandiri — bukan klaim BPJS':
                r.status==='beda'?'✗ beda dengan dokumen':'belum terisi — klik Edit untuk isi manual';}});
        var alasan=alasanKepesertaan(dokumenCocok);
        var dup=pesanDuplikat();
        if(dup)alasan.push(dup);
        var layak=!editing&&alasan.length===0;
        if(lanjut){lanjut.disabled=!layak;
            lanjut.title=layak?'Layak lanjut, serahkan berkas ke Petugas klinis':
                editing?'Terkunci: klik Simpan dulu untuk mengunci data':
                dup?'Terkunci: kunjungan duplikat — sudah terkirim. '+alasan.join(' '):
                'Terkunci: bermasalah sejak awal — '+alasan.join(' ');}
        if(gerbang){var pct=Math.round(cocokN/FIELDS.length*100);
            var daftar=alasan.length?'<ul class="alasan-list">'+
                alasan.map(function(a){return '<li>'+escHtml(a)+'</li>';}).join('')+'</ul>':'';
            gerbang.innerHTML='<div class="notice'+(layak?'':' warn')+'"><span class="gate-ico" aria-hidden="true">'+
            (editing?'✎':layak?'✓':'✗')+'</span><div style="flex:1;min-width:0"><strong>'+
            (editing?'Mode edit':layak?(modeDokumen()==='umum'?'✓ Layak lanjut sebagai pasien umum / mandiri — bukan klaim BPJS':'✓ Layak lanjut'):dup?'✗ Kunjungan duplikat — sudah terkirim':'✗ Bermasalah sejak awal')+'</strong> <span class="gate-count">'+
            cocokN+' dari '+FIELDS.length+' kolom terverifikasi</span><p>'+
            (editing?'Ubah data pasien dan kepesertaan &amp; kunjungan sampai pas, lalu klik Simpan untuk mengunci lagi.'+
                (alasan.length?' Masih bermasalah:':''):
             layak?(modeDokumen()==='umum'
                ?'Identitas terverifikasi. Kepesertaan, rujukan, dan SEP BPJS tidak dipaksakan untuk pasien umum; berkas berlabel Umum / non-BPJS.'
                :'Data cocok dengan dokumen atau terverifikasi petugas, kepesertaan aktif tanpa tunggakan, rujukan sesuai/tidak perlu, dan SEP sudah terbit. Silakan Verifikasi &amp; lanjut ke petugas klinis.'):
             dup?'Kunjungan yang sama tidak bisa dikirim dua kali. Pasien yang sama boleh kembali pada kunjungan berikutnya dengan SEP dan tanggal kunjungan baru:':
                'Berkas belum bisa diserahkan ke tahap berikutnya. Betulkan lewat Edit lalu Simpan:')+
            '</p>'+(layak?'':daftar)+
            '<div class="gate-progress" role="progressbar" aria-valuemin="0" aria-valuemax="'+FIELDS.length+
            '" aria-valuenow="'+cocokN+'" aria-label="Kolom terverifikasi"><i style="width:'+pct+'%"></i></div></div></div>';}
        return layak;}
    function ambilFieldsDariTeks(){
        FIELDS.forEach(function(f){
            var v=nilaiLabel(teksEl?teksEl.value:'',f.labels);
            if(f.key==='faskes_tingkat'&&v)
                v=/2|lanjutan|fkrtl/i.test(v)?'Faskes Tingkat 2':'Faskes Tingkat 1';
            var el=fieldEl(f.key);
            if(v&&el)el.value=v;});
        segarkanFaskes();}
    FIELDS.forEach(function(f){
        var el=fieldEl(f.key);
        if(el)el.addEventListener('input',render);});
    function muatScript(src){return new Promise(function(res,rej){
        var sc=document.createElement('script');sc.src=src;sc.onload=res;sc.onerror=rej;
        document.head.appendChild(sc);});}
    if(fileEl)fileEl.addEventListener('change',function(){
        var f=fileEl.files&&fileEl.files[0];if(!f)return;
        if(f.size>5*1024*1024){statusEl.textContent='File terlalu besar (maks 5 MB).';return;}
        adaDokumen=true;
        var selesai=function(teks,pesan){
            if(teks&&teks.trim()){teksEl.value=teks.trim();ambilFieldsDariTeks();}
            statusEl.textContent=pesan;render();};
        if(f.type.indexOf('image/')===0){
            var rd=new FileReader();
            rd.onload=function(){preview.innerHTML='<img alt="Foto dokumen yang diunggah" src="'+rd.result+'">';};
            rd.readAsDataURL(f);
            statusEl.textContent='Membaca tulisan dengan OCR lokal gratis (di browser, foto tidak dikirim)…';
            muatScript('https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js')
                .then(function(){return window.Tesseract.recognize(f,'ind+eng');})
                .then(function(r){var t=(r&&r.data&&r.data.text)||'';
                    selesai(t,t.trim()?'✓ Data terdeteksi dari '+f.name+'. Klik Edit bila ada yang salah baca, lalu Simpan.':
                        'Tidak ada tulisan terdeteksi. Klik Edit lalu isi data manual, kemudian Simpan.');})
                .catch(function(){selesai('','Pembaca dokumen tidak terjangkau. Preview tetap tampil; klik Edit lalu isi data manual.');});
        }else if(f.type==='application/pdf'||/\.pdf$/i.test(f.name)){
            preview.innerHTML='<p class="sub">PDF terunggah: '+f.name+'</p>';
            statusEl.textContent='Membaca teks PDF di browser…';
            muatScript('https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js')
                .then(function(){window.pdfjsLib.GlobalWorkerOptions.workerSrc='https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                    return f.arrayBuffer();})
                .then(function(buf){return window.pdfjsLib.getDocument({data:buf}).promise;})
                .then(function(pdf){var j=[];
                    for(var i=1;i<=Math.min(pdf.numPages,5);i++)
                        j.push(pdf.getPage(i).then(function(pg){return pg.getTextContent();})
                            .then(function(tc){return tc.items.map(function(it){return it.str;}).join(' ');}));
                    return Promise.all(j);})
                .then(function(b){var t=b.join('\n');
                    selesai(t,t.trim()?'✓ Data terdeteksi dari '+f.name+'. Klik Edit bila perlu, lalu Simpan.':
                        'PDF tanpa teks. Klik Edit lalu isi data manual, kemudian Simpan.');})
                .catch(function(){selesai('','Pembaca PDF tidak terjangkau. Klik Edit lalu isi data manual.');});
        }else{statusEl.textContent='Format tidak didukung. Unggah foto (JPG/PNG) atau PDF.';}
        render();});
    setKunci(form.hasAttribute('data-tahap1-kosong'));
})();

/* Tahap 02 pencatatan klinis awal: Edit/Simpan terkunci pola tahap 01,
   peringatan tanda vital kosong + napas cepat WHO + tarikan dinding
   dada + aturan TKMKB Jatim sejak input (cermin KlinisAwal server). */
(function () {
    'use strict';
    var form = document.querySelector('[data-klinis-form]');
    if (!form) return;
    var LABEL = {
        keluhan_utama:'Keluhan utama', durasi_keluhan:'Durasi keluhan',
        gejala_penyerta:'Gejala penyerta', riwayat_singkat:'Riwayat singkat keluhan',
        riwayat_dahulu_komorbid:'Riwayat penyakit dahulu / komorbid',
        alergi_obat:'Alergi obat', kelompok_umur:'Kelompok umur',
        suhu:'Suhu (°C)', nadi:'Nadi (x/menit)',
        frekuensi_napas:'Frekuensi napas (x/menit)',
        td_sistolik:'Tekanan darah sistolik (mmHg)',
        td_diastolik:'Tekanan darah diastolik (mmHg)',
        spo2:'SpO2 (%)', kesadaran:'Kesadaran',
        tarikan_dinding_dada:'Tarikan dinding dada'};
    var VITAL = ['suhu','nadi','frekuensi_napas','td_sistolik','td_diastolik','spo2','kesadaran'];
    var AMBANG = {'<2 bulan':60,'2-12 bulan':50,'1-5 tahun':40,'>5 tahun (anak)':30,'Dewasa':30};
    var RENTANG = {suhu:[25,45],nadi:[20,300],frekuensi_napas:[1,120],
        td_sistolik:[40,300],td_diastolik:[20,200],spo2:[1,100]};
    var els = form.querySelectorAll('[data-klinis-field]');
    var editBtn = form.querySelector('[data-klinis-edit]');
    var simpanBtn = form.querySelector('[data-klinis-simpan]');
    var kunciStatus = form.querySelector('[data-klinis-kunci-status]');
    var gerbang = form.querySelector('[data-klinis-gerbang]');
    var peringatanEl = form.querySelector('[data-klinis-peringatan]');
    var ambangEl = form.querySelector('[data-klinis-ambang]');
    var lanjut = form.querySelector('[data-klinis-lanjut]');
    var editing = false;
    function el(key){return form.querySelector('[data-klinis-field="'+key+'"]');}
    function val(key){var e=el(key);return e?String(e.value||'').trim():'';}
    function angka(v){var n=parseFloat(String(v||'').replace(',','.'));return isNaN(n)?null:n;}
    function esc(t){return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;');}
    function nilai(){
        var alasan=[], kosong=[], vitalKosong=[], terisi=0, keys=Object.keys(LABEL);
        keys.forEach(function(key){
            if(!val(key)){kosong.push(LABEL[key]);
                alasan.push(key==='keluhan_utama'?'Keluhan utama belum terisi.':LABEL[key]+' belum terisi.');}
            else terisi++;});
        Object.keys(RENTANG).forEach(function(key){
            if(!val(key))return;
            var n=angka(val(key)), r=RENTANG[key];
            if(n===null||n<r[0]||n>r[1])
                alasan.push(LABEL[key]+' harus angka wajar ('+r[0]+'–'+r[1]+').');});
        var sis=angka(val('td_sistolik')), dia=angka(val('td_diastolik'));
        if(sis!==null&&dia!==null&&dia>=sis)
            alasan.push('Tekanan darah diastolik harus lebih kecil dari sistolik.');
        VITAL.forEach(function(key){if(!val(key))vitalKosong.push(LABEL[key]);});
        var kelompok=val('kelompok_umur')||'Dewasa';
        var anak=kelompok!=='Dewasa', ambang=AMBANG[kelompok]||30;
        var napas=angka(val('frekuensi_napas'));
        var napasCepat=napas!==null&&napas>=ambang;
        var tarikan=val('tarikan_dinding_dada')==='Ada';
        var peringatan=[];
        if(vitalKosong.length)
            peringatan.push('⚠ Tanda vital belum lengkap: '+vitalKosong.join(', ')+
                ' masih kosong. Lengkapi sejak awal — tanda vital kosong adalah alasan klaim ditolak.');
        if(anak&&vitalKosong.length)
            peringatan.push('⚠ Aturan TKMKB Jatim: klaim pneumonia anak tanpa tanda vital tidak disetujui. '+
                'Pasien anak ('+kelompok+') dengan tanda vital kosong ('+vitalKosong.join(', ')+
                ') berisiko tidak disetujui — lengkapi sebelum serah-terima.');
        if(napasCepat)
            peringatan.push('⚠ Napas cepat: frekuensi napas '+val('frekuensi_napas')+
                ' x/menit mencapai ambang WHO ≥'+ambang+' x/menit untuk kelompok umur '+
                kelompok+'. Tandai untuk penilaian dokter.');
        if(tarikan)
            peringatan.push('⚠ Tarikan dinding dada ada — tanda bahaya. Tandai untuk penilaian dokter segera.');
        if(napasCepat&&tarikan)
            peringatan.push('⚠ Napas cepat disertai tarikan dinding dada adalah tanda bahaya pneumonia berat — '+
                'pastikan dokter menilainya segera, jangan hanya dicatat.');
        return {lengkap:alasan.length===0,alasan:alasan,terisi:terisi,total:keys.length,
            vitalKosong:vitalKosong,peringatan:peringatan,ambang:ambang,
            napasCepat:napasCepat,tarikan:tarikan};
    }
    function render(){
        var h=nilai();
        /* Peringatan per kolom tanda vital sejak input. */
        VITAL.concat(['tarikan_dinding_dada']).forEach(function(key){
            var w=form.querySelector('[data-klinis-warn="'+key+'"]'); if(!w)return;
            if(!val(key)){w.className='cocok beda';w.textContent='⚠ tanda vital kosong — wajib diisi';}
            else if(key==='frekuensi_napas'&&h.napasCepat){w.className='cocok beda';
                w.textContent='⚠ napas cepat (ambang WHO ≥'+h.ambang+' x/menit)';}
            else if(key==='tarikan_dinding_dada'&&h.tarikan){w.className='cocok beda';
                w.textContent='⚠ tarikan dinding dada — tanda bahaya';}
            else{w.className='cocok';w.textContent='';}});
        if(ambangEl)ambangEl.textContent='Ambang napas cepat WHO kelompok ini: ≥'+h.ambang+' x/menit.';
        if(peringatanEl){
            peringatanEl.hidden=h.peringatan.length===0;
            peringatanEl.innerHTML=h.peringatan.length
                ?'<div class="notice warn" style="margin-top:12px"><strong>Peringatan sejak awal</strong>'+
                 '<ul class="alasan-list">'+h.peringatan.map(function(p){
                     return '<li>'+esc(p)+'</li>';}).join('')+'</ul></div>':'';}
        var layak=!editing&&h.lengkap;
        if(lanjut){lanjut.disabled=!layak;
            lanjut.title=layak?'Lengkap, serahkan berkas ke Dokter pemeriksa':
                editing?'Terkunci: klik Simpan dulu untuk mengunci data':
                'Terkunci: belum lengkap — '+h.alasan.join(' ');}
        if(gerbang){var pct=Math.round(h.terisi/h.total*100);
            gerbang.innerHTML='<div class="notice'+(layak?'':' warn')+'"><span class="gate-ico" aria-hidden="true">'+
            (editing?'✎':layak?'✓':'✗')+'</span><div style="flex:1;min-width:0"><strong>'+
            (editing?'Mode edit':layak?'✓ Lengkap':'✗ Belum lengkap')+'</strong> <span class="gate-count">'+
            h.terisi+' dari '+h.total+' kolom terisi</span><p>'+
            (editing?'Ubah keluhan, riwayat, alergi, dan tanda vital sampai pas, lalu klik Simpan untuk mengunci lagi.'+
                (h.alasan.length?' Masih belum lengkap:':''):
             layak?'Keluhan, riwayat, alergi, dan semua tanda vital terisi. Silakan Simpan &amp; kirim ke dokter.':
                'Berkas belum bisa diserahkan ke dokter. Betulkan lewat Edit lalu Simpan:')+
            '</p>'+(layak?'':'<ul class="alasan-list">'+h.alasan.map(function(a){
                return '<li>'+esc(a)+'</li>';}).join('')+'</ul>')+
            '<div class="gate-progress" role="progressbar" aria-valuemin="0" aria-valuemax="'+h.total+
            '" aria-valuenow="'+h.terisi+'" aria-label="Kolom klinis terisi"><i style="width:'+pct+'%"></i></div></div></div>';}
        return layak;
    }
    function setKunci(ed){
        editing=!!ed;
        els.forEach(function(e){
            if(e.tagName==='SELECT'||e.type==='checkbox')e.disabled=!editing;else e.readOnly=!editing;});
        if(editBtn)editBtn.disabled=editing;
        if(simpanBtn)simpanBtn.disabled=!editing;
        if(kunciStatus){kunciStatus.textContent=editing?'✎ Mode edit':'🔒 Terkunci';
            kunciStatus.classList.toggle('editing',editing);
            kunciStatus.title=editing?'Data bisa diubah. Klik Simpan bila sudah pas.':'Klik Edit untuk mengubah data.';}
        render();}
    if(editBtn)editBtn.addEventListener('click',function(){
        setKunci(true);var e=el('keluhan_utama');if(e)e.focus();});
    form.addEventListener('submit',function(){
        /* Select terkunci (disabled) tidak terkirim; buka sesaat agar
           kelompok umur, kesadaran, dan tarikan ikut submit. */
        form.querySelectorAll('select[disabled]').forEach(function(e){e.disabled=false;});});
    els.forEach(function(e){
        e.addEventListener('input',render);e.addEventListener('change',render);});
    setKunci(false);
})();

/* Tahap 03 keputusan pemeriksaan lab: Edit/Simpan terkunci pola
   tahap 01-02, panel kelengkapan + gerbang jalur sejak input
   (cermin KeputusanLab server). */
(function () {
    'use strict';
    var form = document.querySelector('[data-keputusan-lab-form]');
    if (!form) return;
    var els = form.querySelectorAll('[data-lab-field]');
    var ceks = form.querySelectorAll('[data-lab-cek]');
    var editBtn = form.querySelector('[data-lab-edit]');
    var simpanBtn = form.querySelector('[data-lab-simpan]');
    var kunciStatus = form.querySelector('[data-lab-kunci-status]');
    var gerbang = form.querySelector('[data-lab-gerbang]');
    var editing = false;
    function el(key){return form.querySelector('[data-lab-field="'+key+'"]');}
    function val(key){var e=el(key);return e?String(e.value||'').trim():'';}
    function esc(t){return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;');}
    function nilai(){
        var alasan=[];
        if(!val('penilaian_dokter'))alasan.push('Penilaian dokter belum terisi.');
        if(!val('diagnosis_kerja'))alasan.push('Diagnosis kerja / dugaan awal belum terisi.');
        var keputusan=val('keputusan');
        if(keputusan!=='perlu'&&keputusan!=='tidak')
            alasan.push('Keputusan pemeriksaan lab belum dipilih.');
        var daftar=[];
        ceks.forEach(function(c){if(c.checked)daftar.push(c.value);});
        if(keputusan==='perlu'){
            if(!daftar.length&&!val('pemeriksaan_lain'))
                alasan.push('Jenis pemeriksaan lab belum dipilih — pilih minimal satu atau tulis pemeriksaan lain.');
            if(!val('indikasi_lab'))alasan.push('Indikasi / alasan pemeriksaan lab belum terisi.');
            if(!val('prioritas_lab'))alasan.push('Prioritas pemeriksaan belum dipilih.');}
        if(keputusan==='tidak'){
            if(!val('alasan_tanpa_lab'))alasan.push('Alasan tidak perlu pemeriksaan lab belum terisi.');
            if(!val('rencana_pemantauan'))alasan.push('Rencana pemantauan / tindak lanjut belum terisi.');
            if(!val('tanda_bahaya_kembali'))alasan.push('Tanda bahaya untuk segera kembali belum terisi.');}
        if(val('pemeriksaan_lain'))daftar.push(val('pemeriksaan_lain'));
        return {lengkap:alasan.length===0,alasan:alasan,
            perlu:keputusan==='perlu',tidak:keputusan==='tidak',daftar:daftar};
    }
    function render(){
        var h=nilai();
        var bp=form.querySelector('[data-lab-blok="perlu"]');
        var bt=form.querySelector('[data-lab-blok="tidak"]');
        if(bp)bp.hidden=!h.perlu;
        if(bt)bt.hidden=!h.tidak;
        ceks.forEach(function(c){
            var l=c.closest('.lab-cek');
            if(l)l.classList.toggle('terpilih',c.checked);});
        var klinisLengkap=form.getAttribute('data-klinis-lengkap')==='1';
        form.querySelectorAll('[data-lab-lanjut]').forEach(function(b){
            var target=b.getAttribute('data-lab-lanjut');
            var cocok=(target==='hasil-laboratorium'&&h.perlu)||
                      (target==='jalur-tanpa-laboratorium'&&h.tidak);
            var boleh=!editing&&klinisLengkap&&h.lengkap&&cocok;
            b.disabled=!boleh;
            b.title=boleh?'Lengkap, lanjut jalur ini':
                editing?'Terkunci: klik Simpan dulu untuk mengunci keputusan':
                !klinisLengkap?'Terkunci: pencatatan klinis awal tahap 02 belum lengkap — '+(form.getAttribute('data-klinis-alasan')||''):
                !h.lengkap?'Terkunci: keputusan lab belum lengkap — '+h.alasan.join(' '):
                'Jalur lain yang dipilih dokter';});
        if(gerbang){
            var layak=h.lengkap||h.rujuk.lengkap;
            gerbang.innerHTML='<div class="notice'+(layak?'':' warn')+'"><span class="gate-ico" aria-hidden="true">'+
            (editing?'✎':layak?'✓':'✗')+'</span><div style="flex:1;min-width:0"><strong>'+
            (editing?'Mode edit':layak?'✓ Lengkap — '+(h.perlu?'perlu pemeriksaan lab':'tanpa pemeriksaan lab'):'✗ Belum lengkap')+
            '</strong><p>'+
            (editing?'Lengkapi penilaian, diagnosis kerja, keputusan, dan isian jalurnya, lalu klik Simpan untuk mengunci lagi.'+
                (h.alasan.length?' Masih belum lengkap:':''):
             layak?(h.perlu?'Order: '+esc(h.daftar.join(', '))+' · Prioritas '+esc(val('prioritas_lab'))+'. Berkas bisa diserahkan ke petugas laboratorium.':
                            'Alasan, rencana pemantauan, dan tanda bahaya tercatat. Berkas bisa lanjut ke analisis dokter tanpa lab.'):
                'Berkas belum bisa lanjut. Betulkan lewat Edit lalu Simpan:')+
            '</p>'+(layak&&!editing?'':'<ul class="alasan-list">'+h.alasan.map(function(a){
                return '<li>'+esc(a)+'</li>';}).join('')+'</ul>')+
            '</div></div>';}
        return h;
    }
    function setKunci(ed){
        editing=!!ed;
        els.forEach(function(e){
            if(e.tagName==='SELECT')e.disabled=!editing;else e.readOnly=!editing;});
        ceks.forEach(function(c){c.disabled=!editing;});
        if(editBtn)editBtn.disabled=editing;
        if(simpanBtn)simpanBtn.disabled=!editing;
        if(kunciStatus){kunciStatus.textContent=editing?'✎ Mode edit':'🔒 Terkunci';
            kunciStatus.classList.toggle('editing',editing);
            kunciStatus.title=editing?'Data bisa diubah. Klik Simpan bila sudah pas.':'Klik Edit untuk mengubah data.';}
        render();}
    if(editBtn)editBtn.addEventListener('click',function(){
        setKunci(true);var e=el('penilaian_dokter');if(e)e.focus();});
    form.addEventListener('submit',function(){
        /* Select/checkbox terkunci (disabled) tidak terkirim; buka
           sesaat agar keputusan, prioritas, dan pemeriksaan ikut. */
        form.querySelectorAll('select[disabled],input[type="checkbox"][disabled]')
            .forEach(function(e){e.disabled=false;});});
    els.forEach(function(e){
        e.addEventListener('input',render);e.addEventListener('change',render);});
    ceks.forEach(function(c){c.addEventListener('change',render);});
    setKunci(false);
})();

/* Tahap 04 hasil laboratorium: Edit/Simpan terkunci pola tahap
   01-03, flag abnormal/kritis + panel kelengkapan + gerbang
   sejak input (cermin HasilLab server). */
(function () {
    'use strict';
    var form = document.querySelector('[data-hasil-lab-form]');
    if (!form) return;
    var els = form.querySelectorAll('[data-hasil-field]');
    var inputs = form.querySelectorAll('[data-hasil-kunci]');
    var editBtn = form.querySelector('[data-hasil-edit]');
    var simpanBtn = form.querySelector('[data-hasil-simpan]');
    var kunciStatus = form.querySelector('[data-hasil-kunci-status]');
    var gerbang = form.querySelector('[data-hasil-gerbang]');
    var editing = false;
    function el(key){return form.querySelector('[data-hasil-field="'+key+'"]');}
    function val(key){var e=el(key);return e?String(e.value||'').trim():'';}
    function esc(t){return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;');}
    function flag(pr, nilai){
        var v=String(nilai||'').trim();
        if(!v)return{flag:'kosong',label:'belum terisi'};
        if(pr.teks)return (pr.normal||[]).indexOf(v)>=0?
            {flag:'normal',label:'Normal'}:{flag:'abnormal',label:'⚠ Di luar rujukan'};
        var n=parseFloat(v.replace(',','.'));
        if(isNaN(n))return{flag:'kosong',label:'bukan angka'};
        if((pr.kritis_rendah!==null&&pr.kritis_rendah!==undefined&&n<pr.kritis_rendah)||
           (pr.kritis_tinggi!==null&&pr.kritis_tinggi!==undefined&&n>pr.kritis_tinggi))
            return{flag:'kritis',label:'🚨 KRITIS'};
        if((pr.ref_rendah!==null&&pr.ref_rendah!==undefined&&n<pr.ref_rendah)||
           (pr.ref_tinggi!==null&&pr.ref_tinggi!==undefined&&n>pr.ref_tinggi))
            return{flag:'abnormal',label:'⚠ Abnormal'};
        return{flag:'normal',label:'Normal'};
    }
    function nilai(){
        var alasan=[],abnormal=[],kritis=[];
        if(!inputs.length)
            alasan.push('Tidak ada parameter hasil untuk pemeriksaan yang diminta.');
        inputs.forEach(function(inp){
            var pr=JSON.parse(inp.getAttribute('data-hasil-meta')||'{}');
            var f=flag(pr,inp.value);
            var badge=form.querySelector('[data-hasil-flag="'+pr.kunci+'"]');
            if(badge){badge.className='flag-lab flag-'+f.flag;badge.textContent=f.label;}
            var row=form.querySelector('[data-hasil-baris="'+pr.kunci+'"]');
            if(row)row.classList.toggle('baris-kritis',f.flag==='kritis');
            var label=pr.nama+' '+String(inp.value||'').trim()+(pr.satuan?' '+pr.satuan:'');
            if(f.flag==='kosong')
                alasan.push('Hasil '+pr.nama+' ('+pr.pemeriksaan+') '+
                    (String(inp.value||'').trim()?'bukan angka yang valid':'belum terisi')+'.');
            else if(f.flag==='kritis')kritis.push(label);
            else if(f.flag==='abnormal')abnormal.push(label);});
        [['nomor_laporan','Nomor laporan laboratorium'],
         ['tanggal_hasil','Tanggal hasil'],
         ['petugas_lab','Nama petugas laboratorium'],
         ['lampiran','Lampiran laporan hasil (nama berkas)']].forEach(function(p){
            if(!val(p[0]))alasan.push(p[1]+' belum terisi.');});
        if(val('pengesahan')!=='Sudah disahkan laboratorium')
            alasan.push('Hasil belum disahkan laboratorium — hanya hasil yang sudah disahkan yang boleh diteruskan ke dokter.');
        if(kritis.length&&!val('kritis_dilaporkan'))
            alasan.push('Ada nilai KRITIS ('+kritis.join(', ')+') — wajib dicatat sudah dilaporkan ke dokter (nama dokter + jam) sebelum berkas lanjut.');
        return{lengkap:alasan.length===0,alasan:alasan,abnormal:abnormal,kritis:kritis};
    }
    function render(){
        var h=nilai();
        form.querySelectorAll('[data-hasil-lanjut]').forEach(function(b){
            var boleh=!editing&&h.lengkap;
            b.disabled=!boleh;
            b.title=boleh?'Lengkap, serahkan berkas ke Dokter pemeriksa':
                editing?'Terkunci: klik Simpan dulu untuk mengunci hasil':
                'Terkunci: hasil laboratorium belum lengkap — '+h.alasan.join(' ');});
        if(gerbang){
            var layak=h.lengkap;
            gerbang.innerHTML='<div class="notice'+(layak?'':' warn')+'"><span class="gate-ico" aria-hidden="true">'+
            (editing?'✎':layak?'✓':'✗')+'</span><div style="flex:1;min-width:0"><strong>'+
            (editing?'Mode edit':layak?'✓ Lengkap — siap diserahkan ke dokter':'✗ Belum lengkap')+
            '</strong>'+
            (h.kritis.length?'<p>🚨 Nilai KRITIS: '+esc(h.kritis.join(', '))+
                (val('kritis_dilaporkan')?' — sudah dilaporkan: '+esc(val('kritis_dilaporkan'))+'.':
                 '. Laporkan ke dokter segera dan catat nama + jamnya.')+'</p>':'')+
            '<p>'+
            (editing?'Lengkapi hasil terstruktur dan bukti hasilnya, lalu klik Simpan untuk mengunci lagi.'+
                (h.alasan.length?' Masih belum lengkap:':''):
             layak?(h.abnormal.length?'⚠ Di luar nilai rujukan: '+esc(h.abnormal.join(', '))+'. Flag ini ikut tampil untuk dokter di tahap 05.':
                            'Semua parameter dalam nilai rujukan.')+' Berkas bisa diserahkan ke dokter pemeriksa (tahap 05).':
                'Berkas belum bisa lanjut ke dokter. Betulkan lewat Edit lalu Simpan:')+
            '</p>'+(layak&&!editing?'':'<ul class="alasan-list">'+h.alasan.map(function(a){
                return '<li>'+esc(a)+'</li>';}).join('')+'</ul>')+
            '</div></div>';}
        return h;
    }
    function setKunci(ed){
        editing=!!ed;
        els.forEach(function(e){
            if(e.tagName==='SELECT')e.disabled=!editing;else e.readOnly=!editing;});
        inputs.forEach(function(e){e.readOnly=!editing;});
        if(editBtn)editBtn.disabled=editing;
        if(simpanBtn)simpanBtn.disabled=!editing;
        if(kunciStatus){kunciStatus.textContent=editing?'✎ Mode edit':'🔒 Terkunci';
            kunciStatus.classList.toggle('editing',editing);
            kunciStatus.title=editing?'Data bisa diubah. Klik Simpan bila sudah pas.':'Klik Edit untuk mengubah data.';}
        render();}
    if(editBtn)editBtn.addEventListener('click',function(){
        setKunci(true);if(inputs[0])inputs[0].focus();});
    form.addEventListener('submit',function(){
        form.querySelectorAll('select[disabled]')
            .forEach(function(e){e.disabled=false;});});
    els.forEach(function(e){
        e.addEventListener('input',render);e.addEventListener('change',render);});
    inputs.forEach(function(e){
        e.addEventListener('input',render);e.addEventListener('change',render);});
    setKunci(false);
})();

/* Tahap 05 analisis dokter: Edit/Simpan terkunci pola tahap
   01-04, usulan kode AI demo + panel kelengkapan + gerbang
   sejak input (cermin AnalisisDokter server). */
(function () {
    'use strict';
    var form = document.querySelector('[data-analisis-form]');
    if (!form) return;
    var els = form.querySelectorAll('[data-analisis-field]');
    var editBtn = form.querySelector('[data-analisis-edit]');
    var simpanBtn = form.querySelector('[data-analisis-simpan]');
    var kunciStatus = form.querySelector('[data-analisis-kunci-status]');
    var gerbang = form.querySelector('[data-analisis-gerbang]');
    var kotakUsulan = form.querySelector('[data-analisis-usulan]');
    var editing = false;
    var SIKAP = ['Setuju diteruskan ke koder',
        'Perlu koreksi koder sebelum dikunci',
        'Tidak ada usulan yang cocok — koder menilai dari resume'];
    var USULAN = [
        {kata:['bronkopneumonia'],kode:'J18.0',nama:'Bronkopneumonia',jenis:'ICD-10 diagnosis'},
        {kata:['pneumonia'],kode:'J18.9',nama:'Pneumonia, organisme tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['infeksi saluran napas atas','ispa'],kode:'J06.9',nama:'Infeksi saluran napas atas akut, tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['diabetes'],kode:'E11.9',nama:'Diabetes melitus tipe 2 tanpa komplikasi',jenis:'ICD-10 diagnosis'},
        {kata:['dengue','demam berdarah'],kode:'A97.9',nama:'Dengue, tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['infeksi saluran kemih','isk'],kode:'N39.0',nama:'Infeksi saluran kemih',jenis:'ICD-10 diagnosis'},
        {kata:['hipertensi'],kode:'I10',nama:'Hipertensi esensial',jenis:'ICD-10 diagnosis'},
        {kata:['asma'],kode:'J45.9',nama:'Asma, tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['gastritis'],kode:'K29.7',nama:'Gastritis, tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['apendisitis'],kode:'K35.8',nama:'Apendisitis akut lainnya',jenis:'ICD-10 diagnosis'},
        {kata:['gagal jantung'],kode:'I50.9',nama:'Gagal jantung, tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['sepsis'],kode:'A41.9',nama:'Sepsis, organisme tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['ppok'],kode:'J44.9',nama:'PPOK, tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['anemia'],kode:'D64.9',nama:'Anemia, tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['ginjal kronik','gagal ginjal kronik'],kode:'N18.9',nama:'Penyakit ginjal kronik, tidak spesifik',jenis:'ICD-10 diagnosis'},
        {kata:['apendektomi'],kode:'47.09',nama:'Apendektomi lainnya',jenis:'ICD-9-CM tindakan'},
        {kata:['sectio','sesar'],kode:'74.1',nama:'Sectio caesarea segmen bawah',jenis:'ICD-9-CM tindakan'}];
    function el(key){return form.querySelector('[data-analisis-field="'+key+'"]');}
    function val(key){var e=el(key);return e?String(e.value||'').trim():'';}
    function esc(t){return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;');}
    function usulan(){
        var sumber=[['Diagnosis utama',val('diagnosis_utama')],
                    ['Diagnosis sekunder',val('diagnosis_sekunder')],
                    ['Tindakan',val('tindakan')]];
        var hasil=[],sudah={};
        sumber.forEach(function(src){
            var teks=src[1].toLowerCase();if(!teks)return;
            var cocok=[];
            USULAN.forEach(function(u){if(sudah[u.kode])return;
                for(var i=0;i<u.kata.length;i++){
                    if(teks.indexOf(u.kata[i])>=0){cocok.push({u:u,kata:u.kata[i]});break;}}});
            cocok=cocok.filter(function(c){return !cocok.some(function(o){
                return o!==c&&o.kata.length>c.kata.length&&o.kata.indexOf(c.kata)>=0;});});
            cocok.forEach(function(c){if(sudah[c.u.kode])return;sudah[c.u.kode]=1;
                hasil.push({kode:c.u.kode,nama:c.u.nama,jenis:c.u.jenis,
                    dasar:src[0]+' menyebut "'+c.kata+'"'});});});
        return hasil;
    }
    function nilai(){
        var alasan=[];
        [['analisis_dokter','Analisis dokter'],
         ['diagnosis_utama','Diagnosis utama'],
         ['terapi','Terapi'],
         ['tindakan','Tindakan (tulis “tidak ada tindakan prosedural” bila memang tidak ada)'],
         ['tindak_lanjut','Rencana tindak lanjut / saran dokter']].forEach(function(p){
            if(!val(p[0]))alasan.push(p[1]+' belum terisi.');});
        if(SIKAP.indexOf(val('sikap_usulan'))<0)
            alasan.push('Sikap dokter atas usulan kode AI demo belum dipilih.');
        var rj=rujuk();
        if(rj.ya)alasan.push('Dokter memilih rujuk lab dulu karena penyakit memburuk — berkas belum boleh ke verifikator. '+
            (rj.lengkap?'Klik Rujuk ke laboratorium — tahap 04, hasil baru diisi petugas lab, lalu dokter meninjau ulang di tahap 05 dan mengubah pilihan ini menjadi Tidak.':
             'Lengkapi order rujukan dulu: '+rj.alasan.join(' ')));
        return{lengkap:alasan.length===0,alasan:alasan,usulan:usulan(),rujuk:rj};
    }
    function rujuk(){
        var ya=val('keputusan_rujuk_lab')==='ya',alasan=[];
        var daftar=[];
        form.querySelectorAll('.rujuk-cek-input').forEach(function(c){
            if(c.checked)daftar.push(c.value);});
        if(ya){
            if(!val('analisis_dokter'))alasan.push('Analisis dokter belum terisi — tulis dulu keadaan memburuknya di langkah 1.');
            if(!val('diagnosis_utama'))alasan.push('Diagnosis utama / dugaan saat ini belum terisi.');
            if(!val('alasan_memburuk'))alasan.push('Alasan penyakit memburuk belum terisi.');
            if(!daftar.length&&!val('pemeriksaan_rujuk_lain'))alasan.push('Jenis pemeriksaan lab rujukan belum dipilih — pilih minimal satu atau tulis pemeriksaan lain.');
            if(!val('indikasi_rujuk'))alasan.push('Indikasi / alasan rujuk lab belum terisi.');
            if(['Rutin','Segera (cito)'].indexOf(val('prioritas_rujuk'))<0)alasan.push('Prioritas pemeriksaan rujukan belum dipilih.');
        }
        var tampil=daftar.slice();
        if(val('pemeriksaan_rujuk_lain'))tampil.push(val('pemeriksaan_rujuk_lain'));
        return{ya:ya,lengkap:ya&&alasan.length===0,alasan:alasan,daftar:tampil};
    }
    function renderUsulan(u){
        if(!kotakUsulan)return;
        var kepala='<span class="badge warn">DEMO — BUKAN KODE FINAL</span>'+
            '<p>Pencocokan kata kunci dari diagnosis dan tindakan dokter ke kamus demo kecil. Bukan keluaran model klinis, bukan kode klaim. Koder memeriksa bukti dan mengunci kode di tahap 07; dokter tetap sumber diagnosis.</p>';
        if(!u.length){kotakUsulan.innerHTML=kepala+
            '<p style="margin-top:8px"><strong>HATI-HATI:</strong> tidak ada kata kunci diagnosis/tindakan yang cocok dengan kamus demo. Bukan berarti diagnosis salah — koder menilai dari resume dan kamus resmi.</p>';return;}
        kotakUsulan.innerHTML=kepala+'<div style="overflow-x:auto;margin-top:10px">'+
            '<table class="role-table"><thead><tr><th>Usulan kode</th><th>Nama (kamus demo)</th><th>Jenis</th><th>Dasar usulan</th></tr></thead><tbody>'+
            u.map(function(x){return '<tr><td><strong>'+esc(x.kode)+'</strong></td><td>'+esc(x.nama)+'</td><td>'+esc(x.jenis)+'</td><td>'+esc(x.dasar)+'</td></tr>';}).join('')+
            '</tbody></table></div>';
    }
    function render(){
        var h=nilai();
        renderUsulan(h.usulan);
        var blok=form.querySelector('[data-rujuk-blok]');
        if(blok)blok.hidden=val('keputusan_rujuk_lab')!=='ya';
        form.querySelectorAll('.rujuk-cek-input').forEach(function(c){
            var l=c.closest('.lab-cek');if(l)l.classList.toggle('terpilih',c.checked);});
        form.querySelectorAll('[data-analisis-rujuk]').forEach(function(b){
            var boleh=!editing&&h.rujuk.lengkap;
            b.disabled=!boleh;
            b.title=boleh?'Order rujukan lengkap, serahkan berkas ke Petugas laboratorium tahap 04':
                editing?'Terkunci: klik Simpan dulu untuk mengunci order rujukan':
                'Terkunci: order rujukan belum lengkap — '+(h.rujuk.ya?h.rujuk.alasan.join(' '):'pilihan rujuk lab langkah 4 masih Tidak');});
        var jalurLengkap=form.getAttribute('data-analisis-jalur-lengkap')==='1';
        form.querySelectorAll('[data-analisis-lanjut]').forEach(function(b){
            var boleh=!editing&&jalurLengkap&&h.lengkap;
            b.disabled=!boleh;
            b.title=boleh?'Lengkap, serahkan berkas ke Verifikator klaim':
                editing?'Terkunci: klik Simpan dulu untuk mengunci analisis':
                !jalurLengkap?'Terkunci: jalur pemeriksaan belum beres — '+(form.getAttribute('data-analisis-jalur-alasan')||''):
                'Terkunci: analisis dokter belum lengkap — '+h.alasan.join(' ');});
        if(gerbang){
            var layak=h.lengkap;
            gerbang.innerHTML='<div class="notice'+(layak?'':' warn')+'"><span class="gate-ico" aria-hidden="true">'+
            (editing?'✎':layak?'✓':'✗')+'</span><div style="flex:1;min-width:0"><strong>'+
            (editing?'Mode edit':h.rujuk.lengkap?'✓ Order rujuk lab lengkap — penyakit memburuk':layak?'✓ Lengkap — siap diserahkan ke verifikator':'✗ Belum lengkap')+
            '</strong><p>'+
            (editing?'Lengkapi analisis, diagnosis, terapi, tindakan, tindak lanjut, dan sikap atas usulan kode, lalu klik Simpan untuk mengunci lagi.'+
                (h.alasan.length?' Masih belum lengkap:':''):
             h.rujuk.lengkap?'Order: '+esc(h.rujuk.daftar.join(', '))+' · Prioritas '+esc(val('prioritas_rujuk'))+'. '+
                (editing?'Klik Simpan untuk mengunci order rujukan, lalu tombol Rujuk ke laboratorium aktif.':
                 'Berkas diarahkan ke petugas laboratorium tahap 04; tombol ke verifikator terkunci sampai hasil lab baru lengkap dan dokter meninjau ulang di tahap 05.'):
             layak?'Diagnosis utama: <strong>'+esc(val('diagnosis_utama'))+'</strong>. '+
                (h.usulan.length?'Usulan kode AI demo: '+esc(h.usulan.map(function(x){return x.kode;}).join(', '))+' ('+esc(val('sikap_usulan'))+').':
                 'Tidak ada usulan kode AI demo yang cocok; koder menilai dari resume.')+
                ' Berkas bisa diserahkan ke verifikator klaim untuk ringkasan tahap 06.':
                'Berkas belum bisa lanjut ke ringkasan tahap 06. Betulkan lewat Edit lalu Simpan:')+
            '</p>'+(layak&&!editing?'':'<ul class="alasan-list">'+h.alasan.map(function(a){
                return '<li>'+esc(a)+'</li>';}).join('')+'</ul>')+
            '</div></div>';}
        return h;
    }
    function setKunci(ed){
        editing=!!ed;
        els.forEach(function(e){
            if(e.tagName==='SELECT')e.disabled=!editing;else e.readOnly=!editing;});
        if(editBtn)editBtn.disabled=editing;
        if(simpanBtn)simpanBtn.disabled=!editing;
        if(kunciStatus){kunciStatus.textContent=editing?'✎ Mode edit':'🔒 Terkunci';
            kunciStatus.classList.toggle('editing',editing);
            kunciStatus.title=editing?'Data bisa diubah. Klik Simpan bila sudah pas.':'Klik Edit untuk mengubah data.';}
        render();}
    if(editBtn)editBtn.addEventListener('click',function(){
        setKunci(true);var e=el('analisis_dokter');if(e)e.focus();});
    form.addEventListener('submit',function(){
        form.querySelectorAll('select[disabled]')
            .forEach(function(e){e.disabled=false;});});
    els.forEach(function(e){
        e.addEventListener('input',render);e.addEventListener('change',render);});
    setKunci(false);
})();

/* Tahap 06 ringkasan: Edit/Simpan terkunci pola tahap 01-05,
   panel kelengkapan + gerbang sejak input (cermin ResumeKlaim
   server; status bukti tahap 01-05 dibaca dari atribut form
   yang dirender server). */
(function () {
    'use strict';
    var form = document.querySelector('[data-resume-form]');
    if (!form) return;
    var els = form.querySelectorAll('[data-resume-field]');
    var editBtn = form.querySelector('[data-resume-edit]');
    var simpanBtn = form.querySelector('[data-resume-simpan]');
    var kunciStatus = form.querySelector('[data-resume-kunci-status]');
    var gerbang = form.querySelector('[data-resume-gerbang]');
    var editing = false;
    var KEPUTUSAN = ['Lengkap — lanjut pencocokan regulasi',
        'Belum lengkap — tahan, lengkapi bukti dulu'];
    var buktiLengkap = form.getAttribute('data-resume-bukti-lengkap') === '1';
    var buktiPerhatian = parseInt(form.getAttribute('data-resume-bukti-perhatian') || '0', 10) || 0;
    var buktiAlasan = form.getAttribute('data-resume-bukti-alasan') || '';
    function el(key){return form.querySelector('[data-resume-field="'+key+'"]');}
    function val(key){var e=el(key);return e?String(e.value||'').trim():'';}
    function esc(t){return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;');}
    function nilai(){
        var alasan=[];
        if(!val('ringkasan_kasus'))alasan.push('Ringkasan kasus verifikator belum terisi.');
        if(KEPUTUSAN.indexOf(val('keputusan_resume'))<0)
            alasan.push('Keputusan kelengkapan resume belum dipilih.');
        if(val('keputusan_resume')===KEPUTUSAN[0]&&!buktiLengkap)
            alasan.push('Keputusan “lengkap” belum bisa dipilih karena bukti masih kurang — '+buktiAlasan);
        if(val('keputusan_resume')===KEPUTUSAN[1]){
            alasan.push('Keputusan verifikator: belum lengkap — berkas ditahan di tahap 06 sampai bukti dilengkapi tahap terkait.');
            if(!val('catatan_kekurangan'))
                alasan.push('Catatan kekurangan wajib diisi bila resume ditahan.');}
        return{lengkap:alasan.length===0,alasan:alasan};
    }
    function render(){
        var h=nilai();
        form.querySelectorAll('[data-resume-lanjut]').forEach(function(b){
            var boleh=!editing&&h.lengkap;
            b.disabled=!boleh;
            b.title=boleh?'Lengkap, lanjut ke pencocokan regulasi tahap 07':
                editing?'Terkunci: klik Simpan dulu untuk mengunci resume':
                'Terkunci: resume belum lengkap — '+h.alasan.join(' ');});
        if(gerbang){
            var layak=h.lengkap;
            gerbang.innerHTML='<div class="notice'+(layak?'':' warn')+'"><span class="gate-ico" aria-hidden="true">'+
            (editing?'✎':layak?'✓':'✗')+'</span><div style="flex:1;min-width:0"><strong>'+
            (editing?'Mode edit':layak?'✓ Lengkap — siap pencocokan regulasi':'✗ Belum lengkap')+
            '</strong><p>'+
            (editing?'Lengkapi ringkasan kasus, catatan kekurangan/perhatian, dan keputusan kelengkapan, lalu klik Simpan untuk mengunci lagi.'+
                (h.alasan.length?' Masih belum lengkap:':''):
             layak?'Bukti tahap 01–05 lengkap'+(buktiPerhatian?' dengan '+buktiPerhatian+' catatan perhatian untuk tahap 07':'')+
                '. Keputusan: <strong>'+esc(val('keputusan_resume'))+'</strong>. Berkas bisa lanjut ke pencocokan regulasi tahap 07.':
                'Berkas belum bisa lanjut ke pencocokan regulasi tahap 07. Betulkan lewat Edit lalu Simpan:')+
            '</p>'+(layak&&!editing?'':'<ul class="alasan-list">'+h.alasan.map(function(a){
                return '<li>'+esc(a)+'</li>';}).join('')+'</ul>')+
            '</div></div>';}
        return h;
    }
    function setKunci(ed){
        editing=!!ed;
        els.forEach(function(e){
            if(e.tagName==='SELECT')e.disabled=!editing;else e.readOnly=!editing;});
        if(editBtn)editBtn.disabled=editing;
        if(simpanBtn)simpanBtn.disabled=!editing;
        if(kunciStatus){kunciStatus.textContent=editing?'✎ Mode edit':'🔒 Terkunci';
            kunciStatus.classList.toggle('editing',editing);
            kunciStatus.title=editing?'Data bisa diubah. Klik Simpan bila sudah pas.':'Klik Edit untuk mengubah data.';}
        render();}
    if(editBtn)editBtn.addEventListener('click',function(){
        setKunci(true);var e=el('ringkasan_kasus');if(e)e.focus();});
    form.addEventListener('submit',function(){
        form.querySelectorAll('select[disabled]')
            .forEach(function(e){e.disabled=false;});});
    els.forEach(function(e){
        e.addEventListener('input',render);e.addEventListener('change',render);});
    setKunci(false);
})();

/* Tahap 07 pencocokan regulasi: koder mengunci kode, mesin
   aturan empat lapis, verifikator memeriksa. Panel gerbang +
   temuan sejak input (cermin PencocokanRegulasi server;
   kelengkapan resume tahap 06 dibaca dari atribut form). */
(function () {
    'use strict';
    var form = document.querySelector('[data-regulasi-form]');
    if (!form) return;
    var els = form.querySelectorAll('[data-regulasi-field]');
    var editBtn = form.querySelector('[data-regulasi-edit]');
    var simpanBtn = form.querySelector('[data-regulasi-simpan]');
    var kunciStatus = form.querySelector('[data-regulasi-kunci-status]');
    var gerbang = form.querySelector('[data-regulasi-gerbang]');
    var temuanBox = form.querySelector('[data-regulasi-temuan]');
    var editing = false;
    var MODE = ['INA-CBG', 'iDRG + ICD-IM'];
    var KEP_KODER = ['Kunci kode — bukti mendukung', 'Tahan — bukti/pasangan kode belum cukup'];
    var KEP_VERIF = ['Setuju — lanjut konfirmasi manusia tahap 08', 'Tolak — kembalikan ke koder / tinjauan manual'];
    var ISTILAH = {'AMAN':'Ditanggung','HATI-HATI':'Bersyarat','BERHENTI':'Tidak ditanggung'};
    var KAMUS = {'J06.9':1,'J18.9':1,'J18.0':1,'E11.9':1,'E11.5':1,'A97.9':1,'J96.0':1,'N39.0':1,'A41.9':1,'I50.9':1,'I10':1,'K35.8':1,'47.09':1,'Z50.1':1,'S72.9':1,'79.35':1,'O33.9':1,'74.1':1,'K29.7':1,'L03.1':1,'J45.9':1,'K40.9':1,'53.00':1,'I69.3':1,'93.19':1,'I63.9':1,'J44.9':1,'N18.9':1,'D64.9':1,'M01.3':1};
    var KRITERIA = {'J96.0':'gagal napas akut wajib bukti gas darah memenuhi ambang — penuntun klaim per SMF, peringkat 4','A41.9':'sepsis wajib SIRS, fokus infeksi, kultur darah, dan tatalaksana sepsis — penuntun klaim per SMF, peringkat 4','K29.7':'gastritis wajib bukti endoskopi — penuntun klaim per SMF, peringkat 4','N39.0':'ISK wajib gejala plus leukosit urine >10/LPB atau kultur positif — penuntun klaim per SMF, peringkat 4','I50.9':'gagal jantung wajib ekokardiografi EF <50% plus tatalaksana spesifik — penuntun klaim per SMF, peringkat 4'};
    var PEMICU_BA = {'Z50.1':1,'93.19':1};
    var resumeLengkap = form.getAttribute('data-regulasi-resume-lengkap') === '1';
    var resumeAlasan = form.getAttribute('data-regulasi-resume-alasan') || '';
    function el(key){return form.querySelector('[data-regulasi-field="'+key+'"]');}
    function val(key){var e=el(key);return e?String(e.value||'').trim():'';}
    function esc(t){return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;');}
    function format(k){k=String(k||'').trim().toUpperCase().replace(/[*†+]/g,'');
        if(/^[A-Z]\d{2}(\.\d{1,2})?$/.test(k))return{jenis:'ICD-10',kode:k};
        if(/^\d{2}(\.\d{1,2})?$/.test(k))return{jenis:'ICD-9-CM',kode:k};
        return{jenis:'',kode:k};}
    function nilai(){
        var temuan=[];
        function t(lapis,status,judul,detail){temuan.push({lapis:lapis,status:status,judul:judul,detail:detail});}
        if(resumeLengkap)t(0,'ok','Resume tahap 06','Resume lengkap dan keputusan verifikator lanjut pencocokan regulasi.');
        else t(0,'bad','Resume tahap 06','Resume belum lengkap: '+resumeAlasan+' Berkas ditahan sampai tahap 06 beres.');
        var utama=format(val('kode_utama')),sekunder=format(val('kode_sekunder')),tindakan=format(val('kode_tindakan'));
        [['Diagnosis utama',utama,true],['Diagnosis sekunder',sekunder,false],['Tindakan',tindakan,false]].forEach(function(x){
            var label=x[0],f=x[1];
            if(!f.kode){if(x[2])t(1,'bad',label,'Kode '+label.toLowerCase()+' belum diisi koder.');return;}
            if(!f.jenis){t(1,'bad',label+' '+f.kode,'Format tidak dikenal. ICD-10 contoh J18.9, ICD-9-CM contoh 47.09 — kamus standar, peringkat 2.');return;}
            if(KAMUS[f.kode])t(1,'ok',label+' '+f.kode,f.jenis+', ada di kamus demo.');
            else t(1,'warn',label+' '+f.kode,'Tidak ada di kamus demo. Bukan berarti salah — kamus ICD-IM resmi belum tersedia (syarat Fase 0); verifikasi ke kamus resmi sebelum dikunci.');});
        if(utama.kode==='M01.3'||sekunder.kode==='M01.3'){
            var pasangan=utama.kode==='M01.3'?sekunder:utama;
            if(pasangan.jenis==='ICD-10'&&pasangan.kode&&pasangan.kode!=='M01.3')
                t(1,'warn','Pasangan dagger/asterisk M01.3','M01.3 asterisk berpasangan dengan '+pasangan.kode+'. Pastikan etiologi bakterinya terbukti di resume — kamus standar, peringkat 2.');
            else t(1,'bad','Pasangan dagger/asterisk M01.3','M01.3 kode asterisk tidak boleh berdiri sendiri; kode dagger etiologi wajib ada. Jangan mengarang penyebab — query DPJP.');}
        if(MODE.indexOf(val('mode_grouping'))<0)t(2,'bad','Mode grouping','Mode grouping belum dipilih koder.');
        else t(2,'ok','Mode grouping '+val('mode_grouping'),val('mode_grouping')==='INA-CBG'?'ICD-10 WHO + ICD-9-CM; jangan masukkan kode ICD-IM ke grouping INA-CBG.':'Kode ICD-IM sesuai kamus resmi Kemenkes; kamus ICD-IM resmi belum ada di demo (syarat Fase 0).');
        if(utama.jenis&&utama.jenis!=='ICD-10')t(2,'bad','Diagnosis utama harus ICD-10','Kode tindakan ICD-9-CM tidak boleh jadi diagnosis utama.');
        if(sekunder.jenis&&sekunder.jenis!=='ICD-10')t(2,'bad','Diagnosis sekunder harus ICD-10','Kode tindakan tidak boleh dicatat sebagai diagnosis sekunder.');
        if(tindakan.jenis&&tindakan.jenis!=='ICD-9-CM')t(2,'bad','Tindakan harus ICD-9-CM','Kode diagnosis ICD-10 tidak boleh dicatat sebagai tindakan.');
        if(utama.kode&&utama.kode===sekunder.kode)t(2,'bad','Kode duplikat','Diagnosis utama dan sekunder sama ('+utama.kode+').');
        if(!tindakan.kode)t(2,'ok','Tanpa kode tindakan','Tidak ada kode ICD-9-CM. Pastikan memang tidak ada tindakan prosedural di resume.');
        [utama,sekunder,tindakan].forEach(function(f){
            if(f.kode&&KRITERIA[f.kode])t(3,'warn','Kriteria bukti '+f.kode,'HATI-HATI: '+KRITERIA[f.kode]+'. Aturan peringkat 3-4 hanya kuning sampai divalidasi komite klaim.');});
        [utama,sekunder,tindakan].forEach(function(f){
            if(f.kode&&PEMICU_BA[f.kode]){
                var catatan=(val('catatan_koder')+' '+val('catatan_verifikator')).toLowerCase();
                if(/reassessment|sp\.kfr|protokol terapi|supervisi/.test(catatan))
                    t(4,'warn','BA 2024 '+f.kode,'Pemicu BA 2024 rehabilitasi medik; dokumen wajib dinyatakan ada di catatan, verifikator memeriksa aslinya.');
                else t(4,'bad','BA 2024 '+f.kode,'BERHENTI: rehabilitasi medik wajib protokol terapi, reassessment Sp.KFR, bukti sebelum/sesudah, dan supervisi — BA Kesepakatan 2024, peringkat 1.');}});
        if(!temuan.some(function(x){return x.lapis===4;}))
            t(4,'ok','BA Kemenkes–BPJS 2024','Tidak ada pemicu BA 2024 terdeteksi dari kode terkunci.');
        var status=temuan.some(function(x){return x.status==='bad';})?'BERHENTI':
            temuan.some(function(x){return x.status==='warn';})?'HATI-HATI':'AMAN';
        var alasan=[];
        if(status==='BERHENTI')alasan.push('Gerbang BERHENTI: '+temuan.filter(function(x){return x.status==='bad';}).map(function(x){return x.judul;}).join('; ')+'.');
        if(KEP_KODER.indexOf(val('keputusan_koder'))<0)alasan.push('Keputusan koder belum dipilih.');
        else if(val('keputusan_koder')===KEP_KODER[1])alasan.push('Koder menahan kode — berkas belum bisa lanjut.');
        if(!val('catatan_koder'))alasan.push('Catatan koder wajib diisi (dasar kode dari resume).');
        if(KEP_VERIF.indexOf(val('keputusan_verifikator'))<0)alasan.push('Keputusan verifikator belum dipilih.');
        else if(val('keputusan_verifikator')===KEP_VERIF[1])alasan.push('Verifikator menolak — kembalikan ke koder / tinjauan manual.');
        if(status==='HATI-HATI'&&!val('catatan_verifikator'))
            alasan.push('Status HATI-HATI wajib alasan verifikator (dua kunci).');
        return{status:status,temuan:temuan,lengkap:alasan.length===0,alasan:alasan};
    }
    function render(){
        var h=nilai();
        if(temuanBox){
            var nama={0:'Resume tahap 06',1:'Lapis 1 · Kamus ICD-10 / ICD-9-CM',2:'Lapis 2 · Kaidah INA-CBG / iDRG',3:'Lapis 3 · Kriteria bukti',4:'Lapis 4 · BA Kemenkes–BPJS 2024'};
            var chip={ok:'✓ Aman',warn:'⚠ Hati-hati',bad:'✗ Berhenti'};
            temuanBox.innerHTML=[0,1,2,3,4].map(function(l){
                var items=h.temuan.filter(function(x){return x.lapis===l;});
                if(!items.length)return'';
                return '<h4 style="margin:16px 0 8px">'+nama[l]+'</h4><div class="row-list">'
                    +items.map(function(x){return '<div class="row-item"><span><strong>'+esc(x.judul)+'</strong><small>'+esc(x.detail)+'</small></span><span class="badge '+(x.status==='ok'?'ok':'warn')+'">'+chip[x.status]+'</span></div>';}).join('')
                    +'</div>';}).join('');}
        form.querySelectorAll('[data-regulasi-lanjut]').forEach(function(b){
            var boleh=!editing&&h.lengkap;
            b.disabled=!boleh;
            b.title=boleh?'Lengkap, lanjut ke konfirmasi manusia tahap 08':
                editing?'Terkunci: klik Simpan dulu untuk mengunci pencocokan regulasi':
                'Terkunci: pencocokan regulasi belum lengkap — '+h.alasan.join(' ');});
        if(gerbang){
            gerbang.innerHTML='<div class="notice'+(h.lengkap?'':' warn')+'"><span class="gate-ico" aria-hidden="true">'
            +(editing?'✎':h.lengkap?'✓':'✗')+'</span><div style="flex:1;min-width:0"><strong>'
            +(editing?'Mode edit':'Gerbang: '+h.status+' ('+(ISTILAH[h.status]||'—')+')'+(h.lengkap?' — siap konfirmasi manusia tahap 08':' — belum bisa lanjut'))
            +'</strong><p>'
            +(editing?'Lengkapi kode, catatan, dan dua keputusan, lalu klik Simpan untuk mengunci lagi.'+(h.alasan.length?' Masih belum lengkap:':''):
              h.lengkap?'Koder mengunci kode, verifikator menyetujui'+(h.status==='HATI-HATI'?' dengan alasan tercatat (dua kunci)':'')+'. Hasil: AMAN = Ditanggung, HATI-HATI = Bersyarat, BERHENTI = Tidak ditanggung. Berkas bisa lanjut ke konfirmasi manusia tahap 08; hasil belum disampaikan ke pasien sebelum tahap itu.':
              'Betulkan lewat Edit lalu Simpan:')
            +'</p>'+(h.lengkap&&!editing?'':'<ul class="alasan-list">'+h.alasan.map(function(a){
                return '<li>'+esc(a)+'</li>';}).join('')+'</ul>')
            +'</div></div>';}
        return h;
    }
    function setKunci(ed){
        editing=!!ed;
        els.forEach(function(e){
            if(e.tagName==='SELECT')e.disabled=!editing;else e.readOnly=!editing;});
        if(editBtn)editBtn.disabled=editing;
        if(simpanBtn)simpanBtn.disabled=!editing;
        if(kunciStatus){kunciStatus.textContent=editing?'✎ Mode edit':'🔒 Terkunci';
            kunciStatus.classList.toggle('editing',editing);
            kunciStatus.title=editing?'Data bisa diubah. Klik Simpan bila sudah pas.':'Klik Edit untuk mengubah data.';}
        render();}
    if(editBtn)editBtn.addEventListener('click',function(){
        setKunci(true);var e=el('kode_utama');if(e)e.focus();});
    form.addEventListener('submit',function(){
        form.querySelectorAll('select[disabled]')
            .forEach(function(e){e.disabled=false;});});
    els.forEach(function(e){
        e.addEventListener('input',render);e.addEventListener('change',render);});
    setKunci(false);
})();

/* Tahap 08 konfirmasi manusia, 09 penetapan/pengajuan,
   10 audit/umpan balik: panel gerbang sejak input (cermin
   KonfirmasiManusia / PenetapanKlaim / AuditUmpanBalik
   server; kelengkapan tahap sebelumnya dibaca dari atribut
   form). AI tidak memutuskan sendiri, pengajuan simulasi
   berlabel, aturan tidak belajar otomatis. */
(function () {
    'use strict';
    function pasang(cfg) {
        var form = document.querySelector('[data-'+cfg.nama+'-form]');
        if (!form) return;
        var els = form.querySelectorAll('[data-'+cfg.nama+'-field]');
        var editBtn = form.querySelector('[data-'+cfg.nama+'-edit]');
        var simpanBtn = form.querySelector('[data-'+cfg.nama+'-simpan]');
        var kunciStatus = form.querySelector('[data-'+cfg.nama+'-kunci-status]');
        var gerbang = form.querySelector('[data-'+cfg.nama+'-gerbang]');
        var editing = false;
        var sebelumLengkap = form.getAttribute('data-'+cfg.nama+'-'+cfg.sebelum+'-lengkap') === '1';
        var sebelumAlasan = form.getAttribute('data-'+cfg.nama+'-'+cfg.sebelum+'-alasan') || '';
        function el(key){return form.querySelector('[data-'+cfg.nama+'-field="'+key+'"]');}
        function val(key){var e=el(key);return e?String(e.value||'').trim():'';}
        function esc(t){return String(t).replace(/&/g,'&amp;').replace(/</g,'&lt;');}
        function nilai(){return cfg.nilai(val, sebelumLengkap, sebelumAlasan);}
        function render(){
            var h=nilai();
            form.querySelectorAll('[data-'+cfg.nama+'-lanjut]').forEach(function(b){
                var boleh=!editing&&h.lengkap;
                b.disabled=!boleh;
                b.title=boleh?cfg.judulLanjut:
                    editing?'Terkunci: klik Simpan dulu untuk mengunci '+cfg.label:
                    'Terkunci: '+cfg.label+' belum lengkap — '+h.alasan.join(' ');});
            if(gerbang){
                gerbang.innerHTML='<div class="notice'+(h.lengkap?'':' warn')+'"><span class="gate-ico" aria-hidden="true">'
                +(editing?'✎':h.lengkap?'✓':'✗')+'</span><div style="flex:1;min-width:0"><strong>'
                +(editing?'Mode edit':h.lengkap?esc(cfg.judulLengkap(h)):'✗ Belum lengkap — '+esc(h.status))
                +'</strong><p>'
                +(editing?cfg.pesanEdit+(h.alasan.length?' Masih belum lengkap:':''):
                  h.lengkap?cfg.pesanLengkap:
                  'Betulkan lewat Edit lalu Simpan:')
                +'</p>'+(h.lengkap&&!editing?'':'<ul class="alasan-list">'+h.alasan.map(function(a){
                    return '<li>'+esc(a)+'</li>';}).join('')+'</ul>')
                +'</div></div>';}
            return h;}
        function setKunci(ed){
            editing=!!ed;
            els.forEach(function(e){
                if(e.tagName==='SELECT')e.disabled=!editing;else e.readOnly=!editing;});
            if(editBtn)editBtn.disabled=editing;
            if(simpanBtn)simpanBtn.disabled=!editing;
            if(kunciStatus){kunciStatus.textContent=editing?'✎ Mode edit':'🔒 Terkunci';
                kunciStatus.classList.toggle('editing',editing);
                kunciStatus.title=editing?'Data bisa diubah. Klik Simpan bila sudah pas.':'Klik Edit untuk mengubah data.';}
            render();}
        if(editBtn)editBtn.addEventListener('click',function(){
            setKunci(true);var e=el(cfg.fokus);if(e)e.focus();});
        form.addEventListener('submit',function(){
            form.querySelectorAll('select[disabled]')
                .forEach(function(e){e.disabled=false;});});
        els.forEach(function(e){
            e.addEventListener('input',render);e.addEventListener('change',render);});
        setKunci(false);
    }

    var KEP_KONFIRMASI = ['Konfirmasi — hasil boleh disampaikan', 'Tahan — jangan sampaikan dulu'];
    var PENYAMPAI = ['Admin', 'Dokter'];
    var PENYAMPAIAN = ['Sudah disampaikan admin/dokter ke pasien/keluarga', 'Belum disampaikan'];
    pasang({
        nama: 'konfirmasi', sebelum: 'regulasi', fokus: 'catatan_konfirmasi',
        label: 'konfirmasi manusia tahap 08',
        judulLanjut: 'Lengkap, lanjut ke penetapan dan pengajuan tahap 09',
        judulLengkap: function(h){return '✓ '+h.status;},
        pesanEdit: 'Lengkapi catatan, keputusan konfirmasi, penyampai, dan penyampaian, lalu klik Simpan untuk mengunci lagi.',
        pesanLengkap: 'Berkas bisa lanjut ke penetapan dan pengajuan tahap 09 oleh petugas berwenang.',
        nilai: function(val, regulasiLengkap, regulasiAlasan){
            var alasan=[];
            if(!regulasiLengkap)alasan.push('Pencocokan regulasi tahap 07 belum lengkap: '+regulasiAlasan+' Berkas ditahan sampai tahap 07 beres.');
            if(KEP_KONFIRMASI.indexOf(val('keputusan_konfirmasi'))<0)alasan.push('Keputusan konfirmasi manusia belum dipilih.');
            else if(val('keputusan_konfirmasi')===KEP_KONFIRMASI[1])alasan.push('Konfirmasi manusia menahan penyampaian — hasil jangan disampaikan ke pasien/keluarga dulu sampai catatan konfirmasi beres.');
            if(!val('catatan_konfirmasi'))alasan.push('Catatan konfirmasi wajib diisi (dasar konfirmasi/penahanan internal, terutama untuk hasil Bersyarat/Tidak ditanggung).');
            if(PENYAMPAI.indexOf(val('penyampai'))<0)alasan.push('Penyampai ke pasien/keluarga belum dipilih (Admin atau Dokter).');
            if(PENYAMPAIAN.indexOf(val('penyampaian'))<0)alasan.push('Status penyampaian ke pasien/keluarga belum dipilih.');
            else if(val('penyampaian')===PENYAMPAIAN[1])alasan.push('Hasil belum disampaikan admin/dokter ke pasien/keluarga — berkas belum bisa lanjut ke penetapan tahap 09.');
            var lengkap=alasan.length===0;
            return{lengkap:lengkap,alasan:alasan,status:lengkap?
                'Terkonfirmasi manusia — sudah disampaikan, siap penetapan tahap 09':
                'Belum terkonfirmasi / belum disampaikan — berkas ditahan di tahap 08'};}
    });

    var KEP_PENETAPAN = ['Tetapkan dan ajukan klaim', 'Tahan — jangan ajukan dulu'];
    var KONFIRMASI_AJUKAN = ['Sudah diajukan manusia lewat e-Klaim (simulasi)', 'Belum diajukan'];
    pasang({
        nama: 'penetapan', sebelum: 'konfirmasi', fokus: 'catatan_penetapan',
        label: 'penetapan tahap 09',
        judulLanjut: 'Lengkap, lanjut ke audit dan umpan balik tahap 10',
        judulLengkap: function(h){return '✓ '+h.status;},
        pesanEdit: 'Lengkapi catatan, keputusan penetapan, dan konfirmasi pengajuan simulasi, lalu klik Simpan untuk mengunci lagi.',
        pesanLengkap: 'Berkas bisa lanjut ke audit log dan umpan balik tahap 10.',
        nilai: function(val, konfirmasiLengkap, konfirmasiAlasan){
            var alasan=[];
            if(!konfirmasiLengkap)alasan.push('Konfirmasi manusia tahap 08 belum lengkap: '+konfirmasiAlasan+' Berkas ditahan sampai tahap 08 beres.');
            if(KEP_PENETAPAN.indexOf(val('keputusan_penetapan'))<0)alasan.push('Keputusan penetapan petugas berwenang belum dipilih.');
            else if(val('keputusan_penetapan')===KEP_PENETAPAN[1])alasan.push('Petugas berwenang menahan penetapan — klaim jangan diajukan dulu sampai catatan penetapan beres.');
            if(!val('catatan_penetapan'))alasan.push('Catatan penetapan wajib diisi (dasar penetapan/penahanan petugas berwenang).');
            if(KONFIRMASI_AJUKAN.indexOf(val('konfirmasi_ajukan'))<0)alasan.push('Konfirmasi pengajuan manusia belum dipilih.');
            else if(val('konfirmasi_ajukan')===KONFIRMASI_AJUKAN[1])alasan.push('Klaim belum diajukan manusia lewat e-Klaim (simulasi) — berkas belum bisa lanjut ke audit tahap 10.');
            var lengkap=alasan.length===0;
            return{lengkap:lengkap,alasan:alasan,status:lengkap?
                'Ditetapkan dan diajukan (simulasi) — siap audit tahap 10':
                'Belum ditetapkan/diajukan — berkas ditahan di tahap 09'};}
    });

    var HASIL = ['Disetujui', 'Pending', 'Dikoreksi'];
    var STATUS_ATURAN = ['Tidak ada perubahan aturan', 'Usulan perubahan masuk peninjauan berversi'];
    pasang({
        nama: 'audit', sebelum: 'penetapan', fokus: 'alasan_hasil',
        label: 'audit dan umpan balik tahap 10',
        judulLanjut: 'Lengkap, catat akhir pengajuan simulasi',
        judulLengkap: function(h){return 'Status akhir: '+h.status;},
        pesanEdit: 'Lengkapi hasil BPJS simulasi, alasan, tindak lanjut, dan status aturan, lalu klik Simpan untuk mengunci lagi.',
        pesanLengkap: 'Audit dan umpan balik siap dicatat; berkas keluar dari antrean.',
        nilai: function(val, penetapanLengkap, penetapanAlasan){
            var alasan=[];
            if(!penetapanLengkap)alasan.push('Penetapan dan pengajuan tahap 09 belum lengkap: '+penetapanAlasan+' Berkas ditahan sampai tahap 09 beres.');
            if(HASIL.indexOf(val('hasil_bpjs'))<0)alasan.push('Hasil verifikasi BPJS simulasi belum dipilih (Disetujui/Pending/Dikoreksi).');
            else{
                if(val('hasil_bpjs')!=='Disetujui'&&!val('alasan_hasil'))alasan.push('Alasan hasil wajib diisi untuk Pending/Dikoreksi (dasar dari verifikator BPJS simulasi).');
                if(val('hasil_bpjs')!=='Disetujui'&&!val('tindak_lanjut'))alasan.push('Tindak lanjut wajib diisi untuk Pending/Dikoreksi (kelengkapan atau koreksi berkas).');}
            if(STATUS_ATURAN.indexOf(val('status_aturan'))<0)alasan.push('Status aturan belum dipilih (tidak ada perubahan, atau usulan masuk peninjauan berversi).');
            else if(val('status_aturan')===STATUS_ATURAN[1]&&!val('catatan_aturan'))alasan.push('Catatan usulan perubahan aturan wajib diisi bila usulan masuk peninjauan berversi (peninjauan, validasi, rilis berversi — tidak belajar otomatis).');
            var lengkap=alasan.length===0;
            var status=!lengkap?'Belum lengkap — audit/umpan balik belum bisa dicatat':
                val('hasil_bpjs')==='Disetujui'?'Disetujui (simulasi) — berkas selesai':
                val('hasil_bpjs')==='Pending'?'Pending (simulasi) — lengkapi lalu ajukan ulang; pending bukan uang hilang':
                val('hasil_bpjs')==='Dikoreksi'?'Dikoreksi (simulasi) — perbaiki sesuai alasan, tindak lanjut tercatat':
                'Belum ada hasil';
            return{lengkap:lengkap,alasan:alasan,status:status};}
    });
})();
