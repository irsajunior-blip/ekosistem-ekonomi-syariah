<?php

namespace App\Data;

/**
 * Materi edukasi ekonomi syariah: lengkap, singkat, padat, jelas.
 * Setiap materi berstruktur seragam — pengertian, dalil, penerapan,
 * contoh — dan dalilnya diverifikasi 30 Desember 2026: ayat
 * Al-Qur'an (nama surah dan nomor ayat, terjemahan ringkas merujuk
 * terjemahan Kemenag RI), hadis dengan perawi dan nomor, serta
 * fatwa DSN-MUI dengan nomor dan tahun dari situs resmi DSN-MUI.
 */
class MateriEdukasi
{
    public static function all(): array
    {
        return [
            [
                'judul' => 'Prinsip Dasar Ekonomi Syariah', 'slug' => 'prinsip-dasar-ekonomi-syariah',
                'ringkasan' => 'Ekonomi syariah berlandaskan tauhid, keadilan, dan kemaslahatan agar harta beredar adil dan bermanfaat.',
                'pengertian' => 'Tauhid: harta adalah amanah Allah, manusia pengelola (khalifah) yang akan dimintai pertanggungjawaban. Keadilan (adl): hak dan kewajiban seimbang, tanpa zalim. Kemaslahatan (maslahah): transaksi memberi manfaat nyata dan mencegah kerusakan, sejalan maqashid syariah (menjaga agama, jiwa, akal, keturunan, harta). Ditambah amanah, kejujuran, kerelaan (taradhi), dan tolong-menolong (taawun).',
                'dalil' => [
                    'QS An-Nahl [16]:90 — Allah memerintahkan berlaku adil dan berbuat kebajikan, melarang perbuatan keji, kemungkaran, dan permusuhan.',
                    'QS Al-Hasyr [59]:7 — harta jangan hanya beredar di antara orang-orang kaya saja.',
                    'QS An-Nisa [4]:29 — jangan memakan harta sesama dengan cara batil, kecuali perdagangan atas dasar suka sama suka.',
                ],
                'penerapan' => 'Setiap produk dinilai dari akadnya, kejelasan objek dan harga, pembagian risiko, dan dampak sosialnya — bukan sekadar label syariah.',
                'contoh' => 'Koperasi membagi sisa hasil usaha secara transparan dan menyisihkan dana sosial, bukan hanya mengejar laba pemilik modal.',
                'sumber' => ['https://www.bi.go.id/id/publikasi/ruang-media/cerita-bi/Pages/mengapa-bi-kembangkan-eksyar.aspx', 'https://dsnmui.or.id/faq/'],
            ],
            [
                'judul' => 'Larangan Riba, Gharar, dan Maysir', 'slug' => 'larangan-riba-gharar-maysir',
                'ringkasan' => 'Tiga larangan inti muamalah: tambahan ribawi, ketidakjelasan berlebihan, dan judi atau spekulasi untung-untungan.',
                'pengertian' => 'Riba: tambahan yang disyaratkan atas utang atau pertukaran sejenis yang tidak seimbang. Gharar: ketidakjelasan besar pada objek, harga, atau penyerahan sehingga rawan sengketa. Maysir: memperoleh harta lewat taruhan atau judi, satu pihak untung dari kerugian pihak lain tanpa nilai tambah riil.',
                'dalil' => [
                    'QS Al-Baqarah [2]:275 — Allah menghalalkan jual beli dan mengharamkan riba.',
                    'QS Al-Baqarah [2]:276 — Allah menghilangkan keberkahan riba dan menyuburkan sedekah.',
                    'QS Al-Maidah [5]:90 — khamar dan judi (maysir) perbuatan keji dari setan, jauhilah.',
                    'Hadis Abu Hurairah: Rasulullah melarang jual beli hashah dan jual beli gharar (HR Muslim no. 1513).',
                ],
                'penerapan' => 'Bunga utang, mystery box berbayar tanpa kejelasan isi, dan judi online termasuk yang dilarang; diganti akad jual beli, sewa, atau bagi hasil yang jelas.',
                'contoh' => 'Pinjaman Rp1 juta wajib kembali Rp1,2 juta karena waktu adalah riba; membeli kotak acak tanpa tahu isinya adalah gharar.',
                'sumber' => ['https://dsnmui.or.id/faq/'],
            ],
            [
                'judul' => 'Akad Jual Beli: Murabahah, Salam, Istishna', 'slug' => 'akad-jual-beli-murabahah-salam-istishna',
                'ringkasan' => 'Murabahah jual beli dengan margin terbuka, salam bayar di muka barang menyusul, istishna pesan buat barang.',
                'pengertian' => 'Murabahah: penjual menyampaikan harga pokok dan margin keuntungan yang disepakati, pembayaran bisa tangguh atau cicilan. Salam: harga dibayar penuh di muka, barang diserahkan kemudian dengan spesifikasi dan waktu yang jelas. Istishna: pemesanan pembuatan barang dengan spesifikasi tertentu, pembayaran bisa di awal, bertahap, atau di akhir sesuai kesepakatan.',
                'dalil' => [
                    'QS Al-Baqarah [2]:275 — Allah menghalalkan jual beli.',
                    'Hadis Ibnu Abbas: siapa melakukan salam, lakukan dengan takaran jelas, timbangan jelas, dan jangka waktu jelas (HR Bukhari no. 2240).',
                    'Fatwa DSN-MUI No. 04/DSN-MUI/IV/2000 tentang Murabahah; No. 05/DSN-MUI/IV/2000 tentang Jual Beli Salam; No. 06/DSN-MUI/IV/2000 tentang Jual Beli Istishna.',
                ],
                'penerapan' => 'Pembiayaan motor dan rumah (murabahah), pembiayaan petani dibayar di muka sebelum panen (salam), pembiayaan rumah inden dan manufaktur (istishna). Harga total murabahah tetap sejak akad, tidak naik karena keterlambatan.',
                'contoh' => 'Bank membeli laptop Rp8 juta lalu menjual ke nasabah Rp9,2 juta dicicil 12 bulan, margin Rp1,2 juta dinyatakan terbuka.',
                'sumber' => ['https://dsnmui.or.id/murabahah/'],
            ],
            [
                'judul' => 'Bagi Hasil: Mudharabah dan Musyarakah', 'slug' => 'bagi-hasil-mudharabah-musyarakah',
                'ringkasan' => 'Keuntungan dibagi sesuai nisbah, kerugian ditanggung sesuai kaidah akad — bukan bunga tetap.',
                'pengertian' => 'Mudharabah: pemilik modal (shahibul mal) menyerahkan modal, pengelola (mudharib) menjalankan usaha; laba dibagi sesuai nisbah, rugi finansial ditanggung pemilik modal kecuali kelalaian pengelola. Musyarakah: semua pihak menyetor modal dan dapat ikut mengelola; laba sesuai nisbah kesepakatan, rugi sesuai porsi modal.',
                'dalil' => [
                    'QS An-Nisa [4]:29 — perdagangan atas dasar suka sama suka.',
                    'Fatwa DSN-MUI No. 07/DSN-MUI/IV/2000 tentang Pembiayaan Mudharabah; No. 08/DSN-MUI/IV/2000 tentang Pembiayaan Musyarakah.',
                ],
                'penerapan' => 'Deposito dan tabungan investasi mudharabah, pembiayaan usaha, dan musyarakah mutanaqishah untuk kepemilikan rumah bertahap.',
                'contoh' => 'Modal Rp100 juta, nisbah 60:40; laba Rp10 juta dibagi Rp6 juta dan Rp4 juta, bukan dijanjikan nominal tetap di awal.',
                'sumber' => ['https://dsnmui.or.id/faq/'],
            ],
            [
                'judul' => 'Ijarah (Sewa dan Upah)', 'slug' => 'ijarah',
                'ringkasan' => 'Ijarah memindahkan hak manfaat barang atau jasa dengan imbalan ujrah yang jelas.',
                'pengertian' => 'Akad sewa atas manfaat barang atau jasa dan pekerjaan dalam jangka waktu tertentu dengan ujrah yang disepakati. Kepemilikan barang tetap pada pemberi sewa; varian ijarah muntahiya bittamlik diakhiri perpindahan kepemilikan.',
                'dalil' => [
                    'QS Al-Qasas [28]:26 — sebaik-baik orang yang dipekerjakan adalah yang kuat lagi dapat dipercaya.',
                    'Fatwa DSN-MUI No. 09/DSN-MUI/IV/2000 tentang Pembiayaan Ijarah.',
                ],
                'penerapan' => 'Sewa kendaraan, alat produksi, jasa pendidikan dan kesehatan (multijasa), serta sewa rumah.',
                'contoh' => 'Nasabah menyewa mesin jahit dari lembaga selama 24 bulan dengan ujrah bulanan tetap dan jelas.',
                'sumber' => ['https://dsnmui.or.id/faq/'],
            ],
            [
                'judul' => 'Wakalah dan Kafalah', 'slug' => 'wakalah-kafalah',
                'ringkasan' => 'Wakalah adalah perwakilan, kafalah adalah penjaminan kewajiban pihak lain.',
                'pengertian' => 'Wakalah: pelimpahan kuasa kepada wakil untuk melakukan tindakan tertentu, boleh dengan ujrah (wakalah bil ujrah). Kafalah: penjamin (kafil) menanggung kewajiban pihak yang dijamin kepada penerima jaminan bila pihak itu tidak memenuhinya.',
                'dalil' => [
                    'QS Al-Maidah [5]:2 — tolong-menolonglah dalam kebajikan dan takwa.',
                    'Fatwa DSN-MUI No. 10/DSN-MUI/IV/2000 tentang Wakalah; No. 11/DSN-MUI/IV/2000 tentang Kafalah.',
                ],
                'penerapan' => 'Wakalah pada asuransi syariah, reksa dana, dan transfer; kafalah pada bank garansi dan penjaminan pembiayaan UMKM.',
                'contoh' => 'Perusahaan asuransi syariah bertindak sebagai wakil peserta mengelola dana tabarru dengan ujrah yang disepakati.',
                'sumber' => ['https://dsnmui.or.id/faq/'],
            ],
            [
                'judul' => 'Rahn, Qardh, dan Wadiah', 'slug' => 'rahn-qardh-wadiah',
                'ringkasan' => 'Rahn gadai syariah, qardh pinjaman tanpa tambahan, wadiah titipan amanah.',
                'pengertian' => "Rahn: menjadikan barang sebagai jaminan utang, barang ditahan penerima gadai, biaya pemeliharaan nyata boleh dibebankan. Qardh: pinjaman kebajikan yang wajib dikembalikan sebesar pokoknya tanpa tambahan yang disyaratkan. Wadiah: titipan yang harus dijaga dan dikembalikan saat diminta; pada tabungan wadiah bank boleh memberi bonus sukarela yang tidak dijanjikan di awal.",
                'dalil' => [
                    'QS Al-Baqarah [2]:283 — jika dalam perjalanan dan tidak ada penulis, hendaklah ada barang jaminan yang dipegang; yang dipercayai menunaikan amanatnya.',
                    'QS Al-Hadid [57]:11 — siapa meminjamkan kepada Allah pinjaman yang baik, Allah melipatgandakan balasannya.',
                    'Fatwa DSN-MUI No. 25/DSN-MUI/III/2002 tentang Rahn; No. 19/DSN-MUI/IV/2001 tentang Al-Qardh; No. 02/DSN-MUI/IV/2000 tentang Tabungan.',
                ],
                'penerapan' => 'Gadai emas syariah, dana talangan sosial atau qardhul hasan, tabungan dan giro wadiah.',
                'contoh' => 'Meminjam Rp2 juta dengan jaminan emas; pengembalian tetap Rp2 juta ditambah biaya penitipan nyata bila ada.',
                'sumber' => ['https://dsnmui.or.id/faq/'],
            ],
            [
                'judul' => 'Zakat', 'slug' => 'zakat',
                'ringkasan' => 'Zakat kewajiban atas harta yang mencapai nisab dan haul, disalurkan kepada delapan golongan penerima.',
                'pengertian' => 'Ibadah maliyah wajib: zakat fitrah menjelang Idulfitri dan zakat mal atas penghasilan, emas, perdagangan, pertanian, dan harta lain yang memenuhi nisab dan haul. Penerimanya delapan asnaf: fakir, miskin, amil, mualaf, riqab, gharimin, fisabilillah, dan ibnu sabil.',
                'dalil' => [
                    'QS At-Taubah [9]:103 — ambillah zakat dari harta mereka guna membersihkan dan menyucikan mereka.',
                    'QS At-Taubah [9]:60 — zakat hanya untuk delapan golongan penerima sebagai kewajiban dari Allah.',
                ],
                'penerapan' => 'Dikelola BAZNAS dan LAZ resmi; dapat disalurkan secara konsumtif maupun produktif untuk pemberdayaan mustahik.',
                'contoh' => 'Penghasilan mencapai nisab setara 85 gram emas dan haul, zakatnya 2,5 persen sesuai ketentuan yang berlaku.',
                'sumber' => ['https://baznas.go.id'],
            ],
            [
                'judul' => 'Infak dan Sedekah', 'slug' => 'infak-sedekah',
                'ringkasan' => 'Infak mengeluarkan harta untuk kebaikan, sedekah lebih luas termasuk kebaikan nonharta.',
                'pengertian' => 'Infak: mengeluarkan sebagian harta di luar zakat untuk kemaslahatan umum, tanpa nisab dan haul. Sedekah: pemberian harta atau nonharta — tenaga, ilmu, senyum, menyingkirkan gangguan — dengan niat mengharap ridha Allah. Keduanya sunnah dan fleksibel penerima serta waktunya.',
                'dalil' => [
                    'QS Al-Baqarah [2]:274 — orang yang menginfakkan harta malam dan siang, sembunyi maupun terang, mendapat pahala di sisi Tuhannya.',
                    'QS Al-Baqarah [2]:276 — Allah menyuburkan sedekah.',
                    'QS Ali Imran [3]:92 — kamu tidak memperoleh kebajikan sempurna sebelum menginfakkan sebagian harta yang kamu cintai.',
                ],
                'penerapan' => 'Infak masjid, bantuan bencana, beasiswa, dan program sosial lembaga zakat.',
                'contoh' => 'Menyisihkan Rp50 ribu per bulan untuk dapur umum adalah infak; mengajar anak tetangga tanpa bayaran adalah sedekah.',
                'sumber' => ['https://baznas.go.id'],
            ],
            [
                'judul' => 'Wakaf', 'slug' => 'wakaf',
                'ringkasan' => 'Wakaf menahan pokok harta dan mengalirkan manfaatnya untuk kebaikan secara berkelanjutan.',
                'pengertian' => 'Wakif memisahkan sebagian harta untuk dimanfaatkan selamanya atau jangka waktu tertentu bagi ibadah dan kesejahteraan umum, dikelola nazhir. Bentuknya tanah, bangunan, uang (wakaf uang), saham, dan aset produktif lain; pokoknya tidak dijual, dihibahkan, atau diwariskan.',
                'dalil' => [
                    'Hadis Ibnu Umar tentang tanah Khaibar Umar: tahanlah pokoknya dan sedekahkan hasilnya, tidak dijual, tidak dihibahkan, tidak diwariskan (HR Bukhari dan Muslim).',
                    'QS Ali Imran [3]:92 — menginfakkan harta yang dicintai.',
                ],
                'penerapan' => 'Wakaf produktif seperti ruko dan lahan pertanian; wakaf uang diinvestasikan pada instrumen syariah seperti sukuk, hasilnya untuk pendidikan dan kesehatan.',
                'contoh' => 'Wakaf uang Rp100 ribu digabung dengan wakif lain, pokok dijaga, imbal hasilnya membiayai beasiswa santri.',
                'sumber' => ['https://www.bwi.go.id'],
            ],
            [
                'judul' => 'Perbankan Syariah', 'slug' => 'perbankan-syariah',
                'ringkasan' => 'Bank syariah menghimpun dan menyalurkan dana dengan akad syariah, diawasi OJK dan Dewan Pengawas Syariah.',
                'pengertian' => 'Lembaga intermediasi yang menjalankan kegiatan berdasarkan prinsip syariah: bebas riba, gharar, maysir, dan objek haram. Produk simpanan wadiah dan mudharabah, pembiayaan murabahah, musyarakah, mudharabah, dan ijarah, serta jasa wakalah dan kafalah. Landasan hukumnya UU No. 21 Tahun 2008 tentang Perbankan Syariah.',
                'dalil' => [
                    'QS Al-Baqarah [2]:275 — Allah menghalalkan jual beli dan mengharamkan riba.',
                    'Fatwa DSN-MUI akad perbankan, antara lain No. 04/DSN-MUI/IV/2000 tentang Murabahah, No. 07/DSN-MUI/IV/2000 tentang Mudharabah, No. 08/DSN-MUI/IV/2000 tentang Musyarakah.',
                ],
                'penerapan' => 'Tabungan, deposito, KPR syariah, pembiayaan UMKM, dan layanan pembayaran.',
                'contoh' => 'Nasabah membuka tabungan wadiah untuk transaksi harian dan deposito mudharabah untuk investasi bagi hasil.',
                'sumber' => ['https://ojk.go.id'],
            ],
            [
                'judul' => 'Pasar Modal Syariah', 'slug' => 'pasar-modal-syariah',
                'ringkasan' => 'Investasi saham syariah, sukuk, dan reksa dana syariah yang lolos saringan prinsip syariah.',
                'pengertian' => 'Kegiatan pasar modal yang tidak bertentangan dengan prinsip syariah. Instrumennya saham syariah dalam Daftar Efek Syariah OJK, sukuk, reksa dana syariah, dan ETF syariah. Emiten disaring kegiatan usaha dan rasio keuangannya.',
                'dalil' => [
                    'QS An-Nisa [4]:29 — perdagangan atas dasar suka sama suka, bukan cara batil.',
                    'Fatwa DSN-MUI No. 40/DSN-MUI/X/2003 tentang Pasar Modal dan Pedoman Umum Penerapan Prinsip Syariah di Bidang Pasar Modal.',
                ],
                'penerapan' => 'Investasi jangka panjang, sukuk negara ritel untuk pembiayaan pembangunan, dan reksa dana syariah untuk pemula.',
                'contoh' => 'Investor membeli sukuk ritel negara: imbal hasil berasal dari aset atau manfaat yang mendasari, bukan bunga utang.',
                'sumber' => ['https://ojk.go.id', 'https://www.idx.co.id/id/idx-syariah/produk-syariah/'],
            ],
            [
                'judul' => 'Asuransi Syariah (Takaful)', 'slug' => 'asuransi-syariah-takaful',
                'ringkasan' => 'Peserta saling menolong menanggung risiko lewat dana tabarru, perusahaan sebagai pengelola.',
                'pengertian' => 'Usaha saling melindungi dan tolong-menolong antar peserta melalui kontribusi tabarru yang dikelola perusahaan dengan akad wakalah bil ujrah atau mudharabah. Klaim dibayar dari dana tabarru peserta, bukan jual beli risiko. Bebas gharar, maysir, dan riba.',
                'dalil' => [
                    'QS Al-Maidah [5]:2 — tolong-menolonglah dalam kebajikan dan takwa.',
                    'Fatwa DSN-MUI No. 21/DSN-MUI/X/2001 tentang Pedoman Umum Asuransi Syariah.',
                ],
                'penerapan' => 'Asuransi jiwa, kesehatan, kendaraan, dan properti syariah; surplus underwriting dapat dibagikan sesuai ketentuan polis.',
                'contoh' => 'Seribu peserta iuran tabarru; peserta yang sakit dibantu biaya rawatnya dari dana bersama itu.',
                'sumber' => ['https://dsnmui.or.id/faq/'],
            ],
            [
                'judul' => 'Keuangan Mikro Syariah dan BMT', 'slug' => 'keuangan-mikro-bmt',
                'ringkasan' => 'BMT menggabungkan fungsi sosial baitul maal dan fungsi bisnis baitut tamwil untuk masyarakat mikro.',
                'pengertian' => 'Lembaga keuangan mikro syariah melayani simpanan dan pembiayaan skala kecil yang sulit dijangkau bank. BMT (Baitul Maal wat Tamwil) mengelola dana sosial zakat, infak, sedekah, dan wakaf sekaligus pembiayaan produktif anggota dengan akad murabahah, mudharabah, musyarakah, dan qardhul hasan.',
                'dalil' => [
                    'QS Al-Hasyr [59]:7 — harta jangan hanya beredar di antara orang kaya.',
                    'QS Al-Maidah [5]:2 — tolong-menolong dalam kebajikan dan takwa.',
                ],
                'penerapan' => 'Pembiayaan warung, petani, dan UMKM; pendampingan usaha; penyaluran dana sosial.',
                'contoh' => 'Pedagang pasar mendapat pembiayaan musyarakah Rp5 juta dari BMT dengan bagi hasil sesuai kesepakatan.',
                'sumber' => ['https://www.bi.go.id/id/publikasi/ruang-media/cerita-bi/Pages/mengapa-bi-kembangkan-eksyar.aspx'],
            ],
            [
                'judul' => 'Sertifikasi Halal', 'slug' => 'sertifikasi-halal',
                'ringkasan' => 'Sertifikasi halal memastikan produk halal dan thayyib dari bahan, proses, hingga distribusi.',
                'pengertian' => 'Pengakuan kehalalan produk oleh BPJPH berdasarkan fatwa MUI, melalui pemeriksaan lembaga pemeriksa halal atau pendampingan proses produk halal untuk UMK. Landasan hukumnya UU No. 33 Tahun 2014 tentang Jaminan Produk Halal. Mencakup makanan, minuman, obat, kosmetik, barang gunaan, dan jasa terkait.',
                'dalil' => [
                    'QS Al-Baqarah [2]:168 — makanlah yang halal lagi baik dari yang ada di bumi.',
                ],
                'penerapan' => 'Label halal pada kemasan, rantai pasok halal (halal value chain), dan daya saing produk UMK di pasar domestik dan ekspor.',
                'contoh' => 'Produsen keripik mendaftarkan sertifikasi halal: bahan, minyak goreng, dan proses produksinya diverifikasi halal.',
                'sumber' => ['https://bpjph.halal.go.id'],
            ],
            [
                'judul' => 'Fintech Syariah', 'slug' => 'fintech-syariah',
                'ringkasan' => 'Teknologi keuangan boleh dipakai selama akadnya jelas dan bebas riba, gharar, maysir, dan tadlis.',
                'pengertian' => 'Layanan keuangan digital berbasis prinsip syariah: pembiayaan berbasis teknologi informasi, uang elektronik syariah, dan urun dana. Akad yang dipakai antara lain jual beli, ijarah, mudharabah, musyarakah, wakalah bil ujrah, dan qardh; penyelenggara wajib berizin dan diawasi OJK.',
                'dalil' => [
                    'QS An-Nisa [4]:29 — perdagangan atas dasar suka sama suka.',
                    'Fatwa DSN-MUI No. 117/DSN-MUI/II/2018 tentang Layanan Pembiayaan Berbasis Teknologi Informasi Berdasarkan Prinsip Syariah; No. 116/DSN-MUI/IX/2017 tentang Uang Elektronik Syariah.',
                ],
                'penerapan' => 'Pembiayaan UMKM online, pembayaran digital, dan investasi urun dana syariah; cek legalitas dan akad sebelum memakai.',
                'contoh' => 'Platform mempertemukan pendana dan pelaku usaha dengan akad musyarakah dan nisbah tertulis di aplikasi.',
                'sumber' => ['https://mui.or.id', 'https://ojk.go.id'],
            ],
            [
                'judul' => 'Investasi Syariah untuk Pemula', 'slug' => 'investasi-syariah-pemula',
                'ringkasan' => 'Saham syariah, sukuk, dan reksa dana syariah: imbal hasil dari aktivitas riil, risiko ditanggung bersama, tanpa janji keuntungan pasti.',
                'pengertian' => 'Investasi syariah menempatkan dana pada instrumen yang sesuai prinsip syariah: saham perusahaan yang masuk Daftar Efek Syariah, sukuk (surat berharga berbasis aset dan akad), dan reksa dana syariah yang portofolionya disaring dari usaha haram dan dibersihkan (cleansing) dari pendapatan nonhalal. Keuntungan tidak dijanjikan pasti; ia mengikuti kinerja aset dasar.',
                'dalil' => [
                    'QS Al-Hasyr [59]:7 — agar harta tidak hanya beredar di kalangan orang kaya saja.',
                    'Fatwa DSN-MUI No. 20/DSN-MUI/IV/2001 tentang Pedoman Pelaksanaan Investasi untuk Reksa Dana Syariah; No. 41/DSN-MUI/III/2004 tentang Obligasi Syariah Ijarah (sukuk ijarah).',
                ],
                'penerapan' => 'Mulai dari tujuan dan dana darurat, pilih produk berizin OJK, baca prospektus dan akadnya, dan waspadai tawaran imbal hasil pasti yang tinggi: itu tanda bahaya, bukan investasi syariah.',
                'contoh' => 'Pemula menyisihkan dana bulanan ke reksa dana syariah pasar uang, lalu naik ke sukuk ritel negara untuk tujuan jangka menengah.',
                'sumber' => ['https://dsnmui.or.id', 'https://ojk.go.id', 'https://www.idx.co.id/id/idx-syariah/produk-syariah/'],
            ],
            [
                'judul' => 'Aset Kripto dalam Pandangan Syariah', 'slug' => 'aset-kripto-syariah',
                'ringkasan' => 'Menurut Ijtima Ulama MUI 2021: kripto sebagai mata uang haram; sebagai komoditas hanya sah bila memenuhi syarat sil\'ah, beraset dasar, dan bebas gharar, dharar, qimar.',
                'pengertian' => 'Aset kripto adalah aset digital berbasis kriptografi. Keputusan Ijtima Ulama Komisi Fatwa MUI VII (November 2021) membedakan tiga hal: sebagai mata uang hukumnya haram karena gharar, dharar, dan bertentangan dengan UU Mata Uang; sebagai komoditas tidak sah diperjualbelikan bila mengandung gharar, dharar, qimar dan tidak memenuhi syarat sil\'ah; sah diperjualbelikan bila memenuhi syarat sil\'ah, memiliki underlying asset, dan bermanfaat jelas.',
                'dalil' => [
                    'QS Al-Maidah [5]:90 — larangan maysir (judi/untung-untungan).',
                    'Keputusan Ijtima Ulama Komisi Fatwa MUI VII Tahun 2021 tentang Hukum Cryptocurrency.',
                ],
                'penerapan' => 'Jangan memakai kripto sebagai alat pembayaran di Indonesia, jangan mengejar koin spekulatif tanpa aset dasar, dan konsultasikan ke ulama/otoritas sebelum bertransaksi aset digital apa pun.',
                'contoh' => 'Koin meme tanpa aset dasar dan manfaat jelas yang harganya digerakkan spekulasi termasuk pola yang dilarang keputusan tersebut.',
                'sumber' => ['https://mui.or.id', 'https://dsnmui.or.id'],
            ],
        ];
    }

    public static function referensi(): array
    {
        return [
            ['nama' => "Al-Qur'an dan Terjemahan — Kementerian Agama RI", 'url' => 'https://quran.kemenag.go.id'],
            ['nama' => 'DSN-MUI — Fatwa Ekonomi Syariah', 'url' => 'https://dsnmui.or.id'],
            ['nama' => 'Otoritas Jasa Keuangan (OJK)', 'url' => 'https://ojk.go.id'],
            ['nama' => 'Bank Indonesia — Ekonomi Syariah', 'url' => 'https://www.bi.go.id'],
            ['nama' => 'BAZNAS', 'url' => 'https://baznas.go.id'],
            ['nama' => 'Badan Wakaf Indonesia (BWI)', 'url' => 'https://www.bwi.go.id'],
            ['nama' => 'BPJPH — Jaminan Produk Halal', 'url' => 'https://bpjph.halal.go.id'],
            ['nama' => 'Bursa Efek Indonesia — IDX Syariah', 'url' => 'https://www.idx.co.id/id/idx-syariah/produk-syariah/'],
        ];
    }
}
