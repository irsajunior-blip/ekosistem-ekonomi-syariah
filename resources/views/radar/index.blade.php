@extends('layouts.app')
@section('title', 'Radar Syariah Harian — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Radar Syariah Harian', 'url' => null]], 'kembali' => null])
<section class="panel">
    <h1 class="page-title">Syariah Hari Ini, dalam Satu Pandangan</h1>
    <p class="lead">Harga emas terbaru, nisab zakat, penanggalan Hijriah hari ini, fatwa DSN-MUI terbaru, dan perkembangan sertifikasi halal — dirangkum dari sumber resmi dan diperbarui berkala.</p>

    <div class="fb-stat-grid">
        <div class="fb-stat">
            <b>{{ \App\Data\Harian::hargaEmasTeks() ?? '—' }}</b>
            <span>Harga emas Antam 1 gram · per {{ \App\Data\Harian::tanggalHargaTeks() ?? '—' }}</span>
        </div>
        <div class="fb-stat">
            <b>{{ $nisab ? 'Rp' . number_format($nisab, 0, ',', '.') : '—' }}</b>
            <span>Nisab zakat mal (setara 85 gram emas, harga per {{ \App\Data\Harian::tanggalHargaSingkat() ?? '—' }})</span>
        </div>
        <div class="fb-stat">
            <b>{{ $nisabPenghasilanBulanan ? 'Rp' . number_format($nisabPenghasilanBulanan, 0, ',', '.') : '—' }}</b>
            <span>Nisab zakat penghasilan per bulan (nisab tahunan dibagi 12)</span>
        </div>
        <div class="fb-stat">
            <b>{{ \App\Data\Harian::tanggalHijriahTeks() ?? '—' }}</b>
            <span>{{ \App\Data\Harian::tanggalMasehi() ?? '—' }}</span>
        </div>
    </div>

    <h2 style="margin-top:1.4rem">Ringkasan Hari Ini</h2>
    <div class="fb-table-wrap">
    <table class="table">
            <tbody>
                <tr>
                    <th scope="row">Tanggal</th>
                    <td>{{ \App\Data\Harian::tanggalMasehi() ?? '—' }} bertepatan {{ \App\Data\Harian::tanggalHijriahTeks() ?? '—' }} (hisab tabular; penetapan resmi awal bulan mengikuti pemerintah/Kementerian Agama)</td>
                </tr>
                <tr>
                    <th scope="row">Harga emas</th>
                    <td>{{ \App\Data\Harian::hargaEmasTeks() ?? '—' }} per gram — harga dasar emas batangan Antam 1 gram, belum termasuk pajak, per {{ \App\Data\Harian::tanggalHargaTeks() ?? '—' }}</td>
                </tr>
                <tr>
                    <th scope="row">Nisab zakat mal</th>
                    <td>{{ $nisab ? 'Rp' . number_format($nisab, 0, ',', '.') : '—' }} — setara 85 gram emas; harta yang mencapai nisab dan haul dikenai zakat 2,5%</td>
                </tr>
                <tr>
                    <th scope="row">Nisab zakat penghasilan</th>
                    <td>{{ $nisabPenghasilanBulanan ? 'Rp' . number_format($nisabPenghasilanBulanan, 0, ',', '.') : '—' }} per bulan — dihitung dari nisab tahunan setara 85 gram emas dibagi 12; penghasilan bulanan yang mencapai ambang ini dikenai zakat 2,5% dari penghasilan{{ $zakatPenghasilanMinimal ? ', setara Rp' . number_format($zakatPenghasilanMinimal, 0, ',', '.') . ' pada batas nisabnya' : '' }}</td>
                </tr>
                <tr>
                    <th scope="row">Pembaruan data</th>
                    <td>Tanggal dihitung langsung menurut waktu Asia/Jakarta; harga emas diperbarui otomatis setiap pagi{{ \App\Data\Harian::diperbaruiTeks() ? ', terakhir ' . \App\Data\Harian::diperbaruiTeks() : '' }}</td>
                </tr>
            </tbody>
    </table>
    </div>
    <p class="muted">Sumber harga emas: <a href="{{ \App\Data\Harian::sumberEmas()['url'] }}" target="_blank" rel="noopener">{{ \App\Data\Harian::sumberEmas()['nama'] }}</a>. Pendapat ulama tentang zakat penghasilan (zakat profesi) beragam; untuk kepastian personal, konsultasikan dengan amil zakat atau ustaz setempat.</p>
    <div class="fb-aksi">
        <a class="btn btn-gold" href="{{ route('zakat.index') }}">Hitung Zakat dengan Nisab Terkini</a>
        <a class="btn btn-outline-dark" href="{{ route('edukasi.show', 'zakat') }}">Pelajari Materi Zakat</a>
    </div>
</section>

@include('partials.sponsor')

<h2 class="section-title">Arsip Fatwa DSN-MUI &amp; Info Halal BPJPH</h2>
<p class="lead">Telusuri {{ $totalArsip }} item terverifikasi dari publikasi resmi DSN-MUI, MUI, OJK, dan BPJPH. Setiap item mencantumkan tanggal, sumber, dan materi edukasi terkait untuk pendalaman.</p>

<form method="get" action="{{ route('radar.index') }}" class="panel filter-bar" role="search">
    <label>Kata kunci
        <input type="search" name="q" maxlength="100" value="{{ $kataKunci }}"
            placeholder="Contoh: kripto, rahn, sertifikasi, UMK">
    </label>
    <label>Jenis
        <select name="jenis">
            <option value="semua" @selected($jenis === 'semua')>Semua (fatwa &amp; info halal)</option>
            <option value="fatwa" @selected($jenis === 'fatwa')>Fatwa DSN-MUI</option>
            <option value="halal" @selected($jenis === 'halal')>Info Halal BPJPH</option>
        </select>
    </label>
    <label>Urutan tanggal
        <select name="urutan">
            <option value="terbaru" @selected($urutan === 'terbaru')>Terbaru dulu</option>
            <option value="terlama" @selected($urutan === 'terlama')>Terlama dulu</option>
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Telusuri</button>
    @if($kataKunci !== '' || $jenis !== 'semua' || $urutan !== 'terbaru')
        <a class="btn btn-outline-dark" href="{{ route('radar.index') }}">Atur Ulang</a>
    @endif
</form>

<style>.ux-radar-materi a{display:inline-flex;align-items:center;min-height:48px;padding:4px 2px}</style>
<p class="muted" aria-live="polite">Menampilkan {{ count($arsip) }} dari {{ $totalArsip }} item{{ $kataKunci !== '' ? ' untuk kata kunci "' . $kataKunci . '"' : '' }}{{ $jenis === 'fatwa' ? ' pada jenis Fatwa DSN-MUI' : ($jenis === 'halal' ? ' pada jenis Info Halal BPJPH' : '') }}, urutan {{ $urutan === 'terlama' ? 'terlama dulu' : 'terbaru dulu' }}.</p>

@if($arsip)
    <section class="grid">
        @foreach($arsip as $item)
            <article class="card">
                <p class="badge">{{ $item['jenis'] === 'fatwa' ? 'Fatwa ' . $item['nomor'] : 'BPJPH' }}</p>
                <h3>{{ $item['judul'] }}</h3>
                <p class="muted">{{ $item['jenis_label'] }} · {{ $item['tanggal'] }}</p>
                <p>{{ $item['ringkasan'] }}</p>
                <p class="muted">Sumber: {{ $item['sumber'] }}</p>
                @if(!empty($item['materi']))
                    <p class="fb-materi-terkait ux-radar-materi">Materi terkait:
                        @foreach($item['materi'] as $slug)
                            @if(isset($judulMateri[$slug]))
                                <a href="{{ route('edukasi.show', $slug) }}">{{ $judulMateri[$slug] }}</a>{{ !$loop->last ? ' · ' : '' }}
                            @endif
                        @endforeach
                    </p>
                @endif
                <div class="card-actions">
                    <a class="btn btn-outline-dark" href="{{ $item['url'] }}" target="_blank" rel="noopener">Baca di sumber resmi @include('partials.ikon-panah', ['jenis' => 'keluar'])</a>
                </div>
            </article>
        @endforeach
    </section>
@else
    <section class="panel" aria-live="polite">
        <h2>Tidak ada item yang cocok</h2>
        <p>Penelusuran ini belum menemukan fatwa atau info halal yang sesuai. Coba kata kunci yang lebih umum, misalnya &ldquo;emas&rdquo;, &ldquo;rahn&rdquo;, atau &ldquo;sertifikasi&rdquo;, atau tampilkan kembali seluruh arsip.</p>
        <p><a class="btn btn-primary" href="{{ route('radar.index') }}">Tampilkan Seluruh Arsip</a></p>
    </section>
@endif

<section class="panel">
    <h2>Tentang Radar Ini</h2>
    <p>Tanggal dihitung langsung menurut waktu Asia/Jakarta; harga emas dan nisab diperbarui otomatis setiap pagi. Fatwa dan informasi halal ditinjau berkala dari publikasi resmi DSN-MUI, MUI, OJK, dan BPJPH; peninjauan terakhir {{ $tanggalAkses }}. Setiap item mencantumkan tanggal dan sumbernya agar dapat diverifikasi langsung.</p>
</section>
@endsection
