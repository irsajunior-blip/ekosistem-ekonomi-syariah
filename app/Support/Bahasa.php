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
 'footer.desc'=>'Portal informasi dan literasi ekonomi syariah yang terbuka untuk semua: regulator, perbankan, ZISWAF, jaminan produk halal, pasar modal, dan edukasi dalam satu ekosistem. Berakar di Ponorogo–Madiun, melayani Indonesia dan dunia.',
 'footer.explore'=>'Jelajahi','footer.features'=>'Fitur Utama','footer.sources'=>'Sumber data','footer.terms'=>'Ketentuan',
 'footer.directory'=>'Direktori Lembaga','footer.finance'=>'Keuangan Syariah','footer.market'=>'Pasar Halal & UMKM','footer.education'=>'Edukasi & Literasi','footer.partnership'=>'Kerja Sama & Sponsor',
 'footer.zakat'=>'Kalkulator Zakat','footer.readiness'=>'Skor Kesiapan Syariah','footer.radar'=>'Radar Syariah Harian','footer.simulation'=>'Simulasi Akad','footer.ask'=>'Tanya Syariah Berdalil','footer.faraid'=>'Kalkulator Faraid','footer.calendar'=>'Kalender Syariah','footer.halal_guide'=>'Panduan Sertifikasi Halal','footer.local_msme'=>'UMKM Halal Lokal','footer.local'=>'Jejak Ponorogo–Madiun',
 'footer.source_text'=>'Tanggal mengikuti waktu Asia/Jakarta. Harga emas Antam diperbarui otomatis setiap pagi dari','footer.source_last'=>', terakhir :date','footer.source_profiles'=>'. Profil lembaga disusun dari publikasi resmi masing-masing lembaga dan ditinjau berkala.',
 'footer.legal'=>'Nama dan logo lembaga merupakan milik masing-masing lembaga dan ditampilkan untuk keperluan identifikasi. Seluruh transaksi, donasi, dan layanan dilakukan melalui kanal resmi lembaga terkait. Konten portal bersifat informatif dan bukan merupakan fatwa maupun nasihat keuangan.',
 'footer.bottom'=>'Harga emas Logam Mulia diperbarui setiap pagi · tanggal Hijriah hisab tabular, penetapan resmi mengikuti pemerintah.',
 'notice.long'=>'Materi lengkap pada halaman ini tersedia dalam Bahasa Indonesia agar dalil, istilah, dan rujukannya tetap akurat. Antarmuka portal tetap mengikuti bahasa pilihan Anda.',
 'copy.done'=>'Tersalin. Siap ditempel ke WhatsApp.','copy.fail'=>'Gagal menyalin otomatis; blok teks lalu salin manual.',
 'home.title'=>'Beranda — Ekosistem Ekonomi Syariah Indonesia','home.eyebrow'=>'Ekosistem Ekonomi Syariah Indonesia','home.h1'=>'Menggerakkan Ekonomi Syariah Indonesia dalam Satu Ekosistem','home.lead'=>'Regulator, perbankan, zakat dan wakaf, halal, pasar modal, dan edukasi syariah dalam satu portal yang terbuka untuk semua kalangan, di mana pun berada.','home.explore'=>'Jelajahi :count Lembaga','home.zakat'=>'Hitung Zakat','home.today'=>'Data hari ini','home.stat_institutions'=>'Lembaga ekosistem','home.stat_gold'=>'Emas Antam / gram','home.stat_gold_date'=>'per :date','home.stat_hijri'=>'Tanggal Hijriah','home.stat_local'=>'Titik tumbuh Ponorogo–Madiun','home.note'=>'Profil lembaga ditinjau dari publikasi resmi, terakhir :date. Tanggal mengikuti waktu Asia/Jakarta; harga emas Antam diperbarui otomatis setiap pagi.',
 'home.institutions'=>'Lembaga dalam Ekosistem','home.features'=>'Fitur Unggulan Ekosistem','home.pillars'=>'Pilar Ekosistem','home.featured'=>'Lembaga Unggulan','home.explore_btn'=>'Jelajahi',
 'home.principles'=>'Prinsip Ekonomi Syariah','home.p1t'=>'Bebas Riba','home.p1'=>'Keuntungan lahir dari aktivitas riil dan akad yang jelas, bukan bunga atas utang.','home.p2t'=>'Adil & Transparan','home.p2'=>'Risiko dan hasil dibagi proporsional, syarat akad terbuka sejak awal, mengacu fatwa DSN-MUI.','home.p3t'=>'Maslahat & Berkelanjutan','home.p3'=>'Zakat dan wakaf produktif melalui BAZNAS, LAZNAS, dan BWI menggerakkan pemerataan umat.',
 'home.universal_t'=>'Terbuka untuk Semua, Berakar Lokal, Berjangkauan Global','home.universal'=>'Ekosistem ini tumbuh dari Ponorogo–Madiun sebagai titik awal, bukan batas cakupan. Layanan, pendaftaran, dan kemitraan terbuka bagi siapa saja dari daerah, latar belakang, dan keyakinan apa pun. Yang kami nilai adalah kejelasan produk atau layanan, kepatuhan syariahnya, serta kelengkapan izin dan dokumen pendukungnya.',
 'sponsor.label'=>'Sponsor','sponsor.title'=>'Kemitraan untuk brand dan lembaga halal','sponsor.text'=>'Kami membuka ruang kemitraan berlabel jelas bagi produk dan layanan halal dari mana pun, untuk menjangkau pembaca ekonomi syariah di Indonesia dan dunia. Bentuk dan nilai kemitraan dibahas berdasarkan pengajuan dan disepakati bersama.','sponsor.cta'=>'Ajukan Kemitraan','sponsor.aria'=>'Ruang sponsor',
],
'en'=>[
 'skip'=>'Skip to content','brand.small'=>'Indonesian Islamic Economy','brand.aria'=>'Islamic Economic Ecosystem — Home','logo.alt'=>'Islamic Economic Ecosystem logo',
 'meta.desc'=>'Indonesia Islamic economic ecosystem portal: Islamic finance, ZISWAF, halal product assurance, Islamic capital market, institution directory, and education.',
 'strip.gold'=>'Antam gold 1 gram','strip.price_date'=>'price as of :date','strip.update'=>'Gold price updated automatically every morning · last :date',
 'nav.home'=>'Home','nav.institutions'=>'Institutions','nav.finance'=>'Finance','nav.ziswaf'=>'ZISWAF','nav.halal_market'=>'Halal Market','nav.zakat'=>'Zakat Calculator','nav.education'=>'Education','nav.readiness'=>'Readiness Score','nav.radar'=>'Daily Radar','nav.local'=>'Local Trail','nav.simulation'=>'Contract Simulation','nav.ask'=>'Ask Shariah','nav.faraid'=>'Faraid','nav.calendar'=>'Islamic Calendar','nav.halal_cert'=>'Halal Certification','nav.local_msme'=>'Local Halal MSMEs','nav.main'=>'Main navigation','nav.bottom'=>'Bottom navigation','nav.account'=>'Account',
 'auth.login'=>'Sign In','auth.register'=>'Register','auth.logout'=>'Sign Out','auth.dashboard'=>'Dashboard','auth.profile'=>'Profile','auth.settings'=>'Settings','auth.verify_email'=>'Verify Email','auth.account_menu'=>'Account menu','auth.member_id'=>'Member ID :id',
 'lang.label'=>'Language',
 'footer.desc'=>'An Islamic economy information and literacy portal open to everyone: regulators, banking, ZISWAF, halal product assurance, capital market, and education in one ecosystem. Rooted in Ponorogo–Madiun, serving Indonesia and the world.',
 'footer.explore'=>'Explore','footer.features'=>'Key Features','footer.sources'=>'Data sources','footer.terms'=>'Terms',
 'footer.directory'=>'Institution Directory','footer.finance'=>'Islamic Finance','footer.market'=>'Halal Market & MSMEs','footer.education'=>'Education & Literacy','footer.partnership'=>'Partnerships & Sponsors',
 'footer.zakat'=>'Zakat Calculator','footer.readiness'=>'Shariah Readiness Score','footer.radar'=>'Daily Shariah Radar','footer.simulation'=>'Contract Simulation','footer.ask'=>'Evidence-Based Shariah Q&A','footer.faraid'=>'Faraid Calculator','footer.calendar'=>'Islamic Calendar','footer.halal_guide'=>'Halal Certification Guide','footer.local_msme'=>'Local Halal MSMEs','footer.local'=>'Ponorogo–Madiun Trail',
 'footer.source_text'=>'Dates follow Asia/Jakarta time. Antam gold prices are updated automatically every morning from','footer.source_last'=>', last :date','footer.source_profiles'=>'. Institution profiles are compiled from each institution official publications and reviewed periodically.',
 'footer.legal'=>'Institution names and logos belong to their respective owners and are shown for identification. All transactions, donations, and services are conducted through the relevant institution official channels. Portal content is informative and is neither a fatwa nor financial advice.',
 'footer.bottom'=>'Logam Mulia gold prices are updated every morning · Hijri dates use tabular calculation; official determination follows the government.',
 'notice.long'=>'The full material on this page is available in Indonesian so that its evidence, terminology, and references remain accurate. The portal interface continues to follow your selected language.',
 'copy.done'=>'Copied. Ready to paste into WhatsApp.','copy.fail'=>'Automatic copying failed; select the text and copy it manually.',
 'home.title'=>'Home — Indonesian Islamic Economic Ecosystem','home.eyebrow'=>'Indonesian Islamic Economic Ecosystem','home.h1'=>'Moving Indonesia Islamic Economy in One Ecosystem','home.lead'=>'Regulators, banking, zakat and waqf, halal assurance, capital market, and Islamic education in one portal open to everyone, wherever they are.','home.explore'=>'Explore :count Institutions','home.zakat'=>'Calculate Zakat','home.today'=>'Today data','home.stat_institutions'=>'Ecosystem institutions','home.stat_gold'=>'Antam gold / gram','home.stat_gold_date'=>'as of :date','home.stat_hijri'=>'Hijri date','home.stat_local'=>'Ponorogo–Madiun growth points','home.note'=>'Institution profiles are reviewed from official publications, last :date. Dates follow Asia/Jakarta time; Antam gold prices are updated automatically every morning.',
 'home.institutions'=>'Institutions in the Ecosystem','home.features'=>'Featured Ecosystem Tools','home.pillars'=>'Ecosystem Pillars','home.featured'=>'Featured Institutions','home.explore_btn'=>'Explore',
 'home.principles'=>'Principles of Islamic Economics','home.p1t'=>'Free from Riba','home.p1'=>'Returns arise from real activity and clear contracts, not interest on debt.','home.p2t'=>'Fair & Transparent','home.p2'=>'Risk and returns are shared proportionally, contract terms are open from the start, guided by DSN-MUI fatwas.','home.p3t'=>'Beneficial & Sustainable','home.p3'=>'Productive zakat and waqf through BAZNAS, LAZNAS, and BWI support equitable welfare.',
 'home.universal_t'=>'Open to Everyone, Locally Rooted, Globally Reaching','home.universal'=>'This ecosystem grows from Ponorogo–Madiun as a starting point, not a boundary. Services, registration, and partnerships are open to anyone from any region, background, or faith. What we assess is the clarity of the product or service, its shariah compliance, and the completeness of its permits and supporting documents.',
 'sponsor.label'=>'Sponsor','sponsor.title'=>'Partnership for halal brands and institutions','sponsor.text'=>'We open clearly labeled partnership space for halal products and services from anywhere, reaching Islamic economy readers in Indonesia and worldwide. Partnership form and value are discussed based on your proposal and agreed together.','sponsor.cta'=>'Propose a Partnership','sponsor.aria'=>'Sponsor space',
],
'ar'=>[
 'skip'=>'تخطَّ إلى المحتوى','brand.small'=>'الاقتصاد الإسلامي الإندونيسي','brand.aria'=>'منظومة الاقتصاد الإسلامي — الرئيسية','logo.alt'=>'شعار منظومة الاقتصاد الإسلامي',
 'meta.desc'=>'بوابة منظومة الاقتصاد الإسلامي في إندونيسيا: التمويل الإسلامي، الزكاة والوقف، ضمان المنتجات الحلال، سوق رأس المال الإسلامي، دليل المؤسسات، والتعليم.',
 'strip.gold'=>'ذهب أنتام ١ غرام','strip.price_date'=>'السعر بتاريخ :date','strip.update'=>'يُحدَّث سعر الذهب تلقائيًا كل صباح · آخر تحديث :date',
 'nav.home'=>'الرئيسية','nav.institutions'=>'المؤسسات','nav.finance'=>'التمويل','nav.ziswaf'=>'الزكاة والوقف','nav.halal_market'=>'السوق الحلال','nav.zakat'=>'حاسبة الزكاة','nav.education'=>'التعليم','nav.readiness'=>'مؤشر الجاهزية','nav.radar'=>'الرادار اليومي','nav.local'=>'الأثر المحلي','nav.simulation'=>'محاكاة العقود','nav.ask'=>'اسأل الشريعة','nav.faraid'=>'الفرائض','nav.calendar'=>'التقويم الهجري','nav.halal_cert'=>'شهادة الحلال','nav.local_msme'=>'المنشآت الحلال المحلية','nav.main'=>'التنقل الرئيسي','nav.bottom'=>'التنقل السفلي','nav.account'=>'الحساب',
 'auth.login'=>'تسجيل الدخول','auth.register'=>'إنشاء حساب','auth.logout'=>'تسجيل الخروج','auth.dashboard'=>'لوحة التحكم','auth.profile'=>'الملف الشخصي','auth.settings'=>'الإعدادات','auth.verify_email'=>'توثيق البريد','auth.account_menu'=>'قائمة الحساب','auth.member_id'=>'رقم العضو :id',
 'lang.label'=>'اللغة',
 'footer.desc'=>'بوابة معلومات وتثقيف حول الاقتصاد الإسلامي مفتوحة للجميع: الجهات التنظيمية، المصارف، الزكاة والوقف، ضمان المنتجات الحلال، سوق رأس المال، والتعليم في منظومة واحدة. جذورها في بونوروغو–ماديون وخدمتها لإندونيسيا والعالم.',
 'footer.explore'=>'استكشف','footer.features'=>'الميزات الرئيسية','footer.sources'=>'مصادر البيانات','footer.terms'=>'الشروط',
 'footer.directory'=>'دليل المؤسسات','footer.finance'=>'التمويل الإسلامي','footer.market'=>'السوق الحلال والمنشآت','footer.education'=>'التعليم والتثقيف','footer.partnership'=>'الشراكات والرعاية',
 'footer.zakat'=>'حاسبة الزكاة','footer.readiness'=>'مؤشر الجاهزية الشرعية','footer.radar'=>'الرادار الشرعي اليومي','footer.simulation'=>'محاكاة العقود','footer.ask'=>'أسئلة شرعية بالأدلة','footer.faraid'=>'حاسبة الفرائض','footer.calendar'=>'التقويم الهجري','footer.halal_guide'=>'دليل شهادة الحلال','footer.local_msme'=>'المنشآت الحلال المحلية','footer.local'=>'أثر بونوروغو–ماديون',
 'footer.source_text'=>'تتبع التواريخ توقيت آسيا/جاكرتا. تُحدَّث أسعار ذهب أنتام تلقائيًا كل صباح من','footer.source_last'=>'، آخر تحديث :date','footer.source_profiles'=>'. أُعدّت ملفات المؤسسات من منشوراتها الرسمية وتُراجع دوريًا.',
 'footer.legal'=>'أسماء المؤسسات وشعاراتها ملك لأصحابها وتُعرض لغرض التعريف. تتم جميع المعاملات والتبرعات والخدمات عبر القنوات الرسمية للمؤسسات المعنية. محتوى البوابة معلوماتي وليس فتوى ولا نصيحة مالية.',
 'footer.bottom'=>'تُحدَّث أسعار ذهب لوغام موليا كل صباح · التواريخ الهجرية بالحساب الجدولي، والتحديد الرسمي يتبع الحكومة.',
 'notice.long'=>'المادة الكاملة في هذه الصفحة متاحة باللغة الإندونيسية حفاظًا على دقة الأدلة والمصطلحات والمراجع. وتبقى واجهة البوابة باللغة التي اخترتها.',
 'copy.done'=>'تم النسخ. جاهز للصق في واتساب.','copy.fail'=>'تعذر النسخ التلقائي؛ حدّد النص وانسخه يدويًا.',
 'home.title'=>'الرئيسية — منظومة الاقتصاد الإسلامي الإندونيسي','home.eyebrow'=>'منظومة الاقتصاد الإسلامي الإندونيسي','home.h1'=>'تحريك الاقتصاد الإسلامي الإندونيسي في منظومة واحدة','home.lead'=>'الجهات التنظيمية والمصارف والزكاة والوقف وضمان الحلال وسوق رأس المال والتعليم الشرعي في بوابة واحدة مفتوحة للجميع أينما كانوا.','home.explore'=>'استكشف :count مؤسسة','home.zakat'=>'احسب الزكاة','home.today'=>'بيانات اليوم','home.stat_institutions'=>'مؤسسات المنظومة','home.stat_gold'=>'ذهب أنتام / غرام','home.stat_gold_date'=>'بتاريخ :date','home.stat_hijri'=>'التاريخ الهجري','home.stat_local'=>'نقاط نمو بونوروغو–ماديون','home.note'=>'رُوجعت ملفات المؤسسات من المنشورات الرسمية، آخر مراجعة :date. تتبع التواريخ توقيت آسيا/جاكرتا؛ وتُحدَّث أسعار ذهب أنتام تلقائيًا كل صباح.',
 'home.institutions'=>'المؤسسات في المنظومة','home.features'=>'أدوات مميزة في المنظومة','home.pillars'=>'ركائز المنظومة','home.featured'=>'مؤسسات مميزة','home.explore_btn'=>'استكشف',
 'home.principles'=>'مبادئ الاقتصاد الإسلامي','home.p1t'=>'خالٍ من الربا','home.p1'=>'تتحقق العوائد من نشاط حقيقي وعقود واضحة، لا من فائدة على الديون.','home.p2t'=>'عادل وشفاف','home.p2'=>'تُقسم المخاطر والعوائد بتناسب، وشروط العقد واضحة منذ البداية، وفق فتاوى المجلس الوطني الشرعي.','home.p3t'=>'نافع ومستدام','home.p3'=>'الزكاة والوقف المنتج عبر بازناس ومؤسسات الزكاة وهيئة الوقف يدعمان العدالة والرفاه.',
 'home.universal_t'=>'مفتوحة للجميع، جذور محلية وامتداد عالمي','home.universal'=>'تنمو هذه المنظومة من بونوروغو–ماديون كنقطة انطلاق لا كحد للنطاق. الخدمات والتسجيل والشراكات مفتوحة لأي شخص من أي منطقة أو خلفية أو معتقد. وما نقيّمه هو وضوح المنتج أو الخدمة والتزامه الشرعي واكتمال تراخيصه ومستنداته الداعمة.',
 'sponsor.label'=>'راعٍ','sponsor.title'=>'شراكة للعلامات والمؤسسات الحلال','sponsor.text'=>'نفتح مساحة شراكة موسومة بوضوح للمنتجات والخدمات الحلال من أي مكان، للوصول إلى قراء الاقتصاد الإسلامي في إندونيسيا والعالم. تُناقش صورة الشراكة وقيمتها بناءً على طلبكم وتُتفق معًا.','sponsor.cta'=>'قدّم طلب شراكة','sponsor.aria'=>'مساحة الراعي',
],
    ];
}
