<?php
/**
 * Konten portal ID/EN.
 *
 * Sumber fakta (cek ulang sebelum presentasi):
 * - https://unair.ac.id/mengenal-prodi-ilmu-informasi-dan-perpustakaan-unair-yang-terakreditasi-internasional/
 * - https://unair.ac.id/kenali-keunggulan-prodi-ilmu-informasi-dan-perpustakaan-unair/
 * - https://unair.ac.id/3-prodi-fisip-unair-resmi-terakreditasi-internasional-fibaa/
 */

$u = function ( $path ) {
	return esc_url( home_url( $path ) );
};

$maps = '<div class="pp-map"><iframe src="https://maps.google.com/maps?q=FISIP%20Universitas%20Airlangga%20Kampus%20Dharmawangsa%20Surabaya&amp;z=16&amp;output=embed" title="{{T}}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>';

/* =========================================================
 * BERANDA / HOME
 * ======================================================= */
$home_id =
	b_group( 'pp-section pp-hero',
		b_p( 'FISIP · Universitas Airlangga', 'pp-eyebrow' )
		. b_h( 'Ilmu Informasi dan Perpustakaan', 1 )
		. b_p( 'Belajar mengelola, menata, dan membuka akses informasi — dari perpustakaan dan arsip hingga data dan pengetahuan digital. Program studi S1 di Kampus Dharmawangsa, Surabaya.' )
		. b_buttons( array(
			array( 'Info Pendaftaran', $u( '/penerimaan/' ) ),
			array( 'Lihat Kurikulum', $u( '/kurikulum/' ), true ),
		) )
		. b_columns( 'pp-stats', array(
			b_p( '<strong>2003</strong>Tahun berdiri' ),
			b_p( '<strong>Unggul</strong>Akreditasi nasional' ),
			b_p( '<strong>FIBAA</strong>Akreditasi internasional' ),
			b_p( '<strong>144+</strong>SKS beban studi' ),
		) )
	)
	. b_group( 'pp-section',
		b_p( 'Kenapa IIP UNAIR', 'pp-eyebrow' )
		. b_h( 'Dua disiplin dalam satu program studi' )
		. b_p( 'IIP UNAIR memadukan ilmu perpustakaan dan ilmu informasi, sehingga lulusannya siap bekerja di lembaga informasi tradisional maupun di industri berbasis data.' )
		. b_columns( 'pp-cards', array(
			b_card( '📚', 'Perpustakaan modern', 'Organisasi informasi, katalogisasi, layanan pemustaka, hingga perpustakaan digital.' ),
			b_card( '🗂️', 'Arsip & rekod', 'Manajemen arsip dan rekod, preservasi, serta tata kelola dokumen organisasi.' ),
			b_card( '💡', 'Informasi & pengetahuan', 'Temu kembali informasi, manajemen pengetahuan, literasi informasi, dan analisis data.' ),
		), 'pp-card' )
	)
	. b_group( 'pp-section pp-alt pp-video',
		b_p( 'Video', 'pp-eyebrow' )
		. b_h( 'Kenal lebih dekat' )
		. b_p( 'Tonton gambaran kehidupan kampus dan kegiatan belajar di Universitas Airlangga.' )
		. b_shortcode( '[pp_video]' )
	)
	. b_group( 'pp-section',
		b_p( 'Prospek karier', 'pp-eyebrow' )
		. b_h( 'Lulusan bisa berkarier sebagai' )
		. b_list( array( 'Pustakawan', 'Arsiparis & records manager', 'Manajer informasi', 'Knowledge manager', 'Analis data & informasi', 'Peneliti', 'Kurator konten digital', 'Konsultan dokumentasi' ), 'pp-chips' )
		. b_buttons( array( array( 'Selengkapnya', $u( '/prospek-karier/' ), true ) ) )
	)
	. b_group( 'pp-section pp-alt pp-news',
		b_p( 'Berita', 'pp-eyebrow' )
		. b_h( 'Kabar terbaru' )
		. b_latest_posts()
	)
	. b_group( 'pp-section pp-cta',
		b_h( 'Punya pertanyaan?' )
		. b_p( 'Tanya langsung ke <strong>Asisten IIP</strong> (ikon chat di pojok kanan bawah) atau kirim pesan lewat formulir kontak.' )
		. b_buttons( array( array( 'Hubungi Kami', $u( '/kontak/' ) ) ) )
	);

$home_en =
	b_group( 'pp-section pp-hero',
		b_p( 'FISIP · Universitas Airlangga', 'pp-eyebrow' )
		. b_h( 'Library and Information Science', 1 )
		. b_p( 'Learn to manage, organise, and open access to information — from libraries and archives to data and digital knowledge. An undergraduate program at the Dharmawangsa Campus, Surabaya.' )
		. b_buttons( array(
			array( 'Admissions', $u( '/en/admissions/' ) ),
			array( 'View Curriculum', $u( '/en/curriculum/' ), true ),
		) )
		. b_columns( 'pp-stats', array(
			b_p( '<strong>2003</strong>Year founded' ),
			b_p( '<strong>Unggul</strong>National accreditation (Excellent)' ),
			b_p( '<strong>FIBAA</strong>International accreditation' ),
			b_p( '<strong>144+</strong>Credits (SKS)' ),
		) )
	)
	. b_group( 'pp-section',
		b_p( 'Why IIP UNAIR', 'pp-eyebrow' )
		. b_h( 'Two disciplines in one program' )
		. b_p( 'IIP UNAIR combines library science and information science, preparing graduates for traditional information institutions as well as data-driven industries.' )
		. b_columns( 'pp-cards', array(
			b_card( '📚', 'Modern libraries', 'Information organisation, cataloguing, user services, and digital libraries.' ),
			b_card( '🗂️', 'Archives & records', 'Archives and records management, preservation, and organisational document governance.' ),
			b_card( '💡', 'Information & knowledge', 'Information retrieval, knowledge management, information literacy, and data analysis.' ),
		), 'pp-card' )
	)
	. b_group( 'pp-section pp-alt pp-video',
		b_p( 'Video', 'pp-eyebrow' )
		. b_h( 'Get to know us' )
		. b_p( 'Watch a glimpse of campus life and learning at Universitas Airlangga.' )
		. b_shortcode( '[pp_video]' )
	)
	. b_group( 'pp-section',
		b_p( 'Careers', 'pp-eyebrow' )
		. b_h( 'Graduates work as' )
		. b_list( array( 'Librarians', 'Archivists & records managers', 'Information managers', 'Knowledge managers', 'Data & information analysts', 'Researchers', 'Digital content curators', 'Documentation consultants' ), 'pp-chips' )
		. b_buttons( array( array( 'Learn more', $u( '/en/careers/' ), true ) ) )
	)
	. b_group( 'pp-section pp-alt pp-news',
		b_p( 'News', 'pp-eyebrow' )
		. b_h( 'Latest updates' )
		. b_latest_posts()
	)
	. b_group( 'pp-section pp-cta',
		b_h( 'Have a question?' )
		. b_p( 'Ask the <strong>IIP Assistant</strong> (chat icon at the bottom right) or send us a message through the contact form.' )
		. b_buttons( array( array( 'Contact Us', $u( '/en/contact/' ) ) ) )
	);

/* =========================================================
 * HALAMAN DALAM
 * ======================================================= */
$about_id =
	b_p( 'Program Studi S1 <strong>Ilmu Informasi dan Perpustakaan (IIP)</strong> berada di bawah Departemen Informasi dan Perpustakaan, Fakultas Ilmu Sosial dan Ilmu Politik (FISIP) Universitas Airlangga. Program studi ini berdiri pada tahun <strong>2003</strong> dan berlokasi di Kampus Dharmawangsa (Kampus B), Surabaya.' )
	. b_h( 'Keunggulan' )
	. b_list( array(
		'Memadukan <strong>ilmu perpustakaan</strong> dan <strong>ilmu informasi</strong> dalam satu kurikulum.',
		'Terakreditasi <strong>Unggul</strong> secara nasional.',
		'Meraih akreditasi internasional dari <strong>FIBAA</strong> (Foundation for International Business Administration Accreditation), lembaga akreditasi yang berbasis di Jerman.',
		'Berada di lingkungan FISIP sehingga mahasiswa juga mendapat perspektif ilmu sosial dalam memahami perilaku informasi masyarakat.',
	) )
	. b_h( 'Tujuan pendidikan' )
	. b_p( 'Menghasilkan lulusan yang mampu mengelola sistem informasi, perpustakaan, arsip, dan dokumentasi; menguasai teknologi informasi untuk layanan informasi; serta mampu melakukan penelitian di bidang informasi dan perpustakaan.' )
	. b_h( 'Profil lulusan' )
	. b_list( array( 'Pengelola perpustakaan dan pusat informasi', 'Pengelola arsip dan rekod organisasi', 'Analis dan manajer informasi/pengetahuan', 'Peneliti bidang informasi' ) )
	. b_p( 'Catatan: portal ini adalah proyek tugas mahasiswa. Informasi resmi terbaru tersedia di <a href="https://fisip.unair.ac.id" target="_blank" rel="noopener">fisip.unair.ac.id</a> dan <a href="https://unair.ac.id" target="_blank" rel="noopener">unair.ac.id</a>.', 'pp-note' );

$about_en =
	b_p( 'The undergraduate program in <strong>Library and Information Science (Ilmu Informasi dan Perpustakaan, IIP)</strong> belongs to the Department of Information and Library Science, Faculty of Social and Political Sciences (FISIP), Universitas Airlangga. It was founded in <strong>2003</strong> and is located at the Dharmawangsa Campus (Campus B), Surabaya.' )
	. b_h( 'Highlights' )
	. b_list( array(
		'Combines <strong>library science</strong> and <strong>information science</strong> in a single curriculum.',
		'Nationally accredited as <strong>Unggul</strong> (Excellent).',
		'Internationally accredited by <strong>FIBAA</strong> (Foundation for International Business Administration Accreditation), based in Germany.',
		'Part of FISIP, giving students a social-science perspective on how people seek and use information.',
	) )
	. b_h( 'Educational goals' )
	. b_p( 'To produce graduates who can manage information systems, libraries, archives, and documentation; apply information technology to information services; and conduct research in library and information science.' )
	. b_h( 'Graduate profile' )
	. b_list( array( 'Library and information centre managers', 'Archives and records managers', 'Information/knowledge analysts and managers', 'Information science researchers' ) )
	. b_p( 'Note: this portal is a student project. For the latest official information, visit <a href="https://fisip.unair.ac.id" target="_blank" rel="noopener">fisip.unair.ac.id</a> and <a href="https://unair.ac.id" target="_blank" rel="noopener">unair.ac.id</a>.', 'pp-note' );

$curr_id =
	b_p( 'Masa studi normal <strong>8 semester (4 tahun)</strong> dengan beban studi <strong>sekurang-kurangnya 144 SKS dan sebanyak-banyaknya 160 SKS</strong>. Berikut gambaran rumpun mata kuliah yang dipelajari.' )
	. b_table( array( 'Rumpun', 'Contoh materi' ), array(
		array( 'Dasar ilmu informasi', 'Pengantar ilmu informasi dan perpustakaan, perilaku informasi, masyarakat informasi' ),
		array( 'Organisasi informasi', 'Katalogisasi, klasifikasi, metadata, tajuk subjek' ),
		array( 'Manajemen perpustakaan', 'Manajemen perpustakaan, pengembangan koleksi, layanan pemustaka' ),
		array( 'Kearsipan', 'Manajemen arsip dan rekod, preservasi dan konservasi' ),
		array( 'Teknologi informasi', 'Perpustakaan digital, sistem temu kembali informasi, basis data, otomasi perpustakaan' ),
		array( 'Pengetahuan & literasi', 'Manajemen pengetahuan, literasi informasi, bibliometrika' ),
		array( 'Riset & praktik', 'Metode penelitian, magang/praktik kerja, skripsi' ),
	) )
	. b_p( 'Daftar mata kuliah resmi per semester dapat berubah setiap tahun akademik. Silakan cek buku pedoman akademik FISIP UNAIR untuk versi terbaru.', 'pp-note' );

$curr_en =
	b_p( 'The normal study period is <strong>8 semesters (4 years)</strong> with a study load of <strong>at least 144 and at most 160 credits (SKS)</strong>. Below is an overview of the course clusters.' )
	. b_table( array( 'Cluster', 'Example topics' ), array(
		array( 'Foundations', 'Introduction to library and information science, information behaviour, information society' ),
		array( 'Information organisation', 'Cataloguing, classification, metadata, subject headings' ),
		array( 'Library management', 'Library management, collection development, user services' ),
		array( 'Archives', 'Archives and records management, preservation and conservation' ),
		array( 'Information technology', 'Digital libraries, information retrieval systems, databases, library automation' ),
		array( 'Knowledge & literacy', 'Knowledge management, information literacy, bibliometrics' ),
		array( 'Research & practice', 'Research methods, internship, undergraduate thesis' ),
	) )
	. b_p( 'The official course list per semester may change each academic year. Please check the FISIP UNAIR academic handbook for the latest version.', 'pp-note' );

$adm_id =
	b_p( 'Calon mahasiswa dapat masuk Prodi IIP UNAIR melalui jalur seleksi nasional maupun jalur mandiri Universitas Airlangga.' )
	. b_table( array( 'Jalur', 'Keterangan' ), array(
		array( 'SNBP', 'Seleksi Nasional Berdasarkan Prestasi — memakai nilai rapor dan prestasi.' ),
		array( 'SNBT', 'Seleksi Nasional Berdasarkan Tes — memakai hasil UTBK.' ),
		array( 'Mandiri UNAIR', 'Seleksi yang diselenggarakan langsung oleh Universitas Airlangga.' ),
	) )
	. b_h( 'Langkah pendaftaran' )
	. b_list( array(
		'Pantau jadwal resmi di laman PPMB UNAIR (<a href="https://ppmb.unair.ac.id" target="_blank" rel="noopener">ppmb.unair.ac.id</a>) dan portal SNPMB.',
		'Siapkan dokumen: identitas, rapor/sertifikat UTBK, dan berkas pendukung.',
		'Daftar akun dan pilih program studi <em>Ilmu Informasi dan Perpustakaan</em>.',
		'Ikuti seleksi, lalu cek pengumuman dan lakukan daftar ulang.',
	), '', true )
	. b_h( 'Biaya kuliah' )
	. b_p( 'Biaya kuliah memakai sistem <strong>Uang Kuliah Tunggal (UKT)</strong> yang berjenjang sesuai kemampuan ekonomi. Besaran terbaru diumumkan resmi oleh UNAIR setiap tahun. Tersedia juga berbagai beasiswa, misalnya KIP Kuliah dan beasiswa dari mitra.' )
	. b_p( 'Masih bingung? Kirim pertanyaan lewat <a href="' . $u( '/kontak/' ) . '">halaman Kontak</a> atau tanya Asisten IIP.', 'pp-note' );

$adm_en =
	b_p( 'Prospective students can enter the IIP program through national selection or Universitas Airlangga\'s own independent selection.' )
	. b_table( array( 'Pathway', 'Description' ), array(
		array( 'SNBP', 'National selection based on achievement — school report grades and achievements.' ),
		array( 'SNBT', 'National selection based on a test — UTBK results.' ),
		array( 'UNAIR Independent (Mandiri)', 'Selection held directly by Universitas Airlangga.' ),
	) )
	. b_h( 'How to apply' )
	. b_list( array(
		'Follow the official schedule on the UNAIR admissions site (<a href="https://ppmb.unair.ac.id" target="_blank" rel="noopener">ppmb.unair.ac.id</a>) and the SNPMB portal.',
		'Prepare documents: ID, school reports/UTBK certificate, and supporting files.',
		'Create an account and choose the <em>Library and Information Science</em> program.',
		'Take the selection, check the announcement, and complete re-registration.',
	), '', true )
	. b_h( 'Tuition' )
	. b_p( 'Tuition follows the <strong>single tuition fee (UKT)</strong> system, tiered by family income. Current amounts are announced officially by UNAIR each year. Scholarships such as KIP Kuliah and partner scholarships are also available.' )
	. b_p( 'Still have questions? Send them via the <a href="' . $u( '/en/contact/' ) . '">Contact page</a> or ask the IIP Assistant.', 'pp-note' );

$career_id =
	b_p( 'Kebutuhan tenaga pengelola informasi terus tumbuh — tidak hanya di perpustakaan, tetapi juga di perusahaan, pemerintahan, media, dan startup.' )
	. b_columns( 'pp-cards', array(
		b_card( '🏛️', 'Lembaga informasi', 'Pustakawan di perpustakaan perguruan tinggi, sekolah, umum, dan khusus; pengelola pusat dokumentasi.' ),
		b_card( '🏢', 'Organisasi & korporasi', 'Arsiparis, records manager, knowledge manager, dan pengelola sistem informasi perusahaan.' ),
		b_card( '📊', 'Data & digital', 'Analis informasi, kurator konten digital, pengelola repositori, hingga peneliti dan akademisi.' ),
	), 'pp-card' )
	. b_h( 'Kompetensi yang dibangun' )
	. b_list( array( 'Mengorganisasi dan mendeskripsikan informasi (metadata, klasifikasi)', 'Merancang layanan dan sistem temu kembali informasi', 'Mengelola arsip, rekod, dan preservasi digital', 'Literasi informasi dan riset' ) );

$career_en =
	b_p( 'Demand for information professionals keeps growing — not only in libraries but also in companies, government, media, and startups.' )
	. b_columns( 'pp-cards', array(
		b_card( '🏛️', 'Information institutions', 'Librarians in academic, school, public, and special libraries; documentation centre managers.' ),
		b_card( '🏢', 'Organisations & companies', 'Archivists, records managers, knowledge managers, and corporate information system managers.' ),
		b_card( '📊', 'Data & digital', 'Information analysts, digital content curators, repository managers, researchers and academics.' ),
	), 'pp-card' )
	. b_h( 'Skills you will build' )
	. b_list( array( 'Organising and describing information (metadata, classification)', 'Designing information services and retrieval systems', 'Managing archives, records, and digital preservation', 'Information literacy and research' ) );

$contact_id =
	b_columns( '', array(
		b_h( 'Alamat' )
		. b_p( 'Program Studi Ilmu Informasi dan Perpustakaan<br>FISIP Universitas Airlangga<br>Kampus Dharmawangsa (Kampus B)<br>Jl. Dharmawangsa Dalam Selatan, Airlangga, Kec. Gubeng<br>Surabaya, Jawa Timur 60286' )
		. b_p( 'Situs resmi: <a href="https://fisip.unair.ac.id" target="_blank" rel="noopener">fisip.unair.ac.id</a>' )
		. b_html( str_replace( '{{T}}', 'Peta lokasi FISIP Universitas Airlangga', $maps ) ),
		b_h( 'Kirim pesan' )
		. b_p( 'Isi formulir di bawah ini. Pesanmu akan kami terima dan tindak lanjuti.' )
		. b_shortcode( '{{FORM}}' ),
	) );

$contact_en =
	b_columns( '', array(
		b_h( 'Address' )
		. b_p( 'Library and Information Science Study Program<br>FISIP Universitas Airlangga<br>Dharmawangsa Campus (Campus B)<br>Jl. Dharmawangsa Dalam Selatan, Airlangga, Gubeng<br>Surabaya, East Java 60286, Indonesia' )
		. b_p( 'Official site: <a href="https://fisip.unair.ac.id" target="_blank" rel="noopener">fisip.unair.ac.id</a>' )
		. b_html( str_replace( '{{T}}', 'Map of FISIP Universitas Airlangga', $maps ) ),
		b_h( 'Send a message' )
		. b_p( 'Fill in the form below and we will get back to you.' )
		. b_shortcode( '{{FORM}}' ),
	) );

/* =========================================================
 * BERITA
 * ======================================================= */
$posts = array(
	array(
		'id' => array(
			'title'   => 'Prodi IIP UNAIR Raih Akreditasi Internasional FIBAA',
			'slug'    => 'prodi-iip-raih-akreditasi-fibaa',
			'date'    => '2026-10-02 09:00:00',
			'excerpt' => 'Prodi Ilmu Informasi dan Perpustakaan menjadi salah satu prodi FISIP UNAIR yang terakreditasi internasional FIBAA.',
			'content' => b_p( 'Program Studi Ilmu Informasi dan Perpustakaan (IIP) FISIP Universitas Airlangga termasuk dalam deretan program studi FISIP yang meraih akreditasi internasional dari <strong>FIBAA</strong> (Foundation for International Business Administration Accreditation), lembaga akreditasi yang berbasis di Jerman.' )
				. b_p( 'Akreditasi internasional ini melengkapi status akreditasi nasional <strong>Unggul</strong> yang sudah dimiliki prodi. Bagi mahasiswa, akreditasi internasional memperkuat pengakuan kualitas pendidikan dan membuka peluang kerja sama akademik di tingkat global.' )
				. b_p( 'Sumber: <a href="https://unair.ac.id/mengenal-prodi-ilmu-informasi-dan-perpustakaan-unair-yang-terakreditasi-internasional/" target="_blank" rel="noopener">UNAIR News</a>.' ),
		),
		'en' => array(
			'title'   => 'IIP UNAIR Earns FIBAA International Accreditation',
			'slug'    => 'iip-earns-fibaa-accreditation',
			'date'    => '2026-10-02 09:00:00',
			'excerpt' => 'The Library and Information Science program is one of the FISIP UNAIR programs internationally accredited by FIBAA.',
			'content' => b_p( 'The Library and Information Science (IIP) program at FISIP Universitas Airlangga is among the FISIP programs that have earned international accreditation from <strong>FIBAA</strong> (Foundation for International Business Administration Accreditation), an accreditation agency based in Germany.' )
				. b_p( 'This international accreditation complements the program\'s national <strong>Unggul</strong> (Excellent) accreditation. For students, it strengthens recognition of the program\'s quality and opens opportunities for global academic collaboration.' )
				. b_p( 'Source: <a href="https://unair.ac.id/en/get-to-know-unairs-internationally-accredited-information-and-library-sciences/" target="_blank" rel="noopener">UNAIR News</a>.' ),
		),
	),
	array(
		'id' => array(
			'title'   => 'Kenapa Belajar Ilmu Informasi di Era AI?',
			'slug'    => 'kenapa-belajar-ilmu-informasi-di-era-ai',
			'date'    => '2026-11-14 09:00:00',
			'excerpt' => 'Di tengah banjir informasi dan kecerdasan buatan, kemampuan menata dan menilai informasi justru makin dibutuhkan.',
			'content' => b_p( 'Kecerdasan buatan bisa menghasilkan teks dalam hitungan detik, tetapi siapa yang memastikan informasinya tertata, dapat ditemukan, dan dapat dipercaya? Di sinilah peran lulusan ilmu informasi dan perpustakaan.' )
				. b_list( array( '<strong>Metadata dan organisasi informasi</strong> membuat data mudah ditemukan, termasuk oleh sistem AI.', '<strong>Literasi informasi</strong> membantu masyarakat menilai kebenaran informasi.', '<strong>Manajemen pengetahuan</strong> menjaga agar pengetahuan organisasi tidak hilang.' ) )
				. b_p( 'Bahkan chatbot di portal ini memakai teknik <em>retrieval</em> — mencari potongan informasi yang relevan sebelum menjawab — yang berakar dari ilmu temu kembali informasi.' ),
		),
		'en' => array(
			'title'   => 'Why Study Information Science in the Age of AI?',
			'slug'    => 'why-study-information-science-age-of-ai',
			'date'    => '2026-11-14 09:00:00',
			'excerpt' => 'Amid information overload and artificial intelligence, the ability to organise and evaluate information matters more than ever.',
			'content' => b_p( 'Artificial intelligence can produce text in seconds, but who makes sure information is organised, findable, and trustworthy? That is where library and information science graduates come in.' )
				. b_list( array( '<strong>Metadata and information organisation</strong> make data findable, including by AI systems.', '<strong>Information literacy</strong> helps people evaluate what is true.', '<strong>Knowledge management</strong> keeps organisational knowledge from being lost.' ) )
				. b_p( 'Even the chatbot on this portal uses <em>retrieval</em> — finding relevant pieces of information before answering — a technique rooted in information retrieval research.' ),
		),
	),
	array(
		'id' => array(
			'title'   => 'Tips Memilih Jalur Masuk ke Prodi IIP UNAIR',
			'slug'    => 'tips-memilih-jalur-masuk-prodi-iip',
			'date'    => '2026-12-05 09:00:00',
			'excerpt' => 'SNBP, SNBT, atau Mandiri? Kenali perbedaannya agar strategi pendaftaranmu tepat.',
			'content' => b_p( 'Ada tiga jalur utama untuk masuk Prodi IIP UNAIR: <strong>SNBP</strong>, <strong>SNBT</strong>, dan <strong>Mandiri UNAIR</strong>.' )
				. b_list( array( 'Nilai rapor kuat dan konsisten? Manfaatkan <strong>SNBP</strong>.', 'Lebih percaya diri dengan tes? Persiapkan <strong>UTBK</strong> untuk SNBT.', 'Jalur <strong>Mandiri</strong> menjadi kesempatan tambahan setelah seleksi nasional.' ) )
				. b_p( 'Selalu cek jadwal dan syarat terbaru di laman resmi PPMB UNAIR, ya!' ),
		),
		'en' => array(
			'title'   => 'Tips for Choosing Your Admission Pathway to IIP UNAIR',
			'slug'    => 'tips-choosing-admission-pathway-iip',
			'date'    => '2026-12-05 09:00:00',
			'excerpt' => 'SNBP, SNBT, or Independent? Understand the differences to plan your application.',
			'content' => b_p( 'There are three main pathways into the IIP program: <strong>SNBP</strong>, <strong>SNBT</strong>, and <strong>UNAIR Independent (Mandiri)</strong>.' )
				. b_list( array( 'Strong, consistent school grades? Go for <strong>SNBP</strong>.', 'More confident with tests? Prepare for the <strong>UTBK</strong> for SNBT.', 'The <strong>Independent</strong> pathway is an extra chance after national selection.' ) )
				. b_p( 'Always check the latest schedule and requirements on the official UNAIR admissions site.' ),
		),
	),
);

/* =========================================================
 * FORM
 * ======================================================= */
$forms = array(
	'id' => array(
		'title'     => 'Form Kontak (ID)',
		'form'      => "<label> Nama lengkap\n    [text* your-name autocomplete:name] </label>\n\n<label> Email\n    [email* your-email autocomplete:email] </label>\n\n<label> Saya adalah\n    [select your-role \"Calon mahasiswa\" \"Orang tua/wali\" \"Mahasiswa\" \"Alumni\" \"Lainnya\"] </label>\n\n<label> Topik\n    [select your-subject \"Pendaftaran\" \"Kurikulum\" \"Beasiswa\" \"Kerja sama\" \"Lainnya\"] </label>\n\n<label> Pesan\n    [textarea* your-message] </label>\n\n[submit \"Kirim Pesan\"]",
		'mail_body' => "Dari: [your-name] <[your-email]>\nStatus: [your-role]\nTopik: [your-subject]\n\nPesan:\n[your-message]",
		'messages'  => array(
			'mail_sent_ok'             => 'Terima kasih! Pesanmu sudah terkirim.',
			'mail_sent_ng'             => 'Maaf, pesan gagal dikirim. Coba lagi nanti.',
			'validation_error'         => 'Ada isian yang belum benar. Periksa kembali lalu kirim ulang.',
			'spam'                     => 'Maaf, pesan gagal dikirim.',
			'invalid_required'         => 'Kolom ini wajib diisi.',
			'invalid_email'            => 'Alamat email tidak valid.',
			'invalid_too_long'         => 'Isian terlalu panjang.',
			'invalid_too_short'        => 'Isian terlalu pendek.',
		),
	),
	'en' => array(
		'title'     => 'Contact Form (EN)',
		'form'      => "<label> Full name\n    [text* your-name autocomplete:name] </label>\n\n<label> Email\n    [email* your-email autocomplete:email] </label>\n\n<label> I am a\n    [select your-role \"Prospective student\" \"Parent/guardian\" \"Current student\" \"Alumnus\" \"Other\"] </label>\n\n<label> Topic\n    [select your-subject \"Admissions\" \"Curriculum\" \"Scholarships\" \"Partnership\" \"Other\"] </label>\n\n<label> Message\n    [textarea* your-message] </label>\n\n[submit \"Send Message\"]",
		'mail_body' => "From: [your-name] <[your-email]>\nRole: [your-role]\nTopic: [your-subject]\n\nMessage:\n[your-message]",
		'messages'  => array(),
	),
);

/* =========================================================
 * Knowledge base tambahan untuk chatbot (FAQ)
 * ======================================================= */
$kb = <<<KB
FAQ Prodi Ilmu Informasi dan Perpustakaan (IIP) FISIP Universitas Airlangga.
Nama resmi: Program Studi S1 Ilmu Informasi dan Perpustakaan, Departemen Informasi dan Perpustakaan, Fakultas Ilmu Sosial dan Ilmu Politik (FISIP), Universitas Airlangga (UNAIR). Dalam bahasa Inggris: Library and Information Science.
Tahun berdiri: 2003.
Akreditasi: nasional Unggul (Excellent); internasional FIBAA (Foundation for International Business Administration Accreditation, Jerman).
Lokasi: Kampus Dharmawangsa (Kampus B) UNAIR, Jl. Dharmawangsa Dalam Selatan, Airlangga, Kecamatan Gubeng, Surabaya, Jawa Timur 60286. Dekat pusat kota Surabaya.
Lama studi: normal 8 semester (4 tahun). Beban studi minimal 144 SKS, maksimal 160 SKS.
Jalur masuk: SNBP (rapor/prestasi), SNBT (UTBK), dan Mandiri UNAIR. Info resmi di ppmb.unair.ac.id.
Biaya kuliah: sistem Uang Kuliah Tunggal (UKT) berjenjang sesuai kemampuan ekonomi; nominal terbaru diumumkan resmi UNAIR setiap tahun. Beasiswa: KIP Kuliah dan beasiswa mitra.
Karier lulusan: pustakawan, arsiparis, records manager, manajer informasi, knowledge manager, analis data dan informasi, kurator konten digital, pengelola repositori, peneliti, akademisi.
Kontak: gunakan formulir di halaman Kontak portal ini, atau situs resmi fisip.unair.ac.id.
Portal ini adalah proyek tugas mahasiswa, bukan situs resmi Universitas Airlangga.
KB;

return array(
	'pages'      => array(
		'home'       => array(
			'id' => array( 'title' => 'Beranda', 'slug' => 'beranda', 'order' => 0, 'landing' => true, 'content' => $home_id ),
			'en' => array( 'title' => 'Home', 'slug' => 'home', 'order' => 0, 'landing' => true, 'content' => $home_en ),
		),
		'about'      => array(
			'id' => array( 'title' => 'Profil Prodi', 'slug' => 'profil', 'order' => 1, 'content' => $about_id ),
			'en' => array( 'title' => 'About', 'slug' => 'about', 'order' => 1, 'content' => $about_en ),
		),
		'curriculum' => array(
			'id' => array( 'title' => 'Kurikulum', 'slug' => 'kurikulum', 'order' => 2, 'content' => $curr_id ),
			'en' => array( 'title' => 'Curriculum', 'slug' => 'curriculum', 'order' => 2, 'content' => $curr_en ),
		),
		'admission'  => array(
			'id' => array( 'title' => 'Penerimaan', 'slug' => 'penerimaan', 'order' => 3, 'content' => $adm_id ),
			'en' => array( 'title' => 'Admissions', 'slug' => 'admissions', 'order' => 3, 'content' => $adm_en ),
		),
		'career'     => array(
			'id' => array( 'title' => 'Prospek Karier', 'slug' => 'prospek-karier', 'order' => 4, 'content' => $career_id ),
			'en' => array( 'title' => 'Careers', 'slug' => 'careers', 'order' => 4, 'content' => $career_en ),
		),
		'news'       => array(
			'id' => array( 'title' => 'Berita', 'slug' => 'berita', 'order' => 5, 'content' => '' ),
			'en' => array( 'title' => 'News', 'slug' => 'news', 'order' => 5, 'content' => '' ),
		),
		'contact'    => array(
			'id' => array( 'title' => 'Kontak', 'slug' => 'kontak', 'order' => 6, 'content' => $contact_id ),
			'en' => array( 'title' => 'Contact', 'slug' => 'contact', 'order' => 6, 'content' => $contact_en ),
		),
	),
	'menu'       => array(
		'id' => array( 'home', 'about', 'curriculum', 'admission', 'career', 'news', 'contact' ),
		'en' => array( 'home', 'about', 'curriculum', 'admission', 'career', 'news', 'contact' ),
	),
	'categories' => array( 'id' => 'Kabar Prodi', 'en' => 'Program News' ),
	'posts'      => $posts,
	'forms'      => $forms,
	'kb'         => $kb,
);
