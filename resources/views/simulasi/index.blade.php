@extends('layouts.app')
@section('title', 'Simulasi Akad Interaktif — Ekosistem Ekonomi Syariah')
@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $persen = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',') . '%';
@endphp
<h1 class="page-title">Simulasi Akad Interaktif</h1>
<p class="lead">Bandingkan cara kerja akad syariah dengan skema konvensional memakai angka Anda sendiri: murabahah melawan kredit berbunga, dan titipan wadiah melawan investasi mudharabah. Seluruh hasil adalah ilustrasi berdasarkan asumsi yang Anda isi, bukan penawaran produk dan bukan janji imbal hasil.</p>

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
        <div class="dalil-list">
            <blockquote class="dalil">QS Al-Baqarah [2]:275 — Allah menghalalkan jual beli dan mengharamkan riba.</blockquote>
            <blockquote class="dalil">Fatwa DSN-MUI No. 04/DSN-MUI/IV/2000 tentang Murabahah — harga jual adalah harga pokok ditambah margin yang disepakati, dan nasabah membayarnya sesuai kesepakatan.</blockquote>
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
        <p class="muted">Simulasi ini memakai saldo rata-rata tetap dan asumsi hasil yang Anda isi. Bagi hasil sebenarnya dihitung bank dari pendapatan pengelolaan dana setiap periode dan tidak dijanjikan di awal; bonus wadiah sepenuhnya kebijakan sukarela bank.</p>
    </section>
@endif
@endsection
