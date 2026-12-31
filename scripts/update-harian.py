#!/usr/bin/env python3
"""
Pembaruan data harian Ekosistem Ekonomi Syariah.

Dijalankan otomatis setiap hari oleh jadwal Muse. Hasilnya WAJIB di-push
ke GitHub main (app/Data/harian.json) sehingga Vercel auto-deploy, lalu
dibuktikan tampil di situs live dengan:
  python3 scripts/update-harian.py --verifikasi-live
Update yang hanya berhenti di workspace dianggap GAGAL. Workflow GitHub
Actions di .github/workflows/update-harian.yml belum ter-push (izin
workflows), jadi jangan mengandalkan GitHub Actions.

Yang diperbarui:
1. Harga dasar emas batangan Antam 1 gram dari laman resmi Logam Mulia
   (PT Aneka Tambang Tbk) untuk nilai awal kalkulator zakat.
2. Tanggal Hijriah hari ini (perhitungan kalender/tabular; penetapan resmi
   awal bulan tetap menunggu keputusan pemerintah/Kemenag).
3. Stempel waktu pembaruan terakhir.

Gagal aman: bila sumber harga emas tidak terjangkau atau formatnya berubah,
harga lama dipertahankan, kegagalan dicatat di file data, dan skrip tetap
keluar dengan status 0 agar workflow tidak merah hanya karena sumber sesaat
tidak bisa diakses. Angka tidak pernah dikarang.
"""

import json
import re
import sys
import urllib.request
from datetime import datetime, timedelta, timezone
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
DATA_FILE = ROOT / "app" / "Data" / "harian.json"

WIB = timezone(timedelta(hours=7), name="WIB")

SUMBER_EMAS = {
    "nama": "Logam Mulia — PT Aneka Tambang Tbk (Antam)",
    "url": "https://www.logammulia.com/id/harga-emas-hari-ini",
}

BULAN_ID = [
    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember",
]
HARI_ID = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"]
BULAN_HIJRIAH = [
    "Muharram", "Safar", "Rabiulawal", "Rabiulakhir", "Jumadilawal",
    "Jumadilakhir", "Rajab", "Syaban", "Ramadan", "Syawal",
    "Zulkaidah", "Zulhijah",
]


def tanggal_id(dt: datetime) -> str:
    return f"{HARI_ID[dt.weekday()]}, {dt.day} {BULAN_ID[dt.month - 1]} {dt.year}"


def hijriah_tabular(dt: datetime) -> dict:
    """Konversi Masehi -> Hijriah kalender tabular (aritmetik).

    Hasilnya perkiraan hisab; awal Ramadan/Syawal/Zulhijah resmi mengikuti
    sidang isbat pemerintah. Algoritme standar Kuwaiti.
    """
    y, m, d = dt.year, dt.month, dt.day
    if m < 3:
        y -= 1
        m += 12
    a = y // 100
    b = 2 - a + a // 4
    jd = int(365.25 * (y + 4716)) + int(30.6001 * (m + 1)) + d + b - 1524
    # Julian day -> Hijriah tabular
    l = jd - 1948440 + 10632
    n = (l - 1) // 10631
    l = l - 10631 * n + 354
    j = ((10985 - l) // 5316) * ((50 * l) // 17719) + (l // 5670) * ((43 * l) // 15238)
    l = l - ((30 - j) // 15) * ((17719 * j) // 50) - (j // 16) * ((15238 * j) // 43) + 29
    bulan = (24 * l) // 709
    hari = l - (709 * bulan) // 24
    tahun = 30 * n + j - 30
    return {
        "hari": hari,
        "bulan": bulan,
        "nama_bulan": BULAN_HIJRIAH[bulan - 1],
        "tahun": tahun,
        "teks": f"{hari} {BULAN_HIJRIAH[bulan - 1]} {tahun} H",
        "catatan": "Perhitungan kalender Hijriah (hisab tabular); penetapan resmi awal bulan mengikuti keputusan pemerintah/Kementerian Agama.",
    }


def ambil_harga_emas() -> int:
    """Ambil harga dasar emas Antam 1 gram dari laman resmi Logam Mulia.

    Melempar Exception bila gagal; pemanggil mempertahankan data lama.
    """
    # Coba beberapa alamat resmi Logam Mulia dengan jeda; situsnya kadang
    # menolak permintaan sesaat (503). Semua alamat di domain resmi yang sama.
    import time

    alamat = [
        SUMBER_EMAS["url"],
        "https://logammulia.com/id/harga-emas-hari-ini",
        "https://www.logammulia.com/id",
    ]
    html = None
    kesalahan_terakhir = None
    for percobaan in range(3):
        for url in alamat:
            try:
                req = urllib.request.Request(url, headers={
                    "User-Agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 "
                                  "(KHTML, like Gecko) Chrome/124.0 Safari/537.36",
                    "Accept": "text/html,application/xhtml+xml",
                    "Accept-Language": "id-ID,id;q=0.9",
                })
                with urllib.request.urlopen(req, timeout=30) as resp:
                    html = resp.read().decode("utf-8", errors="ignore")
                break
            except Exception as exc:  # coba alamat/percobaan berikutnya
                kesalahan_terakhir = exc
        if html:
            break
        time.sleep(5 * (percobaan + 1))
    if not html:
        raise RuntimeError(f"Laman Logam Mulia tidak terjangkau: {kesalahan_terakhir}")

    # Buang tag agar pola teks tabel harga mudah dicari.
    teks = re.sub(r"<[^>]+>", " ", html)
    teks = re.sub(r"\s+", " ", teks)

    # Pola tabel Logam Mulia: "1 gr Rp2.414.000" / "1 gram 2.414.000".
    pola = [
        r"\b1\s*gr(?:am)?\b[^0-9]{0,40}?([0-9]{1,3}(?:\.[0-9]{3}){2,})",
        r"\b1\s*gr(?:am)?\b[^0-9]{0,40}?([0-9]{7,})",
    ]
    for p in pola:
        for cocok in re.finditer(p, teks, flags=re.IGNORECASE):
            nilai = int(cocok.group(1).replace(".", ""))
            # Harga emas 1 gram yang masuk akal saat ini: Rp500 ribu - Rp10 juta.
            if 500_000 <= nilai <= 10_000_000:
                return nilai
    raise ValueError("Harga emas 1 gram tidak ditemukan di laman Logam Mulia")


def muat_data_lama() -> dict:
    if DATA_FILE.exists():
        try:
            return json.loads(DATA_FILE.read_text(encoding="utf-8"))
        except (ValueError, OSError):
            pass
    return {}


def main() -> int:
    sekarang = datetime.now(WIB)
    lama = muat_data_lama()
    emas_lama = lama.get("harga_emas", {})

    status_emas = "diperbarui"
    try:
        harga = ambil_harga_emas()
        emas = {
            "harga_per_gram": harga,
            "satuan": "Rp/gram (harga dasar emas batangan Antam 1 gram, belum termasuk pajak)",
            "sumber": SUMBER_EMAS["nama"],
            "sumber_url": SUMBER_EMAS["url"],
            "tanggal_harga": sekarang.strftime("%Y-%m-%d"),
            "tanggal_harga_teks": tanggal_id(sekarang),
        }
    except Exception as exc:  # gagal aman: pertahankan data lama
        status_emas = f"gagal: {exc}"
        emas = dict(emas_lama) if emas_lama else {
            "harga_per_gram": None,
            "satuan": "Rp/gram (harga dasar emas batangan Antam 1 gram, belum termasuk pajak)",
            "sumber": SUMBER_EMAS["nama"],
            "sumber_url": SUMBER_EMAS["url"],
            "tanggal_harga": None,
            "tanggal_harga_teks": None,
        }
        print(f"[update-harian] Harga emas gagal diambil, data lama dipertahankan: {exc}",
              file=sys.stderr)

    data = {
        "diperbarui_pada": sekarang.isoformat(timespec="seconds"),
        "diperbarui_teks": f"{tanggal_id(sekarang)} pukul {sekarang.strftime('%H.%M')} WIB",
        "tanggal_masehi": tanggal_id(sekarang),
        "tanggal_hijriah": hijriah_tabular(sekarang),
        "harga_emas": emas,
        "status_pembaruan_terakhir": {
            "harga_emas": status_emas,
            "dijalankan_oleh": "Update harian terjadwal Muse (scripts/update-harian.py), di-push ke GitHub main dan diverifikasi live",
        },
        "jadwal": "Otomatis setiap pagi WIB; hasilnya di-push ke GitHub main, Vercel auto-deploy, lalu diverifikasi tampil di situs live.",
        "peninjauan_lembaga": "Profil lembaga ditinjau manual berkala dari situs resmi masing-masing; tanggal pemeriksaan terakhir tercantum per lembaga.",
    }

    DATA_FILE.parent.mkdir(parents=True, exist_ok=True)
    DATA_FILE.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(f"[update-harian] {data['diperbarui_teks']} | "
          f"Hijriah {data['tanggal_hijriah']['teks']} | "
          f"Emas Rp{emas.get('harga_per_gram')} ({status_emas})")
    return 0



SITUS_LIVE = "https://ekosistem-ekonomi-syariah.vercel.app"

def verifikasi_live() -> int:
    """Buktikan harga di harian.json benar-benar tampil di situs live.

    Mengembalikan 0 bila harga lokal ditemukan di beranda dan halaman
    kalkulator zakat live; 1 bila tidak (update belum sampai live).
    """
    data = muat_data_lama()
    harga = (data.get("harga_emas") or {}).get("harga_per_gram")
    if not harga:
        print("[verifikasi-live] Tidak ada harga lokal untuk diverifikasi.", file=sys.stderr)
        return 1
    teks_harga = f"Rp{harga:,}".replace(",", ".")
    gagal = []
    for jalur in ("/", "/kalkulator-zakat"):
        try:
            req = urllib.request.Request(SITUS_LIVE + jalur, headers={
                "User-Agent": "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 "
                              "(KHTML, like Gecko) Chrome/124.0 Safari/537.36",
                "Accept-Language": "id-ID,id;q=0.9",
            })
            with urllib.request.urlopen(req, timeout=30) as resp:
                try:
                    html = resp.read().decode("utf-8", errors="ignore")
                except Exception as exc:  # IncompleteRead: pakai bagian yang terbaca
                    html = (getattr(exc, "partial", b"") or b"").decode("utf-8", errors="ignore")
                    if not html:
                        raise
        except Exception as exc:
            gagal.append(f"{jalur}: tidak terjangkau ({exc})")
            continue
        if teks_harga not in html and str(harga) not in html:
            gagal.append(f"{jalur}: {teks_harga} belum tampil")
    if gagal:
        print("[verifikasi-live] GAGAL, update belum sampai live: " + "; ".join(gagal), file=sys.stderr)
        return 1
    print(f"[verifikasi-live] OK, {teks_harga} tampil di beranda dan kalkulator zakat live.")
    return 0

if __name__ == "__main__":
    raise SystemExit(verifikasi_live() if "--verifikasi-live" in sys.argv else main())
