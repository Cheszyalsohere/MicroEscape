# Portal Informasi Prodi IIP FISIP UNAIR — Tugas UAS (WordPress)

Portal informasi Program Studi S1 **Ilmu Informasi dan Perpustakaan (IIP)** FISIP Universitas Airlangga,
dua bahasa (ID/EN), dengan chatbot **RAG** berbasis **Llama (Groq API)**.

> Portal ini proyek tugas mahasiswa, **bukan** situs resmi UNAIR (disebutkan di footer & halaman Profil).

## Pemenuhan kriteria tugas

| Kriteria | Implementasi | Lokasi untuk demo |
|---|---|---|
| 1. Embed | **Google Maps** lokasi FISIP UNAIR + section **video YouTube** | Halaman Kontak; Beranda (section Video) |
| 2. Form | **Contact Form 7** (versi ID & EN) + **Flamingo** untuk menyimpan pesan | Halaman Kontak → wp-admin › Flamingo › Inbound Messages |
| 3. Dual language | **Polylang**: tiap halaman/berita/menu/form punya versi ID & EN, tombol bahasa di menu | Menu kanan atas: Indonesia / English |
| 4. Kustomisasi | **Child theme** `portal-prodi` dari Astra: palet biru–kuning, font Source Serif 4 + Plus Jakarta Sans, homepage full-width dengan section kustom (hero, statistik, kartu, chip karier, CTA), styling form/tabel/menu | `wp-content/themes/portal-prodi/style.css` |
| 5. Chatbot RAG | Plugin buatan sendiri **Prodi RAG Chatbot**: konten di-chunk → dicari dengan BM25 → dikirim ke Llama sebagai konteks; jawaban menyertakan link sumber | Ikon chat kanan bawah; wp-admin › Pengaturan › Prodi RAG Chatbot |
| Bonus | Online di hosting publik | Lihat bagian "Upload ke hosting" |

## Menjalankan di laptop (Docker)

```powershell
docker compose up -d
```

- Website: http://localhost:8088 (ID) · http://localhost:8088/en/ (EN)
- Admin: http://localhost:8088/wp-admin — user `admin`, password `admin_local_123` (**khusus lokal**, ganti saat online)

Setup ulang dari nol (menghapus semua konten lalu membuat ulang):

```powershell
docker compose run --rm cli eval-file /setup/setup.php
docker compose run --rm cli eval-file /setup/fix-menu.php
docker compose run --rm cli eval-file /setup/fix-cache.php
```

## Yang WAJIB dilakukan Oca sebelum rekam video

1. **API key Groq (gratis):** buat di https://console.groq.com/keys → isi di *Pengaturan › Prodi RAG Chatbot* → Simpan.
2. **Video YouTube:** isi URL di *Pengaturan › Umum › URL Video Profil (YouTube)* (misal video profil UNAIR/FISIP dari kanal resmi, atau video kelompok sendiri). Cantumkan kredit di akhir video presentasi.
3. **Cek fakta** di halaman Profil, Kurikulum, Penerimaan, dan di *Knowledge base tambahan* chatbot. Sumber yang dipakai:
   - [Mengenal Prodi IIP UNAIR yang Terakreditasi Internasional](https://unair.ac.id/mengenal-prodi-ilmu-informasi-dan-perpustakaan-unair-yang-terakreditasi-internasional/)
   - [Kenali Keunggulan Prodi IIP UNAIR](https://unair.ac.id/kenali-keunggulan-prodi-ilmu-informasi-dan-perpustakaan-unair/)
   - [3 Prodi FISIP UNAIR Terakreditasi Internasional FIBAA](https://unair.ac.id/3-prodi-fisip-unair-resmi-terakreditasi-internasional-fibaa/)
   Rumpun mata kuliah di halaman Kurikulum adalah gambaran umum — sesuaikan dengan kurikulum resmi bila punya datanya.
4. Setelah mengubah konten, klik **Index ulang semua konten** di halaman pengaturan chatbot (halaman yang disimpan biasa ter-index otomatis).

## Cara kerja chatbot RAG (bahan penjelasan di video)

```
Pertanyaan ─► tokenisasi + stemming (ID/EN) ─► BM25 mencari potongan teks paling relevan
          ─► top-4 potongan + pertanyaan dikirim ke Llama 3.3 70B (Groq)
          ─► jawaban + link halaman sumber ditampilkan di widget
```

- **Indexing** (`includes/class-prc-index.php`): isi setiap halaman & berita dibersihkan dari HTML, dipotong per ±160 kata (overlap 40), disimpan di tabel `wp_prc_chunks` beserta frekuensi kata.
- **Retrieval**: algoritma BM25 (dipakai juga di mesin pencari seperti Elasticsearch), ditambah sinonim sederhana dan prioritas bahasa yang sama dengan halaman.
- **Generation** (`includes/class-prc-llm.php`): system prompt memaksa model menjawab hanya dari konteks, dan mengaku tidak tahu bila info tidak ada.
- **Demo tanpa LLM**: menu *Uji retrieval* di halaman pengaturan menampilkan skor BM25 tiap potongan — bagus untuk menjelaskan "R" pada RAG.
- Endpoint: `POST /wp-json/prodi-rag/v1/chat`, dengan rate limit 20 pertanyaan/IP/10 menit.

Contoh pertanyaan demo: "Akreditasi prodi apa?", "Bagaimana cara daftar?", "Where is the campus?", "How many credits do I need?", serta pertanyaan di luar topik (misal "resep nasi goreng") untuk menunjukkan bot menolak dengan sopan.

## Upload ke hosting (bonus +10)

1. Daftar hosting WordPress gratis/murah (misal InfinityFree, atau hosting lokal berbayar murah), install WordPress.
2. Di WordPress lokal, install plugin **All-in-One WP Migration** → Export → File. Di hosting, install plugin yang sama → Import file tersebut. (Alternatif: Duplicator.)
3. Setelah online: login, ganti password admin, buka *Pengaturan › Permalink* lalu klik Simpan, lalu *Index ulang semua konten* di pengaturan chatbot.
4. Agar email form juga terkirim: pasang plugin SMTP (misal WP Mail SMTP) dan hapus baris `skip_mail: on` di *Contact › (form) › Additional Settings*. Tanpa itu, pesan tetap tersimpan di Flamingo.

## Struktur folder

```
docker-compose.yml                     WordPress + MariaDB + WP-CLI
wp-content/themes/portal-prodi/        child theme Astra (style.css, functions.php)
wp-content/plugins/prodi-rag-chatbot/  plugin chatbot RAG
setup/                                 script pembuat konten ID/EN, form, menu
```

Theme & plugin pihak ketiga: Astra, Polylang, Contact Form 7, Flamingo (semua dari wordpress.org).
