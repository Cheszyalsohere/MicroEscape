<div align="center">

# Micro Escape Surabaya

**Kabur sebentar dari layar. Temukan pelarian 2–4 jam di Surabaya yang pas dengan mood-mu.**

<sub>Portal WordPress dua bahasa dengan Mood Guide, 15 spot pilihan, dan chatbot RAG yang memberi rekomendasi personal.</sub>

<br>

![WordPress](https://img.shields.io/badge/WordPress-7.x-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![Groq](https://img.shields.io/badge/LLM-Groq-F55036)
![Bilingual](https://img.shields.io/badge/Bahasa-ID%20%C2%B7%20EN-0B5D4B)

<br>

<img src="docs/banner.jpg" alt="Kolase foto spot Micro Escape: Blue Doors, Cantolan Kastok, Taman Harmoni, Orasis Art Space, The Library, Kebun Raya Mangrove" width="100%">

<sub>Tugas UAS kelompok · Dokumentasi foto oleh tim Micro Escape</sub>

</div>

---

## Daftar isi

- [Tentang proyek](#tentang-proyek)
- [Kriteria tugas](#kriteria-tugas)
- [Fitur](#fitur)
- [Menjalankan di laptop](#menjalankan-di-laptop)
- [Sebelum rekam video](#sebelum-rekam-video)
- [Chatbot RAG: Teman Kabur](#chatbot-rag-teman-kabur)
- [Deploy ke hosting](#deploy-ke-hosting)
- [Struktur proyek](#struktur-proyek)
- [Kredit](#kredit)

---

## Tentang proyek

Akhir pekan sering habis untuk scrolling. **Micro Escape** mengajak orang keluar sebentar: ngopi di kafe yang tenang,
berburu baju thrift, sketchwalk di museum, atau jalan pagi di taman. Semua spot dikurasi berdasarkan **lima mood**:

| | Mood | Untuk saat kamu… | Contoh spot |
|:-:|---|---|---|
| 🫖 | **Overwhelmed** | butuh ruang tenang, minim distraksi | The Library, Perpustakaan Kota |
| 🎟️ | **Bored** | pengin sesuatu yang seru dan baru | Cantolan Kastok, Secondorder |
| 📖 | **Lonely / Me Time** | ingin menikmati waktu sendiri | Kawan Seduh, Blue Doors |
| 🎨 | **Creative** | mencari inspirasi dan ruang berkarya | Orasis, UYCC, Museum 10 Nopember |
| 🌿 | **Need Fresh Air** | butuh udara segar dan alam | Taman Harmoni, Bungkul, Mangrove |

Data 15 spot berasal dari riset kelompok *City Spots & Activity Hunter – Surabaya*. Harga dan jam buka adalah estimasi.

---

## Kriteria tugas

| Kriteria | Implementasi | Di mana melihatnya |
|---|---|---|
| **Embed** | Google Maps interaktif berisi 15 spot (klik nama spot, peta ikut berpindah), plus peta di tiap halaman spot. Video YouTube opsional di halaman Tentang. | Beranda › *Peta spot* |
| **Form** | Form **Kirim Spot** (Contact Form 7, versi ID & EN). Usulan tersimpan di **Flamingo**. | Halaman Kirim Spot → wp-admin › Flamingo |
| **Dua bahasa** | **Polylang**: semua halaman, spot, kategori, menu, dan form tersedia dalam ID & EN. | Tombol *Indonesia / English* di menu |
| **Kustomisasi** | Child theme `micro-escape` dari Astra bergaya *sticker bomb*: palet hijau–krem–kuning, tipografi Bagel Fat One + Bricolage Grotesque, layout beranda baru, animasi kustom. | `wp-content/themes/micro-escape/` |
| **Chatbot RAG** | Plugin buatan sendiri: konten website → BM25 → LLM → rekomendasi personal dengan link spot. | Tombol chat kuning di kanan bawah |
| **Bonus** | Online di hosting publik. | [Deploy ke hosting](#deploy-ke-hosting) |

---

## Fitur

**Beranda sticker bomb.** Klik di mana saja untuk menempel stiker, tarik ujungnya untuk mengelupas. Diadaptasi dari
template HTML *Sticker Bomb* dengan 20 stiker SVG baru bertema micro escape: cangkir kopi, buku, kaos thrift,
piringan hitam, tiket museum, Tugu Pahlawan, sampai HP dalam "mode tidur".

**Mood Guide.** Lima kartu mood. Masing-masing mengarah ke spot yang cocok, atau langsung membuka chatbot dengan pertanyaan yang sudah terisi.

**Semua Spot.** Filter berdasarkan mood × budget (gratis, ≤ Rp50 rb, ≤ Rp100 rb) × area (Barat, Timur, Pusat, Selatan, Utara).
Filter tersimpan di URL, misalnya `/semua-spot/?mood=bored`, jadi bisa dibagikan.

**Halaman spot.** Galeri foto, info lengkap (alamat, jam, estimasi biaya, fasilitas, aktivitas, waktu terbaik), dan peta lokasi.

**Ide Aktivitas.** 18 ide aktivitas, rute sehari per budget, dan tips micro escape di Surabaya.

**Ramah gerak.** Semua animasi berhenti otomatis kalau pengguna mengaktifkan *reduce motion* di perangkatnya.

---

## Menjalankan di laptop

**Butuh:** [Docker Desktop](https://www.docker.com/products/docker-desktop/)

```powershell
git clone https://github.com/Cheszyalsohere/MicroEscape.git
cd MicroEscape
docker compose up -d
```

Saat pertama kali (atau untuk mengembalikan semua konten seperti semula), jalankan script setup. Script ini membuat
15 spot × 2 bahasa, 6 halaman per bahasa, 40 foto, form, menu, dan index chatbot:

```powershell
docker compose run --rm cli eval-file /setup/setup.php
```

| | Alamat |
|---|---|
| Website (ID) | http://localhost:8088 |
| Website (EN) | http://localhost:8088/en/ |
| Admin | http://localhost:8088/wp-admin |

<details>
<summary><b>Akun admin lokal</b></summary>

<br>

User `admin`, password `admin_local_123`.
Akun ini **khusus untuk Docker di laptop**. Ganti password-nya segera setelah website dipindahkan ke hosting.

</details>

> [!TIP]
> Data spot ada di `setup/spots.php` dan teks halaman di `setup/content.php`. Ubah di sana lalu jalankan ulang setup,
> atau edit langsung lewat wp-admin.

---

## Sebelum rekam video

- [ ] **Isi API key Groq (gratis).** Buat di [console.groq.com/keys](https://console.groq.com/keys), lalu isi di *Pengaturan › Micro Escape Chatbot › Groq API key*.
- [ ] **Cek ulang data spot** di `setup/spots.php`, terutama yang ditandai "perlu cek" (Orasis, UYCC, Museum Sepuluh Nopember).
- [ ] **Lengkapi halaman Tentang** dengan nama anggota dan NIM.
- [ ] **Cek sumber foto.** Kalau ada foto yang bukan milik kelompok, cantumkan sumbernya di kredit video.
- [ ] *(Opsional)* Isi URL video YouTube di *Pengaturan › Umum* supaya tampil di halaman Tentang.

> [!NOTE]
> Groq sudah tidak menyediakan model Llama untuk chat, jadi chatbot memakai model open-weight `openai/gpt-oss-120b`.
> Kalau Llama wajib dipakai, pilih *Provider LLM: OpenRouter* di pengaturan chatbot. Model Llama di sana berbayar per pemakaian
> (Llama 3.3 70B ≈ US$0,002 per pertanyaan). Cek model yang tersedia dengan
> `docker compose run --rm cli eval-file /setup/list-models.php`.

---

## Chatbot RAG: Teman Kabur

**Teman Kabur** (*Escape Buddy* di versi English) tidak mengarang tempat. Setiap jawabannya diambil dari isi website sendiri.

```mermaid
flowchart LR
    A["💬 Pesan pengguna<br/>+ 2 pesan sebelumnya"] --> B["Tokenisasi, stemming,<br/>sinonim mood"]
    B --> C[("Index konten<br/>wp_prc_chunks")]
    C -->|BM25, top 5| D["Potongan paling relevan<br/>spot · Mood Guide · ide aktivitas"]
    D --> E["🤖 LLM<br/>Groq gpt-oss-120b"]
    E --> F["1–3 rekomendasi spot<br/>+ link sumber"]
```

| Tahap | Cara kerja |
|---|---|
| **Indexing** | Setiap halaman dan spot dibersihkan dari HTML, dipotong per ±160 kata (overlap 40), lalu disimpan beserta frekuensi katanya. Halaman yang disimpan di wp-admin otomatis ter-index ulang. |
| **Retrieval** | Algoritma BM25 ditambah kamus sinonim bahasa sehari-hari: *capek/stres* → overwhelmed, *gabut* → bored, *murah* → gratis. Bahasa halaman diprioritaskan. |
| **Personalisasi** | Bot mengenali mood, budget, area, waktu, dan sendiri/berdua. Kalau budget atau area belum disebut, bot bertanya **satu** hal saja. Dua pesan sebelumnya ikut dipakai saat mencari, jadi preferensi tidak hilang. |
| **Pagar pengaman** | Hanya merekomendasikan spot yang ada di website, menyebut harga sebagai estimasi, tidak mengarang jarak, menjawab sesuai bahasa halaman, dan menolak pertanyaan di luar topik. |

**Alur demo yang sudah teruji:**

1. Klik chip **"Aku lagi bosan"**. Bot merekomendasikan thrift shop dan toko buku, lalu menanyakan budget.
2. Jawab **"budget 50 ribu, aku di Surabaya Timur"**. Bot menyaring ulang, hanya spot di Timur yang tersisa.
3. Di halaman English: **"I need fresh air this morning"**. Bot merekomendasikan taman dalam bahasa Inggris.
4. Tanya **"resep nasi goreng"**. Bot menolak dengan sopan.

Untuk menjelaskan bagian *Retrieval* tanpa LLM, buka menu **Uji retrieval** di halaman pengaturan chatbot. Di sana terlihat skor BM25 tiap potongan konten.

<sub>Endpoint: <code>POST /wp-json/escape-rag/v1/chat</code> · batas 20 pertanyaan per IP per 10 menit.</sub>

---

## Deploy ke hosting

1. Siapkan hosting yang mendukung WordPress (misalnya Hostinger) dan install WordPress di sana.
2. Di WordPress lokal, install plugin **All-in-One WP Migration** lalu pilih *Export → File*.
3. Di WordPress hosting, install plugin yang sama lalu *Import* file tersebut.
4. Setelah online:
   - Ganti password admin.
   - Buka *Pengaturan › Permalink* lalu klik *Simpan*.
   - Klik **Index ulang semua konten** di pengaturan chatbot, lalu coba chatbotnya.

> [!IMPORTANT]
> Vercel dan hosting statis sejenis **tidak bisa** menjalankan WordPress, karena WordPress butuh PHP dan MySQL.

<details>
<summary><b>Supaya email dari form juga terkirim</b></summary>

<br>

Pasang plugin SMTP (misalnya WP Mail SMTP), lalu hapus baris `skip_mail: on` di *Contact › (nama form) › Additional Settings*.
Tanpa langkah ini, usulan spot tetap aman tersimpan di Flamingo.

</details>

---

## Struktur proyek

```text
MicroEscape/
├── docker-compose.yml               WordPress + MariaDB + WP-CLI
├── docs/banner.jpg                  gambar sampul README
├── setup/
│   ├── setup.php                    membangun ulang seluruh konten
│   ├── spots.php                    data 15 spot (ID & EN)
│   ├── content.php                  teks halaman, form, knowledge base
│   ├── photos/                      40 foto spot (sudah diperkecil)
│   └── list-models.php              daftar model LLM yang tersedia
└── wp-content/
    ├── themes/micro-escape/         child theme Astra
    │   ├── style.css                seluruh gaya visual
    │   ├── functions.php            shortcode mood, spot, peta, video
    │   └── assets/
    │       ├── stickers.js          stiker SVG, sticker bomb, sticker trail
    │       └── site.js              filter spot, peta interaktif, animasi
    └── plugins/escape-rag-chatbot/  plugin chatbot RAG
```

---

## Kredit

| | |
|---|---|
| **Data & foto spot** | Riset dan dokumentasi kelompok Micro Escape |
| **Inspirasi visual** | Template HTML *Sticker Bomb — Leave Your Mark* |
| **Theme & plugin** | [Astra](https://wordpress.org/themes/astra/), [Polylang](https://wordpress.org/plugins/polylang/), [Contact Form 7](https://wordpress.org/plugins/contact-form-7/), [Flamingo](https://wordpress.org/plugins/flamingo/) |
| **Font** | [Bagel Fat One](https://fonts.google.com/specimen/Bagel+Fat+One), [Bricolage Grotesque](https://fonts.google.com/specimen/Bricolage+Grotesque) |
| **LLM** | [Groq](https://groq.com) · opsional [OpenRouter](https://openrouter.ai) |

<div align="center">
<br>
<sub>Simpan HP-mu, lalu kabur sebentar. 🌿</sub>
</div>
