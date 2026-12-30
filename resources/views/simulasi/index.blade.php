@extends('layouts.app')
@section('title', 'Simulasi Akad Interaktif — Ekosistem Ekonomi Syariah')
@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $persen = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',') . '%';
@endphp
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Simulasi Akad', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Simulasi Akad Interaktif</h1>
<p class="lead">Bandingkan cara kerja akad syariah dengan skema konvensional memakai angka Anda sendiri: murabahah melawan kredit berbunga, titipan wadiah melawan investasi mudharabah, pembiayaan usaha musyarakah dan mudharabah, serta ijarah untuk sewa manfaat aset. Seluruh hasil adalah ilustrasi berdasarkan asumsi yang Anda isi, bukan penawaran produk dan bukan janji imbal hasil.</p>

<nav class="fb-chip-grid" aria-label="Pilih simulasi akad">
    <a class="fb-chip" href="#murabahah">Murabahah vs Kredit</a>
    <a class="fb-chip" href="#wadiah-mudharabah">Wadiah vs Mudharabah</a>
    <a class="fb-chip" href="#bagi-hasil-usaha">Musyarakah &amp; Mudharabah Usaha</a>
    <a class="fb-chip" href="#ijarah">Ijarah</a>
</nav>

@if($errors->any())
    <div class="alert alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<h2 class="section-title" id="murabahah">Murabahah vs Kredit Konvensional</h2>
<p class="lead">Murabahah adalah akad jual beli: lembaga membeli barang lalu menjualnya kepada Anda dengan harga pokok dan margin yang dinyatakan terbuka dan disepakati di awal, sehingga total kewajiban tetap sejak akad. Kredit konvensional adalah utang uang berbunga: bunga dihitung dari sisa pokok, dan total kewajiban mengikuti suku bunga yang berlaku.</p>

<form method="post" action="{{ route('simulasi.hitung') }}#murabahah" class="panel form">
    @csrf
    <input type="hidden" name="simulasi" value="murabahah">
    <label>Harga barang (Rp)
        <input type="number" name="harga" step="any" min="1" required value="{{ old('harga', $inputMurabahah['harga']) }}">
    </label>
    <label>Uang muka (Rp)
        <input type="number" name="uang_muka" step="any" min="0" required value="{{ old('uang_muka', $inputMurabahah['uang_muka']) }}">
        <small>Sisanya adalah jumlah pembiayaan murabahah atau pokok kredit.</small>
    </label>
    <label>Tenor (bulan)
        <input type="number" name="tenor_bulan" step="1" min="1" max="360" required value="{{ old('tenor_bulan', $inputMurabahah['tenor_bulan']) }}">
    </label>
    <label>Margin murabahah total (% dari jumlah pembiayaan, selama tenor)
        <input type="number" name="margin_persen" step="any" min="0" max="200" required value="{{ old('margin_persen', $inputMurabahah['margin_persen']) }}">
        <small>Margin dinyatakan sekali di awal akad dan tidak bertambah karena keterlambatan pembayaran.</small>
    </label>
    <label>Bunga kredit konvensional (% per tahun, anuitas)
        <input type="number" name="bunga_persen" step="any" min="0" max="100" required value="{{ old('bunga_persen', $inputMurabahah['bunga_persen']) }}">
        <small>Angsuran anuitas: bunga bulanan dihitung dari sisa pokok utang.</small>
    </label>
    <button class="btn btn-primary" type="submit">Simulasikan Murabahah vs Kredit</button>
</form>

@if($hasilMurabahah)
    <section class="panel result" aria-live="polite">
        <h2>Hasil Simulasi Murabahah vs Kredit</h2>
        <p>Jumlah pembiayaan atau pokok kredit sebesar <strong>{{ $rp($hasilMurabahah['pokok']) }}</strong> selama {{ $inputMurabahah['tenor_bulan'] }} bulan, dengan margin murabahah {{ $persen($inputMurabahah['margin_persen']) }} total dan bunga konvensional {{ $persen($inputMurabahah['bunga_persen']) }} per tahun.</p>
        <div class="fb-table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Komponen</th><th>Murabahah (jual beli)</th><th>Kredit konvensional (utang berbunga)</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Margin / total bunga</th>
                        <td>Margin {{ $rp($hasilMurabahah['margin']) }}</td>
                        <td>Bunga {{ $rp($hasilMurabahah['total_bunga']) }}</td>
                    </tr>
                    <tr>
                        <th>Angsuran per bulan</th>
                        <td><strong>{{ $rp($hasilMurabahah['angsuran_murabahah']) }}</strong></td>
                        <td><strong>{{ $rp($hasilMurabahah['angsuran_konvensional']) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Total angsuran selama tenor</th>
                        <td>{{ $rp($hasilMurabahah['total_angsuran_murabahah']) }}</td>
                        <td>{{ $rp($hasilMurabahah['total_angsuran_konvensional']) }}</td>
                    </tr>
                    <tr>
                        <th>Total bayar termasuk uang muka</th>
                        <td><strong>{{ $rp($hasilMurabahah['total_bayar_murabahah']) }}</strong></td>
                        <td><strong>{{ $rp($hasilMurabahah['total_bayar_konvensional']) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        @if($hasilMurabahah['selisih'] > 0)
            <p>Pada asumsi ini, total bayar murabahah lebih ringan <strong>{{ $rp($hasilMurabahah['selisih']) }}</strong> dibandingkan kredit konvensional.</p>
        @elseif($hasilMurabahah['selisih'] < 0)
            <p>Pada asumsi ini, total bayar murabahah lebih besar <strong>{{ $rp(abs($hasilMurabahah['selisih'])) }}</strong> dibandingkan kredit konvensional. Perbedaan harga tidak mengubah perbedaan akadnya: murabahah adalah jual beli dengan harga pasti di awal, kredit adalah utang berbunga.</p>
        @else
            <p>Pada asumsi ini, total bayar kedua skema sama besar; yang berbeda adalah akadnya: jual beli dengan harga pasti di awal melawan utang berbunga.</p>
        @endif
        <h3>Tabel Angsuran Murabahah per Bulan</h3>
        <p class="muted">Angsuran tetap setiap bulan dan sisa kewajiban menurun lurus, karena total harga jual sudah pasti sejak akad. Gulir tabel untuk melihat seluruh {{ $inputMurabahah['tenor_bulan'] }} bulan.</p>
        <div class="fb-scroll-table">
            <table class="table">
                <thead>
                    <tr><th>Bulan</th><th>Angsuran</th><th>Kumulatif Terbayar</th><th>Sisa Kewajiban</th></tr>
                </thead>
                <tbody>
                    @foreach($hasilMurabahah['jadwal'] as $j)
                        <tr>
                            <th>{{ $j['bulan'] }}</th>
                            <td>{{ $rp($j['angsuran']) }}</td>
                            <td>{{ $rp($j['kumulatif']) }}</td>
                            <td>{{ $rp($j['sisa']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="dalil-list">
            <blockquote class="dalil">QS Al-Baqarah [2]:275 — Allah menghalalkan jual beli dan mengharamkan riba.</blockquote>
            <blockquote class="dalil">Fatwa DSN-MUI No. 04/DSN-MUI/IV/2000 tentang Murabahah — harga jual adalah harga pokok ditambah margin yang disepakati, dan nasabah membayarnya sesuai kesepakatan.</blockquote>
        </div>
        <div class="fb-copy-box">
            <h3>Ringkasan Siap Salin</h3>
            <textarea class="fb-copy-text" id="teks-murabahah" readonly rows="6">{{ $hasilMurabahah['teks_salin'] }}</textarea>
            <div class="fb-copy-row">
                <button class="btn btn-primary" type="button" data-copy-target="teks-murabahah">Salin Ringkasan</button>
                <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
            </div>
        </div>
        <p class="muted">Angka di atas belum memperhitungkan biaya administrasi, asuransi atau takaful, denda, dan pelunasan dipercepat. Ketentuan produk sebenarnya mengikuti akad dan dokumen resmi lembaga yang Anda pilih.</p>
    </section>
@endif

<h2 class="section-title" id="wadiah-mudharabah">Wadiah vs Mudharabah</h2>
<p class="lead">Wadiah adalah titipan: dana dijaga dan wajib dikembalikan saat Anda minta, dan bank boleh memberi bonus sukarela yang tidak dijanjikan dalam akad. Mudharabah adalah investasi bagi hasil: dana dikelola bank, keuntungan dibagi sesuai nisbah yang disepakati, dan hasil sebenarnya mengikuti kinerja pengelolaan dana.</p>

<form method="post" action="{{ route('simulasi.hitung') }}#wadiah-mudharabah" class="panel form">
    @csrf
    <input type="hidden" name="simulasi" value="wadiah-mudharabah">
    <label>Saldo rata-rata (Rp)
        <input type="number" name="saldo" step="any" min="1" required value="{{ old('saldo', $inputWadiah['saldo']) }}">
    </label>
    <label>Jangka waktu (bulan)
        <input type="number" name="jangka_bulan" step="1" min="1" max="120" required value="{{ old('jangka_bulan', $inputWadiah['jangka_bulan']) }}">
    </label>
    <label>Nisbah nasabah (% dari hasil investasi)
        <input type="number" name="nisbah_nasabah" step="any" min="0" max="100" required value="{{ old('nisbah_nasabah', $inputWadiah['nisbah_nasabah']) }}">
        <small>Sisanya menjadi bagian bank sebagai pengelola (mudharib).</small>
    </label>
    <label>Asumsi hasil investasi tahunan (% per tahun, sebelum dibagi nisbah)
        <input type="number" name="indikasi_bagi_hasil" step="any" min="0" max="100" required value="{{ old('indikasi_bagi_hasil', $inputWadiah['indikasi_bagi_hasil']) }}">
        <small>Angka ilustrasi untuk memahami cara hitung bagi hasil. Hasil investasi sebenarnya tidak dijanjikan dan dapat berbeda setiap periode.</small>
    </label>
    <label>Ilustrasi bonus wadiah (% per tahun)
        <input type="number" name="bonus_wadiah" step="any" min="0" max="100" required value="{{ old('bonus_wadiah', $inputWadiah['bonus_wadiah']) }}">
        <small>Bonus wadiah bersifat sukarela dari bank dan tidak disyaratkan dalam akad; angka ini hanya ilustrasi.</small>
    </label>
    <button class="btn btn-primary" type="submit">Simulasikan Wadiah vs Mudharabah</button>
</form>

@if($hasilWadiah)
    <section class="panel result" aria-live="polite">
        <h2>Hasil Simulasi Wadiah vs Mudharabah</h2>
        <p>Saldo rata-rata <strong>{{ $rp($inputWadiah['saldo']) }}</strong> selama {{ $inputWadiah['jangka_bulan'] }} bulan, dengan nisbah nasabah {{ $persen($inputWadiah['nisbah_nasabah']) }}, asumsi hasil investasi {{ $persen($inputWadiah['indikasi_bagi_hasil']) }} per tahun, dan ilustrasi bonus wadiah {{ $persen($inputWadiah['bonus_wadiah']) }} per tahun.</p>
        <div class="fb-table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Komponen</th><th>Mudharabah (investasi bagi hasil)</th><th>Wadiah (titipan)</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Dasar perhitungan</th>
                        <td>Hasil investasi ilustratif {{ $rp($hasilWadiah['hasil_investasi']) }}, dibagi nisbah nasabah {{ $persen($inputWadiah['nisbah_nasabah']) }} dan bank {{ $persen(100 - $inputWadiah['nisbah_nasabah']) }}</td>
                        <td>Bonus sukarela ilustratif {{ $persen($inputWadiah['bonus_wadiah']) }} per tahun, tidak dijanjikan dalam akad</td>
                    </tr>
                    <tr>
                        <th>Estimasi diterima nasabah</th>
                        <td><strong>{{ $rp($hasilWadiah['bagi_hasil_nasabah']) }}</strong></td>
                        <td><strong>{{ $rp($hasilWadiah['bonus_wadiah']) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Rata-rata per bulan</th>
                        <td>{{ $rp($hasilWadiah['bagi_hasil_per_bulan']) }}</td>
                        <td>{{ $rp($hasilWadiah['bonus_per_bulan']) }}</td>
                    </tr>
                    <tr>
                        <th>Saldo akhir estimasi</th>
                        <td>{{ $rp($hasilWadiah['saldo_akhir_mudharabah']) }}</td>
                        <td>{{ $rp($hasilWadiah['saldo_akhir_wadiah']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @if($hasilWadiah['selisih'] > 0)
            <p>Pada asumsi ilustratif ini, estimasi bagi hasil mudharabah lebih besar <strong>{{ $rp($hasilWadiah['selisih']) }}</strong> daripada ilustrasi bonus wadiah, sejalan dengan sifatnya sebagai investasi yang hasilnya mengikuti kinerja pengelolaan dana.</p>
        @elseif($hasilWadiah['selisih'] < 0)
            <p>Pada asumsi ilustratif ini, ilustrasi bonus wadiah lebih besar <strong>{{ $rp(abs($hasilWadiah['selisih'])) }}</strong> daripada estimasi bagi hasil mudharabah. Bonus wadiah tetap bersifat sukarela dan tidak dapat dijadikan patokan tetap.</p>
        @else
            <p>Pada asumsi ilustratif ini, estimasi kedua skema sama besar; yang berbeda adalah akadnya: titipan melawan investasi bagi hasil.</p>
        @endif
        <div class="dalil-list">
            <blockquote class="dalil">Fatwa DSN-MUI No. 01/DSN-MUI/IV/2000 tentang Giro dan No. 02/DSN-MUI/IV/2000 tentang Tabungan — simpanan wadiah bersifat titipan yang dapat diambil sewaktu-waktu, dan bonusnya tidak boleh disyaratkan di awal.</blockquote>
            <blockquote class="dalil">Fatwa DSN-MUI No. 03/DSN-MUI/IV/2000 tentang Deposito — deposito mudharabah adalah investasi berjangka dengan pembagian hasil sesuai nisbah yang disepakati.</blockquote>
        </div>
        <div class="fb-copy-box">
            <h3>Ringkasan Siap Salin</h3>
            <textarea class="fb-copy-text" id="teks-wadiah" readonly rows="6">{{ $hasilWadiah['teks_salin'] }}</textarea>
            <div class="fb-copy-row">
                <button class="btn btn-primary" type="button" data-copy-target="teks-wadiah">Salin Ringkasan</button>
                <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
            </div>
        </div>
        <p class="muted">Simulasi ini memakai saldo rata-rata tetap dan asumsi hasil yang Anda isi. Bagi hasil sebenarnya dihitung bank dari pendapatan pengelolaan dana setiap periode dan tidak dijanjikan di awal; bonus wadiah sepenuhnya kebijakan sukarela bank.</p>
    </section>
@endif

<h2 class="section-title" id="bagi-hasil-usaha">Musyarakah &amp; Mudharabah: Pembiayaan Usaha</h2>
<p class="lead">Pada musyarakah, lembaga dan pengusaha sama-sama menyetor modal; keuntungan dibagi sesuai nisbah kesepakatan dan kerugian ditanggung sesuai porsi modal. Pada mudharabah, modal seluruhnya dari lembaga sebagai pemilik modal (shahibul mal) dan pengusaha mengelola usaha sebagai mudharib; keuntungan dibagi sesuai nisbah, kerugian finansial ditanggung pemilik modal kecuali terbukti kelalaian pengelola. Asumsi keuntungan bulanan di bawah ini adalah angka ilustratif untuk memahami cara hitung bagi hasil, bukan janji hasil usaha.</p>

<form method="post" action="{{ route('simulasi.hitung') }}#bagi-hasil-usaha" class="panel form">
    @csrf
    <input type="hidden" name="simulasi" value="bagi-hasil-usaha">
    <label>Akad pembiayaan usaha
        <select name="akad_usaha" required>
            <option value="musyarakah" @selected(old('akad_usaha', $inputBagiHasil['akad_usaha']) === 'musyarakah')>Musyarakah — kedua pihak menyetor modal</option>
            <option value="mudharabah" @selected(old('akad_usaha', $inputBagiHasil['akad_usaha']) === 'mudharabah')>Mudharabah — modal dari lembaga, usaha dikelola pengusaha</option>
        </select>
    </label>
    <label>Modal lembaga (Rp)
        <input type="number" name="modal_lembaga" step="any" min="1" required value="{{ old('modal_lembaga', $inputBagiHasil['modal_lembaga']) }}">
    </label>
    <label>Modal pengusaha (Rp)
        <input type="number" name="modal_pengusaha" step="any" min="0" required value="{{ old('modal_pengusaha', $inputBagiHasil['modal_pengusaha']) }}">
        <small>Wajib diisi pada musyarakah. Pada mudharabah isi 0 karena modal seluruhnya dari pemilik modal.</small>
    </label>
    <label>Nisbah keuntungan lembaga (% dari keuntungan usaha)
        <input type="number" name="nisbah_lembaga" step="any" min="0" max="100" required value="{{ old('nisbah_lembaga', $inputBagiHasil['nisbah_lembaga']) }}">
        <small>Sisanya menjadi bagian pengusaha. Nisbah disepakati di awal dan tidak harus sama dengan porsi modal.</small>
    </label>
    <label>Asumsi keuntungan usaha per bulan (Rp, ilustratif)
        <input type="number" name="keuntungan_bulanan" step="any" min="0" required value="{{ old('keuntungan_bulanan', $inputBagiHasil['keuntungan_bulanan']) }}">
        <small>Angka ilustrasi untuk memahami cara hitung. Keuntungan usaha sebenarnya tidak dijanjikan dan dapat berbeda setiap bulan, termasuk kemungkinan rugi.</small>
    </label>
    <label>Jangka usaha (bulan)
        <input type="number" name="jangka_usaha_bulan" step="1" min="1" max="120" required value="{{ old('jangka_usaha_bulan', $inputBagiHasil['jangka_usaha_bulan']) }}">
    </label>
    <button class="btn btn-primary" type="submit">Simulasikan Bagi Hasil Usaha</button>
</form>

@if($hasilBagiHasil)
    <section class="panel result" aria-live="polite">
        <h2>Hasil Simulasi {{ $hasilBagiHasil['akad'] === 'musyarakah' ? 'Musyarakah' : 'Mudharabah' }} Pembiayaan Usaha</h2>
        <p>Modal total <strong>{{ $rp($hasilBagiHasil['modal_total']) }}</strong> (lembaga {{ $rp($inputBagiHasil['modal_lembaga']) }} atau {{ $persen($hasilBagiHasil['porsi_modal_lembaga']) }}, pengusaha {{ $rp($inputBagiHasil['modal_pengusaha']) }} atau {{ $persen($hasilBagiHasil['porsi_modal_pengusaha']) }}) selama {{ $inputBagiHasil['jangka_usaha_bulan'] }} bulan, dengan nisbah keuntungan lembaga {{ $persen($inputBagiHasil['nisbah_lembaga']) }} dan pengusaha {{ $persen($hasilBagiHasil['nisbah_pengusaha']) }}.</p>
        <p>Asumsi keuntungan ilustratif <strong>{{ $rp($inputBagiHasil['keuntungan_bulanan']) }} per bulan</strong> ({{ $persen($hasilBagiHasil['keuntungan_persen_modal']) }} dari modal total) adalah angka contoh untuk memahami cara hitung, bukan janji hasil usaha.</p>
        <div class="fb-table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Komponen</th><th>Lembaga</th><th>Pengusaha</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Modal disetor</th>
                        <td>{{ $rp($inputBagiHasil['modal_lembaga']) }}</td>
                        <td>{{ $rp($inputBagiHasil['modal_pengusaha']) }}</td>
                    </tr>
                    <tr>
                        <th>Bagi hasil per bulan (asumsi ilustratif)</th>
                        <td><strong>{{ $rp($hasilBagiHasil['bagi_lembaga_per_bulan']) }}</strong></td>
                        <td><strong>{{ $rp($hasilBagiHasil['bagi_pengusaha_per_bulan']) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Total bagi hasil selama {{ $inputBagiHasil['jangka_usaha_bulan'] }} bulan</th>
                        <td>{{ $rp($hasilBagiHasil['total_bagi_lembaga']) }}</td>
                        <td>{{ $rp($hasilBagiHasil['total_bagi_pengusaha']) }}</td>
                    </tr>
                    <tr>
                        <th>Total diterima termasuk modal kembali*</th>
                        <td><strong>{{ $rp($hasilBagiHasil['total_diterima_lembaga']) }}</strong></td>
                        <td><strong>{{ $rp($hasilBagiHasil['total_diterima_pengusaha']) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="muted">*Dengan asumsi usaha berjalan sesuai ilustrasi keuntungan di atas dan modal kembali utuh pada akhir jangka. Total keuntungan ilustratif selama jangka sebesar {{ $rp($hasilBagiHasil['total_keuntungan']) }}.</p>
        @if($hasilBagiHasil['akad'] === 'musyarakah')
            <p>Contoh skenario rugi: bila usaha merugi {{ $rp($hasilBagiHasil['contoh_rugi']) }} (ilustrasi 10% modal total), kerugian ditanggung sesuai porsi modal — lembaga {{ $rp($hasilBagiHasil['rugi_lembaga']) }} dan pengusaha {{ $rp($hasilBagiHasil['rugi_pengusaha']) }} — bukan sesuai nisbah keuntungan.</p>
        @else
            <p>Contoh skenario rugi: bila usaha merugi {{ $rp($hasilBagiHasil['contoh_rugi']) }} (ilustrasi 10% modal total), kerugian finansial ditanggung lembaga sebagai pemilik modal sebesar {{ $rp($hasilBagiHasil['rugi_lembaga']) }}, sedangkan pengusaha kehilangan hasil jerih payahnya; pengecualian berlaku bila terbukti ada kelalaian atau pelanggaran pengelola.</p>
        @endif
        <div class="dalil-list">
            <blockquote class="dalil">QS An-Nisa [4]:29 — jangan memakan harta sesama dengan cara batil, kecuali perdagangan atas dasar suka sama suka.</blockquote>
            <blockquote class="dalil">Fatwa DSN-MUI No. 07/DSN-MUI/IV/2000 tentang Pembiayaan Mudharabah dan No. 08/DSN-MUI/IV/2000 tentang Pembiayaan Musyarakah — keuntungan dibagi menurut nisbah yang disepakati, kerugian mengikuti kaidah masing-masing akad.</blockquote>
        </div>
        <div class="card-actions">
            <a class="btn btn-outline-dark" href="{{ route('edukasi.show', 'bagi-hasil-mudharabah-musyarakah') }}">Materi: Bagi Hasil Mudharabah dan Musyarakah @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
        </div>
        <div class="fb-copy-box">
            <h3>Ringkasan Siap Salin</h3>
            <textarea class="fb-copy-text" id="teks-bagi-hasil" readonly rows="7">{{ $hasilBagiHasil['teks_salin'] }}</textarea>
            <div class="fb-copy-row">
                <button class="btn btn-primary" type="button" data-copy-target="teks-bagi-hasil">Salin Ringkasan</button>
                <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
            </div>
        </div>
        <p class="muted">Simulasi ini belum memperhitungkan biaya administrasi, jaminan, pajak, dan ketentuan pengembalian modal bertahap. Ketentuan pembiayaan sebenarnya mengikuti akad dan dokumen resmi lembaga yang Anda pilih.</p>
    </section>
@endif

<h2 class="section-title" id="ijarah">Ijarah: Sewa Manfaat Aset</h2>
<p class="lead">Ijarah adalah akad sewa atas manfaat barang atau jasa dengan ujrah yang disepakati; kepemilikan aset tetap pada pemberi sewa selama masa sewa. Pada varian ijarah muntahiya bittamlik (IMBT), kepemilikan berpindah kepada penyewa di akhir masa sewa. Dalam ilustrasi ini ujrah dihitung dari nilai aset dikurangi uang muka bila ada, ditambah margin sewa total selama tenor, lalu dibagi rata per bulan.</p>

<form method="post" action="{{ route('simulasi.hitung') }}#ijarah" class="panel form">
    @csrf
    <input type="hidden" name="simulasi" value="ijarah">
    <label>Nilai aset yang disewa (Rp)
        <input type="number" name="nilai_aset" step="any" min="1" required value="{{ old('nilai_aset', $inputIjarah['nilai_aset']) }}">
        <small>Contoh: kendaraan, mesin produksi, atau peralatan usaha.</small>
    </label>
    <label>Uang muka (Rp, bila ada)
        <input type="number" name="uang_muka_ijarah" step="any" min="0" required value="{{ old('uang_muka_ijarah', $inputIjarah['uang_muka_ijarah']) }}">
        <small>Isi 0 bila tanpa uang muka. Uang muka mengurangi dasar perhitungan ujrah dalam ilustrasi ini.</small>
    </label>
    <label>Tenor sewa (bulan)
        <input type="number" name="tenor_ijarah" step="1" min="1" max="360" required value="{{ old('tenor_ijarah', $inputIjarah['tenor_ijarah']) }}">
    </label>
    <label>Margin sewa total (% dari dasar sewa, selama tenor)
        <input type="number" name="margin_sewa_persen" step="any" min="0" max="200" required value="{{ old('margin_sewa_persen', $inputIjarah['margin_sewa_persen']) }}">
        <small>Ujrah total disepakati di awal akad sehingga sewa bulanan tetap selama tenor.</small>
    </label>
    <label>Akhir masa sewa
        <select name="akhir_ijarah" required>
            <option value="imbt" @selected(old('akhir_ijarah', $inputIjarah['akhir_ijarah']) === 'imbt')>Ijarah muntahiya bittamlik — kepemilikan berpindah di akhir</option>
            <option value="murni" @selected(old('akhir_ijarah', $inputIjarah['akhir_ijarah']) === 'murni')>Ijarah murni — aset kembali kepada pemberi sewa</option>
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Simulasikan Ijarah</button>
</form>

@if($hasilIjarah)
    <section class="panel result" aria-live="polite">
        <h2>Hasil Simulasi Ijarah</h2>
        <p>Nilai aset <strong>{{ $rp($inputIjarah['nilai_aset']) }}</strong> dengan uang muka {{ $rp($inputIjarah['uang_muka_ijarah']) }}, tenor {{ $inputIjarah['tenor_ijarah'] }} bulan, dan margin sewa total {{ $persen($inputIjarah['margin_sewa_persen']) }} dari dasar sewa.</p>
        <div class="fb-table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Komponen</th><th>Nilai</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Dasar perhitungan ujrah (nilai aset − uang muka)</th>
                        <td>{{ $rp($hasilIjarah['dasar_sewa']) }}</td>
                    </tr>
                    <tr>
                        <th>Margin sewa total selama tenor</th>
                        <td>{{ $rp($hasilIjarah['margin_sewa']) }}</td>
                    </tr>
                    <tr>
                        <th>Ujrah (sewa) per bulan</th>
                        <td><strong>{{ $rp($hasilIjarah['ujrah_bulanan']) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Total ujrah selama {{ $inputIjarah['tenor_ijarah'] }} bulan</th>
                        <td>{{ $rp($hasilIjarah['total_ujrah']) }}</td>
                    </tr>
                    <tr>
                        <th>Total bayar termasuk uang muka</th>
                        <td><strong>{{ $rp($hasilIjarah['total_bayar']) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Kepemilikan di akhir masa sewa</th>
                        <td>{{ $hasilIjarah['akhir'] === 'imbt' ? 'Berpindah kepada penyewa (ijarah muntahiya bittamlik)' : 'Tetap pada pemberi sewa, aset dikembalikan (ijarah murni)' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p>Selama masa sewa, kepemilikan aset berada pada pemberi sewa dan penyewa membayar ujrah atas manfaat yang diterima; ketentuan pemeliharaan dan risiko kerusakan mengikuti kesepakatan dalam akad.</p>
        <div class="dalil-list">
            <blockquote class="dalil">QS Al-Qasas [28]:26 — sebaik-baik orang yang dipekerjakan adalah yang kuat lagi dapat dipercaya.</blockquote>
            <blockquote class="dalil">Fatwa DSN-MUI No. 09/DSN-MUI/IV/2000 tentang Pembiayaan Ijarah — ujrah dan jangka waktu sewa harus disepakati dan dinyatakan jelas dalam akad.</blockquote>
        </div>
        <div class="card-actions">
            <a class="btn btn-outline-dark" href="{{ route('edukasi.show', 'ijarah') }}">Materi: Ijarah (Sewa dan Upah) @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
        </div>
        <div class="fb-copy-box">
            <h3>Ringkasan Siap Salin</h3>
            <textarea class="fb-copy-text" id="teks-ijarah" readonly rows="6">{{ $hasilIjarah['teks_salin'] }}</textarea>
            <div class="fb-copy-row">
                <button class="btn btn-primary" type="button" data-copy-target="teks-ijarah">Salin Ringkasan</button>
                <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
            </div>
        </div>
        <p class="muted">Angka di atas belum memperhitungkan biaya administrasi, takaful aset, pemeliharaan, dan denda keterlambatan. Ketentuan produk sebenarnya mengikuti akad dan dokumen resmi lembaga yang Anda pilih.</p>
    </section>
@endif

<script>
document.querySelectorAll('[data-copy-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var el = document.getElementById(btn.getAttribute('data-copy-target'));
        var status = btn.parentElement.querySelector('[data-copy-status]');
        function selesai(ok) {
            if (status) { status.textContent = ok ? 'Tersalin. Siap ditempel ke WhatsApp.' : 'Gagal menyalin otomatis; blok teks lalu salin manual.'; }
        }
        function fallback() {
            el.focus();
            el.select();
            el.setSelectionRange(0, el.value.length);
            try { selesai(document.execCommand('copy')); } catch (e) { selesai(false); }
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(el.value).then(function () { selesai(true); }, fallback);
        } else {
            fallback();
        }
    });
});
</script>
@endsection
