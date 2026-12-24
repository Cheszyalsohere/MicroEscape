<div align="center">

# Micro Escape Surabaya

**Portal kurasi aktivitas singkat di Surabaya berbasis mood, dengan rekomendasi personal dari chatbot RAG.**

![WordPress](https://img.shields.io/badge/WordPress-6.x%20%2F%207.x-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-11-003545?logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![LLM](https://img.shields.io/badge/LLM-Groq%20%7C%20OpenRouter-F55036)

<img src="docs/banner.jpg" alt="Kolase foto spot Micro Escape" width="100%">

</div>

## Ikhtisar

Micro Escape Surabaya adalah situs WordPress dwibahasa (Indonesia dan Inggris) yang mengkurasi 15 lokasi di Surabaya
untuk aktivitas berdurasi 2–4 jam. Setiap lokasi dipetakan ke lima kategori mood: *Overwhelmed*, *Bored*,
*Lonely / Me Time*, *Creative*, dan *Need Fresh Air*.

Repositori ini berisi dua komponen buatan sendiri dan satu set skrip provisioning:

| Komponen | Lokasi | Fungsi |
|---|---|---|
| Child theme `micro-escape` | `wp-content/themes/micro-escape/` | Tampilan, shortcode, filter spot, peta interaktif, efek stiker |
| Plugin `escape-rag-chatbot` | `wp-content/plugins/escape-rag-chatbot/` | Indexing konten, retrieval BM25, integrasi LLM, REST API, widget chat |
| Skrip provisioning | `setup/` | Membangun seluruh konten (spot, halaman, form, menu, media) secara idempoten |

## Tech stack

- **CMS:** WordPress dengan parent theme [Astra](https://wordpress.org/themes/astra/)
- **Multibahasa:** [Polylang](https://wordpress.org/plugins/polylang/)
- **Form:** [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) dan [Flamingo](https://wordpress.org/plugins/flamingo/) untuk penyimpanan pesan
- **LLM:** API kompatibel OpenAI melalui [Groq](https://groq.com) (default) atau [OpenRouter](https://openrouter.ai)
- **Frontend:** CSS dan JavaScript tanpa framework maupun build step
- **Lingkungan lokal:** Docker Compose (WordPress, MariaDB, WP-CLI)

## Memulai

### Prasyarat

- Docker dan Docker Compose
- API key [Groq](https://console.groq.com/keys) (tersedia gratis) atau [OpenRouter](https://openrouter.ai/settings/keys)

### Instalasi

```bash
git clone https://github.com/Cheszyalsohere/MicroEscape.git
cd MicroEscape
docker compose up -d

# Instal WordPress beserta theme dan plugin pihak ketiga
docker compose run --rm cli core install --url=http://localhost:8088 --title="Micro Escape" \
  --admin_user=admin --admin_password='<password>' --admin_email=admin@example.test --skip-email
docker compose run --rm cli theme install astra
docker compose run --rm cli plugin install polylang contact-form-7 flamingo --activate

# Bangun seluruh konten, media, menu, dan index chatbot
docker compose run --rm cli eval-file /setup/setup.php
```

Situs tersedia di `http://localhost:8088` (Indonesia) dan `http://localhost:8088/en/` (Inggris).

> [!NOTE]
> `setup/setup.php` menghapus lalu membangun ulang semua post, halaman, form, dan menu. Media yang sudah diimpor
> dipakai ulang berdasarkan meta `_me_photo`, sehingga skrip aman dijalankan berulang kali.

### Konfigurasi LLM

Atur provider, API key, dan model di **Settings › Micro Escape Chatbot**. API key juga dapat didefinisikan di
`wp-config.php` agar tidak tersimpan di database:

```php
define( 'PRC_GROQ_API_KEY', 'gsk_...' );
define( 'PRC_OPENROUTER_API_KEY', 'sk-or-...' );
```

| Provider | Model default | Catatan |
|---|---|---|
| Groq | `openai/gpt-oss-120b` | Tanpa biaya, dengan batas pemakaian |
| OpenRouter | `meta-llama/llama-3.3-70b-instruct` | Berbayar per token |

Untuk melihat model yang tersedia pada provider aktif:

```bash
docker compose run --rm cli eval-file /setup/list-models.php
```

## Arsitektur chatbot

Chatbot menerapkan *retrieval-augmented generation*: jawaban hanya disusun dari konten situs, bukan dari pengetahuan umum model.

```mermaid
flowchart LR
    Q["Pesan pengguna<br/>+ 2 pesan sebelumnya"] --> T["Tokenisasi, stemming,<br/>ekspansi sinonim"]
    T --> I[("wp_prc_chunks")]
    I -->|"BM25, top-k"| C["Potongan konteks"]
    C --> L["LLM"]
    L --> A["Jawaban + sumber"]
```

**Indexing.** Post dan halaman dibersihkan dari markup, dipecah menjadi potongan 160 kata dengan overlap 40 kata, lalu
disimpan di tabel `{prefix}prc_chunks` beserta frekuensi termnya. Index diperbarui otomatis melalui hook `save_post`
dan dibersihkan melalui `before_delete_post` serta `trashed_post`. Teks di luar post dapat ditambahkan melalui opsi
*knowledge base tambahan*.

**Retrieval.** Skor BM25 (k1 = 1.5, b = 0.75) dengan ekspansi sinonim untuk istilah sehari-hari, misalnya
*capek* → overwhelmed dan *gabut* → bored. Potongan dalam bahasa halaman aktif diprioritaskan. Dua pesan pengguna
sebelumnya ikut dimasukkan ke query agar preferensi seperti budget dan area tetap terbawa antarpesan.

**Generation.** System prompt membatasi rekomendasi pada lokasi yang muncul di konteks, mewajibkan harga disebut
sebagai estimasi, melarang pengarangan jarak atau waktu tempuh, dan menolak pertanyaan di luar topik. Bahasa jawaban
mengikuti bahasa halaman. Model berbasis reasoning (`gpt-oss`, `qwen3`) otomatis mendapat parameter reasoning yang sesuai.

**Sumber.** Respons hanya menyertakan tautan ke halaman yang benar-benar disebut di dalam jawaban.

### REST API

```http
POST /wp-json/escape-rag/v1/chat
Content-Type: application/json

{
  "message": "Budget 50 ribu, saya di Surabaya Timur",
  "lang": "id",
  "history": [
    { "role": "user", "content": "Saya sedang bosan" },
    { "role": "assistant", "content": "..." }
  ]
}
```

```json
{
  "answer": "**Cantolan Kastok Thrift Store** ...",
  "sources": [{ "title": "Cantolan Kastok Thrift Store", "url": "http://localhost:8088/..." }]
}
```

| Parameter | Tipe | Keterangan |
|---|---|---|
| `message` | string, wajib | Pesan pengguna |
| `lang` | `id` \| `en` | Bahasa jawaban dan prioritas retrieval. Default `id` |
| `history` | array | Maksimal 6 pesan terakhir, dengan `role` berupa `user` atau `assistant` |

Endpoint bersifat publik dan dibatasi per IP (default 20 permintaan per 10 menit, dapat diubah di halaman pengaturan).
Halaman pengaturan juga menyediakan alat **Uji retrieval** untuk melihat skor BM25 tanpa memanggil LLM.

## Theme

Shortcode yang disediakan child theme:

| Shortcode | Keluaran |
|---|---|
| `[me_moods]` | Kartu lima mood beserta tautan ke spot terkait dan tombol pembuka chat |
| `[me_spots]` | Grid spot dengan filter mood, budget, dan area. State filter disinkronkan ke query string |
| `[me_map]` | Daftar spot dan embed Google Maps yang berpindah sesuai spot terpilih |
| `[me_video]` | Embed YouTube dari opsi `me_youtube_url` (Settings › General) |

Setiap spot adalah post biasa dengan meta berikut:

| Meta | Contoh | Keterangan |
|---|---|---|
| `me_mood` | `bored,creative` | Slug mood, dipisah koma |
| `me_area` | `timur` | `barat`, `timur`, `pusat`, `selatan`, atau `utara` |
| `me_cost` | `50` | Perkiraan biaya minimum dalam ribu rupiah, dipakai untuk filter budget |
| `me_price` | `Rp50–200 ribu` | Label harga untuk tampilan |
| `me_type` | `Thrift shop` | Jenis tempat |
| `me_sticker` | `shirt` | Ikon stiker dari `assets/stickers.js` |
| `me_maps` | `Cantolan Kastok Surabaya` | Query Google Maps |
| `me_gallery` | `[12, 13, 14]` | ID attachment galeri. Elemen pertama menjadi featured image |

Elemen dengan atribut `data-open-chat="..."` akan membuka widget chat dan mengirim isi atributnya sebagai pesan.
Seluruh animasi menghormati `prefers-reduced-motion`.

## Struktur proyek

```text
.
├── docker-compose.yml
├── docs/banner.jpg
├── setup/
│   ├── setup.php                   provisioning konten (idempoten)
│   ├── spots.php                   data 15 spot (ID dan EN)
│   ├── content.php                 halaman, form, knowledge base
│   ├── blocks.php                  helper markup blok Gutenberg
│   ├── photos/                     media spot (maks. 1400 px)
│   ├── list-models.php             daftar model pada provider aktif
│   └── test-retrieval.php          uji retrieval dari CLI
└── wp-content/
    ├── themes/micro-escape/
    │   ├── functions.php           helper, shortcode, filter konten
    │   ├── style.css               design token dan seluruh gaya
    │   └── assets/
    │       ├── stickers.js         stiker SVG, StickerBomb, StickerTrail
    │       └── site.js             filter spot, peta, animasi scroll
    └── plugins/escape-rag-chatbot/
        ├── escape-rag-chatbot.php  bootstrap dan pengaturan widget
        ├── includes/
        │   ├── class-prc-index.php indexing dan BM25
        │   ├── class-prc-llm.php   provider, prompt, pemanggilan LLM
        │   ├── class-prc-rest.php  endpoint REST dan rate limit
        │   └── class-prc-admin.php halaman pengaturan
        └── assets/                 widget chat (JS, CSS)
```

## Deployment

Situs membutuhkan PHP 8.x dan MySQL/MariaDB, sehingga tidak dapat di-deploy ke platform statis atau serverless
seperti Vercel. Untuk shared hosting atau VPS:

1. Ekspor situs lokal dengan All-in-One WP Migration atau Duplicator, lalu impor di server tujuan.
2. Simpan ulang permalink melalui *Settings › Permalinks*.
3. Bangun ulang index melalui *Settings › Micro Escape Chatbot › Index ulang semua konten*.
4. Untuk mengirim email dari form, pasang plugin SMTP lalu hapus `skip_mail: on` dari *Additional Settings* form.
   Tanpa SMTP, pesan tetap tersimpan di Flamingo.

## Kredit

- Data dan foto lokasi: riset dan dokumentasi tim Micro Escape
- Efek stiker interaktif diadaptasi dari template HTML *Sticker Bomb — Leave Your Mark*
- Font: [Bagel Fat One](https://fonts.google.com/specimen/Bagel+Fat+One) dan [Bricolage Grotesque](https://fonts.google.com/specimen/Bricolage+Grotesque)
- Harga dan jam operasional lokasi merupakan estimasi dan dapat berubah sewaktu-waktu
