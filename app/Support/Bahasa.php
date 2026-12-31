<?php
namespace App\Support;
use App\Data\Harian;

/** Terjemahan antarmuka utama: Indonesia, English, Arab (RTL). */
class Bahasa
{
    public const DIDUKUNG = ['id','en','ar'];
    public static function current(): string
    {
        $b = request()->cookie('bahasa', 'id');
        return in_array($b, self::DIDUKUNG, true) ? $b : 'id';
    }
    public static function isRtl(): bool { return self::current() === 'ar'; }
    public static function dir(): string { return self::isRtl() ? 'rtl' : 'ltr'; }
    public static function t(string $key, array $replace = []): string
    {
        $loc = self::current();
        $text = self::TEKS[$loc][$key] ?? BahasaTeks::TEKS[$loc][$key] ?? self::TEKS['id'][$key] ?? BahasaTeks::TEKS['id'][$key] ?? $key;
        foreach ($replace as $k => $v) { $text = str_replace(':'.$k, (string)$v, $text); }
        return $text;
    }
    public static function tanggalMasehi(): string
    {
        $dt = Harian::hariIni(); $loc = self::current();
        $hari = ['id'=>['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'],
                 'en'=>['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
                 'ar'=>['الاثنين','الثلاثاء','الأربعاء','الخميس','الجمعة','السبت','الأحد']][$loc];
        $bulan = ['id'=>['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
                  'en'=>['January','February','March','April','May','June','July','August','September','October','November','December'],
                  'ar'=>['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر']][$loc];
        $h=$hari[(int)$dt->format('N')-1]; $b=$bulan[(int)$dt->format('n')-1];
        if ($loc==='en') return $h.', '.$b.' '.$dt->format('j, Y');
        return $h.($loc==='ar'?'، ':', ').$dt->format('j').' '.$b.' '.$dt->format('Y');
    }
    public static function tanggalHijriah(): string
    {
        $h = Harian::tanggalHijriah(); $loc = self::current();
        $bulan = ['id'=>['Muharram','Safar','Rabiulawal','Rabiulakhir','Jumadilawal','Jumadilakhir','Rajab','Syaban','Ramadan','Syawal','Zulkaidah','Zulhijah'],
                  'en'=>['Muharram','Safar','Rabi al-Awwal','Rabi al-Thani','Jumada al-Ula','Jumada al-Akhirah','Rajab','Shaban','Ramadan','Shawwal','Dhu al-Qadah','Dhu al-Hijjah'],
                  'ar'=>['محرم','صفر','ربيع الأول','ربيع الآخر','جمادى الأولى','جمادى الآخرة','رجب','شعبان','رمضان','شوال','ذو القعدة','ذو الحجة']][$loc];
        $suffix = $loc==='ar' ? 'هـ' : 'H';
        return $h['hari'].' '.$bulan[$h['bulan']-1].' '.$h['tahun'].' '.$suffix;
    }
    private const TEKS = [
'id'=>[
 'skip'=>'Lewati ke konten','brand.small'=>'Ekonomi Syariah Indonesia','brand.aria'=>'Ekosistem Ekonomi Syariah — Beranda','logo.alt'=>'Logo Ekosistem Ekonomi Syariah',
 'meta.desc'=>'Portal informasi ekosistem ekonomi syariah Indonesia: keuangan syariah, ZISWAF, jaminan produk halal, pasar modal syariah, direktori lembaga, dan edukasi.',
 'strip.gold'=>'Emas Antam 1 gram','strip.price_date'=>'harga per :date','strip.update'=>'Harga emas diperbarui otomatis setiap pagi · terakhir :date',
 'nav.home'=>'Beranda','nav.institutions'=>'Lembaga','nav.finance'=>'Keuangan','nav.ziswaf'=>'ZISWAF','nav.halal_market'=>'Pasar Halal','nav.zakat'=>'Kalkulator Zakat','nav.education'=>'Edukasi','nav.readiness'=>'Skor Kesiapan','nav.radar'=>'Radar Harian','nav.local'=>'Jejak Lokal','nav.simulation'=>'Simulasi Akad','nav.ask'=>'Tanya Syariah','nav.faraid'=>'Faraid','nav.calendar'=>'Kalender Syariah','nav.halal_cert'=>'Sertifikasi Halal','nav.local_msme'=>'UMKM Halal Lokal','nav.main'=>'Navigasi utama','nav.bottom'=>'Navigasi bawah','nav.account'=>'Akun',
 'auth.login'=>'Masuk','auth.register'=>'Daftar','auth.logout'=>'Keluar','auth.dashboard'=>'Dashboard','auth.profile'=>'Profil','auth.settings'=>'Pengaturan','auth.verify_email'=>'Verifikasi Email','auth.account_menu'=>'Menu akun','auth.member_id'=>'ID Anggota :id',
 'lang.label'=>'Bahasa',
 'footer.desc'=>'Ekosistem Syariah — Ekonomi Syariah Indonesia adalah portal informasi dan literasi yang tumbuh dari Ponorogo untuk melayani Indonesia dengan sepenuh hati: regulator, perbankan, ZISWAF, jaminan produk halal, pasar modal, dan edukasi dalam satu ekosistem yang saling terhubung.',
 'footer.explore'=>'Jelajahi','footer.features'=>'Fitur Utama','footer.sources'=>'Sumber data','footer.terms'=>'Ketentuan',
 'footer.directory'=>'Direktori Lembaga','footer.finance'=>'Keuangan Syariah','footer.market'=>'Pasar Halal & UMKM','footer.education'=>'Edukasi & Literasi','footer.partnership'=>'Kerja Sama & Sponsor',
 'footer.zakat'=>'Kalkulator Zakat','footer.readiness'=>'Skor Kesiapan Syariah','footer.radar'=>'Radar Syariah Harian','footer.simulation'=>'Simulasi Akad','footer.ask'=>'Tanya Syariah Berdalil','footer.faraid'=>'Kalkulator Faraid','footer.calendar'=>'Kalender Syariah','footer.halal_guide'=>'Panduan Sertifikasi Halal','footer.local_msme'=>'UMKM Halal Lokal','footer.local'=>'Jejak Ponorogo–Madiun',
 'footer.source_text'=>'Tanggal mengikuti waktu Asia/Jakarta. Harga emas Antam diperbarui otomatis setiap pagi dari','footer.source_last'=>', terakhir :date','footer.source_profiles'=>'. Profil lembaga disusun dari publikasi resmi masing-masing lembaga dan ditinjau berkala.',
 'footer.legal'=>'Nama dan logo lembaga merupakan milik masing-masing lembaga dan ditampilkan untuk keperluan identifikasi. Seluruh transaksi, donasi, dan layanan dilakukan melalui kanal resmi lembaga terkait. Konten portal bersifat informatif dan bukan merupakan fatwa maupun nasihat keuangan.',
 'footer.bottom'=>'Harga emas Logam Mulia diperbarui setiap pagi · tanggal Hijriah hisab tabular, penetapan resmi mengikuti pemerintah.',
 'notice.long'=>'Materi lengkap pada halaman ini tersedia dalam Bahasa Indonesia agar dalil, istilah, dan rujukannya tetap akurat. Antarmuka portal tetap mengikuti bahasa pilihan Anda.',
 'copy.done'=>'Tersalin. Siap ditempel ke WhatsApp.','copy.fail'=>'Gagal menyalin otomatis; blok teks lalu salin manual.',
 'home.title'=>'Beranda — Ekosistem Ekonomi Syariah Indonesia','home.eyebrow'=>'Ekosistem Ekonomi Syariah Indonesia','home.h1'=>'Menggerakkan Ekonomi Syariah Indonesia dalam Satu Ekosistem','home.lead'=>'Dengan hangat kami mempertemukan regulator, perbankan, zakat dan wakaf, jaminan produk halal, pasar modal, serta edukasi syariah dalam satu portal, agar masyarakat Indonesia dapat mengenal dan mengakses ekosistem ekonomi syariah dengan lebih mudah dan penuh percaya.','home.explore'=>'Jelajahi :count Lembaga','home.zakat'=>'Hitung Zakat','home.today'=>'Data hari ini','home.stat_institutions'=>'Lembaga ekosistem','home.stat_gold'=>'Emas Antam / gram','home.stat_gold_date'=>'per :date','home.stat_hijri'=>'Tanggal Hijriah','home.stat_local'=>'Titik tumbuh Ponorogo–Madiun','home.note'=>'Profil lembaga ditinjau dari publikasi resmi, terakhir :date. Tanggal mengikuti waktu Asia/Jakarta; harga emas Antam diperbarui otomatis setiap pagi.',
 'home.institutions'=>'Lembaga dalam Ekosistem','home.features'=>'Fitur Unggulan Ekosistem','home.pillars'=>'Pilar Ekosistem','home.featured'=>'Lembaga Unggulan','home.explore_btn'=>'Jelajahi',
 'home.principles'=>'Prinsip Ekonomi Syariah','home.p1t'=>'Bebas Riba','home.p1'=>'Keuntungan lahir dari aktivitas riil dan akad yang jelas, bukan bunga atas utang.','home.p2t'=>'Adil & Transparan','home.p2'=>'Risiko dan hasil dibagi proporsional, syarat akad terbuka sejak awal, mengacu fatwa DSN-MUI.','home.p3t'=>'Maslahat & Berkelanjutan','home.p3'=>'Zakat dan wakaf produktif melalui BAZNAS, LAZNAS, dan BWI menggerakkan pemerataan umat.',
 'home.about_t'=>'Mengenal Ekosistem Syariah, Ekonomi Syariah Indonesia',
 'home.about_1'=>'Ekosistem Syariah — Ekonomi Syariah Indonesia adalah sebuah ekosistem yang tumbuh dari daerah Ponorogo, berawal dari kepedulian untuk menghadirkan informasi ekonomi syariah yang jernih, terpercaya, dan mudah dipahami. Di dalam portal ini, kami mempertemukan regulator, perbankan syariah, lembaga zakat dan wakaf, jaminan produk halal, pasar modal syariah, pelaku UMKM, serta materi edukasi, agar setiap pengunjung dapat melihat gambaran utuh ekosistem ekonomi syariah Indonesia dalam satu tempat yang tertata rapi.',
 'home.about_2'=>'Kami berkomitmen memberikan pelayanan yang ramah, sopan, dan profesional. Setiap profil lembaga kami susun dari publikasi resmi dan kami tinjau secara berkala, harga emas serta tanggal kami perbarui setiap hari, dan materi edukasi kami lengkapi dengan dalil serta rujukan yang dapat dipertanggungjawabkan. Harapan kami sederhana: masyarakat terbantu memahami pilihan keuangan dan usaha yang halal, lalu dapat terhubung langsung dengan lembaga resmi yang mereka butuhkan.',
 'home.about_3'=>'Fokus utama kami adalah Indonesia. Dari Ponorogo, kami melayani pembaca di seluruh tanah air, sekaligus berupaya menjadi portal acuan resmi dari Indonesia yang dapat dirujuk oleh pembaca global, termasuk dari negara-negara tetangga, ketika mereka ingin mengenal dan terhubung dengan ekosistem ekonomi syariah Indonesia. Dengan cara itulah akar lokal kami tumbuh menjadi manfaat yang lebih luas, tanpa kehilangan kedekatan dengan masyarakat tempat kami berawal.',
 'home.about_4'=>'Dengan penuh hormat, kami menyambut siapa pun yang ingin belajar, mendaftar, dan bermitra bersama kami, dari daerah, latar belakang, dan keyakinan apa pun. Bagi kami, yang terpenting adalah kejelasan produk atau layanan, kepatuhan terhadap prinsip syariah, serta kelengkapan izin dan dokumen pendukungnya, agar kerja sama yang terjalin membawa kebaikan dan kepercayaan bagi semua pihak.',
 'sponsor.label'=>'Sponsor','sponsor.title'=>'Kemitraan untuk brand dan lembaga halal','sponsor.text'=>'Dengan senang hati kami membuka ruang kemitraan berlabel jelas bagi produk dan layanan halal yang ingin dikenal pembaca ekonomi syariah di Indonesia, serta pembaca global yang merujuk portal ini sebagai acuan dari Indonesia. Bentuk dan nilai kemitraan akan kami bahas dengan ramah berdasarkan pengajuan Anda, lalu disepakati bersama.','sponsor.cta'=>'Ajukan Kemitraan','sponsor.aria'=>'Ruang sponsor',
],
'en'=>[
 'skip'=>'Skip to content','brand.small'=>'Indonesian Islamic Economy','brand.aria'=>'Islamic Economic Ecosystem — Home','logo.alt'=>'Islamic Economic Ecosystem logo',
 'meta.desc'=>'Indonesia Islamic economic ecosystem portal: Islamic finance, ZISWAF, halal product assurance, Islamic capital market, institution directory, and education.',
 'strip.gold'=>'Antam gold 1 gram','strip.price_date'=>'price as of :date','strip.update'=>'Gold price updated automatically every morning · last :date',
 'nav.home'=>'Home','nav.institutions'=>'Institutions','nav.finance'=>'Finance','nav.ziswaf'=>'ZISWAF','nav.halal_market'=>'Halal Market','nav.zakat'=>'Zakat Calculator','nav.education'=>'Education','nav.readiness'=>'Readiness Score','nav.radar'=>'Daily Radar','nav.local'=>'Local Trail','nav.simulation'=>'Contract Simulation','nav.ask'=>'Ask Shariah','nav.faraid'=>'Faraid','nav.calendar'=>'Islamic Calendar','nav.halal_cert'=>'Halal Certification','nav.local_msme'=>'Local Halal MSMEs','nav.main'=>'Main navigation','nav.bottom'=>'Bottom navigation','nav.account'=>'Account',
 'auth.login'=>'Sign In','auth.register'=>'Register','auth.logout'=>'Sign Out','auth.dashboard'=>'Dashboard','auth.profile'=>'Profile','auth.settings'=>'Settings','auth.verify_email'=>'Verify Email','auth.account_menu'=>'Account menu','auth.member_id'=>'Member ID :id',
 'lang.label'=>'Language',
 'footer.desc'=>'Ekosistem Syariah — Indonesian Islamic Economy is an information and literacy portal that grew from Ponorogo to serve Indonesia wholeheartedly: regulators, banking, ZISWAF, halal product assurance, capital market, and education in one connected ecosystem.',
 'footer.explore'=>'Explore','footer.features'=>'Key Features','footer.sources'=>'Data sources','footer.terms'=>'Terms',
 'footer.directory'=>'Institution Directory','footer.finance'=>'Islamic Finance','footer.market'=>'Halal Market & MSMEs','footer.education'=>'Education & Literacy','footer.partnership'=>'Partnerships & Sponsors',
 'footer.zakat'=>'Zakat Calculator','footer.readiness'=>'Shariah Readiness Score','footer.radar'=>'Daily Shariah Radar','footer.simulation'=>'Contract Simulation','footer.ask'=>'Evidence-Based Shariah Q&A','footer.faraid'=>'Faraid Calculator','footer.calendar'=>'Islamic Calendar','footer.halal_guide'=>'Halal Certification Guide','footer.local_msme'=>'Local Halal MSMEs','footer.local'=>'Ponorogo–Madiun Trail',
 'footer.source_text'=>'Dates follow Asia/Jakarta time. Antam gold prices are updated automatically every morning from','footer.source_last'=>', last :date','footer.source_profiles'=>'. Institution profiles are compiled from each institution official publications and reviewed periodically.',
 'footer.legal'=>'Institution names and logos belong to their respective owners and are shown for identification. All transactions, donations, and services are conducted through the relevant institution official channels. Portal content is informative and is neither a fatwa nor financial advice.',
 'footer.bottom'=>'Logam Mulia gold prices are updated every morning · Hijri dates use tabular calculation; official determination follows the government.',
 'notice.long'=>'The full material on this page is available in Indonesian so that its evidence, terminology, and references remain accurate. The portal interface continues to follow your selected language.',
 'copy.done'=>'Copied. Ready to paste into WhatsApp.','copy.fail'=>'Automatic copying failed; select the text and copy it manually.',
 'home.title'=>'Home — Indonesian Islamic Economic Ecosystem','home.eyebrow'=>'Indonesian Islamic Economic Ecosystem','home.h1'=>'Moving Indonesia Islamic Economy in One Ecosystem','home.lead'=>'We warmly bring together regulators, banking, zakat and waqf, halal product assurance, the capital market, and Islamic education in one portal, so that people across Indonesia can discover and access the Islamic economic ecosystem with greater ease and confidence.','home.explore'=>'Explore :count Institutions','home.zakat'=>'Calculate Zakat','home.today'=>'Today data','home.stat_institutions'=>'Ecosystem institutions','home.stat_gold'=>'Antam gold / gram','home.stat_gold_date'=>'as of :date','home.stat_hijri'=>'Hijri date','home.stat_local'=>'Ponorogo–Madiun growth points','home.note'=>'Institution profiles are reviewed from official publications, last :date. Dates follow Asia/Jakarta time; Antam gold prices are updated automatically every morning.',
 'home.institutions'=>'Institutions in the Ecosystem','home.features'=>'Featured Ecosystem Tools','home.pillars'=>'Ecosystem Pillars','home.featured'=>'Featured Institutions','home.explore_btn'=>'Explore',
 'home.principles'=>'Principles of Islamic Economics','home.p1t'=>'Free from Riba','home.p1'=>'Returns arise from real activity and clear contracts, not interest on debt.','home.p2t'=>'Fair & Transparent','home.p2'=>'Risk and returns are shared proportionally, contract terms are open from the start, guided by DSN-MUI fatwas.','home.p3t'=>'Beneficial & Sustainable','home.p3'=>'Productive zakat and waqf through BAZNAS, LAZNAS, and BWI support equitable welfare.',
 'home.about_t'=>'Getting to Know Ekosistem Syariah, Indonesian Islamic Economy',
 'home.about_1'=>'Ekosistem Syariah — Indonesian Islamic Economy is an ecosystem that grew from Ponorogo, born of a sincere wish to present Islamic economic information that is clear, trustworthy, and easy to understand. Within this portal we bring together regulators, Islamic banking, zakat and waqf institutions, halal product assurance, the Islamic capital market, halal MSMEs, and educational material, so every visitor can see a complete picture of Indonesia Islamic economic ecosystem in one well-ordered place.',
 'home.about_2'=>'We are committed to service that is warm, courteous, and professional. Institution profiles are compiled from official publications and reviewed regularly, gold prices and dates are refreshed every day, and educational material is accompanied by evidence and accountable references. Our hope is simple: to help people understand halal financial and business choices, and to connect them directly with the official institutions they need.',
 'home.about_3'=>'Our foremost focus is Indonesia. From Ponorogo we serve readers across the country, while striving to become an official reference portal from Indonesia that global readers, including those in neighbouring countries, may consult when they wish to learn about and connect with Indonesia Islamic economic ecosystem. In this way our local roots grow into wider benefit, without losing closeness to the community where we began.',
 'home.about_4'=>'With sincere respect, we welcome anyone who wishes to learn, register, and partner with us, from any region, background, or faith. What matters most to us is the clarity of the product or service, its faithfulness to shariah principles, and the completeness of its permits and supporting documents, so that every partnership brings goodness and trust to all involved.',
 'sponsor.label'=>'Sponsor','sponsor.title'=>'Partnership for halal brands and institutions','sponsor.text'=>'We are pleased to open clearly labeled partnership space for halal products and services that wish to be known by Islamic economy readers in Indonesia, as well as global readers who consult this portal as a reference from Indonesia. The form and value of the partnership will be discussed warmly based on your proposal, then agreed together.','sponsor.cta'=>'Propose a Partnership','sponsor.aria'=>'Sponsor space',
],
'ar'=>[
 'skip'=>'تخطَّ إلى المحتوى','brand.small'=>'الاقتصاد الإسلامي الإندونيسي','brand.aria'=>'منظومة الاقتصاد الإسلامي — الرئيسية','logo.alt'=>'شعار منظومة الاقتصاد الإسلامي',
 'meta.desc'=>'بوابة منظومة الاقتصاد الإسلامي في إندونيسيا: التمويل الإسلامي، الزكاة والوقف، ضمان المنتجات الحلال، سوق رأس المال الإسلامي، دليل المؤسسات، والتعليم.',
 'strip.gold'=>'ذهب أنتام ١ غرام','strip.price_date'=>'السعر بتاريخ :date','strip.update'=>'يُحدَّث سعر الذهب تلقائيًا كل صباح · آخر تحديث :date',
 'nav.home'=>'الرئيسية','nav.institutions'=>'المؤسسات','nav.finance'=>'التمويل','nav.ziswaf'=>'الزكاة والوقف','nav.halal_market'=>'السوق الحلال','nav.zakat'=>'حاسبة الزكاة','nav.education'=>'التعليم','nav.readiness'=>'مؤشر الجاهزية','nav.radar'=>'الرادار اليومي','nav.local'=>'الأثر المحلي','nav.simulation'=>'محاكاة العقود','nav.ask'=>'اسأل الشريعة','nav.faraid'=>'الفرائض','nav.calendar'=>'التقويم الهجري','nav.halal_cert'=>'شهادة الحلال','nav.local_msme'=>'المنشآت الحلال المحلية','nav.main'=>'التنقل الرئيسي','nav.bottom'=>'التنقل السفلي','nav.account'=>'الحساب',
 'auth.login'=>'تسجيل الدخول','auth.register'=>'إنشاء حساب','auth.logout'=>'تسجيل الخروج','auth.dashboard'=>'لوحة التحكم','auth.profile'=>'الملف الشخصي','auth.settings'=>'الإعدادات','auth.verify_email'=>'توثيق البريد','auth.account_menu'=>'قائمة الحساب','auth.member_id'=>'رقم العضو :id',
 'lang.label'=>'اللغة',
 'footer.desc'=>'منظومة الشريعة — الاقتصاد الإسلامي الإندونيسي بوابة معلومات وتثقيف نشأت في بونوروغو لتخدم إندونيسيا بكل إخلاص: الجهات التنظيمية والمصارف والزكاة والوقف وضمان المنتجات الحلال وسوق رأس المال والتعليم في منظومة واحدة مترابطة.',
 'footer.explore'=>'استكشف','footer.features'=>'الميزات الرئيسية','footer.sources'=>'مصادر البيانات','footer.terms'=>'الشروط',
 'footer.directory'=>'دليل المؤسسات','footer.finance'=>'التمويل الإسلامي','footer.market'=>'السوق الحلال والمنشآت','footer.education'=>'التعليم والتثقيف','footer.partnership'=>'الشراكات والرعاية',
 'footer.zakat'=>'حاسبة الزكاة','footer.readiness'=>'مؤشر الجاهزية الشرعية','footer.radar'=>'الرادار الشرعي اليومي','footer.simulation'=>'محاكاة العقود','footer.ask'=>'أسئلة شرعية بالأدلة','footer.faraid'=>'حاسبة الفرائض','footer.calendar'=>'التقويم الهجري','footer.halal_guide'=>'دليل شهادة الحلال','footer.local_msme'=>'المنشآت الحلال المحلية','footer.local'=>'أثر بونوروغو–ماديون',
 'footer.source_text'=>'تتبع التواريخ توقيت آسيا/جاكرتا. تُحدَّث أسعار ذهب أنتام تلقائيًا كل صباح من','footer.source_last'=>'، آخر تحديث :date','footer.source_profiles'=>'. أُعدّت ملفات المؤسسات من منشوراتها الرسمية وتُراجع دوريًا.',
 'footer.legal'=>'أسماء المؤسسات وشعاراتها ملك لأصحابها وتُعرض لغرض التعريف. تتم جميع المعاملات والتبرعات والخدمات عبر القنوات الرسمية للمؤسسات المعنية. محتوى البوابة معلوماتي وليس فتوى ولا نصيحة مالية.',
 'footer.bottom'=>'تُحدَّث أسعار ذهب لوغام موليا كل صباح · التواريخ الهجرية بالحساب الجدولي، والتحديد الرسمي يتبع الحكومة.',
 'notice.long'=>'المادة الكاملة في هذه الصفحة متاحة باللغة الإندونيسية حفاظًا على دقة الأدلة والمصطلحات والمراجع. وتبقى واجهة البوابة باللغة التي اخترتها.',
 'copy.done'=>'تم النسخ. جاهز للصق في واتساب.','copy.fail'=>'تعذر النسخ التلقائي؛ حدّد النص وانسخه يدويًا.',
 'home.title'=>'الرئيسية — منظومة الاقتصاد الإسلامي الإندونيسي','home.eyebrow'=>'منظومة الاقتصاد الإسلامي الإندونيسي','home.h1'=>'تحريك الاقتصاد الإسلامي الإندونيسي في منظومة واحدة','home.lead'=>'بكل ترحاب نجمع الجهات التنظيمية والمصارف والزكاة والوقف وضمان المنتجات الحلال وسوق رأس المال والتعليم الشرعي في بوابة واحدة، ليتعرف الناس في أنحاء إندونيسيا على منظومة الاقتصاد الإسلامي ويصلوا إليها بسهولة وثقة أكبر.','home.explore'=>'استكشف :count مؤسسة','home.zakat'=>'احسب الزكاة','home.today'=>'بيانات اليوم','home.stat_institutions'=>'مؤسسات المنظومة','home.stat_gold'=>'ذهب أنتام / غرام','home.stat_gold_date'=>'بتاريخ :date','home.stat_hijri'=>'التاريخ الهجري','home.stat_local'=>'نقاط نمو بونوروغو–ماديون','home.note'=>'رُوجعت ملفات المؤسسات من المنشورات الرسمية، آخر مراجعة :date. تتبع التواريخ توقيت آسيا/جاكرتا؛ وتُحدَّث أسعار ذهب أنتام تلقائيًا كل صباح.',
 'home.institutions'=>'المؤسسات في المنظومة','home.features'=>'أدوات مميزة في المنظومة','home.pillars'=>'ركائز المنظومة','home.featured'=>'مؤسسات مميزة','home.explore_btn'=>'استكشف',
 'home.principles'=>'مبادئ الاقتصاد الإسلامي','home.p1t'=>'خالٍ من الربا','home.p1'=>'تتحقق العوائد من نشاط حقيقي وعقود واضحة، لا من فائدة على الديون.','home.p2t'=>'عادل وشفاف','home.p2'=>'تُقسم المخاطر والعوائد بتناسب، وشروط العقد واضحة منذ البداية، وفق فتاوى المجلس الوطني الشرعي.','home.p3t'=>'نافع ومستدام','home.p3'=>'الزكاة والوقف المنتج عبر بازناس ومؤسسات الزكاة وهيئة الوقف يدعمان العدالة والرفاه.',
 'home.about_t'=>'تعرّفوا على منظومة الشريعة، الاقتصاد الإسلامي الإندونيسي',
 'home.about_1'=>'منظومة الشريعة — الاقتصاد الإسلامي الإندونيسي منظومة نشأت في منطقة بونوروغو، انطلاقًا من حرص صادق على تقديم معلومات اقتصادية إسلامية واضحة وموثوقة وسهلة الفهم. وفي هذه البوابة نجمع الجهات التنظيمية والمصارف الإسلامية ومؤسسات الزكاة والوقف وضمان المنتجات الحلال وسوق رأس المال الإسلامي والمنشآت الحلال والمواد التعليمية، ليرى كل زائر صورة متكاملة لمنظومة الاقتصاد الإسلامي في إندونيسيا في مكان واحد منظم.',
 'home.about_2'=>'نلتزم بخدمة ودودة ومهذبة ومهنية. نعد ملفات المؤسسات من منشوراتها الرسمية ونراجعها دوريًا، ونحدّث أسعار الذهب والتواريخ كل يوم، ونرفق المواد التعليمية بالأدلة والمراجع الموثوقة. وأملنا بسيط: أن نساعد الناس على فهم الخيارات المالية والتجارية الحلال، وأن نصلهم مباشرة بالمؤسسات الرسمية التي يحتاجونها.',
 'home.about_3'=>'تركيزنا الأول هو إندونيسيا. من بونوروغو نخدم القراء في أنحاء الوطن، ونسعى في الوقت نفسه لأن نكون بوابة مرجعية رسمية من إندونيسيا يرجع إليها القراء حول العالم، ومنهم قراء الدول المجاورة، حين يرغبون في التعرف على منظومة الاقتصاد الإسلامي الإندونيسية والتواصل معها. وهكذا تنمو جذورنا المحلية لتصبح نفعًا أوسع، دون أن نفقد قربنا من المجتمع الذي بدأنا منه.',
 'home.about_4'=>'وبكل احترام نرحب بكل من يرغب في التعلم والتسجيل والشراكة معنا، من أي منطقة أو خلفية أو معتقد. وما يهمنا قبل كل شيء هو وضوح المنتج أو الخدمة والتزامه بمبادئ الشريعة واكتمال تراخيصه ومستنداته الداعمة، لتثمر كل شراكة خيرًا وثقة لجميع الأطراف.',
 'sponsor.label'=>'راعٍ','sponsor.title'=>'شراكة للعلامات والمؤسسات الحلال','sponsor.text'=>'يسرنا أن نفتح مساحة شراكة موسومة بوضوح للمنتجات والخدمات الحلال الراغبة في التعريف بنفسها لدى قراء الاقتصاد الإسلامي في إندونيسيا، وكذلك القراء حول العالم الذين يرجعون إلى هذه البوابة بوصفها مرجعًا من إندونيسيا. وسنناقش صورة الشراكة وقيمتها بود بناءً على طلبكم ثم نتفق عليها معًا.','sponsor.cta'=>'قدّم طلب شراكة','sponsor.aria'=>'مساحة الراعي',
],
    ];
}
