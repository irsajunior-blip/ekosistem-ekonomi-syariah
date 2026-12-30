{{--
    Gaya tambahan untuk fitur Skor Kesiapan Syariah, Simulasi Akad,
    dan Tanya Syariah. Di-include satu kali oleh koordinator pada
    layout (misalnya di dalam <head> setelah app.css). Seluruh kelas
    berawalan fb- agar tidak bertabrakan dengan CSS utama, dan
    memakai variabel warna yang sudah ada di public/css/app.css.
--}}
<style>
/* Skor: pertanyaan dan pilihan jawaban bertingkat */
.fb-pertanyaan{font-weight:600;color:var(--tinta-2);margin:0;overflow-wrap:break-word}
.fb-opsi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px}
.form label.fb-opsi{display:flex;align-items:flex-start;gap:10px;height:100%;
  padding:14px 16px;border:1.5px solid #c9d8ce;border-radius:var(--radius-sm);
  background:#fff;font-weight:600;cursor:pointer;
  transition:border-color .15s ease,background .15s ease,box-shadow .15s ease}
.form label.fb-opsi:hover{border-color:var(--emas-500)}
.form label.fb-opsi:focus-within{border-color:var(--emas-500);
  box-shadow:0 0 0 4px rgba(245,158,11,.22)}
.form label.fb-opsi span{min-width:0;overflow-wrap:break-word}
.form label.fb-opsi:has(input:checked){border-color:var(--zamrud-700);
  background:var(--zamrud-50);box-shadow:0 0 0 3px rgba(5,150,105,.18)}
.form label.fb-opsi input[type=radio]{width:20px;height:20px;flex:none;margin-top:2px;
  accent-color:var(--zamrud-700)}
@media (max-width:640px){
  .fb-opsi-grid{grid-template-columns:1fr}
}

/* Skor: angka besar dan batang progres pada halaman hasil */
.fb-skor-head{display:flex;gap:22px;align-items:center;flex-wrap:wrap;margin-bottom:18px}
.fb-skor-angka{display:flex;align-items:baseline;gap:4px;flex:none;
  padding:18px 24px;border-radius:var(--radius);color:#fff;
  background:linear-gradient(140deg,var(--zamrud-900),var(--zamrud-700));
  box-shadow:var(--bayang)}
.fb-skor-angka strong{font-size:3rem;line-height:1;font-weight:800;color:var(--emas-300)}
.fb-skor-angka span{font-weight:700;color:#cfe9da}
.fb-skor-head>div:last-child{flex:1 1 260px;min-width:min(260px,100%)}
.fb-skor-head p{margin:0;color:var(--tinta-2)}
.fb-bar{height:16px;border-radius:999px;background:var(--zamrud-100);
  overflow:hidden;margin:6px 0 12px}
.fb-bar span{display:block;height:100%;border-radius:999px;
  background:linear-gradient(90deg,var(--zamrud-600),var(--emas-400))}

/* Tabel perbandingan simulasi dan rincian skor: aman di layar HP */
.fb-table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;margin:14px 0;
  border:1px solid var(--garis);border-radius:var(--radius-sm)}
.fb-table-wrap .table{min-width:560px}
@media (max-width:640px){
  .fb-table-wrap .table{min-width:480px}
  .fb-table-wrap .table th,.fb-table-wrap .table td{padding:10px}
}

/* Tanya Syariah: tombol pertanyaan populer */
.fb-chip-grid{display:flex;flex-wrap:wrap;gap:10px;margin-top:6px}
.fb-chip{display:inline-flex;align-items:center;min-height:48px;max-width:100%;
  overflow-wrap:anywhere;text-align:left;line-height:1.35;
  padding:10px 18px;border:1.5px solid #c9d8ce;border-radius:999px;
  background:#fff;color:var(--zamrud-900);font-weight:700;font-size:.95rem;
  transition:border-color .15s ease,background .15s ease,transform .15s ease}
.fb-chip:hover{border-color:var(--emas-500);background:var(--emas-50);
  text-decoration:none;transform:translateY(-1px)}

/* Skor & Simulasi: kotak teks siap salin (WhatsApp) */
.fb-copy-box{margin-top:18px;padding:16px;border:1.5px dashed #c9d8ce;
  border-radius:var(--radius-sm);background:var(--zamrud-50)}
.fb-copy-box h3{margin:0 0 8px;font-size:1rem}
.fb-copy-text{width:100%;max-width:100%;min-height:120px;padding:12px 14px;font:inherit;
  font-size:.95rem;line-height:1.55;color:var(--tinta-2);background:#fff;
  border:1.5px solid #c9d8ce;border-radius:var(--radius-sm);resize:vertical}
.fb-copy-row{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:10px}
.fb-copy-status{font-weight:700;color:var(--zamrud-700);font-size:.92rem}
.fb-copy-text:focus{outline:none;border-color:var(--emas-500);
  box-shadow:0 0 0 4px rgba(245,158,11,.22)}

/* Skor: target 30/90 hari, langkah konkret, riwayat & perkembangan */
.fb-target-skor{font-size:1.6rem;font-weight:800;color:var(--zamrud-900);margin:4px 0}
.fb-langkah-list{margin:10px 0;padding-left:20px;color:var(--tinta-2)}
.fb-langkah-list li{margin-bottom:6px;overflow-wrap:break-word}
.fb-trend{font-weight:800}
.fb-trend-naik{color:var(--zamrud-700)}
.fb-trend-turun{color:#b91c1c}
.fb-trend-tetap{color:var(--muted)}
.fb-riwayat-list{margin:8px 0;padding-left:20px;color:var(--tinta-2)}
.fb-riwayat-list li{margin-bottom:4px;overflow-wrap:break-word}

/* Simulasi: tabel angsuran per bulan yang dapat digulir di HP */
.fb-scroll-table{overflow:auto;-webkit-overflow-scrolling:touch;
  max-height:420px;margin:14px 0;border:1.5px solid #e2e8f0;
  border-radius:var(--radius-sm)}
.fb-scroll-table .table{min-width:480px;margin:0}
.fb-scroll-table thead th{position:sticky;top:0;background:#fff;z-index:1}
@media (max-width:640px){
  .fb-scroll-table .table{min-width:420px}
  .fb-scroll-table .table th,.fb-scroll-table .table td{padding:9px 10px}
  .fb-copy-text{min-height:140px}
}

/* Jejak Ponorogo–Madiun: filter, kartu, dan halaman detail entri */
.fb-jejak-filter-aksi{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.fb-jejak-hasil{display:flex;gap:10px;flex-wrap:wrap;align-items:center;
  justify-content:space-between;margin:14px 0 4px}
.fb-jejak-hasil p{margin:0}
.fb-jejak-reset{font-weight:800;color:var(--zamrud-700)}
.fb-jejak-kartu h3 a{color:inherit}
.fb-jejak-kartu h3 a:hover{color:var(--zamrud-700);text-decoration:none}
.fb-jejak-meta{display:grid;gap:12px;margin:18px 0}
.fb-jejak-meta dt{font-weight:800;color:var(--zamrud-950);font-size:.92rem;
  letter-spacing:.02em;text-transform:uppercase}
.fb-jejak-meta dd{margin:2px 0 0;color:var(--tinta-2);overflow-wrap:break-word}
.fb-jejak-badge-row{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:6px}
.fb-jejak-kembali{display:inline-flex;align-items:center;gap:6px;min-height:48px;
  padding:8px 0;font-weight:800;color:var(--zamrud-700);margin-bottom:8px}
@media (max-width:640px){
  .fb-jejak-filter-aksi .btn{flex:1 1 auto}
  .fb-jejak-hasil{flex-direction:column;align-items:flex-start}
}

/* Radar: kartu angka ringkasan hari ini di panel terang */
.fb-stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:12px;margin-top:1rem}
.fb-stat{background:var(--zamrud-50);border:1px solid var(--garis);
  border-radius:16px;padding:16px 18px}
.fb-stat b{display:block;font-size:1.3rem;line-height:1.25;
  color:var(--zamrud-900);overflow-wrap:anywhere}
.fb-stat span{color:var(--tinta-2);font-size:.9rem}
@media (max-width:640px){
  .fb-stat-grid{grid-template-columns:1fr 1fr}
  .fb-stat b{font-size:1.08rem}
}

/* Radar & Tanya: baris tombol aksi yang rapi di HP */
.fb-aksi{display:flex;flex-wrap:wrap;gap:12px;margin-top:1rem}
@media (max-width:640px){
  .fb-aksi .btn{flex:1 1 100%;text-align:center}
}

/* Radar: tautan materi edukasi terkait pada kartu arsip */
.fb-materi-terkait{font-size:.94rem;color:var(--tinta-2)}
.fb-materi-terkait a{font-weight:700;color:var(--zamrud-700)}

/* Tanya Syariah: riwayat pertanyaan sesi */
.fb-riwayat{list-style:none;margin:6px 0 0;padding:0;display:grid;gap:8px}
.fb-riwayat a{display:flex;align-items:center;min-height:48px;overflow-wrap:anywhere;
  padding:10px 16px;border:1.5px solid #c9d8ce;border-radius:var(--radius-sm);
  background:#fff;color:var(--zamrud-900);font-weight:600;
  transition:border-color .15s ease,background .15s ease}
.fb-riwayat a:hover{border-color:var(--emas-500);background:var(--emas-50);
  text-decoration:none}
</style>
