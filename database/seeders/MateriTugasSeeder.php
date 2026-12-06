<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\ClassMember;
use App\Models\CourseMaterial;
use App\Models\Semester;
use App\Models\SubjectTeacher;
use App\Models\Submission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Data dummy materi, tugas, dan submission LMS semester Ganjil 2026/2027.
 *
 * Setiap subject_teacher mendapat:
 *   Materi : 3 materi, diterbitkan berurutan di bulan Agustus, September, Oktober.
 *   Tugas  : 2 tugas dengan due_date di September dan November.
 *
 * Submission:
 *   ~85% siswa mengumpulkan tugas, ~75% di antaranya sudah dinilai.
 */
class MateriTugasSeeder extends Seeder
{
    use WithoutModelEvents;

    // -------------------------------------------------------------------------
    // Konten materi per mata pelajaran (3 topik)
    // -------------------------------------------------------------------------

    /** @var array<string, list<array{title: string, content: string}>> */
    private const MATERIALS = [
        'Matematika' => [
            ['title' => 'Eksponen dan Logaritma', 'content' => "Eksponen dan logaritma adalah operasi matematika yang saling berkebalikan.\n\nExponen: a^n berarti a dikalikan n kali.\nLogaritma: log_a(b) = c berarti a^c = b.\n\nSifat-sifat eksponen:\n- a^m × a^n = a^(m+n)\n- (a^m)^n = a^(mn)\n- a^0 = 1\n\nAplikasi: pertumbuhan populasi, peluruhan radioaktif, bunga majemuk."],
            ['title' => 'Fungsi Kuadrat', 'content' => "Fungsi kuadrat berbentuk f(x) = ax² + bx + c dengan a ≠ 0.\n\nGrafik berupa parabola:\n- a > 0: parabola terbuka ke atas (nilai minimum)\n- a < 0: parabola terbuka ke bawah (nilai maksimum)\n\nTitik puncak: (-b/2a, f(-b/2a))\nAkar persamaan: gunakan rumus kuadrat x = (-b ± √(b²-4ac)) / 2a\nDiskriminan D = b²-4ac menentukan jenis akar."],
            ['title' => 'Trigonometri Dasar', 'content' => "Perbandingan trigonometri dalam segitiga siku-siku:\n- sin θ = sisi depan / sisi miring\n- cos θ = sisi samping / sisi miring\n- tan θ = sisi depan / sisi samping\n\nNilai khusus:\n- sin 30° = 1/2, cos 30° = ½√3\n- sin 45° = ½√2, cos 45° = ½√2\n- sin 60° = ½√3, cos 60° = 1/2\n\nIdentitas Pythagoras: sin²θ + cos²θ = 1"],
        ],
        'Bahasa Indonesia' => [
            ['title' => 'Teks Eksposisi', 'content' => "Teks eksposisi adalah teks yang bertujuan menjelaskan, memaparkan, dan menginformasikan suatu topik.\n\nStruktur:\n1. Tesis: pernyataan awal pendapat penulis\n2. Argumen: bukti dan alasan pendukung tesis\n3. Penegasan ulang: simpulan dan penekanan kembali tesis\n\nCiri kebahasaan:\n- Kata teknis sesuai bidang\n- Kata hubung argumentatif: oleh karena itu, dengan demikian\n- Verba mental: menyimpulkan, menganggap, menganalisis"],
            ['title' => 'Teks Anekdot', 'content' => "Teks anekdot adalah cerita singkat yang menarik dan lucu berdasarkan kejadian nyata, sering mengandung kritik terselubung.\n\nStruktur:\n1. Abstrak: bagian pembuka\n2. Orientasi: latar belakang situasi\n3. Krisis: masalah atau konflik\n4. Reaksi: tanggapan atau solusi\n5. Koda: komentar penutup\n\nFungsi: menghibur, menyampaikan kritik sosial secara halus."],
            ['title' => 'Teks Hikayat', 'content' => "Hikayat adalah karya sastra lama Melayu yang berisi cerita, undang-undang, atau silsilah.\n\nCiri-ciri:\n- Menggunakan bahasa Melayu klasik\n- Bersifat istana sentris\n- Anonim (tidak diketahui pengarangnya)\n- Mengandung unsur magis dan fantastis\n\nNilai dalam hikayat:\n- Nilai moral, agama, budaya, pendidikan\n\nContoh: Hikayat Hang Tuah, Hikayat Raja-Raja Pasai, Hikayat Bayan Budiman."],
        ],
        'Bahasa Inggris' => [
            ['title' => 'Descriptive Text', 'content' => "A descriptive text describes a particular person, place, or thing in detail.\n\nGeneric Structure:\n1. Identification: introduces the subject\n2. Description: describes features, qualities, or characteristics\n\nLanguage Features:\n- Simple present tense\n- Specific participants (a particular person/place)\n- Detailed noun phrases: 'a magnificent ancient temple'\n- Linking verbs: is, are, looks, seems, appears\n\nExample opening: Borobudur is a magnificent Buddhist temple located in Magelang, Central Java."],
            ['title' => 'Narrative Text', 'content' => "A narrative text tells a story with a sequence of events, often with a problem and solution.\n\nGeneric Structure:\n1. Orientation: introduces characters, setting, and time\n2. Complication: presents the conflict or problem\n3. Resolution: explains how the conflict is resolved\n4. Re-orientation (optional): reflects on the lesson learned\n\nLanguage Features:\n- Past tense verbs\n- Temporal connectives: once upon a time, then, finally\n- Action verbs: ran, jumped, whispered"],
            ['title' => 'Report Text', 'content' => "A report text presents factual, systematic information about a class of things.\n\nGeneric Structure:\n1. General Classification: defines the topic\n2. Description: covers aspects like behavior, habitat, anatomy\n\nLanguage Features:\n- Simple present tense (timeless)\n- Technical vocabulary\n- Passive voice where appropriate\n- Linking verbs and relating processes\n\nDifference from Descriptive: Report describes a class (tigers in general); Descriptive describes a specific instance (my cat, Whiskers)."],
        ],
        'Fisika' => [
            ['title' => 'Kinematika Gerak Lurus', 'content' => "Kinematika mempelajari gerak tanpa memperhatikan penyebabnya.\n\nBesaran pokok:\n- Perpindahan (s): perubahan posisi, satuan meter\n- Kecepatan (v): perpindahan/waktu, satuan m/s\n- Percepatan (a): perubahan kecepatan/waktu, satuan m/s²\n\nGerak Lurus Beraturan (GLB): v konstan, a = 0\ns = v × t\n\nGerak Lurus Berubah Beraturan (GLBB): a konstan\nvt = v₀ + at\ns = v₀t + ½at²\nvt² = v₀² + 2as"],
            ['title' => 'Hukum Newton', 'content' => "Hukum I Newton (Inersia): Benda diam tetap diam, benda bergerak tetap bergerak dengan kecepatan konstan, kecuali ada gaya luar.\n\nHukum II Newton: ΣF = m × a\nGaya resultan berbanding lurus dengan percepatan dan berbanding terbalik dengan massa.\n\nHukum III Newton (Aksi-Reaksi): Setiap gaya aksi menimbulkan gaya reaksi yang sama besar, berlawanan arah, pada benda yang berbeda.\n\nAplikasi: lift, bidang miring, katrol, sistem benda bertumpuk."],
            ['title' => 'Usaha dan Energi', 'content' => "Usaha (W) = F × s × cos θ, satuan Joule (J)\n\nEnergi Kinetik: Ek = ½mv²\nEnergi Potensial Gravitasi: Ep = mgh\nEnergi Mekanik: Em = Ek + Ep\n\nHukum Kekekalan Energi Mekanik:\nJika tidak ada gaya non-konservatif:\nEm₁ = Em₂\nEk₁ + Ep₁ = Ek₂ + Ep₂\n\nDaya (P) = W/t = F × v, satuan Watt (W)\n\nEfisiensi η = (W_out / W_in) × 100%"],
        ],
        'Kimia' => [
            ['title' => 'Struktur Atom', 'content' => "Atom terdiri dari:\n- Proton (bermuatan +) di inti\n- Neutron (netral) di inti\n- Elektron (bermuatan -) di kulit\n\nNomor atom (Z) = jumlah proton = jumlah elektron (atom netral)\nNomor massa (A) = proton + neutron\n\nKonfigurasi elektron:\nKulit K: maks 2e, L: maks 8e, M: maks 18e\n\nIsotop: atom unsur sama, nomor massa berbeda\nIsobar: nomor massa sama, nomor atom berbeda\nIsoton: jumlah neutron sama"],
            ['title' => 'Ikatan Kimia', 'content' => "Ikatan Ion: terjadi antara logam (melepas e) dan nonlogam (menangkap e). Contoh: NaCl\n\nIkatan Kovalen: berbagi pasangan elektron antara nonlogam.\n- Kovalen tunggal: H₂, HCl\n- Kovalen rangkap dua: O₂, CO₂\n- Kovalen rangkap tiga: N₂\n\nIkatan Kovalen Koordinasi: pasangan elektron berasal dari satu atom. Contoh: NH₄⁺\n\nIkatan Logam: elektron bebas bergerak di antara ion-ion logam.\n\nKepolaran ikatan ditentukan oleh perbedaan keelektronegatifan."],
            ['title' => 'Stoikiometri', 'content' => "Mol adalah satuan jumlah zat.\n1 mol = 6,022 × 10²³ partikel (Bilangan Avogadro)\n\nMassa molar (M) = massa 1 mol zat, satuan g/mol\nn = m / M (n: mol, m: massa, M: massa molar)\n\nHukum Lavoisier: massa zat sebelum dan sesudah reaksi sama.\nHukum Proust: perbandingan massa unsur dalam senyawa selalu tetap.\n\nPerhitungan stoikiometri:\n1. Setarakan persamaan reaksi\n2. Hitung mol pereaksi\n3. Gunakan perbandingan koefisien\n4. Hitung massa/volume produk"],
        ],
        'Biologi' => [
            ['title' => 'Sel: Unit Dasar Kehidupan', 'content' => "Sel adalah unit struktural dan fungsional terkecil makhluk hidup.\n\nSel Prokariotik:\n- Tidak memiliki membran inti\n- Contoh: bakteri, archaea\n\nSel Eukariotik:\n- Memiliki membran inti\n- Contoh: sel hewan, sel tumbuhan, fungi\n\nOrganela sel eukariotik:\n- Nukleus: pusat kendali sel\n- Mitokondria: respirasi sel / energi\n- Ribosom: sintesis protein\n- RE kasar/halus: transportasi protein dan lipid\n- Badan Golgi: modifikasi dan sekresi\n- Lisosom: pencernaan intraseluler (sel hewan)\n- Kloroplas: fotosintesis (sel tumbuhan)"],
            ['title' => 'Metabolisme Sel', 'content' => "Metabolisme adalah semua reaksi kimia dalam sel.\n\nAnabolisme: reaksi penyusunan molekul kompleks dari sederhana (membutuhkan energi)\n- Fotosintesis: 6CO₂ + 6H₂O → C₆H₁₂O₆ + 6O₂\n\nKatabolisme: reaksi penguraian molekul kompleks (melepas energi)\n- Respirasi aerob: C₆H₁₂O₆ + 6O₂ → 6CO₂ + 6H₂O + 36-38 ATP\n\nTahap respirasi aerob:\n1. Glikolisis (sitoplasma) → 2 piruvat, 2 ATP, 2 NADH\n2. Dekarboksilasi oksidatif → 2 Asetil-CoA\n3. Siklus Krebs → ATP, NADH, FADH₂\n4. Rantai transpor elektron → 32-34 ATP"],
            ['title' => 'Pembelahan Sel', 'content' => "Mitosis: pembelahan sel somatik, menghasilkan 2 sel anak identik (diploid).\n\nFase Mitosis:\n1. Profase: kromosom memendek, membran inti hilang\n2. Metafase: kromosom berbaris di bidang ekuator\n3. Anafase: kromatid saudara berpisah ke kutub\n4. Telofase: membran inti terbentuk kembali\n\nMeiosis: pembelahan sel kelamin, menghasilkan 4 sel anak (haploid).\n- Meiosis I: pemisahan kromosom homolog\n- Meiosis II: pemisahan kromatid saudara\n\nFungsi meiosis: reproduksi seksual, variasi genetik."],
        ],
        'Sejarah' => [
            ['title' => 'Masa Praaksara Indonesia', 'content' => "Masa praaksara adalah masa sebelum manusia mengenal tulisan.\n\nPembagian berdasarkan geologi:\n- Arkaekum: belum ada kehidupan\n- Paleozoikum: muncul makhluk bersel satu, invertebrata, amfibi\n- Mesozoikum: reptil raksasa (dinosaurus)\n- Neozoikum/Kenozoikum: mamalia berkembang, muncul manusia purba\n\nManusia purba di Indonesia:\n- Meganthropus paleojavanicus: Von Koenigswald, 1941\n- Pithecanthropus erectus: Dubois, 1891 (Trinil)\n- Homo soloensis dan Homo wajakensis\n\nCorak kehidupan:\n- Nomaden → semi nomaden → menetap\n- Food gathering → food producing"],
            ['title' => 'Kerajaan Hindu-Buddha', 'content' => "Masuknya Hindu-Buddha ke Indonesia melalui:\n1. Teori Brahmana (kaum pendeta)\n2. Teori Ksatria (kaum prajurit)\n3. Teori Waisya (pedagang)\n4. Teori Arus Balik (orang Indonesia belajar ke India)\n\nKerajaan besar:\n- Kutai (abad 4): kerajaan Hindu tertua, Yupa Raja Mulawarman\n- Tarumanegara (abad 5): Purnawarman, Prasasti Tugu\n- Sriwijaya (abad 7): maritim, perdagangan, Buddhisme\n- Majapahit (1293-1527): Hayam Wuruk & Gajah Mada, Sumpah Palapa"],
            ['title' => 'Masa Kolonialisme Eropa', 'content' => "Latar belakang kedatangan Eropa ke Asia:\n- Jatuhnya Konstantinopel (1453) menutup jalur sutra\n- Revolusi industri butuh bahan baku dan pasar\n- Semangat 3G: Gold, Glory, Gospel\n\nPortugis: Vasco da Gama (1498) ke India; Alfonso de Albuquerque kuasai Malaka (1511)\nSpanyol: Magellan keliling dunia (1519-1522)\nBelanda: VOC berdiri 1602, monopoli rempah-rempah\n\nSistem tanam paksa (Cultuurstelsel) 1830-1870:\n- Gubernur Van den Bosch\n- 20% tanah/60 hari kerja untuk tanaman ekspor\n- Dampak: kemiskinan rakyat, kelaparan Cirebon 1844"],
        ],
        'Geografi' => [
            ['title' => 'Peta dan Penginderaan Jauh', 'content' => "Peta adalah gambaran permukaan bumi pada bidang datar dengan skala tertentu.\n\nKomponen peta:\n- Judul, skala, legenda, orientasi (arah mata angin)\n- Garis astronomis, inset, sumber, tahun pembuatan\n\nJenis skala:\n- Skala angka: 1:50.000\n- Skala grafis: batang/garis ukur\n- Skala verbal: 1 cm = 500 m\n\nPenginderaan Jauh:\nPerolehan informasi objek tanpa kontak langsung.\n- Wahana: satelit, pesawat, drone\n- Sensor: fotografik, elektronik\n- Manfaat: pemetaan lahan, pemantauan bencana, pertanian presisi"],
            ['title' => 'Atmosfer dan Cuaca', 'content' => "Atmosfer adalah lapisan udara yang menyelimuti bumi.\n\nLapisan atmosfer (bawah → atas):\n1. Troposfer (0-12 km): cuaca terjadi di sini\n2. Stratosfer (12-50 km): lapisan ozon\n3. Mesosfer (50-80 km): meteor terbakar\n4. Termosfer (80-500 km): aurora\n5. Eksosfer (>500 km): batas antariksa\n\nUnsur cuaca dan iklim:\n- Suhu, tekanan udara, kelembaban, angin, curah hujan, awan\n\nKlasifikasi iklim Koppen: A(tropis), B(kering), C(sedang), D(benua), E(kutub)"],
            ['title' => 'Dinamika Hidrosfer', 'content' => "Hidrosfer adalah lapisan air di bumi.\n\nSiklus hidrologi:\nEvaporasi → Kondensasi → Presipitasi → Infiltrasi/Run-off → kembali ke laut\n\nDAS (Daerah Aliran Sungai): wilayah yang airnya mengalir ke sungai tertentu.\n\nAir tanah:\n- Akifer: lapisan batuan yang menyimpan air\n- Air tanah dangkal vs dalam\n\nPotensi air di Indonesia:\n- 6% air tawar dunia\n- Ancaman: pencemaran, over-exploitation, perubahan iklim\n\nOseanografi: ilmu yang mempelajari lautan (arus, gelombang, pasang surut, salinitas)"],
        ],
        'Ekonomi' => [
            ['title' => 'Konsep Dasar Ilmu Ekonomi', 'content' => "Ilmu ekonomi mempelajari cara manusia memenuhi kebutuhan yang tidak terbatas dengan sumber daya yang terbatas.\n\nMasalah pokok ekonomi:\n1. Apa yang diproduksi?\n2. Bagaimana cara memproduksi?\n3. Untuk siapa diproduksi?\n\nSkala prioritas kebutuhan:\n- Primer: sandang, pangan, papan\n- Sekunder: pendidikan, hiburan\n- Tersier: barang mewah\n\nBiaya peluang (opportunity cost): manfaat terbaik yang dikorbankan saat membuat pilihan.\n\nSistem ekonomi: tradisional, komando, pasar, campuran."],
            ['title' => 'Permintaan dan Penawaran', 'content' => "Hukum Permintaan: jika harga naik, jumlah permintaan turun (ceteris paribus).\nFaktor selain harga: pendapatan, selera, harga barang substitusi/komplementer.\n\nHukum Penawaran: jika harga naik, jumlah penawaran naik (ceteris paribus).\nFaktor selain harga: biaya produksi, teknologi, jumlah produsen.\n\nKeseimbangan pasar: titik pertemuan kurva permintaan dan penawaran → harga dan kuantitas keseimbangan.\n\nElastisitas harga permintaan:\nEd = % perubahan Qd / % perubahan P\n- Ed > 1: elastis; Ed < 1: inelastis; Ed = 1: uniter"],
            ['title' => 'Pendapatan Nasional', 'content' => "Pendapatan nasional adalah nilai produksi barang dan jasa suatu negara dalam satu periode.\n\nMetode perhitungan:\n1. Pendekatan Produksi: ΣNilai Tambah\n2. Pendekatan Pendapatan: sewa + upah + bunga + laba\n3. Pendekatan Pengeluaran: C + I + G + (X-M)\n\nKonsep:\n- GDP: nilai produksi di wilayah negara (WNA + WNI dalam negeri)\n- GNP: nilai produksi warga negara (di dalam + luar negeri)\n- NNP = GNP - Penyusutan\n- NNI = NNP - Pajak tidak langsung + Subsidi\n\nPDB per kapita = PDB / Jumlah Penduduk"],
        ],
        'Sosiologi' => [
            ['title' => 'Interaksi Sosial', 'content' => "Interaksi sosial adalah hubungan timbal balik antar individu atau kelompok.\n\nSyarat: kontak sosial dan komunikasi.\n\nBentuk interaksi sosial:\n1. Asosiatif (mendekatkan):\n   - Kerja sama: kooperasi, akomodasi, asimilasi, akulturasi\n   - Akomodasi: koersi, kompromi, mediasi, arbitrasi, adjudikasi\n2. Disosiatif (menjauhkan):\n   - Persaingan (competition)\n   - Kontravensi\n   - Pertentangan/konflik\n\nFaktor pendorong: imitasi, sugesti, identifikasi, simpati, empati, motivasi."],
            ['title' => 'Nilai dan Norma Sosial', 'content' => "Nilai sosial adalah ukuran, anggapan, dan keyakinan tentang yang baik dan buruk.\n\nCiri nilai sosial: hasil interaksi, bukan bawaan lahir, dapat berubah, memuaskan kebutuhan.\n\nNorma sosial adalah aturan/patokan perilaku yang diharapkan masyarakat.\n\nTingkatan norma:\n1. Cara (usage): lemah, hanya kebiasaan\n2. Kebiasaan (folkways): lebih kuat\n3. Tata kelakuan (mores): dikaitkan moralitas\n4. Adat istiadat (customs): paling kuat, sanksi berat\n\nFungsi norma: pedoman berperilaku, pengendalian sosial, terciptanya ketertiban."],
            ['title' => 'Stratifikasi Sosial', 'content' => "Stratifikasi sosial adalah pembedaan masyarakat ke dalam lapisan-lapisan berdasarkan kriteria tertentu.\n\nDasar stratifikasi:\n- Kekayaan, kekuasaan, kehormatan, ilmu pengetahuan\n\nSifat stratifikasi:\n- Tertutup (closed): mobilitas antar lapisan sangat terbatas (kasta)\n- Terbuka (open): mobilitas sosial dimungkinkan\n- Campuran\n\nMobilitas sosial:\n- Vertikal: naik/turun lapisan\n- Horizontal: pindah tanpa berubah lapisan\n- Antargenerasi vs Intragenerasi\n\nSaluran mobilitas: pendidikan, perkawinan, organisasi, militer, ekonomi."],
        ],
        'PPKn' => [
            ['title' => 'Pancasila sebagai Dasar Negara', 'content' => "Pancasila adalah dasar negara, pandangan hidup, dan ideologi negara Indonesia.\n\nSejarah perumusan:\n- BPUPKI sidang I (29 Mei - 1 Juni 1945)\n- Usulan Moh. Yamin, Soepomo, Soekarno\n- Piagam Jakarta, 22 Juni 1945 (Panitia Sembilan)\n- 18 Agustus 1945: Pancasila ditetapkan sebagai dasar negara\n\nFungsi Pancasila:\n1. Dasar negara\n2. Pandangan hidup bangsa\n3. Ideologi nasional\n4. Perjanjian luhur\n5. Sumber dari segala sumber hukum\n\nNilai dasar, nilai instrumental, nilai praksis."],
            ['title' => 'UUD NRI 1945', 'content' => "UUD NRI 1945 adalah hukum dasar tertulis yang mengikat semua penyelenggara negara dan warga negara.\n\nStruktur UUD 1945:\n- Pembukaan (4 alinea): tidak dapat diubah\n- Batang tubuh: 21 bab, 73 pasal, 3 pasal aturan peralihan, 2 pasal aturan tambahan\n- Penjelasan (sudah dihapus sejak amandemen)\n\nAmandemen UUD 1945: 4 kali (1999, 2000, 2001, 2002)\n\nSistem pemerintahan Indonesia: presidensial\nLembaga negara pasca amandemen: MPR, DPR, DPD, Presiden, MA, MK, KY, BPK"],
            ['title' => 'Hak dan Kewajiban Warga Negara', 'content' => "Hak warga negara dijamin dalam UUD 1945:\n- Hak atas pekerjaan dan penghidupan layak (Pasal 27 ayat 2)\n- Hak berserikat dan berkumpul (Pasal 28)\n- Hak mendapat pendidikan (Pasal 31)\n- Hak memperoleh jaminan sosial (Pasal 34)\n\nKewajiban warga negara:\n- Menjunjung hukum dan pemerintahan (Pasal 27 ayat 1)\n- Ikut serta bela negara (Pasal 27 ayat 3 dan Pasal 30)\n- Ikut serta dalam pendidikan (Pasal 31 ayat 2)\n\nHAM bersifat universal, tidak dapat dicabut, dan tidak dapat dibagi."],
        ],
        'PJOK' => [
            ['title' => 'Kebugaran Jasmani', 'content' => "Kebugaran jasmani adalah kemampuan tubuh melakukan aktivitas fisik tanpa kelelahan berlebihan.\n\nKomponen kebugaran jasmani:\nKesehatan:\n- Daya tahan kardiorespirasi\n- Kekuatan otot\n- Daya tahan otot\n- Fleksibilitas\n- Komposisi tubuh\n\nKeterampilan:\n- Kecepatan, kekuatan, keseimbangan, koordinasi, kelincahan, waktu reaksi\n\nFaktor yang memengaruhi: genetik, usia, jenis kelamin, kebiasaan merokok, gizi, istirahat, aktivitas fisik.\n\nTes kebugaran: lari 12 menit (Cooper test), sit-up, push-up, shuttle run."],
            ['title' => 'Permainan Bola Voli', 'content' => "Bola voli ditemukan oleh William G. Morgan (1895) di Amerika Serikat.\n\nTeknik dasar:\n1. Servis: bawah, atas, lompat\n2. Passing bawah (bumping): kedua lengan lurus\n3. Passing atas (setting): jari-jari tangan membentuk mangkuk\n4. Smash/spike: pukulan keras ke daerah lawan\n5. Block: menghadang smash lawan\n\nPeraturan pertandingan:\n- 6 pemain per regu\n- Sistem reli poin (25 poin per set)\n- Best of 5 sets (3 set untuk menang)\n- Rotasi searah jarum jam saat mendapat servis"],
            ['title' => 'Kesehatan Reproduksi Remaja', 'content' => "Remaja mengalami perubahan fisik, psikis, dan sosial (pubertas).\n\nPerubahan fisik:\nLaki-laki: suara membesar, tumbuh jakun, bahu melebar, muncul rambut di area tertentu.\nPerempuan: pinggul melebar, pertumbuhan payudara, menstruasi.\n\nKesehatan reproduksi remaja:\n- Menjaga kebersihan organ reproduksi\n- Menghindari perilaku seksual berisiko\n- Memahami NAPZA dan dampaknya\n\nFaktor risiko: tekanan teman sebaya, media sosial, kurangnya informasi.\n\nSumber informasi yang tepat: orang tua, guru, tenaga kesehatan, sumber ilmiah."],
        ],
        'Seni Budaya' => [
            ['title' => 'Seni Rupa Dua Dimensi', 'content' => "Seni rupa 2 dimensi hanya memiliki panjang dan lebar, tanpa kedalaman nyata.\n\nUnsur-unsur seni rupa:\n- Titik, garis, bidang, bentuk, tekstur, warna, gelap-terang, ruang\n\nPrinsip seni rupa:\n- Kesatuan (unity), keseimbangan (balance), irama (rhythm), proporsi, penekanan (emphasis), keselarasan (harmony)\n\nJenis seni rupa 2D:\n- Lukisan, gambar, ilustrasi, grafis, kaligrafi, batik\n\nAliran seni lukis:\n- Naturalisme, realisme, impresionisme, ekspresionisme, kubisme, surealisme, abstrak\n\nTeknik melukis: aquarel, plakat, pointilis, dussel."],
            ['title' => 'Seni Musik Tradisional', 'content' => "Musik tradisional adalah musik yang hidup dan berkembang secara turun-temurun dalam suatu masyarakat.\n\nCiri-ciri:\n- Tidak diketahui penciptanya\n- Disebarkan secara lisan\n- Menggunakan tangga nada pentatonik/diatonik\n\nContoh musik tradisional Indonesia:\n- Gamelan: Jawa, Bali, Sunda\n- Angklung: Sunda (UNESCO 2010)\n- Kolintang: Minahasa\n- Tifa: Papua dan Maluku\n- Sasando: Nusa Tenggara Timur\n\nFungsi musik tradisional: upacara adat, hiburan, pengiring tari, komunikasi, ekspresi diri."],
            ['title' => 'Seni Teater', 'content' => "Teater adalah seni pertunjukan yang mengandung unsur lakon, pemain, dan penonton.\n\nUnsur-unsur teater:\n1. Naskah/lakon: dasar pertunjukan\n2. Sutradara: pemimpin artistik\n3. Pemain/aktor: mengekspresikan karakter\n4. Properti: perlengkapan pentas\n5. Tata panggung, cahaya, kostum, rias, suara\n\nJenis teater Indonesia:\n- Tradisional: wayang kulit, ludruk, lenong, randai, ketoprak\n- Modern: drama, musikal, teater eksperimental\n\nTeknik akting:\n- Olah tubuh, olah suara, olah rasa (imajinasi)"],
        ],
        'Informatika' => [
            ['title' => 'Algoritma dan Pemrograman', 'content' => "Algoritma adalah urutan langkah logis untuk memecahkan masalah.\n\nCiri algoritma yang baik:\n- Terbatas (finite): berakhir setelah sejumlah langkah\n- Pasti (definite): setiap langkah jelas\n- Input dan output: menerima masukan, menghasilkan keluaran\n- Efektif: setiap langkah bisa dilaksanakan\n\nRepresentasi algoritma:\n1. Deskriptif: dalam bahasa alami\n2. Pseudocode: kode semu\n3. Flowchart: diagram alir\n\nStruktur dasar pemrograman:\n- Sekuensial, Seleksi (if-else, switch), Perulangan (for, while, do-while)"],
            ['title' => 'Jaringan Komputer', 'content' => "Jaringan komputer adalah kumpulan komputer yang terhubung untuk berbagi data.\n\nBerdasarkan area:\n- PAN (Personal Area Network): bluetooth, NFC\n- LAN (Local Area Network): rumah, kantor\n- MAN (Metropolitan Area Network): kota\n- WAN (Wide Area Network): antar negara, internet\n\nTopologi jaringan: bus, ring, star, mesh, tree, hybrid.\n\nPerangkat jaringan:\n- Router: menghubungkan jaringan berbeda\n- Switch: menghubungkan perangkat dalam LAN\n- Access Point: titik akses WiFi\n- Modem: mengubah sinyal analog ↔ digital\n\nProtokol: TCP/IP, HTTP/HTTPS, FTP, SMTP, DNS"],
            ['title' => 'Keamanan Informasi', 'content' => "Keamanan informasi melindungi data dari ancaman yang tidak sah.\n\nPrinsip CIA Triad:\n- Confidentiality (Kerahasiaan): data hanya diakses pihak berwenang\n- Integrity (Integritas): data tidak diubah tanpa izin\n- Availability (Ketersediaan): data dapat diakses saat dibutuhkan\n\nAncaman keamanan:\n- Malware: virus, worm, trojan, ransomware\n- Phishing: penipuan untuk mencuri kredensial\n- SQL Injection, DDoS, Man-in-the-Middle\n\nMitigasi:\n- Gunakan password kuat dan unik\n- Aktifkan autentikasi dua faktor (2FA)\n- Update software secara rutin\n- Backup data berkala"],
        ],
        'Bahasa Jepang' => [
            ['title' => 'Hiragana dan Katakana', 'content' => "Bahasa Jepang menggunakan tiga sistem tulisan: Hiragana, Katakana, dan Kanji.\n\nHiragana (ひらがな): 46 karakter dasar, digunakan untuk kata-kata asli Jepang.\nKatakana (カタカナ): 46 karakter, digunakan untuk kata serapan asing.\n\nVokal: あ(a) い(i) う(u) え(e) お(o)\nKonsonan + vokal: か(ka) き(ki) く(ku) け(ke) こ(ko)\n\nSapaan dasar:\n- おはようございます (Ohayou gozaimasu): Selamat pagi\n- こんにちは (Konnichiwa): Halo/Selamat siang\n- ありがとうございます (Arigatou gozaimasu): Terima kasih\n- すみません (Sumimasen): Permisi/Maaf"],
            ['title' => 'Kalimat Dasar Bahasa Jepang', 'content' => "Pola kalimat dasar bahasa Jepang: Subjek + Objek + Predikat\nBerbeda dengan bahasa Indonesia yang berpola S + P + O.\n\nPartikel penting:\n- は (wa): penanda topik\n- が (ga): penanda subjek\n- を (wo): penanda objek langsung\n- に (ni): penanda tempat/waktu/tujuan\n- で (de): penanda tempat aktivitas/alat\n\nContoh kalimat:\n- わたしはがくせいです (Watashi wa gakusei desu): Saya adalah pelajar.\n- にほんごをべんきょうします (Nihongo wo benkyou shimasu): Saya belajar bahasa Jepang.\n\nAngka 1-10: いち、に、さん、し、ご、ろく、なな、はち、きゅう、じゅう"],
            ['title' => 'Budaya Jepang', 'content' => "Jepang memiliki budaya yang kaya dan unik, perpaduan tradisi kuno dan modernitas.\n\nTradisi penting:\n- Hanami (花見): tradisi menikmati bunga sakura\n- Matsuri (祭り): festival/perayaan tradisional\n- Obon (お盆): perayaan menghormati arwah leluhur\n- Shichi-Go-San: perayaan anak usia 3, 5, dan 7 tahun\n\nEtiket sosial:\n- Membungkuk sebagai bentuk salam dan hormat\n- Melepas sepatu sebelum masuk rumah\n- Kartu nama (meishi) diberikan dengan dua tangan\n\nMakanan khas: sushi, ramen, tempura, okonomiyaki, takoyaki\nSeni tradisional: ikebana (merangkai bunga), origami, kodo (upacara minum teh)"],
        ],
        'Antropologi' => [
            ['title' => 'Konsep Dasar Antropologi', 'content' => "Antropologi adalah ilmu yang mempelajari manusia secara holistik: biologis, budaya, sosial, dan historis.\n\nCabang antropologi:\n1. Antropologi Fisik/Biologis: evolusi manusia, genetika populasi\n2. Antropologi Budaya: kebudayaan manusia\n3. Arkeologi: kebudayaan masa lampau melalui benda peninggalan\n4. Antropologi Linguistik: hubungan bahasa dan budaya\n\nKonsep penting:\n- Etnosentrisme: menilai budaya lain berdasarkan standar budaya sendiri\n- Relativisme budaya: memahami budaya dalam konteksnya sendiri\n- Difusi budaya: penyebaran unsur budaya dari satu masyarakat ke lain\n- Akulturasi: pertemuan dua budaya yang menghasilkan unsur baru"],
            ['title' => 'Unsur-Unsur Kebudayaan', 'content' => "Kebudayaan adalah keseluruhan pengetahuan, kepercayaan, seni, hukum, adat istiadat, dan kemampuan yang diperoleh manusia sebagai anggota masyarakat.\n\n7 Unsur Kebudayaan Universal (Koentjaraningrat):\n1. Bahasa\n2. Sistem pengetahuan\n3. Sistem organisasi kemasyarakatan\n4. Sistem peralatan hidup dan teknologi\n5. Sistem mata pencaharian\n6. Sistem religi\n7. Kesenian\n\nWujud kebudayaan:\n1. Gagasan/ide (abstrak)\n2. Aktivitas/tindakan (konkret)\n3. Artefak/benda (fisik)\n\nFungsi kebudayaan: identitas, pemersatu, pedoman hidup."],
            ['title' => 'Dinamika Kebudayaan', 'content' => "Kebudayaan bersifat dinamis: selalu berubah dan berkembang.\n\nProses perubahan budaya:\n1. Evolusi budaya: perubahan lambat dan terus-menerus\n2. Difusi: penyebaran budaya melalui kontak antarbudaya\n3. Akulturasi: perpaduan dua budaya, identitas asli tetap ada\n4. Asimilasi: peleburan dua budaya menjadi satu\n4. Inovasi: penemuan baru dalam masyarakat\n\nFaktor pendorong perubahan:\n- Kemajuan teknologi dan komunikasi\n- Kontak dengan budaya lain\n- Perubahan lingkungan alam\n\nFaktor penghambat:\n- Isolasi geografis\n- Sikap tradisionalisme\n- Vested interest (kepentingan mapan)"],
        ],
        'default' => [
            ['title' => 'Pendahuluan Mata Pelajaran', 'content' => "Selamat datang di mata pelajaran ini. Materi ini mencakup konsep-konsep dasar yang akan menjadi fondasi pembelajaran semester ini.\n\nTopik yang akan dipelajari:\n1. Konsep dan definisi dasar\n2. Prinsip-prinsip utama\n3. Penerapan dalam kehidupan sehari-hari\n\nMetode pembelajaran:\n- Ceramah interaktif\n- Diskusi kelompok\n- Praktik dan latihan soal\n- Proyek berbasis masalah\n\nPenilaian:\n- Ulangan harian (40%)\n- UTS (30%)\n- UAS (30%)"],
            ['title' => 'Materi Inti Semester Ganjil', 'content' => "Materi inti semester ini mencakup beberapa topik yang saling berkaitan.\n\nBab 1: Konsep Dasar\n- Pengertian dan ruang lingkup\n- Sejarah perkembangan\n- Tokoh-tokoh penting\n\nBab 2: Teori dan Prinsip\n- Teori utama\n- Prinsip-prinsip dasar\n- Aplikasi teori\n\nBab 3: Penerapan\n- Studi kasus\n- Latihan soal\n- Diskusi\n\nSumber belajar: buku teks, jurnal ilmiah, video pembelajaran, dan diskusi kelas."],
            ['title' => 'Persiapan Ujian Tengah Semester', 'content' => "Materi yang akan diujikan pada UTS:\n\n1. Bab 1 - Konsep Dasar (bobot 30%)\n2. Bab 2 - Teori dan Prinsip (bobot 40%)\n3. Bab 3 - Penerapan (bobot 30%)\n\nTips persiapan:\n- Pelajari rangkuman setiap bab\n- Kerjakan soal latihan di akhir bab\n- Bentuk kelompok belajar\n- Tanyakan hal yang belum dipahami\n\nBentuk soal UTS:\n- Pilihan ganda: 25 soal\n- Uraian singkat: 5 soal\n- Essay: 2 soal\n\nWaktu ujian: 90 menit. Bawa alat tulis lengkap."],
        ],
    ];

    // -------------------------------------------------------------------------
    // Template tugas per mata pelajaran (2 tugas)
    // -------------------------------------------------------------------------

    /** @var array<string, list<array{title: string, description: string}>> */
    private const ASSIGNMENTS = [
        'Matematika' => [
            ['title' => 'Latihan Soal Eksponen dan Logaritma', 'description' => "Kerjakan soal-soal berikut dan tunjukkan langkah penyelesaiannya:\n\n1. Sederhanakan: (2³ × 2⁵) ÷ 2⁴\n2. Hitung nilai: log₂ 64\n3. Jika 2^x = 32, tentukan nilai x\n4. Sederhanakan: log 100 + log 10 - log 1000\n5. Suatu bakteri berkembang biak dengan rumus P(t) = 500 × 2^t. Berapa jumlah bakteri setelah 4 jam?\n\nTuliskan jawaban lengkap dengan cara penyelesaian. Kumpulkan dalam format PDF."],
            ['title' => 'Proyek Grafik Fungsi Kuadrat', 'description' => "Buat laporan proyek tentang fungsi kuadrat:\n\n1. Pilih 3 fungsi kuadrat berbeda dengan koefisien a, b, c yang bervariasi\n2. Tentukan: titik puncak, sumbu simetri, titik potong sumbu x dan y, diskriminan\n3. Gambar grafik parabola secara akurat (bisa menggunakan GeoGebra)\n4. Analisis pengaruh perubahan nilai a, b, c terhadap bentuk dan posisi grafik\n5. Berikan contoh aplikasi fungsi kuadrat dalam kehidupan nyata\n\nFormat: laporan 3-5 halaman + grafik. Kumpulkan file PDF."],
        ],
        'Bahasa Indonesia' => [
            ['title' => 'Menulis Teks Eksposisi', 'description' => "Tugas menulis teks eksposisi bertema lingkungan hidup:\n\nTopik (pilih salah satu):\n- Dampak sampah plastik terhadap ekosistem laut\n- Pentingnya penghijauan di perkotaan\n- Pemanasan global dan dampaknya bagi Indonesia\n\nKetentuan:\n- Panjang tulisan minimal 400 kata\n- Harus mengandung struktur: tesis, argumen (minimal 3), penegasan ulang\n- Sertakan minimal 2 data atau fakta pendukung\n- Gunakan bahasa Indonesia yang baik dan benar\n\nKumpulkan dalam format DOCX atau PDF."],
            ['title' => 'Analisis Hikayat', 'description' => "Pilih satu teks hikayat (dari buku teks atau sumber lain yang kredibel) dan buat analisis:\n\n1. Judul dan sumber hikayat\n2. Ringkasan cerita (1 paragraf)\n3. Identifikasi ciri-ciri kebahasaan (minimal 5)\n4. Nilai-nilai yang terkandung (moral, sosial, budaya, agama) dengan kutipan\n5. Relevansi nilai dalam kehidupan modern\n6. Perbandingan dengan karya sastra modern\n\nPanjang analisis: 500-700 kata. Kumpulkan file PDF."],
        ],
        'Bahasa Inggris' => [
            ['title' => 'Write a Descriptive Text', 'description' => "Write a descriptive text about one of the following topics:\n\nOptions:\na) Your favorite place in your city/town\nb) A famous tourist attraction in Indonesia\nc) A person you admire\n\nRequirements:\n- Length: 200-300 words\n- Include identification and description paragraphs\n- Use at least 5 sensory adjectives (sight, sound, smell, taste, touch)\n- Apply proper grammar: simple present tense, linking verbs\n- Add a photo or illustration (optional)\n\nSubmit as PDF or DOCX file."],
            ['title' => 'Narrative Text Presentation', 'description' => "Create and present a narrative text:\n\nTask:\n1. Write an original narrative text (not a retelling) - 300-400 words\n2. Must include: orientation, complication, resolution\n3. Use past tenses correctly\n4. Moral message should be clear\n\nPresentation:\n- Create 5-8 slides summarizing your story\n- Be prepared to present for 5 minutes\n- Include illustrations or relevant images\n\nSubmit: PDF of your written text + PPT slides file."],
        ],
        'Fisika' => [
            ['title' => 'Laporan Praktikum Gerak Lurus', 'description' => "Lakukan percobaan sederhana tentang GLBB dan buat laporan:\n\nAlat: penggaris, bola, bidang miring (buku tebal)\n\nProsedur:\n1. Susun bidang miring dengan sudut berbeda (30°, 45°, 60°)\n2. Lepaskan bola dari atas, ukur waktu tempuh dengan stopwatch\n3. Ulangi 3 kali untuk setiap sudut\n4. Catat data dalam tabel\n\nLaporan berisi:\n- Tujuan, alat dan bahan, langkah kerja\n- Tabel data dan grafik v-t\n- Perhitungan percepatan\n- Kesimpulan dan analisis error\n\nFormat: 4-6 halaman, kumpulkan PDF."],
            ['title' => 'Soal Hukum Newton dan Aplikasinya', 'description' => "Kerjakan soal-soal penerapan Hukum Newton:\n\n1. Sebuah benda 5 kg diam di atas lantai. Gaya gesekan lantai = 10 N. Tentukan gaya minimal untuk menggerakkan benda.\n2. Dua benda A (3 kg) dan B (5 kg) dihubungkan tali melalui katrol licin. Hitung percepatan sistem dan tegangan tali.\n3. Sebuah mobil 1000 kg bergerak dengan percepatan 2 m/s². Hitung gaya mesin jika koefisien gesek = 0,1 dan g = 10 m/s².\n4. Jelaskan mengapa penumpang terdorong ke belakang saat mobil mendadak maju kencang. Kaitkan dengan Hukum Newton mana.\n5. Gambar diagram gaya untuk benda di bidang miring 30° dengan koefisien gesek 0,2.\n\nKumpulkan tulisan tangan yang difoto/scan, format PDF."],
        ],
        'Kimia' => [
            ['title' => 'Model Atom dan Konfigurasi Elektron', 'description' => "Buat makalah tentang perkembangan model atom:\n\n1. Jelaskan 5 model atom secara kronologis (Dalton, Thomson, Rutherford, Bohr, Mekanika Kuantum)\n2. Gambarkan setiap model dengan keterangan\n3. Kelebihan dan kelemahan masing-masing model\n4. Tuliskan konfigurasi elektron untuk: Na(11), Ca(20), Fe(26), Cl(17), O(8)\n5. Tentukan letak (periode dan golongan) unsur-unsur tersebut dalam tabel periodik\n\nPanjang: 4-6 halaman termasuk gambar. Kumpulkan PDF."],
            ['title' => 'Praktikum Reaksi Kimia Sederhana', 'description' => "Lakukan percobaan kimia sederhana di rumah dan buat laporan:\n\nPercobaan: Reaksi antara baking soda (NaHCO₃) dan cuka (CH₃COOH)\nNaHCO₃ + CH₃COOH → CH₃COONa + H₂O + CO₂\n\nVariasi yang dicoba:\n1. Kuantitas baking soda: 1 sdt, 2 sdt, 3 sdt (cuka tetap)\n2. Suhu cuka: dingin, suhu ruang, hangat (baking soda tetap)\n\nLaporan berisi:\n- Tujuan dan hipotesis\n- Alat, bahan, dan prosedur\n- Tabel pengamatan (intensitas reaksi, waktu)\n- Persamaan reaksi setara\n- Kesimpulan\n\nSertakan foto percobaan. Kumpulkan PDF."],
        ],
        'Biologi' => [
            ['title' => 'Pengamatan Sel dengan Mikroskop', 'description' => "Buat laporan pengamatan sel:\n\nObjek pengamatan:\n1. Sel bawang merah (sel tumbuhan)\n2. Sel epitel pipi (sel hewan)\n\nProsedur:\n1. Buat preparat basah/kering sesuai prosedur\n2. Amati di bawah mikroskop (mulai pembesaran lemah)\n3. Gambar sel yang diamati dengan keterangan organel yang terlihat\n4. Foto hasil pengamatan (jika tersedia kamera mikroskop)\n\nLaporan berisi:\n- Tujuan, alat dan bahan\n- Hasil pengamatan (gambar + foto)\n- Perbedaan sel tumbuhan dan hewan yang ditemukan\n- Kesimpulan\n\nKumpulkan PDF, maksimal 8 halaman."],
            ['title' => 'Diagram Proses Metabolisme', 'description' => "Buat infografis/poster tentang metabolisme sel:\n\nKonten yang harus ada:\n1. Diagram alur fotosintesis (reaksi terang + reaksi gelap)\n   - Reaktan, produk, tempat berlangsung\n2. Diagram alur respirasi aerob (4 tahap)\n   - ATP yang dihasilkan di setiap tahap\n3. Perbandingan fotosintesis vs respirasi\n4. Contoh organisme autotrof dan heterotrof\n\nKetentuan:\n- Ukuran A3 (landscape) atau digital equivalent\n- Berwarna, menggunakan panah dan label yang jelas\n- Bisa dibuat manual atau menggunakan Canva/PowerPoint\n\nKumpulkan file JPG/PNG/PDF resolusi tinggi."],
        ],
        'Sejarah' => [
            ['title' => 'Esai Masa Praaksara', 'description' => "Tulis esai analitis tentang kehidupan manusia praaksara:\n\nPilih topik:\na) Perkembangan teknologi manusia praaksara dari masa batu ke masa logam\nb) Perbandingan manusia purba di Indonesia dengan di luar Indonesia\nc) Relevansi nilai-nilai kehidupan manusia praaksara untuk zaman sekarang\n\nStruktur esai:\n- Pendahuluan (latar belakang dan tesis)\n- Isi (minimal 3 paragraf argumen)\n- Kesimpulan\n\nKetentuan:\n- Panjang: 500-700 kata\n- Gunakan minimal 3 sumber referensi\n- Cantumkan daftar pustaka\n\nKumpulkan file PDF."],
            ['title' => 'Presentasi Kerajaan Nusantara', 'description' => "Buat presentasi tentang salah satu kerajaan besar Nusantara:\n\nPilihan kerajaan: Sriwijaya, Majapahit, Mataram Kuno, Demak, Ternate-Tidore, Gowa-Tallo.\n\nIsi presentasi:\n1. Sejarah berdiri dan keruntuhan\n2. Sistem pemerintahan\n3. Peta wilayah kekuasaan\n4. Kehidupan ekonomi, sosial, budaya\n5. Peninggalan bersejarah\n6. Pengaruh terhadap Indonesia modern\n\nKetentuan:\n- 10-15 slide PowerPoint\n- Minimal 5 gambar/peta\n- Siap dipresentasikan 10 menit\n\nKumpulkan file PPTX."],
        ],
        'Geografi' => [
            ['title' => 'Analisis Peta Topografi', 'description' => "Latihan membaca dan menganalisis peta topografi:\n\nSoal:\n1. Unduh atau fotokopi peta topografi wilayah terdekat dari sumber resmi (BIG/Google Maps terrain)\n2. Identifikasi dan beri label: kontur, sungai, pemukiman, jalan, titik ketinggian\n3. Buat profil topografi pada garis A-B yang ditentukan (gambar penampang)\n4. Hitung skala dan konversi ke jarak sebenarnya\n5. Deskripsikan relief wilayah: pegunungan, dataran, lembah\n\nLaporan:\n- Peta yang telah diberi anotasi\n- Profil topografi\n- Deskripsi singkat wilayah\n\nKumpulkan PDF, 3-5 halaman."],
            ['title' => 'Laporan Pengamatan Cuaca', 'description' => "Lakukan pengamatan cuaca selama 7 hari berturut-turut dan buat laporan:\n\nData yang dikumpulkan setiap hari (pagi dan sore):\n- Suhu udara (termometer/aplikasi)\n- Kondisi langit (cerah, berawan, mendung)\n- Curah hujan (ada/tidak + estimasi intensitas)\n- Arah dan kecepatan angin (perkiraan)\n- Kelembaban (jika ada alat)\n\nAnalisis:\n1. Grafik perubahan suhu harian\n2. Diagram batang curah hujan\n3. Kesimpulan pola cuaca mingguan\n4. Kaitkan dengan teori atmosfer yang dipelajari\n\nKumpulkan laporan PDF + tabel data Excel/spreadsheet."],
        ],
        'Ekonomi' => [
            ['title' => 'Analisis Pasar Tradisional', 'description' => "Kunjungi pasar tradisional di daerahmu dan buat laporan analisis ekonomi:\n\nData yang dikumpulkan:\n1. Jenis-jenis barang yang diperjualbelikan\n2. Mekanisme penentuan harga (tawar-menawar)\n3. Faktor yang memengaruhi permintaan dan penawaran barang tertentu\n4. Hambatan masuk pasar bagi penjual baru\n\nAnalisis:\n- Identifikasi jenis pasar (persaingan sempurna, monopolistik, dll.)\n- Kurva permintaan dan penawaran untuk 1 komoditas\n- Dampak jika pemerintah menetapkan harga dasar/tertinggi\n\nFormat:\n- 4-6 halaman termasuk foto dokumentasi\n- Kumpulkan PDF\n\nJika tidak bisa ke pasar langsung, gunakan data online (laporan BPS, berita ekonomi)."],
            ['title' => 'Menghitung Pendapatan Nasional', 'description' => "Latihan menghitung pendapatan nasional dengan data yang diberikan:\n\nData Negara X (dalam miliar rupiah):\n- Konsumsi rumah tangga: 2.500\n- Investasi swasta: 800\n- Pengeluaran pemerintah: 600\n- Ekspor: 1.200\n- Impor: 900\n- Penyusutan: 150\n- Pajak tidak langsung: 100\n- Subsidi: 50\n- Jumlah penduduk: 10 juta\n\nHitung:\n1. GDP dengan pendekatan pengeluaran\n2. GNP (asumsikan pendapatan WNI di luar negeri 200, WNA di dalam negeri 150)\n3. NNP dan NNI\n4. GDP per kapita\n5. Interpretasi apakah negara X tergolong maju atau berkembang\n\nKumpulkan tulisan tangan yang difoto, PDF."],
        ],
        'Sosiologi' => [
            ['title' => 'Observasi Interaksi Sosial', 'description' => "Lakukan observasi interaksi sosial di lingkungan sekitarmu (sekolah, warung, pasar, dll) dan buat laporan:\n\nPanduan observasi:\n1. Tempat dan waktu pengamatan (minimal 30 menit)\n2. Deskripsi situasi dan pelaku\n3. Jenis interaksi yang terjadi (asosiatif/disosiatif)\n4. Faktor-faktor yang mendorong interaksi\n5. Proses sosial yang ditemukan (kerja sama, persaingan, konflik, akomodasi)\n\nAnalisis:\n- Kaitkan temuan dengan teori interaksi sosial\n- Apakah ada interaksi yang tidak biasa? Mengapa?\n\nFormat: 400-600 kata + tabel/diagram. Kumpulkan PDF."],
            ['title' => 'Esai Stratifikasi Sosial Indonesia', 'description' => "Tulis esai analitis tentang stratifikasi sosial di Indonesia:\n\nPilih salah satu topik:\na) Dampak stratifikasi sosial berdasarkan pendidikan terhadap mobilitas sosial\nb) Kesenjangan sosial di Indonesia: penyebab dan solusi\nc) Peran media sosial dalam mengubah stratifikasi sosial modern\n\nStruktur:\n- Pendahuluan + tesis\n- Argumentasi (data dan teori)\n- Contoh kasus nyata di Indonesia\n- Solusi atau rekomendasi\n- Kesimpulan\n\nKetentuan: 600-800 kata, minimal 2 referensi ilmiah. Kumpulkan PDF."],
        ],
        'PPKn' => [
            ['title' => 'Refleksi Nilai Pancasila', 'description' => "Buat esai reflektif tentang penerapan nilai Pancasila dalam kehidupan sehari-hari:\n\nStruktur:\n1. Pilih SATU sila yang paling berkesan bagimu\n2. Jelaskan makna sila tersebut (berdasarkan Tap MPR dan sumber lain)\n3. Berikan 3 contoh penerapan di lingkungan: keluarga, sekolah, masyarakat\n4. Ceritakan pengalaman pribadimu yang mencerminkan sila tersebut\n5. Tantangan dalam menerapkan sila di era digital\n6. Komitmenmu sebagai pelajar Pancasila\n\nKetentuan: 500-700 kata, bersifat personal dan reflektif. Kumpulkan PDF."],
            ['title' => 'Simulasi Sidang Lembaga Negara', 'description' => "Lakukan riset dan buat naskah simulasi sidang lembaga negara:\n\nSkenario: Sidang DPR membahas RUU tentang Perlindungan Data Pribadi\n\nTugas individual:\n1. Pilih peran: Ketua Sidang, Fraksi A (setuju), Fraksi B (menolak), Pemerintah (Menteri), Masyarakat (LSM)\n2. Buat naskah/skrip untuk peranmu (minimal 5 menit berbicara)\n3. Sertakan argumen berdasarkan Pasal-Pasal UUD 1945 yang relevan\n4. Riset contoh regulasi perlindungan data di negara lain\n\nFormat: naskah simulasi + lembar referensi pasal. Kumpulkan PDF. Siap dipresentasikan di kelas."],
        ],
        'PJOK' => [
            ['title' => 'Program Latihan Kebugaran Pribadi', 'description' => "Buat program latihan kebugaran mandiri selama 2 minggu:\n\nLangkah-langkah:\n1. Lakukan tes awal kebugaran: lari 12 menit, hitung hasil\n2. Tentukan tujuan latihan berdasarkan hasil tes\n3. Buat jadwal latihan 2 minggu (5x seminggu, 30-45 menit)\n4. Rincikan setiap sesi: pemanasan, latihan inti, pendinginan\n5. Catat hasil latihan setiap hari (jurnal kebugaran)\n6. Lakukan tes akhir dan bandingkan dengan tes awal\n\nLaporan:\n- Tabel rencana dan realisasi latihan\n- Grafik perkembangan\n- Refleksi dan kesimpulan\n\nSertakan foto dokumentasi (minimal 3 foto). Kumpulkan PDF."],
            ['title' => 'Analisis Teknik Olahraga', 'description' => "Pilih 1 cabang olahraga dan buat analisis teknik:\n\nCabang yang bisa dipilih: bola voli, basket, bulu tangkis, atletik, renang, senam.\n\nIsi analisis:\n1. Sejarah singkat olahraga tersebut\n2. Teknik dasar (minimal 3 teknik) dengan gambar/foto:\n   - Deskripsi gerakan\n   - Posisi tubuh yang benar\n   - Kesalahan umum dan koreksinya\n3. Peraturan pertandingan resmi (10 poin penting)\n4. Manfaat bagi kesehatan dan kebugaran jasmani\n5. Atlet Indonesia yang berprestasi di cabang ini\n\nKumpulkan laporan PDF + foto/gambar (bisa dari internet dengan sumber)."],
        ],
        'Seni Budaya' => [
            ['title' => 'Karya Seni Rupa 2 Dimensi', 'description' => "Buat karya seni rupa 2 dimensi dengan tema 'Keindahan Alam Nusantara':\n\nKetentuan:\n- Teknik: bebas (pensil warna, cat air, spidol, digital art)\n- Ukuran: minimal A4\n- Objek: panorama alam, flora fauna khas Indonesia, atau lanskap daerahmu\n- Harus menerapkan minimal 4 unsur seni rupa: garis, warna, tekstur, keseimbangan\n\nLaporan pendek (1 halaman):\n- Judul karya dan deskripsi singkat\n- Teknik yang digunakan\n- Proses pembuatan\n- Makna/pesan yang ingin disampaikan\n\nKumpulkan: foto/scan karya resolusi tinggi + PDF laporan."],
            ['title' => 'Apresiasi Musik Tradisional', 'description' => "Buat laporan apresiasi salah satu musik tradisional daerah di Indonesia:\n\nPilih daerah yang berbeda dengan asalmu.\n\nIsi laporan:\n1. Asal daerah dan sejarah singkat musik tersebut\n2. Alat musik yang digunakan (gambar + keterangan)\n3. Tangga nada dan pola ritme khas\n4. Fungsi dalam masyarakat (upacara, hiburan, dll)\n5. Perkembangan dan pelestarian di era modern\n6. Refleksi: kesan dan apa yang bisa dipelajari\n\nSertakan link video pertunjukan asli (YouTube/platform lain).\nPanjang: 500-700 kata + gambar. Kumpulkan PDF."],
        ],
        'Informatika' => [
            ['title' => 'Membuat Algoritma dan Flowchart', 'description' => "Buat algoritma dan flowchart untuk masalah sehari-hari:\n\nPilih DUA dari soal berikut:\na) Algoritma menentukan bilangan ganjil/genap\nb) Algoritma mencari nilai terbesar dari 3 bilangan\nc) Algoritma menghitung luas dan keliling lingkaran\nd) Algoritma menentukan grade nilai (A/B/C/D) berdasarkan skor\ne) Algoritma simulasi mesin ATM (cek saldo, tarik tunai)\n\nUntuk setiap soal:\n1. Tulis algoritma dalam pseudocode\n2. Gambar flowchart menggunakan simbol standar\n3. Trace table dengan 2-3 contoh input\n\nKumpulkan: file PDF atau gambar yang jelas terbaca."],
            ['title' => 'Membuat Program Sederhana', 'description' => "Buat program komputer sederhana menggunakan bahasa pemrograman pilihanmu (Python, Pascal, C, atau Scratch):\n\nPilih SALAH SATU:\na) Kalkulator sederhana (penjumlahan, pengurangan, perkalian, pembagian)\nb) Program mengonversi suhu (Celsius, Fahrenheit, Kelvin)\nc) Program menghitung rata-rata dan grade nilai siswa\nd) Program mencari bilangan prima dalam rentang tertentu\n\nKetentuan:\n- Program harus bisa dijalankan\n- Gunakan input dari pengguna\n- Tambahkan komentar dalam kode untuk penjelasan\n- Buat dokumentasi singkat: cara menjalankan dan contoh output\n\nKumpulkan: file kode sumber + screenshot output + PDF dokumentasi."],
        ],
        'Bahasa Jepang' => [
            ['title' => 'Menulis dan Membaca Hiragana', 'description' => "Latihan menulis dan membaca huruf Hiragana:\n\nBagian A - Menulis:\nTulis 46 huruf Hiragana dasar dengan rapi di kertas berkotak (kokuyo)\nPerhatikan urutan dan arah penulisan setiap karakter.\n\nBagian B - Membaca:\nBaca dan terjemahkan kata-kata berikut ke bahasa Indonesia:\nあめ、みず、はな、くに、ひと、やま、かわ、うみ、そら、き\n\nBagian C - Menulis kata:\nTulis dalam huruf Hiragana:\nsekolah (gakkou), teman (tomodachi), makan (taberu), berjalan (aruku), membaca (yomu)\n\nFoto/scan lembar tulis. Kumpulkan PDF."],
            ['title' => 'Percakapan Bahasa Jepang', 'description' => "Buat naskah percakapan bahasa Jepang dan rekam/presentasikan:\n\nSkenario (pilih salah satu):\na) Perkenalan diri pertama kali di sekolah baru\nb) Meminta bantuan/arah di stasiun kereta\nc) Memesan makanan di restoran\n\nKetentuan naskah:\n- Minimal 10 kalimat bolak-balik\n- Gunakan minimal 5 kosakata baru dari pelajaran\n- Tambahkan terjemahan bahasa Indonesia\n- Gunakan huruf Hiragana dan Romaji (romanisasi)\n\nOpsi presentasi:\n1. Rekam video percakapan (2 orang, boleh dengan teman)\n2. Presentasi langsung di depan kelas\n\nKumpulkan: file naskah PDF + file video/foto presentasi."],
        ],
        'Antropologi' => [
            ['title' => 'Etnografi Mini', 'description' => "Lakukan penelitian etnografi mini di lingkungan sekitarmu:\n\nObjek penelitian:\n- Tradisi/kebiasaan unik keluarga atau komunitas tertentu\n- Upacara adat di lingkunganmu\n- Subkultur anak muda di kotamu\n\nMetode:\n1. Observasi partisipan (ikut terlibat)\n2. Wawancara informal (minimal 2 orang)\n3. Dokumentasi foto\n\nIsi laporan:\n- Latar belakang dan tujuan\n- Deskripsi objek budaya\n- Makna dan fungsi bagi masyarakat\n- Analisis menggunakan konsep antropologi\n- Refleksi pengamat\n\nPanjang: 600-800 kata + foto. Kumpulkan PDF."],
            ['title' => 'Analisis Dinamika Budaya', 'description' => "Buat analisis tentang perubahan budaya di Indonesia:\n\nTopik (pilih salah satu):\na) Pengaruh budaya K-Pop terhadap budaya remaja Indonesia\nb) Pergeseran nilai gotong royong di masyarakat urban\nc) Globalisasi dan dampaknya terhadap pakaian adat tradisional\n\nStruktur analisis:\n1. Deskripsi perubahan yang terjadi (dengan data/fakta)\n2. Faktor-faktor penyebab perubahan\n3. Dampak positif dan negatif\n4. Respons masyarakat terhadap perubahan\n5. Rekomendasi menjaga identitas budaya lokal\n\nKetentuan: 600-800 kata, minimal 2 sumber referensi. Kumpulkan PDF."],
        ],
        'default' => [
            ['title' => 'Tugas Individu Bab 1-2', 'description' => "Kerjakan tugas individu berikut berdasarkan materi bab 1 dan 2:\n\n1. Jelaskan konsep utama yang dipelajari (minimal 200 kata)\n2. Berikan 3 contoh penerapan dalam kehidupan sehari-hari\n3. Kerjakan soal latihan di buku halaman yang ditentukan\n4. Buat ringkasan materi dalam bentuk peta pikiran (mind map)\n\nKetentuan:\n- Tulis tangan yang rapi atau diketik\n- Sertakan identitas lengkap\n- Kumpulkan sesuai format yang diminta\n\nDeadline sesuai yang tertera. Keterlambatan mengurangi nilai."],
            ['title' => 'Proyek Akhir Semester', 'description' => "Buat proyek akhir semester secara individual atau kelompok (maks 2 orang):\n\nTema: Aplikasi materi semester ganjil dalam kehidupan nyata\n\nFormat yang bisa dipilih:\n1. Makalah ilmiah (10-15 halaman)\n2. Poster ilmiah (A2, berwarna)\n3. Video presentasi (5-10 menit)\n\nIsi yang harus ada:\n- Pendahuluan dan latar belakang\n- Kajian teori dari materi semester ini\n- Studi kasus atau eksperimen sederhana\n- Pembahasan dan analisis\n- Kesimpulan dan saran\n- Daftar pustaka\n\nPresent in class. Kumpulkan file digital PDF/MP4."],
        ],
    ];

    public function run(): void
    {
        $semester = Semester::where('is_active', true)->firstOrFail();
        $admin = User::where('username', 'superadmin')->firstOrFail();
        $tuAdmin = User::where('username', 'tu')->firstOrFail();

        $subjectTeachers = SubjectTeacher::with(['subject:id,name', 'employee:id,user_id'])
            ->where('semester_id', $semester->id)
            ->get();

        // Jadwal publikasi materi: bulan Agustus, September, Oktober.
        $materialMonths = [8, 9, 10];

        // Due date tugas: akhir September dan akhir November.
        $assignmentDueDates = [
            Carbon::create(2026, 9, 30),
            Carbon::create(2026, 11, 28),
        ];

        $materialRows = [];
        $assignmentRows = [];

        foreach ($subjectTeachers as $st) {
            $subjectName = $st->subject->name;
            $creatorId = $st->employee->user_id ?? $admin->id;

            $materials = self::MATERIALS[$subjectName] ?? self::MATERIALS['default'];
            $assignments = self::ASSIGNMENTS[$subjectName] ?? self::ASSIGNMENTS['default'];

            // 3 materi per subject_teacher.
            foreach ($materials as $i => $mat) {
                $month = $materialMonths[$i] ?? 10;
                $publishedAt = Carbon::create(2026, $month, mt_rand(1, 15))->toDateString();

                $materialRows[] = [
                    'subject_teacher_id' => $st->id,
                    'title' => $mat['title'],
                    'content' => $mat['content'],
                    'file_path' => null,
                    'file_name' => null,
                    'published_at' => $publishedAt,
                    'created_by' => $creatorId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // 2 tugas per subject_teacher.
            foreach ($assignments as $i => $asg) {
                $dueDate = $assignmentDueDates[$i] ?? $assignmentDueDates[0];

                $assignmentRows[] = [
                    'subject_teacher_id' => $st->id,
                    'title' => $asg['title'],
                    'description' => $asg['description'],
                    'file_path' => null,
                    'file_name' => null,
                    'max_score' => 100,
                    'due_date' => $dueDate->toDateString(),
                    'created_by' => $creatorId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Insert materi.
        $existingMatCount = CourseMaterial::count();
        if ($existingMatCount === 0) {
            foreach (array_chunk($materialRows, 200) as $chunk) {
                CourseMaterial::query()->insert($chunk);
            }
        }

        $this->command?->info('Materi: '.CourseMaterial::count().' total.');

        // Insert tugas.
        $existingAsgCount = Assignment::count();
        if ($existingAsgCount === 0) {
            foreach (array_chunk($assignmentRows, 200) as $chunk) {
                Assignment::query()->insert($chunk);
            }
        }

        $this->command?->info('Tugas: '.Assignment::count().' total.');

        // Buat submission dari siswa.
        $this->seedSubmissions($semester, $admin);
    }

    private function seedSubmissions(Semester $semester, User $grader): void
    {
        $assignments = Assignment::with(['subjectTeacher:id,school_class_id'])->get();

        $submissionRows = [];

        foreach ($assignments as $assignment) {
            $classId = $assignment->subjectTeacher?->school_class_id;
            if ($classId === null) {
                continue;
            }

            $students = ClassMember::where('school_class_id', $classId)
                ->where('status', 'aktif')
                ->with('student:id,user_id')
                ->get();

            foreach ($students as $member) {
                // ~85% siswa mengumpulkan.
                if ((mt_rand() / mt_getrandmax()) > 0.85) {
                    continue;
                }

                $submittedAt = Carbon::parse($assignment->due_date)
                    ->subDays(mt_rand(0, 7))
                    ->setTime(mt_rand(7, 20), mt_rand(0, 59));

                $isGraded = (mt_rand() / mt_getrandmax()) < 0.75;

                $submissionRows[] = [
                    'assignment_id' => $assignment->id,
                    'student_id' => $member->student_id,
                    'file_path' => null,
                    'file_name' => null,
                    'notes' => $this->randomSubmissionNote(),
                    'score' => $isGraded ? (float) mt_rand(60, 100) : null,
                    'feedback' => $isGraded ? $this->randomFeedback() : null,
                    'submitted_at' => $submittedAt->toDateTimeString(),
                    'graded_by' => $isGraded ? $grader->id : null,
                    'graded_at' => $isGraded ? $submittedAt->addDays(mt_rand(1, 5))->toDateTimeString() : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        $existing = Submission::count();
        if ($existing === 0) {
            foreach (array_chunk($submissionRows, 200) as $chunk) {
                Submission::query()->insert($chunk);
            }
        }

        $this->command?->info('Submission: '.Submission::count().' total.');
    }

    private function randomSubmissionNote(): ?string
    {
        $notes = [
            null,
            null,
            null,
            'Sudah saya kerjakan sesuai instruksi.',
            'Mohon dikoreksi jika ada yang kurang tepat.',
            'Dikerjakan bersama teman sebagai referensi, dikerjakan ulang secara mandiri.',
            'Terlampir hasil pengerjaan saya.',
            null,
        ];

        return $notes[array_rand($notes)];
    }

    private function randomFeedback(): string
    {
        $feedbacks = [
            'Bagus! Sudah sesuai dengan yang diminta.',
            'Jawaban sudah benar, namun perlu diperlengkap dengan penjelasan lebih detail.',
            'Perlu diperbaiki pada bagian analisis. Silakan revisi.',
            'Sangat baik! Argumen terstruktur dan didukung data yang relevan.',
            'Cukup baik, namun penggunaan referensi perlu ditambah.',
            'Sudah memenuhi kriteria minimum. Tingkatkan lagi untuk tugas berikutnya.',
            'Jawaban tepat dan langkah penyelesaian jelas.',
            'Ada beberapa konsep yang keliru, mohon pelajari kembali materi terkait.',
        ];

        return $feedbacks[array_rand($feedbacks)];
    }
}
