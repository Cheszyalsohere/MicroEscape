# Micro Escape Surabaya — Tugas UAS (WordPress)

Portal kurasi aktivitas santai **2–4 jam di Surabaya** untuk rehat dari layar HP. Spotnya disusun berdasarkan **mood**:
Overwhelmed, Bored, Lonely / Me Time, Creative, dan Need Fresh Air. Website tersedia dalam dua bahasa (ID/EN) dan punya
chatbot **RAG "Teman Kabur" / "Escape Buddy"** berbasis **Llama 3.3 70B lewat OpenRouter** yang memberi rekomendasi sesuai mood, budget,
area, dan waktu pengguna.

> Data 15 spot berasal dari dokumen riset kelompok "City Spots & Activity Hunter – Surabaya". Harga dan jam buka adalah estimasi.

## Pemenuhan kriteria tugas

| Kriteria | Implementasi | Lokasi untuk demo |
|---|---|---|
| 1. Embed | **Google Maps**: peta interaktif 15 spot di Beranda (klik nama spot, peta berpindah) + peta di tiap halaman spot. Opsional: video YouTube di halaman Tentang | Beranda › section "Peta spot"; halaman spot mana pun |
| 2. Form | **Kirim Spot** (Contact Form 7, versi ID & EN) + **Flamingo** untuk menyimpan usulan | Halaman Kirim Spot → wp-admin › Flamingo › Inbound Messages |
| 3. Dual language | **Polylang**: semua halaman, 15 spot, kategori, menu, dan form punya versi ID & EN; tombol bahasa di menu | Menu kanan atas: Indonesia / English |
| 4. Kustomisasi | **Child theme** `micro-escape` dari Astra: gaya "sticker bomb" (hijau tua, krem, kuning), font Bagel Fat One + Bricolage Grotesque, hero stiker interaktif, kartu mood, filter spot, peta interaktif, animasi muncul saat scroll | `wp-content/themes/micro-escape/` |
| 5. Chatbot RAG | Plugin buatan sendiri **Micro Escape Chatbot**: konten di-chunk → dicari dengan BM25 → dikirim ke Llama sebagai konteks → rekomendasi personal + link spot | Tombol chat kuning kanan bawah; tombol "Tanya Teman Kabur" di kartu mood |
| Bonus | Online di hosting publik | Lihat bagian "Upload ke hosting" |

## Menjalankan di laptop (Docker)

```powershell
docker compose up -d
```

- Website: http://localhost:8088 (ID) · http://localhost:8088/en/ (EN)
- Admin: http://localhost:8088/wp-admin — user `admin`, password `admin_local_123` (**khusus lokal**, ganti saat online)

Setup ulang dari nol (menghapus semua konten lalu membuat ulang 15 spot, 6 halaman per bahasa, form, menu, index chatbot):

```powershell
docker compose run --rm cli eval-file /setup/setup.php
```

Data spot ada di `setup/spots.php`, teks halaman di `setup/content.php`. Ubah di sana lalu jalankan ulang setup, atau edit langsung di wp-admin.

## Yang WAJIB dilakukan sebelum rekam video

1. **API key OpenRouter:** daftar di https://openrouter.ai, isi saldo (Credits) sedikit, lalu buat key di https://openrouter.ai/settings/keys → isi di *Pengaturan › Micro Escape Chatbot › OpenRouter API key* → Simpan.
   - Model Llama di OpenRouter **berbayar per pemakaian** tapi sangat murah: Llama 3.3 70B sekitar US$0,002 per pertanyaan (saldo US$5 ≈ 2.500 pertanyaan). Untuk lebih hemat, isi *Model OpenRouter* dengan `meta-llama/llama-4-scout` (≈ US$0,0003 per pertanyaan).
   - Groq tetap tersedia sebagai cadangan gratis (pilih *Provider LLM: Groq*), tapi Groq **sudah tidak punya model Llama untuk chat**, jadi yang dipakai di sana `openai/gpt-oss-120b`.
   - Cek model yang tersedia: `docker compose run --rm cli eval-file /setup/list-models.php`.
2. **Cek ulang data spot** di `setup/spots.php` (harga, jam buka, alamat), terutama yang ditandai "perlu cek" / "belum pasti" (Orasis, UYCC, Museum Sepuluh Nopember).
3. **Halaman Tentang:** tambahkan nama anggota kelompok dan NIM kalau perlu tampil di website.
4. **Opsional:** isi URL video YouTube di *Pengaturan › Umum › URL Video YouTube* supaya video tampil di halaman Tentang.
5. Setelah mengubah konten di wp-admin, halaman yang disimpan ter-index otomatis. Kalau mengubah knowledge base, klik **Index ulang semua konten** di pengaturan chatbot.

## Fitur website

- **Hero sticker bomb** (Beranda): klik di mana saja untuk menempel stiker, tarik ujungnya untuk mengelupas, tombol "Bersihkan stiker". Diadaptasi dari template HTML "Sticker Bomb" dengan 20 stiker baru bertema micro escape (kopi, buku, daun, kaos thrift, piringan hitam, tiket museum, Tugu Pahlawan, HP "mode tidur", dll.), semuanya digambar dalam SVG.
- **Mood Guide**: 5 kartu mood → lihat spot yang cocok, atau langsung tanya chatbot dengan pertanyaan yang sudah terisi.
- **Semua Spot**: filter mood × budget (gratis, ≤Rp50rb, ≤Rp100rb) × area (Barat, Timur, Pusat, Selatan, Utara). Filter tersimpan di URL, misalnya `/semua-spot/?mood=bored`.
- **Peta interaktif**: daftar 15 spot + Google Maps yang berpindah saat nama spot diklik.
- **Ide Aktivitas**: 18 ide aktivitas, rute sehari per budget, dan tips micro escape di Surabaya.
- **Sticker trail** (bawah Beranda): kursor meninggalkan jejak stiker, CTA ke Kirim Spot.
- Semua animasi menghormati pengaturan *reduce motion* di HP/laptop pengguna.

## Cara kerja chatbot RAG (bahan penjelasan di video)

```
Pesan pengguna (+ 2 pesan sebelumnya) ─► tokenisasi + stemming + perluasan sinonim mood
     ─► BM25 mencari 5 potongan konten paling relevan (spot, Mood Guide, Ide Aktivitas, knowledge base)
     ─► potongan + pertanyaan dikirim ke Llama 3.3 70B (OpenRouter)
     ─► rekomendasi 1–3 spot + link spot ditampilkan di widget
```

- **Indexing** (`includes/class-prc-index.php`): isi setiap halaman & spot dibersihkan dari HTML, dipotong per ±160 kata (overlap 40), disimpan di tabel `wp_prc_chunks` beserta frekuensi kata.
- **Retrieval**: algoritma BM25, ditambah **sinonim mood** (misal "capek/stres" → tenang/overwhelmed, "gabut/bosen" → bored/thrift, "murah" → gratis/hemat) dan prioritas bahasa yang sama dengan halaman.
- **Personalisasi**: dua pesan pengguna sebelumnya ikut dipakai saat mencari, jadi kalau pengguna menjawab "50 ribu" setelah bilang "lagi bosan", mood-nya tetap terbawa. System prompt (`includes/class-prc-llm.php`) meminta bot mengenali mood, budget, area, waktu, dan sendiri/berdua; menyaring spot; dan menanyakan **satu** hal kalau budget/area belum diketahui.
- **Jaga-jaga**: bot hanya boleh merekomendasikan spot yang ada di konteks, menyebut harga sebagai estimasi, dan menolak pertanyaan di luar topik.
- **Demo tanpa LLM**: menu *Uji retrieval* di halaman pengaturan menampilkan skor BM25 tiap potongan, bagus untuk menjelaskan "R" pada RAG.
- Endpoint: `POST /wp-json/escape-rag/v1/chat`, dengan rate limit 20 pertanyaan/IP/10 menit.

Contoh alur demo: klik chip **"Aku lagi bosan"** → bot memberi 2–3 spot dan bertanya budget → jawab **"50 ribu, aku di Surabaya Timur"** → bot menyaring ulang. Coba juga di halaman English ("I need fresh air") dan pertanyaan di luar topik (misal "resep nasi goreng") untuk menunjukkan bot menolak dengan sopan.

## Upload ke hosting (bonus +10)

1. Daftar hosting WordPress gratis/murah (misal InfinityFree, atau hosting lokal berbayar murah), install WordPress.
2. Di WordPress lokal, install plugin **All-in-One WP Migration** → Export → File. Di hosting, install plugin yang sama → Import file tersebut. (Alternatif: Duplicator.)
3. Setelah online: login, ganti password admin, buka *Pengaturan › Permalink* lalu klik Simpan, lalu *Index ulang semua konten* di pengaturan chatbot.
4. Agar email form juga terkirim: pasang plugin SMTP (misal WP Mail SMTP) dan hapus baris `skip_mail: on` di *Contact › (form) › Additional Settings*. Tanpa itu, usulan tetap tersimpan di Flamingo.

## Struktur folder

```
docker-compose.yml                        WordPress + MariaDB + WP-CLI
wp-content/themes/micro-escape/           child theme Astra
  style.css                               semua gaya (sticker bomb, kartu, filter, peta, form)
  functions.php                           shortcode [me_moods] [me_spots] [me_map] [me_video], header spot
  assets/stickers.js                      stiker SVG, hero sticker bomb, sticker trail
  assets/site.js                          filter spot, peta interaktif, animasi scroll
wp-content/plugins/escape-rag-chatbot/    plugin chatbot RAG
setup/                                    script pembuat konten: spots.php (data), content.php (halaman), setup.php
```

Theme & plugin pihak ketiga: Astra, Polylang, Contact Form 7, Flamingo (semua dari wordpress.org).
