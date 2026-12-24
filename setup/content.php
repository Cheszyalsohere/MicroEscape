<?php
/**
 * Konten Micro Escape Surabaya (Indonesia + English).
 * Placeholder {{URL:kunci}} (halaman) dan {{SPOT:kunci}} (spot) diganti dengan permalink oleh setup.php.
 */

$spots = require __DIR__ . '/spots.php';

$mood_names = array(
	'id' => array(
		'overwhelmed' => 'Overwhelmed (butuh tenang)',
		'bored'       => 'Bored (butuh yang seru)',
		'lonely'      => 'Lonely / Me Time (waktu buat diri sendiri)',
		'creative'    => 'Creative (pengin berkarya)',
		'fresh'       => 'Need Fresh Air (butuh udara segar)',
	),
	'en' => array(
		'overwhelmed' => 'Overwhelmed (need calm)',
		'bored'       => 'Bored (need something fun)',
		'lonely'      => 'Lonely / Me Time (time for yourself)',
		'creative'    => 'Creative (feeling inspired)',
		'fresh'       => 'Need Fresh Air (want to be outdoors)',
	),
);
$area_names = array(
	'id' => array( 'barat' => 'Surabaya Barat', 'timur' => 'Surabaya Timur', 'pusat' => 'Surabaya Pusat', 'selatan' => 'Surabaya Selatan', 'utara' => 'Surabaya Utara' ),
	'en' => array( 'barat' => 'West Surabaya', 'timur' => 'East Surabaya', 'pusat' => 'Central Surabaya', 'selatan' => 'South Surabaya', 'utara' => 'North Surabaya' ),
);

/* =========================================================
 * Isi halaman tiap spot
 * ======================================================= */
function me_spot_content( $s, $L, $mood_names, $area_names ) {
	$en    = 'en' === $L;
	$moods = array();
	foreach ( explode( ',', $s['moods'] ) as $m ) {
		$moods[] = $mood_names[ $L ][ $m ];
	}
	$rows = array(
		array( $en ? 'Type' : 'Jenis', $s['type'][ $L ] ),
		array( $en ? 'Good for mood' : 'Cocok untuk mood', implode( ', ', $moods ) ),
		array( $en ? 'Area' : 'Area', $area_names[ $L ][ $s['area'] ] ),
		array( $en ? 'Address' : 'Alamat', $s['address'] ),
		array( $en ? 'Opening hours' : 'Jam buka', $s['hours'][ $L ] ),
		array( $en ? 'Cost per person' : 'Biaya per orang', $s['price'][ $L ] . ( $en ? ' (estimate)' : ' (estimasi)' ) ),
		array( $en ? 'Facilities' : 'Fasilitas', $s['facilities'][ $L ] ),
		array( $en ? 'Things to do' : 'Aktivitas', $s['activities'][ $L ] ),
		array( $en ? 'Best time' : 'Waktu terbaik', $s['best'][ $L ] ),
	);
	if ( $s['link'] ) {
		$rows[] = array( $en ? 'Website / social' : 'Website / medsos', $s['link'] );
	}
	if ( $s['note'][ $L ] ) {
		$rows[] = array( $en ? 'Note' : 'Catatan', $s['note'][ $L ] );
	}

	$q     = rawurlencode( $s['maps'] );
	$title = esc_attr( ( $en ? 'Map of ' : 'Peta lokasi ' ) . $s['title'] );
	$map   = '<div class="me-spot-map"><iframe src="https://maps.google.com/maps?q=' . $q . '&amp;z=16&amp;output=embed" title="' . $title . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>';

	return b_p( $s['desc'][ $L ] )
		. b_table( array( 'Info', $en ? 'Details' : 'Keterangan' ), $rows )
		. b_h( $en ? 'Location' : 'Lokasi', 2 )
		. b_html( $map )
		. b_p( $en
			? 'Prices and opening hours are estimates gathered from Google Maps, official accounts, local media, and visitor reviews. Check again before you go.'
			: 'Harga dan jam buka adalah estimasi dari Google Maps, akun resmi, media lokal, dan ulasan pengunjung. Cek lagi sebelum berangkat.', 'me-note' );
}

$spot_posts = array();
foreach ( $spots as $i => $s ) {
	foreach ( array( 'id', 'en' ) as $L ) {
		$spot_posts[ $s['key'] ][ $L ] = array(
			'title'   => $s['title'],
			'slug'    => $s['slug'][ $L ],
			'excerpt' => $s['excerpt'][ $L ],
			'content' => me_spot_content( $s, $L, $mood_names, $area_names ),
			'meta'    => array(
				'me_order'   => $i + 1,
				'me_mood'    => $s['moods'],
				'me_area'    => $s['area'],
				'me_cost'    => $s['cost'],
				'me_price'   => $s['price'][ $L ],
				'me_type'    => $s['type'][ $L ],
				'me_sticker' => $s['sticker'],
				'me_maps'    => $s['maps'],
			),
		);
	}
}

/* =========================================================
 * Beranda
 * ======================================================= */
function me_home( $L ) {
	$en = 'en' === $L;

	$hero = '<section class="bomb" data-initial="9" data-limit="24" data-size="1">
<div class="bomb-layer" aria-hidden="true"></div>
<div class="bomb-content"><div class="bomb-center"><div class="bomb-stack">
<p class="bomb-eyebrow">Micro Escape · Surabaya</p>
<h1 class="bomb-headline me-diecut">' . ( $en ? 'Escape<br>a Little.' : 'Kabur<br>Sebentar.' ) . '</h1>
<p class="bomb-lede">' . ( $en
		? 'Small 2–4 hour escapes from your phone screen: quiet cafés, parks, bookstores, thrift shops, and art galleries around Surabaya. Pick one that fits your mood.'
		: 'Pelarian kecil 2–4 jam dari layar HP: kafe tenang, taman, toko buku, thrift, sampai galeri seni di Surabaya. Pilih yang cocok sama mood-mu.' ) . '</p>
<div class="bomb-ctas"><a class="me-btn me-btn--sun" href="#mood">' . ( $en ? 'Pick your mood' : 'Pilih mood-mu' ) . '</a><button type="button" class="me-btn" data-open-chat="">' . ( $en ? 'Ask Escape Buddy' : 'Tanya Teman Kabur' ) . '</button></div>
</div></div></div>
<p class="bomb-hint">' . ( $en ? 'Click anywhere to stick a sticker. Drag its edge to peel it off.' : 'Klik di mana aja buat nempel stiker. Tarik ujungnya buat mengelupas.' ) . '</p>
<button type="button" class="bomb-clear" data-bomb-clear>' . ( $en ? 'Clear stickers' : 'Bersihkan stiker' ) . '</button>
<img class="bomb-hand" alt="" aria-hidden="true" draggable="false">
</section>';

	$moods = b_section( 'me-section me-sec-cream',
		b_p( 'Mood Guide', 'me-kicker' )
		. b_h( $en ? 'How are you feeling today?' : 'Lagi ngerasa apa hari ini?', 2, 'me-title' )
		. b_p( $en
			? 'Pick a mood and we will show you the spots that fit. Or tap "Ask Escape Buddy" and our chatbot will suggest a plan based on your budget and where you are in Surabaya.'
			: 'Pilih mood-mu, kami tunjukkan spot yang pas. Atau klik "Tanya Teman Kabur" biar chatbot kami yang kasih rekomendasi sesuai budget dan daerahmu di Surabaya.', 'me-lede' )
		. b_shortcode( '[me_moods]' ),
		'mood'
	);

	$steps = b_section( 'me-section me-sec-sun',
		b_p( $en ? 'How it works' : 'Cara kerjanya', 'me-kicker' )
		. b_h( $en ? 'A micro escape in three steps' : 'Micro escape dalam 3 langkah', 2, 'me-title' )
		. b_html( '<ol class="me-steps">'
			. '<li><strong>' . ( $en ? 'Pick a mood and a budget' : 'Pilih mood dan budget' ) . '</strong><p>' . ( $en ? 'Overwhelmed, bored, craving me time, feeling creative, or in need of fresh air? Decide your budget too: free, thrifty, or relaxed.' : 'Overwhelmed, bosan, butuh me time, lagi kreatif, atau butuh udara segar? Tentukan juga budget-nya: gratis, hemat, atau longgar.' ) . '</p></li>'
			. '<li><strong>' . ( $en ? 'Escape for 2–4 hours' : 'Kabur 2–4 jam' ) . '</strong><p>' . ( $en ? 'Go to one spot, switch your phone to airplane mode, and enjoy one small activity: read for 45 minutes, do three quick sketches, or take a morning walk.' : 'Datangi satu spot, nyalakan mode pesawat, lalu nikmati satu aktivitas kecil: baca 45 menit, tiga sketsa cepat, atau jalan pagi.' ) . '</p></li>'
			. '<li><strong>' . ( $en ? 'Share your secret spot' : 'Bagikan spot rahasiamu' ) . '</strong><p>' . ( $en ? 'Know a favourite place that is not listed yet? Send it through the Submit a Spot form so we can check and add it.' : 'Punya tempat favorit yang belum ada di sini? Kirim lewat form Kirim Spot supaya bisa kami cek dan tambahkan.' ) . '</p></li>'
			. '</ol>' )
	);

	$map = b_section( 'me-section me-sec-green',
		b_p( $en ? 'Spot map' : 'Peta spot', 'me-kicker' )
		. b_h( $en ? '15 spots across Surabaya' : '15 spot di seluruh Surabaya', 2, 'me-title' )
		. b_p( $en ? 'Tap a spot name to see where it is on Google Maps.' : 'Klik nama spot untuk melihat lokasinya di Google Maps.', 'me-lede' )
		. b_shortcode( '[me_map]' ),
		'peta'
	);

	$routes = b_section( 'me-section me-sec-cream',
		b_p( $en ? 'By budget' : 'Sesuai budget', 'me-kicker' )
		. b_h( $en ? 'One-day routes for every wallet' : 'Rute sehari, tiga pilihan dompet', 2, 'me-title' )
		. b_p( $en ? 'Estimated cost per person, excluding transport.' : 'Estimasi biaya per orang, belum termasuk transportasi.', 'me-lede' )
		. b_html( '<ul class="me-routes">'
			. '<li><span class="me-route-tag">' . ( $en ? 'Thrifty' : 'Hemat' ) . '</span><span class="me-route-price">' . ( $en ? 'IDR 20–50k' : 'Rp20–50 ribu' ) . '</span><p>' . ( $en ? 'Taman Bungkul in the morning, the Surabaya City Library, then Alun-alun Surabaya at dusk.' : 'Taman Bungkul di pagi hari, Perpustakaan Kota, lalu Alun-alun Surabaya saat senja.' ) . '</p></li>'
			. '<li><span class="me-route-tag">' . ( $en ? 'Medium' : 'Sedang' ) . '</span><span class="me-route-price">' . ( $en ? 'IDR 90–200k' : 'Rp90–200 ribu' ) . '</span><p>' . ( $en ? 'Ten November Museum, Libreria Eatery and Uranus Bookstore, then UYCC Art Gallery.' : 'Museum Sepuluh Nopember, Libreria Eatery dan Toko Buku Uranus, lalu UYCC Art Gallery.' ) . '</p></li>'
			. '<li><span class="me-route-tag">' . ( $en ? 'Relaxed' : 'Longgar' ) . '</span><span class="me-route-price">' . ( $en ? 'IDR 200–300k' : 'Rp200–300 ribu' ) . '</span><p>' . ( $en ? 'Breakfast at Blue Doors, an exhibition at Orasis Art Space, then reading at The Library.' : 'Sarapan di Blue Doors, pameran di Orasis Art Space, lalu membaca di The Library.' ) . '</p></li>'
			. '</ul>' )
		. b_html( '<p style="margin-top:2.5rem"><a class="me-btn" href="{{URL:ideas}}">' . ( $en ? 'See 18 activity ideas' : 'Lihat 18 ide aktivitas' ) . '</a></p>' )
	);

	$trail = '<section class="trail" data-size="1" data-life="1.1" data-density="1" data-autopilot="true">
<div class="trail-layer" aria-hidden="true"></div>
<div class="trail-content"><div class="trail-center">
<h2 class="trail-title trail-in">' . ( $en ? 'Got a<br>secret spot?' : 'Punya spot<br>rahasia?' ) . '</h2>
<p class="trail-lede trail-in">' . ( $en
		? 'Move your cursor to leave a trail of stickers. Then share your favourite place so others can escape a little too.'
		: 'Gerakkan kursor buat ninggalin jejak stiker. Terus, bagikan tempat favoritmu biar orang lain juga bisa kabur sebentar.' ) . '</p>
<div class="trail-ctas trail-in"><a class="me-btn me-btn--orange" href="{{URL:submit}}">' . ( $en ? 'Submit a spot' : 'Kirim spot' ) . '</a><a class="me-btn" href="{{URL:spots}}">' . ( $en ? 'See all spots' : 'Lihat semua spot' ) . '</a></div>
</div></div>
</section>';

	return b_html( $hero ) . $moods . $steps . $map . $routes . b_html( $trail );
}

/* =========================================================
 * Mood Guide
 * ======================================================= */
function me_mood_guide( $L ) {
	$en  = 'en' === $L;
	$guide = array(
		'overwhelmed' => array(
			'h'     => $en ? 'Overwhelmed: you need calm' : 'Overwhelmed: butuh tenang',
			'p'     => $en
				? 'For days when everything feels like too much. Look for low-distraction spaces: introvert-friendly cafés, quiet city corners, and reading rooms where nobody expects anything from you.'
				: 'Untuk hari ketika semuanya terasa terlalu banyak. Cari ruang minim distraksi: kafe bertema introvert, sudut kota yang tenang, dan ruang baca tempat tidak ada yang menuntut apa-apa darimu.',
			'spots' => array(
				'libreria'     => $en ? 'books to read on the spot, calmest from 10:00 to 15:00 on weekdays.' : 'buku bebas dibaca, paling tenang pukul 10.00–15.00 di hari kerja.',
				'the-library'  => $en ? 'floor-to-ceiling bookshelves, quiet in the morning.' : 'rak buku memenuhi ruangan, sepi di pagi hari.',
				'perpustakaan' => $en ? 'free, with sofas and floor seating in the city centre.' : 'gratis, ada sofa dan area lesehan di pusat kota.',
			),
			'idea'  => $en ? 'Activity ideas: read for 45 minutes without your phone, write three things you noticed today, or walk the mangrove boardwalk in the morning.' : 'Ide aktivitas: baca 45 menit tanpa HP, tulis tiga hal yang kamu lihat hari ini, atau susuri jalur kayu mangrove di pagi hari.',
		),
		'bored'       => array(
			'h'     => $en ? 'Bored: you need something fun' : 'Bored: butuh yang seru',
			'p'     => $en
				? 'For days when routine feels flat. Go somewhere with things to discover: aesthetic bookstores, thrift and vintage shops, markets, or plain window shopping.'
				: 'Untuk hari ketika rutinitas terasa datar. Datangi tempat yang penuh hal untuk ditemukan: bookstore aesthetic, tempat thrifting dan toko vintage, pasar, atau window shopping.',
			'spots' => array(
				'uranus'      => $en ? 'discount books and stationery, with a door straight into Libreria.' : 'buku diskon dan alat tulis, ada pintu tembus ke Libreria.',
				'cantolan'    => $en ? 'two floors of curated thrift for men, women, and kids.' : 'dua lantai thrift terkurasi untuk pria, wanita, dan anak.',
				'secondorder' => $en ? 'mid-range brands below market price.' : 'merek kelas menengah di bawah harga pasar.',
			),
			'idea'  => $en ? 'Activity ideas: find one book by an author you have never heard of, try a styling challenge with a fixed budget, or window shop along Jalan Tunjungan.' : 'Ide aktivitas: cari satu buku dari penulis yang belum kamu kenal, coba styling challenge dengan batas budget, atau window shopping di Jalan Tunjungan.',
		),
		'lonely'      => array(
			'h'     => $en ? 'Lonely / Me Time: time for yourself' : 'Lonely / Me Time: waktu buat diri sendiri',
			'p'     => $en
				? 'Being alone can feel good when it is on purpose. Try activities made for one: a reading date, journaling time, a solo café date, or a small picnic.'
				: 'Sendirian bisa terasa menyenangkan kalau disengaja. Coba kegiatan yang memang enak dilakukan sendiri: reading date, journaling time, solo café date, atau piknik kecil.',
			'spots' => array(
				'kawan-seduh' => $en ? 'warm lights and a calmer outdoor area.' : 'lampu hangat dan area luar yang lebih tenang.',
				'calibre'     => $en ? 'a cosy roaster for long sits with a journal.' : 'roaster hangat untuk duduk lama sambil journaling.',
				'blue-doors'  => $en ? 'colonial architecture and early breakfasts from 06:00.' : 'arsitektur kolonial dan sarapan mulai pukul 06.00.',
			),
			'idea'  => $en ? 'Activity ideas: order one menu item you have never tried, write a letter to yourself, or take a small picnic to Taman Harmoni.' : 'Ide aktivitas: pesan satu menu yang belum pernah kamu coba, tulis surat untuk dirimu sendiri, atau bawa bekal piknik kecil ke Taman Harmoni.',
		),
		'creative'    => array(
			'h'     => $en ? 'Creative: you want to make something' : 'Creative: pengin berkarya',
			'p'     => $en
				? 'For days when your head is full of ideas, or when you want to find some. Try a sketchwalk, street photography, art spaces, workshops, or museums.'
				: 'Untuk hari ketika kepala penuh ide, atau justru sedang mencari ide. Coba area sketchwalk, street photography, ruang kesenian, workshop, atau museum.',
			'spots' => array(
				'museum' => $en ? 'history in the morning and a monument to sketch.' : 'sejarah di pagi hari dan monumen untuk disketsa.',
				'orasis' => $en ? 'contemporary art with hands-on activities (reservation required).' : 'seni kontemporer dengan aktivitas untuk pengunjung (wajib reservasi).',
				'uycc'   => $en ? 'fine art and installations above a café.' : 'seni rupa dan instalasi di atas kafe.',
			),
			'idea'  => $en ? 'Activity ideas: do three 10-minute sketches at Tugu Pahlawan, pick one theme for street photography in Kota Lama, or choose one favourite artwork and write why.' : 'Ide aktivitas: buat tiga sketsa cepat 10 menit di Tugu Pahlawan, pilih satu tema street photography di Kota Lama, atau pilih satu karya favorit lalu tulis alasannya.',
		),
		'fresh'       => array(
			'h'     => $en ? 'Need Fresh Air: get outside' : 'Need Fresh Air: butuh udara segar',
			'p'     => $en
				? 'For days spent too long indoors. Get in touch with nature: parks and open spaces made for morning or late-afternoon walks.'
				: 'Untuk hari ketika terlalu lama di dalam ruangan. Cari kegiatan yang bersentuhan dengan alam: taman dan ruang terbuka yang cocok untuk jalan pagi atau sore.',
			'spots' => array(
				'bungkul'  => $en ? 'shady trees, a jogging track, and food stalls.' : 'rindang, ada jalur jogging dan kuliner.',
				'harmoni'  => $en ? 'flower gardens and a bamboo forest on a former landfill.' : 'taman bunga dan hutan bambu di bekas TPA.',
				'mangrove' => $en ? 'boardwalks and boat rides, open until 16:00.' : 'jalur kayu dan perahu, buka sampai 16.00.',
			),
			'idea'  => $en ? 'Activity ideas: leave before the heat (before 08:00), bring a hat and water, and carry an umbrella in the rainy season.' : 'Ide aktivitas: berangkat sebelum panas (sebelum pukul 08.00), bawa topi dan air minum, dan siapkan payung di musim hujan.',
		),
	);

	$asks = array(
		'overwhelmed' => $en ? 'I feel overwhelmed and need a quiet place' : 'Aku lagi overwhelmed, butuh tempat tenang',
		'bored'       => $en ? 'I\'m bored, any fun ideas?' : 'Aku lagi bosan, ada ide seru?',
		'lonely'      => $en ? 'I want some me time alone, where should I go?' : 'Pengin me time sendirian, enaknya ke mana?',
		'creative'    => $en ? 'I feel creative, where should I go?' : 'Lagi pengin kreatif, cocoknya ke mana?',
		'fresh'       => $en ? 'I need fresh air, any nice parks?' : 'Butuh udara segar, ada taman yang enak?',
	);

	$meta = array(
		'overwhelmed' => array( 'phone', '#c9b8ff', 'Overwhelmed' ),
		'bored'       => array( 'vinyl', '#ffd23f', 'Bored' ),
		'lonely'      => array( 'journal', '#ff8fb3', 'Lonely / Me Time' ),
		'creative'    => array( 'palette', '#ff7a3d', 'Creative' ),
		'fresh'       => array( 'leaf', '#7be0a4', 'Need Fresh Air' ),
	);

	$jump = '';
	foreach ( $meta as $slug => $m ) {
		$jump .= '<li><a href="#' . $slug . '" style="--me-c:' . $m[1] . '"><span data-sticker="' . $m[0] . '" aria-hidden="true"></span>' . $m[2] . '</a></li>';
	}
	$out = b_section( 'me-section me-sec-green me-about-hero me-page-hero',
		b_p( 'Mood Guide', 'me-kicker' )
		. b_h( $en ? 'How are you feeling today?' : 'Lagi ngerasa apa hari ini?', 1, 'me-title me-about-title' )
		. b_p( $en
			? 'Spots grouped by what you need right now. Each mood has three main spots, activity ideas, and a shortcut to ask Escape Buddy, our chatbot, for a plan that fits your budget and area.'
			: 'Spot dikelompokkan berdasarkan kebutuhanmu saat ini. Tiap mood punya tiga spot utama, ide aktivitas, dan jalan pintas untuk bertanya ke Teman Kabur, chatbot kami, supaya rencananya pas dengan budget dan daerahmu.', 'me-lede' )
		. b_html( '<ul class="me-mood-jump">' . $jump . '</ul>' )
	);

	$n = 0;
	foreach ( $guide as $slug => $g ) {
		$n++;
		$spots = '';
		$i     = 0;
		foreach ( $g['spots'] as $key => $why ) {
			$i++;
			$spots .= '<li><a href="{{SPOT:' . $key . '}}"><span class="me-about-num">' . $i . '</span><span><strong>{{NAME:' . $key . '}}</strong><span>' . $why . '</span></span><span class="me-mg-arrow" aria-hidden="true">→</span></a></li>';
		}
		$parts = explode( ': ', $g['h'], 2 );
		$idea  = ucfirst( preg_replace( '/^(Ide aktivitas|Activity ideas): /', '', $g['idea'] ) );
		$html  = '<div class="me-mg">'
			. '<div class="me-mg-intro">'
			. '<span class="me-mg-art" data-sticker="' . $meta[ $slug ][0] . '" aria-hidden="true"></span>'
			. '<p class="me-mg-step">' . sprintf( '%02d', $n ) . ' / 05</p>'
			. '<h2 class="me-mg-title">' . $parts[0] . '</h2>'
			. '<p class="me-mg-need">' . $parts[1] . '</p>'
			. '<p>' . $g['p'] . '</p>'
			. '</div>'
			. '<div class="me-mg-side">'
			. '<h3>' . ( $en ? 'Main spots' : 'Spot utama' ) . '</h3>'
			. '<ol class="me-mg-spots">' . $spots . '</ol>'
			. '<div class="me-mg-idea"><h3>' . ( $en ? 'Activity ideas' : 'Ide aktivitas' ) . '</h3><p>' . $idea . '</p></div>'
			. '<p class="me-mood-actions"><a class="me-btn me-btn--small" href="{{URL:spots}}?mood=' . $slug . '">' . ( $en ? 'Filter spots by this mood' : 'Saring spot dengan mood ini' ) . '</a> <button type="button" class="me-link-btn" data-open-chat="' . esc_attr( $asks[ $slug ] ) . '">' . ( $en ? 'Ask Escape Buddy →' : 'Tanya Teman Kabur →' ) . '</button></p>'
			. '</div></div>';
		$out .= b_section( 'me-section me-mg-sec me-mood-' . $slug, b_html( $html ), $slug );
	}
	return $out;
}

/* =========================================================
 * Ide aktivitas (18 ide + rute + tips)
 * ======================================================= */
function me_ideas( $L ) {
	$en = 'en' === $L;
	$rows_id = array(
		array( 'Reading date', 'Libreria, The Library', 'Saling memilihkan buku, baca 45 menit, lalu bertukar cerita', 'Rp25–75 ribu', 'calm', 'book' ),
		array( 'Solo café date', 'Kawan Seduh, Blue Doors', 'Simpan HP dan nikmati satu menu baru', 'Rp30–100 ribu', 'calm', 'coffee' ),
		array( 'Sketchwalk', 'Tugu Pahlawan, Taman Bungkul', 'Buat tiga sketsa cepat, masing-masing 10 menit', 'Rp0–30 ribu', 'city', 'pencil' ),
		array( 'Journaling', 'Calibre, Perpustakaan Kota', 'Tulis tiga hal yang kamu lihat hari ini', 'Rp0–90 ribu', 'calm', 'journal' ),
		array( 'Thrifting', 'Cantolan Kastok, Secondorder', 'Tentukan batas belanja sebelum masuk', 'Rp50–250 ribu', 'hunt', 'shirt' ),
		array( 'Piknik', 'Taman Harmoni', 'Bawa alas dan bekal, bawa pulang sampahnya', 'Rp20–60 ribu', 'nature', 'daisy' ),
		array( 'Street photography', 'Jalan Tunjungan, Kota Lama', 'Pilih satu tema; minta izin sebelum memotret orang', 'Gratis', 'city', 'camera' ),
		array( 'Bookstore hopping', 'Uranus, lalu Libreria', 'Cari satu buku dari penulis yang belum kamu kenal', 'Rp30–200 ribu', 'hunt', 'vinyl' ),
		array( 'Window shopping', 'Jalan Tunjungan, Tunjungan Plaza', 'Jalan santai tanpa target belanja', 'Gratis', 'city', 'heart' ),
		array( 'Walking tour', 'Kota Lama (zona Eropa dan Pecinan)', 'Jalan mandiri, atau ikut BersukaRia Walk / Roodebrug', 'Gratis; tur berpemandu cek tarif', 'city', 'monument' ),
		array( 'Museum hopping', 'Museum Sepuluh Nopember, lalu UYCC', 'Sejarah di pagi hari, seni di sore hari', 'Rp30–60 ribu', 'art', 'ticket' ),
		array( 'Coffee shop hopping', 'Calibre, lalu Blue Doors', 'Pesan ukuran kecil di tiap tempat', 'Rp80–190 ribu', 'hunt', 'coffee' ),
		array( 'Sunset hunting', 'Alun-alun Surabaya, Jalan Tunjungan', 'Datang pukul 17.00 dan tunggu lampu kota menyala', 'Gratis', 'city', 'sun' ),
		array( 'Art exploration', 'Orasis, UYCC', 'Pilih satu karya favorit dan tulis alasannya', 'Rp25–140 ribu', 'art', 'palette' ),
		array( 'Solo date', 'Orasis atau Perpustakaan Kota, lalu kafe', 'Susun setengah hari sesuai suasana hati', 'Rp30–200 ribu', 'calm', 'smiley' ),
		array( 'Workshop keramik', 'Sanggoe Pottery Studio, Jl. Bratang Binangun I No.57', 'Reservasi dulu; tanyakan lama pembakaran. Buka 10.00–16.00 menurut Google Maps', 'Belum ditemukan', 'art', 'sparkle' ),
		array( 'Jogging dan jalan pagi', 'Taman Bungkul, Kebun Raya Mangrove', 'Berangkat sebelum panas', 'Rp0–5 ribu', 'nature', 'tree' ),
		array( 'Wisata alam dan perahu', 'Kebun Raya Mangrove', 'Susur mangrove di pagi hari', 'Sekitar Rp25 ribu', 'nature', 'leaf' ),
	);
	$rows_en = array(
		array( 'Reading date', 'Libreria, The Library', 'Pick books for each other, read for 45 minutes, then swap stories', 'IDR 25–75k', 'calm', 'book' ),
		array( 'Solo café date', 'Kawan Seduh, Blue Doors', 'Put your phone away and try one new menu item', 'IDR 30–100k', 'calm', 'coffee' ),
		array( 'Sketchwalk', 'Tugu Pahlawan, Taman Bungkul', 'Do three quick sketches, 10 minutes each', 'IDR 0–30k', 'city', 'pencil' ),
		array( 'Journaling', 'Calibre, Surabaya City Library', 'Write down three things you noticed today', 'IDR 0–90k', 'calm', 'journal' ),
		array( 'Thrifting', 'Cantolan Kastok, Secondorder', 'Set a spending limit before you walk in', 'IDR 50–250k', 'hunt', 'shirt' ),
		array( 'Picnic', 'Taman Harmoni', 'Bring a mat and snacks, take your rubbish home', 'IDR 20–60k', 'nature', 'daisy' ),
		array( 'Street photography', 'Jalan Tunjungan, Kota Lama', 'Pick one theme; ask before photographing people', 'Free', 'city', 'camera' ),
		array( 'Bookstore hopping', 'Uranus, then Libreria', 'Find one book by an author you do not know yet', 'IDR 30–200k', 'hunt', 'vinyl' ),
		array( 'Window shopping', 'Jalan Tunjungan, Tunjungan Plaza', 'Stroll with no shopping goal', 'Free', 'city', 'heart' ),
		array( 'Walking tour', 'Kota Lama (European and Chinatown zones)', 'Explore on your own, or join BersukaRia Walk / Roodebrug', 'Free; check guided tour prices', 'city', 'monument' ),
		array( 'Museum hopping', 'Ten November Museum, then UYCC', 'History in the morning, art in the afternoon', 'IDR 30–60k', 'art', 'ticket' ),
		array( 'Coffee shop hopping', 'Calibre, then Blue Doors', 'Order a small size at each place', 'IDR 80–190k', 'hunt', 'coffee' ),
		array( 'Sunset hunting', 'Alun-alun Surabaya, Jalan Tunjungan', 'Arrive at 17:00 and wait for the city lights', 'Free', 'city', 'sun' ),
		array( 'Art exploration', 'Orasis, UYCC', 'Pick one favourite artwork and write why', 'IDR 25–140k', 'art', 'palette' ),
		array( 'Solo date', 'Orasis or the City Library, then a café', 'Plan half a day around your mood', 'IDR 30–200k', 'calm', 'smiley' ),
		array( 'Pottery workshop', 'Sanggoe Pottery Studio, Jl. Bratang Binangun I No.57', 'Book ahead; ask how long firing takes. Open 10:00–16:00 according to Google Maps', 'Not found yet', 'art', 'sparkle' ),
		array( 'Jogging and morning walks', 'Taman Bungkul, Gunung Anyar Mangrove Garden', 'Head out before it gets hot', 'IDR 0–5k', 'nature', 'tree' ),
		array( 'Nature and boat ride', 'Gunung Anyar Mangrove Garden', 'Cruise through the mangroves in the morning', 'About IDR 25k', 'nature', 'leaf' ),
	);

	$rows = $en ? $rows_en : $rows_id;
	$cats  = array(
		'calm'   => array( $en ? 'Slow &amp; quiet' : 'Santai &amp; tenang', '#c9b8ff' ),
		'city'   => array( $en ? 'Explore the city' : 'Jelajah kota', '#ffd23f' ),
		'hunt'   => array( $en ? 'Hunting &amp; hopping' : 'Berburu &amp; hopping', '#ff8fb3' ),
		'art'    => array( $en ? 'Art &amp; history' : 'Seni &amp; sejarah', '#ff9a5c' ),
		'nature' => array( $en ? 'Nature &amp; movement' : 'Alam &amp; gerak', '#7be0a4' ),
	);

	/* 1. Pembuka */
	$hero = b_section( 'me-section me-sec-green me-about-hero me-page-hero',
		b_html( '<span class="me-about-float me-about-float--a" data-sticker="camera" aria-hidden="true"></span><span class="me-about-float me-about-float--b" data-sticker="book" aria-hidden="true"></span><span class="me-about-float me-about-float--c" data-sticker="daisy" aria-hidden="true"></span>' )
		. b_p( $en ? 'Activity ideas' : 'Ide aktivitas', 'me-kicker' )
		. b_h( $en ? '18 ways to escape the screen for a while.' : '18 cara kabur sebentar dari layar.', 1, 'me-title me-about-title' )
		. b_p( $en
			? 'Small activities to fill a 2–4 hour escape in Surabaya, each with a place to go and a simple way to enjoy it. Costs are estimates per person and do not include transport.'
			: 'Aktivitas kecil untuk mengisi micro escape 2–4 jam di Surabaya, lengkap dengan tempat dan cara menikmatinya. Biaya adalah estimasi per orang, belum termasuk transportasi.', 'me-lede' )
		. b_html( '<div class="me-page-hero-btns"><a class="me-btn me-btn--sun" href="#ide">' . ( $en ? 'See the ideas' : 'Lihat idenya' ) . '</a><a class="me-btn" href="#rute">' . ( $en ? 'Routes by budget' : 'Rute sesuai budget' ) . '</a></div>' )
	);

	/* 2. Kartu aktivitas + filter kategori */
	$chips = '<button type="button" class="me-chip" data-idea-cat="all" aria-pressed="true">' . ( $en ? 'All' : 'Semua' ) . ' <span>18</span></button>';
	$count = array_count_values( array_map( function ( $r ) { return $r[4]; }, $rows ) );
	foreach ( $cats as $k => $c ) {
		$chips .= '<button type="button" class="me-chip" data-idea-cat="' . $k . '" aria-pressed="false" style="--me-c:' . $c[1] . '"><i aria-hidden="true"></i>' . $c[0] . ' <span>' . $count[ $k ] . '</span></button>';
	}
	$free  = $en ? 'Free' : 'Gratis';
	$cards = '';
	foreach ( $rows as $r ) {
		$is_free = 0 === strpos( $r[3], $free );
		$cards  .= '<li class="me-idea" data-cat="' . $r[4] . '" style="--me-c:' . $cats[ $r[4] ][1] . '">'
			. '<span class="me-idea-art" data-sticker="' . $r[5] . '" aria-hidden="true"></span>'
			. '<span class="me-idea-price' . ( $is_free ? ' is-free' : '' ) . '">' . $r[3] . '</span>'
			. '<span class="me-idea-cat">' . $cats[ $r[4] ][0] . '</span>'
			. '<h3>' . $r[0] . '</h3>'
			. '<p class="me-idea-where"><span>' . ( $en ? 'Where' : 'Di mana' ) . '</span>' . $r[1] . '</p>'
			. '<p class="me-idea-how"><span>' . ( $en ? 'How' : 'Caranya' ) . '</span>' . $r[2] . '</p>'
			. '</li>';
	}
	$ideas = b_section( 'me-section me-sec-cream',
		b_p( $en ? 'Pick one' : 'Pilih satu', 'me-kicker' )
		. b_h( $en ? 'What do you feel like doing?' : 'Lagi pengin ngapain?', 2, 'me-title' )
		. b_html( '<div class="me-idea-filter" role="group" aria-label="' . ( $en ? 'Filter by category' : 'Saring kategori' ) . '">' . $chips . '</div><ul class="me-ideas" data-me-ideas>' . $cards . '</ul>' ),
		'ide'
	);

	/* 3. Rute sehari */
	$routes = $en
		? array(
			array( 'Thrifty', 'IDR 20–50k', array( 'Taman Bungkul', 'Surabaya City Library', 'Alun-alun Surabaya at dusk' ) ),
			array( 'Medium', 'IDR 90–200k', array( 'Ten November Museum', 'Libreria Eatery &amp; Uranus Bookstore', 'UYCC Art Gallery' ) ),
			array( 'Relaxed', 'IDR 200–300k', array( 'Blue Doors', 'Orasis Art Space', 'The Library' ) ),
		)
		: array(
			array( 'Hemat', 'Rp20–50 ribu', array( 'Taman Bungkul', 'Perpustakaan Kota', 'Alun-alun Surabaya saat senja' ) ),
			array( 'Sedang', 'Rp90–200 ribu', array( 'Museum Sepuluh Nopember', 'Libreria Eatery &amp; Toko Buku Uranus', 'UYCC Art Gallery' ) ),
			array( 'Longgar', 'Rp200–300 ribu', array( 'Blue Doors', 'Orasis Art Space', 'The Library' ) ),
		);
	$times = $en ? array( 'Morning', 'Midday', 'Afternoon' ) : array( 'Pagi', 'Siang', 'Sore' );
	$rt    = '';
	foreach ( $routes as $r ) {
		$stops = '';
		foreach ( $r[2] as $i => $st ) {
			$stops .= '<li><span>' . $times[ $i ] . '</span>' . $st . '</li>';
		}
		$rt .= '<li class="me-route-card"><div class="me-route-top"><h3>' . $r[0] . '</h3><strong>' . $r[1] . '</strong></div><ol>' . $stops . '</ol></li>';
	}
	$route = b_section( 'me-section me-sec-sun',
		b_p( $en ? 'One-day routes' : 'Rute sehari', 'me-kicker' )
		. b_h( $en ? 'Three routes, three budgets' : 'Tiga rute, tiga budget', 2, 'me-title' )
		. b_p( $en ? 'Estimated total per person, not including transport.' : 'Perkiraan total per orang, belum termasuk transportasi.', 'me-lede' )
		. b_html( '<ul class="me-route-cards">' . $rt . '</ul>' ),
		'rute'
	);

	/* 4. Tips */
	$tips = $en
		? array(
			array( 'sun', 'Go in the morning or late afternoon: midday in Surabaya is very hot.' ),
			array( 'leaf', 'Carry an umbrella in the rainy season, and pick indoor spots (cafés, the library, museums, galleries) when it rains.' ),
			array( 'phone', 'Switch your phone to airplane mode for the whole escape; take one photo at the end if you want a memory.' ),
			array( 'ticket', 'Check opening hours before you go: the Ten November Museum and Orasis are closed on Mondays, and Orasis requires a reservation.' ),
			array( 'tree', 'Bring a refillable water bottle and take your rubbish home.' ),
			array( 'shirt', 'At thrift shops, check seams, stains, and zips, and only buy through official accounts.' ),
			array( 'monument', 'Walking tours in Kota Lama are mentioned in Suara Surabaya&#8217;s coverage of the old town revitalisation.' ),
		)
		: array(
			array( 'sun', 'Pergi pagi atau sore: siang hari Surabaya sangat terik.' ),
			array( 'leaf', 'Bawa payung saat musim hujan, dan pilih spot indoor (kafe, perpustakaan, museum, galeri) kalau hujan.' ),
			array( 'phone', 'Nyalakan mode pesawat selama micro escape; ambil satu foto di akhir kalau ingin kenang-kenangan.' ),
			array( 'ticket', 'Cek jam buka sebelum berangkat: Museum Sepuluh Nopember dan Orasis tutup hari Senin, dan Orasis wajib reservasi.' ),
			array( 'tree', 'Bawa botol minum isi ulang dan bawa pulang sampahmu.' ),
			array( 'shirt', 'Di thrift shop, cek jahitan, noda, dan ritsleting, dan bertransaksi hanya lewat akun resmi.' ),
			array( 'monument', 'Penyelenggara walking tour Kota Lama disebut dalam liputan Suara Surabaya tentang revitalisasi Kota Lama.' ),
		);
	$tp = '';
	foreach ( $tips as $t ) {
		$tp .= '<li><span class="me-tip-art" data-sticker="' . $t[0] . '" aria-hidden="true"></span><p>' . $t[1] . '</p></li>';
	}
	$tip = b_section( 'me-section me-sec-green',
		b_p( $en ? 'Before you go' : 'Sebelum berangkat', 'me-kicker' )
		. b_h( $en ? 'Tips for a micro escape in Surabaya' : 'Tips micro escape di Surabaya', 2, 'me-title' )
		. b_html( '<ul class="me-tips">' . $tp . '</ul>'
			. '<div class="me-page-cta"><p>' . ( $en ? 'Still not sure which one to pick?' : 'Masih bingung pilih yang mana?' ) . '</p><button type="button" class="me-btn me-btn--sun" data-open-chat="">' . ( $en ? 'Ask Escape Buddy' : 'Tanya Teman Kabur' ) . '</button></div>' )
	);

	return $hero . $ideas . $route . $tip;
}

/* =========================================================
 * Semua spot, Tentang, Kirim Spot
 * ======================================================= */
function me_spots_page( $L ) {
	$en = 'en' === $L;
	return b_section( 'me-section me-sec-green me-about-hero me-page-hero',
		b_html( '<span class="me-about-float me-about-float--a" data-sticker="pin" aria-hidden="true"></span><span class="me-about-float me-about-float--b" data-sticker="coffee" aria-hidden="true"></span><span class="me-about-float me-about-float--c" data-sticker="tree" aria-hidden="true"></span>' )
		. b_p( $en ? 'All spots' : 'Semua spot', 'me-kicker' )
		. b_h( $en ? '15 places to escape to in Surabaya.' : '15 tempat buat kabur sebentar di Surabaya.', 1, 'me-title me-about-title' )
		. b_p( $en
			? 'All 15 spots in one place. Filter by mood, budget, and area, then open a spot for its address, opening hours, facilities, and map.'
			: 'Semua 15 spot dalam satu tempat. Saring berdasarkan mood, budget, dan area, lalu buka spotnya untuk melihat alamat, jam buka, fasilitas, dan peta.', 'me-lede' )
	)
	. b_section( 'me-section me-sec-cream me-spots-sec', b_shortcode( '[me_spots]' ), 'spot' )
	. b_section( 'me-section me-about-end me-page-end',
		b_html( '<div class="me-about-cta"><h2 class="me-title me-diecut">' . ( $en ? 'Know a spot we missed?' : 'Tahu spot yang belum ada?' ) . '</h2><p>' . ( $en ? 'Share it with us, or let Escape Buddy pick one for you.' : 'Bagikan ke kami, atau biar Teman Kabur yang pilihkan untukmu.' ) . '</p><div class="me-about-cta-btns"><a class="me-btn me-btn--sun" href="{{URL:submit}}">' . ( $en ? 'Submit a spot' : 'Kirim spot' ) . '</a><button type="button" class="me-btn" data-open-chat="">' . ( $en ? 'Ask Escape Buddy' : 'Tanya Teman Kabur' ) . '</button></div></div>' )
	);
}

function me_about( $L ) {
	$en = 'en' === $L;
	$t  = $en ? array(
		'kicker'   => 'About Micro Escape',
		'title'    => 'You don&#8217;t need a long holiday.',
		'lede'     => 'Two to four hours in the right place is enough to rest from the screen, as long as the place fits how you feel. That is the whole idea behind Micro Escape Surabaya.',
		'stats'    => array( array( '15', 'curated spots' ), array( '5', 'moods' ), array( '2–4', 'hours per escape' ), array( 'Rp0', 'cheapest escape' ) ),
		'why_k'    => 'Why we made this',
		'why_h'    => 'Weekends kept disappearing into our phones.',
		'why_p'    => array(
			'Many of us spend hours a day scrolling, even on our days off. Planning a trip feels like too much effort, so we stay home and scroll some more.',
			'Micro Escape lowers the bar: one spot, one small activity, a few hours. No itinerary, no big budget, just a reason to step outside.',
		),
		'rule_h'   => 'Our small rule',
		'rule'     => array( 'Airplane mode on.', 'One activity, done slowly.', 'Go home with a lighter head.' ),
		'goal_k'   => 'Our goals',
		'goal_h'   => 'Three things we care about',
		'goals'    => array(
			array( 'Easy to reach', 'Fun, affordable activities outside your usual routine, all within Surabaya.' ),
			array( 'Personal, not generic', 'Spots are matched to your mood, so suggestions feel like they were picked for you.' ),
			array( 'Less screen, more doing', 'Small, concrete activities: read for 45 minutes, sketch for 10, walk in the morning.' ),
		),
		'who_k'    => 'Who it is for',
		'who_h'    => 'Made for people who need a short break',
		'who'      => array(
			array( 'headphones', 'Students &amp; young workers', 'Busy weeks, short breaks. You want something nearby that fits a free afternoon.' ),
			array( 'pin', 'Newcomers', 'New to Surabaya and not sure where to start? These spots are a gentle way to get to know the city.' ),
			array( 'camera', 'Visitors', 'Looking for local places beyond the usual tourist list, from bookstores to mangrove trails.' ),
		),
		'how_k'    => 'How we curate',
		'how_h'    => 'Every spot is checked before it goes up',
		'how'      => array(
			array( 'Research', 'We gather details from several sources, not just one.' ),
			array( 'Cross-check', 'Address, opening hours, and prices are compared between sources.' ),
			array( 'Mark it', 'Anything that is an estimate or still needs checking is labelled as such.' ),
		),
		'src_l'    => 'Our sources',
		'src'      => array( 'Google Maps', 'Official accounts', 'Suara Surabaya', 'ANTARA', 'What&#8217;s New Indonesia', 'Visitor reviews' ),
		'feat_k'   => 'What&#8217;s inside',
		'feat_h'   => 'Everything on this site',
		'feats'    => array(
			array( 'smiley', 'Mood Guide', 'Five moods, each with matching spots.', 'mood', 'Open Mood Guide' ),
			array( 'pin', 'Spot filter', 'Narrow the list by mood, budget, and area.', 'spots', 'Browse spots' ),
			array( 'tree', 'Interactive map', 'Every spot on an embedded Google Map.', 'home', 'See the map' ),
			array( 'phone', 'Escape Buddy', 'A chatbot that searches this site&#8217;s content and suggests a plan for your mood, budget, area, and time.', '', 'Ask Escape Buddy' ),
			array( 'heart', 'Submit a Spot', 'Share a secret spot of your own with us.', 'submit', 'Submit a spot' ),
		),
		'cta_h'    => 'Ready to escape a little?',
		'cta_p'    => 'Pick a mood, or let Escape Buddy suggest a plan.',
		'cta_a'    => 'Pick your mood',
		'cta_b'    => 'Ask Escape Buddy',
		'credit_h' => 'Credits',
		'credits'  => array(
			array( 'Spot data', 'Micro Escape team research' ),
			array( 'Maps', 'Google Maps' ),
			array( 'Stickers', 'Drawn in SVG for this site' ),
		),
		'note'     => 'Micro Escape Surabaya is an independent guide and is not affiliated with any of the places listed.',
	) : array(
		'kicker'   => 'Tentang Micro Escape',
		'title'    => 'Kamu nggak butuh liburan panjang.',
		'lede'     => 'Dua sampai empat jam di tempat yang tepat sudah cukup buat rehat dari layar, asal tempatnya cocok sama perasaanmu. Itu inti dari Micro Escape Surabaya.',
		'stats'    => array( array( '15', 'spot pilihan' ), array( '5', 'mood' ), array( '2–4', 'jam per escape' ), array( 'Rp0', 'escape termurah' ) ),
		'why_k'    => 'Kenapa kami bikin ini',
		'why_h'    => 'Akhir pekan sering habis di layar HP.',
		'why_p'    => array(
			'Banyak dari kita menghabiskan berjam-jam sehari untuk scroll, bahkan saat libur. Merencanakan jalan-jalan terasa ribet, jadi akhirnya di rumah dan scroll lagi.',
			'Micro Escape bikin semuanya lebih ringan: satu spot, satu aktivitas kecil, beberapa jam. Tanpa itinerary, tanpa budget besar, cukup alasan untuk keluar sebentar.',
		),
		'rule_h'   => 'Aturan kecil kami',
		'rule'     => array( 'Mode pesawat nyala.', 'Satu aktivitas, pelan-pelan.', 'Pulang dengan kepala lebih ringan.' ),
		'goal_k'   => 'Tujuan kami',
		'goal_h'   => 'Tiga hal yang kami pegang',
		'goals'    => array(
			array( 'Mudah dijangkau', 'Aktivitas seru dan terjangkau di luar rutinitas, semuanya di Surabaya.' ),
			array( 'Personal, bukan sekadar daftar', 'Spot dicocokkan dengan mood, jadi rekomendasinya terasa dipilih untukmu.' ),
			array( 'Kurangi layar, perbanyak aksi', 'Aktivitas kecil yang konkret: baca 45 menit, sketsa 10 menit, jalan pagi.' ),
		),
		'who_k'    => 'Untuk siapa',
		'who_h'    => 'Dibuat untuk yang butuh jeda singkat',
		'who'      => array(
			array( 'headphones', 'Mahasiswa &amp; pekerja muda', 'Minggu yang padat, jeda yang singkat. Kamu butuh tempat dekat yang pas untuk satu sore kosong.' ),
			array( 'pin', 'Pendatang baru', 'Baru di Surabaya dan bingung mulai dari mana? Spot-spot ini cara santai untuk kenalan dengan kota.' ),
			array( 'camera', 'Wisatawan', 'Cari tempat lokal di luar daftar wisata biasa, dari toko buku sampai jalur mangrove.' ),
		),
		'how_k'    => 'Cara kami mengkurasi',
		'how_h'    => 'Setiap spot dicek sebelum tayang',
		'how'      => array(
			array( 'Riset', 'Detail spot dikumpulkan dari beberapa sumber, bukan cuma satu.' ),
			array( 'Cek silang', 'Alamat, jam buka, dan harga dibandingkan antarsumber.' ),
			array( 'Beri tanda', 'Info yang masih estimasi atau perlu dicek ulang diberi keterangan.' ),
		),
		'src_l'    => 'Sumber kami',
		'src'      => array( 'Google Maps', 'Akun resmi', 'Suara Surabaya', 'ANTARA', 'What&#8217;s New Indonesia', 'Ulasan pengunjung' ),
		'feat_k'   => 'Isi website',
		'feat_h'   => 'Apa saja yang ada di sini',
		'feats'    => array(
			array( 'smiley', 'Mood Guide', 'Lima mood, masing-masing dengan spot yang cocok.', 'mood', 'Buka Mood Guide' ),
			array( 'pin', 'Filter spot', 'Saring daftar berdasarkan mood, budget, dan area.', 'spots', 'Lihat semua spot' ),
			array( 'tree', 'Peta interaktif', 'Semua spot di embed Google Maps.', 'home', 'Lihat peta' ),
			array( 'phone', 'Teman Kabur', 'Chatbot yang mencari dari konten website ini lalu menyusun rencana sesuai mood, budget, area, dan waktumu.', '', 'Tanya Teman Kabur' ),
			array( 'heart', 'Kirim Spot', 'Bagikan spot rahasiamu ke kami.', 'submit', 'Kirim spot' ),
		),
		'cta_h'    => 'Siap kabur sebentar?',
		'cta_p'    => 'Pilih mood-mu, atau biar Teman Kabur yang kasih rencana.',
		'cta_a'    => 'Pilih mood-mu',
		'cta_b'    => 'Tanya Teman Kabur',
		'credit_h' => 'Kredit',
		'credits'  => array(
			array( 'Data spot', 'Riset tim Micro Escape' ),
			array( 'Peta', 'Google Maps' ),
			array( 'Stiker', 'Digambar dalam SVG khusus untuk website ini' ),
		),
		'note'     => 'Micro Escape Surabaya adalah panduan independen dan tidak berafiliasi dengan tempat-tempat yang tercantum.',
	);

	/* 1. Pembuka */
	$stats = '';
	foreach ( $t['stats'] as $i => $st ) {
		$stats .= '<li style="--i:' . $i . '"><strong>' . $st[0] . '</strong><span>' . $st[1] . '</span></li>';
	}
	$hero = b_section( 'me-section me-sec-green me-about-hero',
		b_html( '<span class="me-about-float me-about-float--a" data-sticker="phone" aria-hidden="true"></span><span class="me-about-float me-about-float--b" data-sticker="coffee" aria-hidden="true"></span><span class="me-about-float me-about-float--c" data-sticker="leaf" aria-hidden="true"></span>' )
		. b_p( $t['kicker'], 'me-kicker' )
		. b_h( $t['title'], 1, 'me-title me-about-title' )
		. b_p( $t['lede'], 'me-lede' )
		. b_html( '<ul class="me-about-stats">' . $stats . '</ul>' )
	);

	/* 2. Cerita + aturan kecil */
	$rule = '';
	foreach ( $t['rule'] as $r ) {
		$rule .= '<li>' . $r . '</li>';
	}
	$why = b_section( 'me-section me-sec-cream',
		b_html( '<div class="me-about-story"><div><p class="me-kicker">' . $t['why_k'] . '</p><h2 class="me-title">' . $t['why_h'] . '</h2><p class="me-about-big">' . $t['why_p'][0] . '</p><p>' . $t['why_p'][1] . '</p></div>'
			. '<aside class="me-about-rule"><span class="me-about-rule-pin" data-sticker="sparkle" aria-hidden="true"></span><h3>' . $t['rule_h'] . '</h3><ol>' . $rule . '</ol></aside></div>' )
	);

	/* 3. Tujuan */
	$goals = '';
	foreach ( $t['goals'] as $i => $g ) {
		$goals .= '<li><span class="me-about-num">' . sprintf( '%02d', $i + 1 ) . '</span><h3>' . $g[0] . '</h3><p>' . $g[1] . '</p></li>';
	}
	$goal = b_section( 'me-section me-sec-sun',
		b_p( $t['goal_k'], 'me-kicker' )
		. b_h( $t['goal_h'], 2, 'me-title' )
		. b_html( '<ol class="me-about-goals">' . $goals . '</ol>' )
	);

	/* 4. Untuk siapa */
	$who = '';
	foreach ( $t['who'] as $w ) {
		$who .= '<li><span class="me-about-who-art" data-sticker="' . $w[0] . '" aria-hidden="true"></span><h3>' . $w[1] . '</h3><p>' . $w[2] . '</p></li>';
	}
	$whos = b_section( 'me-section me-sec-cream',
		b_p( $t['who_k'], 'me-kicker' )
		. b_h( $t['who_h'], 2, 'me-title' )
		. b_html( '<ul class="me-about-who">' . $who . '</ul>' )
	);

	/* 5. Cara kurasi */
	$how = '';
	foreach ( $t['how'] as $i => $h ) {
		$how .= '<li><span class="me-about-num">' . ( $i + 1 ) . '</span><h3>' . $h[0] . '</h3><p>' . $h[1] . '</p></li>';
	}
	$src = '';
	foreach ( $t['src'] as $sc ) {
		$src .= '<li>' . $sc . '</li>';
	}
	$curate = b_section( 'me-section me-sec-green',
		b_p( $t['how_k'], 'me-kicker' )
		. b_h( $t['how_h'], 2, 'me-title' )
		. b_html( '<ol class="me-about-how">' . $how . '</ol><div class="me-about-src"><span>' . $t['src_l'] . '</span><ul>' . $src . '</ul></div>' )
	);

	/* 6. Fitur */
	$feat = '';
	foreach ( $t['feats'] as $f ) {
		$btn = $f[3]
			? '<a class="me-link-btn" href="{{URL:' . $f[3] . '}}' . ( 'home' === $f[3] ? '#peta' : '' ) . '">' . $f[4] . ' →</a>'
			: '<button type="button" class="me-link-btn" data-open-chat="">' . $f[4] . ' →</button>';
		$feat .= '<li><span class="me-about-feat-art" data-sticker="' . $f[0] . '" aria-hidden="true"></span><h3>' . $f[1] . '</h3><p>' . $f[2] . '</p>' . $btn . '</li>';
	}
	$feats = b_section( 'me-section me-sec-cream me-about-feats-sec',
		b_p( $t['feat_k'], 'me-kicker' )
		. b_h( $t['feat_h'], 2, 'me-title' )
		. b_html( '<ul class="me-about-feats">' . $feat . '</ul>' )
		. b_shortcode( '[me_video]' )
	);

	/* 7. Ajakan + kredit */
	$cred = '';
	foreach ( $t['credits'] as $c ) {
		$cred .= '<div><dt>' . $c[0] . '</dt><dd>' . $c[1] . '</dd></div>';
	}
	$end = b_section( 'me-section me-about-end',
		b_html( '<div class="me-about-cta"><h2 class="me-title me-diecut">' . $t['cta_h'] . '</h2><p>' . $t['cta_p'] . '</p><div class="me-about-cta-btns"><a class="me-btn me-btn--sun" href="{{URL:mood}}">' . $t['cta_a'] . '</a><button type="button" class="me-btn" data-open-chat="">' . $t['cta_b'] . '</button></div></div>'
			. '<div class="me-about-credits"><h2>' . $t['credit_h'] . '</h2><dl>' . $cred . '</dl><p>' . $t['note'] . '</p></div>' )
	);

	return $hero . $why . $goal . $whos . $curate . $feats . $end;
}

function me_submit( $L ) {
	$en    = 'en' === $L;
	$steps = $en
		? array( array( 'You send it', 'Fill in the form with the spot name, location, and why it is great.' ), array( 'We check it', 'We verify the location, opening hours, and prices.' ), array( 'It goes live', 'Once it checks out, the spot is added to the site.' ) )
		: array( array( 'Kamu kirim', 'Isi form dengan nama spot, lokasi, dan alasan kenapa spot ini asyik.' ), array( 'Kami cek', 'Lokasi, jam buka, dan harga kami pastikan dulu.' ), array( 'Spot tayang', 'Kalau sudah sesuai, spot ditambahkan ke website.' ) );
	$good  = $en
		? array( 'Fits a 2–4 hour visit', 'Somewhere you can enjoy with your phone away', 'Affordable, or at least worth it', 'In Surabaya' )
		: array( 'Pas untuk kunjungan 2–4 jam', 'Bisa dinikmati tanpa pegang HP', 'Terjangkau, atau setidaknya sepadan', 'Ada di Surabaya' );
	$st = '';
	foreach ( $steps as $i => $x ) {
		$st .= '<li><span class="me-about-num">' . ( $i + 1 ) . '</span><div><h3>' . $x[0] . '</h3><p>' . $x[1] . '</p></div></li>';
	}
	$gd = '';
	foreach ( $good as $g ) {
		$gd .= '<li>' . $g . '</li>';
	}
	return b_section( 'me-section me-sec-green me-about-hero me-page-hero',
		b_html( '<span class="me-about-float me-about-float--a" data-sticker="heart" aria-hidden="true"></span><span class="me-about-float me-about-float--b" data-sticker="pin" aria-hidden="true"></span><span class="me-about-float me-about-float--c" data-sticker="sparkle" aria-hidden="true"></span>' )
		. b_p( $en ? 'Submit a spot' : 'Kirim spot', 'me-kicker' )
		. b_h( $en ? 'Got a secret spot?' : 'Punya spot rahasia?', 1, 'me-title me-about-title' )
		. b_p( $en
			? 'Know a café, park, shop, or corner of Surabaya that is perfect for a 2–4 hour escape? Tell us about it. We check every submission (location, opening hours, prices) before adding it to the site.'
			: 'Tahu kafe, taman, toko, atau sudut Surabaya yang pas untuk kabur 2–4 jam? Ceritakan ke kami. Setiap usulan kami cek dulu (lokasi, jam buka, harga) sebelum ditambahkan ke website.', 'me-lede' )
	)
	. b_section( 'me-section me-sec-cream me-submit-sec',
		b_html( '<div class="me-submit"><aside class="me-submit-side"><h2>' . ( $en ? 'What happens next' : 'Setelah kamu kirim' ) . '</h2><ol class="me-submit-steps">' . $st . '</ol>'
			. '<div class="me-submit-good"><span class="me-about-rule-pin" data-sticker="sparkle" aria-hidden="true"></span><h3>' . ( $en ? 'A good micro escape spot is…' : 'Spot micro escape yang pas itu…' ) . '</h3><ul>' . $gd . '</ul></div></aside><div class="me-submit-form">' )
		. b_shortcode( '{{FORM}}' )
		. b_html( '<p class="me-submit-privacy">' . ( $en
			? 'Your name and email are only used to contact you about your submission.'
			: 'Nama dan email hanya kami pakai untuk menghubungimu soal usulan spot ini.' ) . '</p></div></div>' ),
		'form'
	);
}

/* =========================================================
 * Form Kirim Spot (Contact Form 7)
 * ======================================================= */
$forms = array(
	'id' => array(
		'title'     => 'Kirim Spot (ID)',
		'form'      => "<label> Nama kamu\n    [text* your-name autocomplete:name] </label>\n\n<label> Email\n    [email* your-email autocomplete:email] </label>\n\n<label> Nama spot\n    [text* spot-name placeholder \"misal: Kedai kopi di Jl. Darmo\"] </label>\n\n<label> Alamat atau link Google Maps\n    [text* spot-location] </label>\n\n<label> Cocok untuk mood apa?\n    [select spot-mood \"Overwhelmed\" \"Bored\" \"Lonely / Me Time\" \"Creative\" \"Need Fresh Air\"] </label>\n\n<label> Estimasi biaya per orang\n    [text spot-cost placeholder \"misal: Rp30–50 ribu\"] </label>\n\n<label> Kenapa spot ini cocok buat micro escape?\n    [textarea* spot-why] </label>\n\n[submit \"Kirim spot\"]",
		'subject'   => '[Micro Escape] Usulan spot: [spot-name]',
		'mail_body' => "Dari: [your-name] <[your-email]>\n\nSpot: [spot-name]\nLokasi: [spot-location]\nMood: [spot-mood]\nEstimasi biaya: [spot-cost]\n\nAlasan:\n[spot-why]",
		'messages'  => array(
			'mail_sent_ok'      => 'Makasih! Usulan spotmu sudah terkirim dan akan kami cek dulu.',
			'mail_sent_ng'      => 'Maaf, usulan gagal dikirim. Coba lagi nanti.',
			'validation_error'  => 'Ada isian yang belum benar. Periksa lagi lalu kirim ulang.',
			'spam'              => 'Maaf, usulan gagal dikirim.',
			'invalid_required'  => 'Kolom ini wajib diisi.',
			'invalid_email'     => 'Alamat email tidak valid.',
			'invalid_too_long'  => 'Isian terlalu panjang.',
			'invalid_too_short' => 'Isian terlalu pendek.',
		),
	),
	'en' => array(
		'title'     => 'Submit a Spot (EN)',
		'form'      => "<label> Your name\n    [text* your-name autocomplete:name] </label>\n\n<label> Email\n    [email* your-email autocomplete:email] </label>\n\n<label> Spot name\n    [text* spot-name placeholder \"e.g. a coffee bar on Jl. Darmo\"] </label>\n\n<label> Address or Google Maps link\n    [text* spot-location] </label>\n\n<label> Which mood does it suit?\n    [select spot-mood \"Overwhelmed\" \"Bored\" \"Lonely / Me Time\" \"Creative\" \"Need Fresh Air\"] </label>\n\n<label> Estimated cost per person\n    [text spot-cost placeholder \"e.g. IDR 30–50k\"] </label>\n\n<label> Why is it good for a micro escape?\n    [textarea* spot-why] </label>\n\n[submit \"Submit spot\"]",
		'subject'   => '[Micro Escape] Spot submission: [spot-name]',
		'mail_body' => "From: [your-name] <[your-email]>\n\nSpot: [spot-name]\nLocation: [spot-location]\nMood: [spot-mood]\nEstimated cost: [spot-cost]\n\nWhy:\n[spot-why]",
		'messages'  => array(
			'mail_sent_ok' => 'Thanks! Your spot has been sent and we will check it first.',
		),
	),
);

/* =========================================================
 * Knowledge base tambahan untuk chatbot (ringkasan lintas spot)
 * ======================================================= */
$kb = <<<KB
Micro Escape Surabaya: portal kurasi aktivitas santai 2–4 jam di Surabaya untuk rehat dari layar HP (mengurangi screen time). Chatbot-nya bernama Teman Kabur (Escape Buddy). Micro Escape Surabaya is a guide to relaxed 2–4 hour activities in Surabaya to take a break from screens.
Lima mood: Overwhelmed (butuh tenang, ruang minim distraksi): Libreria Eatery, The Library Coffee & Pastries, Perpustakaan Umum Kota Surabaya, juga Kebun Raya Mangrove dan Calibre. Bored (butuh yang seru): Toko Buku Uranus, Cantolan Kastok, Secondorder Store, juga Museum Sepuluh Nopember dan Orasis. Lonely / Me Time (waktu sendiri): Kawan Seduh Coffee, Calibre Coffee Roasters, Blue Doors, juga Taman Harmoni, UYCC, The Library, Libreria, Perpustakaan Kota. Creative (pengin berkarya): Museum Sepuluh Nopember, Orasis Art Space, UYCC Art Gallery, juga Taman Bungkul (sketchwalk), Blue Doors (foto arsitektur), Toko Buku Uranus (alat gambar). Need Fresh Air (udara segar): Taman Bungkul, Taman Harmoni Keputih, Kebun Raya Mangrove Gunung Anyar.
Spot gratis / free: Taman Bungkul (jajan Rp15–40 ribu), Taman Harmoni (parkir Rp3–5 ribu), Perpustakaan Kota, Toko Buku Uranus (masuk gratis). Hemat sampai Rp50 ribu / budget up to IDR 50k: Kebun Raya Mangrove (tiket Rp5 ribu), Museum Sepuluh Nopember (Rp5–8 ribu), Libreria Eatery (Rp25–50 ribu), Kawan Seduh (Rp25–50 ribu), UYCC (Rp25–50 ribu, belum pasti), The Library (mulai Rp25 ribu), Calibre (Rp35–65 ribu). Sedang Rp50–100 ribu: Blue Doors (Rp50–100 ribu), Cantolan Kastok (Rp50–200 ribu per item), Orasis (±Rp88 ribu). Longgar: Secondorder (Rp75–250 ribu per item).
Area / districts: Surabaya Barat (West): The Library Coffee & Pastries (Pakuwon Indah, Wiyung), Orasis Art Space (Bukit Golf, Sambikerep). Surabaya Timur (East): Libreria Eatery, Toko Buku Uranus (Ngagel Jaya, Gubeng), Kawan Seduh (Dharmahusada, Gubeng), Cantolan Kastok (Nginden, Sukolilo), Taman Harmoni (Keputih, Sukolilo), Kebun Raya Mangrove (Medokan Ayu, Rungkut). Surabaya Pusat (Central): Calibre (Ketabang, Genteng), Blue Doors (Imam Bonjol, Tegalsari), Perpustakaan Kota (Balai Pemuda, Genteng), Secondorder (Dinoyo, Tegalsari), UYCC (Embong Tanjung, Genteng). Surabaya Selatan (South): Taman Bungkul (Darmo, Wonokromo). Surabaya Utara (North): Museum Sepuluh Nopember (Tugu Pahlawan, Bubutan).
Waktu / timing: Pagi (morning): Blue Doors buka 06.00, Taman Bungkul 06.00–08.00, Taman Harmoni 06.00–09.00, Kebun Raya Mangrove buka 07.30, Museum Sepuluh Nopember 08.00–10.00, The Library dan Perpustakaan Kota pagi hari kerja, Kawan Seduh pagi. Siang: Libreria 10.00–15.00, Calibre, Uranus, Secondorder, Orasis sesi 11.00. Sore (late afternoon): Taman Bungkul 16.00–18.00, UYCC sore hari kerja, Alun-alun Surabaya dan Jalan Tunjungan saat senja (sunset). Malam (evening): kafe dan thrift buka sampai sekitar 22.00 (Libreria, Calibre, Kawan Seduh, Blue Doors, Cantolan Kastok, Secondorder), Perpustakaan Kota Senin–Kamis sampai 21.00. Mangrove tutup 16.00 (tidak cocok untuk sunset). Saat hujan (rainy day, indoor): kafe, Perpustakaan Kota, Museum Sepuluh Nopember, UYCC, Orasis, Toko Buku Uranus.
Hari Senin / Mondays: Museum Sepuluh Nopember tutup; Orasis tutup dan wajib reservasi. Minggu pagi Taman Bungkul ramai karena car free day.
Berdua / with a friend or date: reading date di Libreria atau The Library, art date di Orasis, gallery date di UYCC, coffee shop hopping Calibre lalu Blue Doors.
Tips: datang pagi karena siang Surabaya terik; bawa payung di musim hujan; mode pesawat selama micro escape; cek jam buka sebelum berangkat; di thrift shop cek jahitan, noda, ritsleting dan hanya bertransaksi lewat akun resmi. Harga dan jam buka adalah estimasi.
Kirim spot: pengunjung bisa mengusulkan spot rahasia lewat halaman Kirim Spot (Submit a Spot). Micro Escape Surabaya adalah panduan independen dan tidak berafiliasi dengan tempat yang tercantum.
KB;

return array(
	'spots' => $spot_posts,
	'pages' => array(
		'home'   => array(
			'id' => array( 'title' => 'Beranda', 'slug' => 'beranda', 'order' => 0, 'landing' => true, 'content' => me_home( 'id' ) ),
			'en' => array( 'title' => 'Home', 'slug' => 'home', 'order' => 0, 'landing' => true, 'content' => me_home( 'en' ) ),
		),
		'mood'   => array(
			'id' => array( 'title' => 'Mood Guide', 'slug' => 'mood-guide', 'order' => 1, 'landing' => true, 'content' => me_mood_guide( 'id' ) ),
			'en' => array( 'title' => 'Mood Guide', 'slug' => 'mood-guide-en', 'order' => 1, 'landing' => true, 'content' => me_mood_guide( 'en' ) ),
		),
		'spots'  => array(
			'id' => array( 'title' => 'Semua Spot', 'slug' => 'semua-spot', 'order' => 2, 'landing' => true, 'content' => me_spots_page( 'id' ) ),
			'en' => array( 'title' => 'All Spots', 'slug' => 'all-spots', 'order' => 2, 'landing' => true, 'content' => me_spots_page( 'en' ) ),
		),
		'ideas'  => array(
			'id' => array( 'title' => 'Ide Aktivitas', 'slug' => 'ide-aktivitas', 'order' => 3, 'landing' => true, 'content' => me_ideas( 'id' ) ),
			'en' => array( 'title' => 'Activity Ideas', 'slug' => 'activity-ideas', 'order' => 3, 'landing' => true, 'content' => me_ideas( 'en' ) ),
		),
		'about'  => array(
			'id' => array( 'title' => 'Tentang', 'slug' => 'tentang', 'order' => 4, 'landing' => true, 'content' => me_about( 'id' ) ),
			'en' => array( 'title' => 'About', 'slug' => 'about', 'order' => 4, 'landing' => true, 'content' => me_about( 'en' ) ),
		),
		'submit' => array(
			'id' => array( 'title' => 'Kirim Spot', 'slug' => 'kirim-spot', 'order' => 5, 'landing' => true, 'content' => me_submit( 'id' ) ),
			'en' => array( 'title' => 'Submit a Spot', 'slug' => 'submit-a-spot', 'order' => 5, 'landing' => true, 'content' => me_submit( 'en' ) ),
		),
	),
	'categories' => array( 'id' => 'Spot', 'en' => 'Spots' ),
	'menu'       => array(
		'id' => array( 'home', 'mood', 'spots', 'ideas', 'about', 'submit' ),
		'en' => array( 'home', 'mood', 'spots', 'ideas', 'about', 'submit' ),
	),
	'forms'      => $forms,
	'kb'         => $kb,
);
