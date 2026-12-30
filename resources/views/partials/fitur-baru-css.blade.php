{{--
    Gaya tambahan untuk fitur Skor Kesiapan Syariah, Simulasi Akad,
    dan Tanya Syariah. Di-include satu kali oleh koordinator pada
    layout (misalnya di dalam <head> setelah app.css). Seluruh kelas
    berawalan fb- agar tidak bertabrakan dengan CSS utama, dan
    memakai variabel warna yang sudah ada di public/css/app.css.
--}}
<style>
/* Skor: pertanyaan dan pilihan jawaban bertingkat */
.fb-pertanyaan{font-weight:600;color:var(--tinta-2);margin:0}
.fb-opsi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px}
.form label.fb-opsi{display:flex;align-items:flex-start;gap:10px;height:100%;
  padding:14px 16px;border:1.5px solid #c9d8ce;border-radius:var(--radius-sm);
  background:#fff;font-weight:600;cursor:pointer;
  transition:border-color .15s ease,background .15s ease,box-shadow .15s ease}
.form label.fb-opsi:hover{border-color:var(--emas-500)}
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
.fb-table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;margin:14px 0}
.fb-table-wrap .table{min-width:560px}
@media (max-width:640px){
  .fb-table-wrap .table{min-width:480px}
  .fb-table-wrap .table th,.fb-table-wrap .table td{padding:10px}
}

/* Tanya Syariah: tombol pertanyaan populer */
.fb-chip-grid{display:flex;flex-wrap:wrap;gap:10px;margin-top:6px}
.fb-chip{display:inline-flex;align-items:center;min-height:48px;
  padding:10px 18px;border:1.5px solid #c9d8ce;border-radius:999px;
  background:#fff;color:var(--zamrud-900);font-weight:700;font-size:.95rem;
  transition:border-color .15s ease,background .15s ease,transform .15s ease}
.fb-chip:hover{border-color:var(--emas-500);background:var(--emas-50);
  text-decoration:none;transform:translateY(-1px)}
</style>
