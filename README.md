🤖 HR Bot -- Chatbot Peraturan Perusahaan
========================================

HR Bot adalah **chatbot berbasis AI (Google Gemini)** yang terintegrasi dengan dokumen PDF aturan perusahaan.\
Chatbot ini dibangun dengan:

-   **PHP (backend)**

-   **Gemini API** (via `GeminiHelper`)

-   **Redis** untuk menyimpan memori percakapan per user

-   **UUID** untuk identifikasi user tanpa login

-   **Frontend (HTML, CSS, JS, Tailwind + Marked.js)** dengan bubble chat interaktif

Aplikasi ini memungkinkan karyawan untuk menanyakan isi peraturan perusahaan melalui chat, dengan jawaban yang **natural, formal, terstruktur, dan ramah**.

* * * * *

🚀 Fitur Utama
--------------

-   Chat bubble di pojok kanan bawah, klik → panel chatbot muncul.

-   Jawaban hanya berdasarkan isi **dokumen PDF** (tidak ngide/keluar konteks).

-   **Memory percakapan** per user (disimpan di Redis, otomatis reset jika tidak ada aktivitas 24 jam).

-   Identifikasi user tanpa login menggunakan **UUID (disimpan di localStorage)**.

-   Tampilan respons rapi dengan **Tailwind Typography** (list, bold, heading).

-   **Greeting & perkenalan otomatis** jika user menyapa atau bertanya "siapa kamu".

* * * * *

📂 Struktur Proyek
------------------
```
project-root/
├── assets/
│   └── base/
│       └── peraturan-perusahaan.pdf
├── api/
│   └── chatbot.php       # Backend API endpoint
├── vendor/               # Composer dependencies
├── .env                  # Konfigurasi API key Gemini
├── index.html            # Frontend chat UI
└── README.md             # Dokumentasi
```
* * * * *

🔧 Instalasi
------------

### 1\. Clone repository
```
git clone https://github.com/artapamudaid/hrbot.git
cd hrbot
```

### 2\. Install dependency PHP

Pastikan sudah ada **Composer**.

```
composer install
```

Library yang digunakan:

-   `artapamudaid/gemini-helper`

-   `predis/predis`

-   `ramsey/uuid`

-   `vlucas/phpdotenv`

### 3\. Setup `.env`

Copy file `.env-example` ke `.env` di root project:

```
API_GEMINI=your-gemini-api-key
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### 4\. Pastikan Redis jalan

Cek via CLI:

```
redis-cli
127.0.0.1:6379> ping
PONG
```

### 5\. Jalankan server lokal

Jika pakai PHP built-in server (misal run di port 8888):

```
php -S localhost:8888
```

* * * * *

🖥️ Penggunaan
--------------

1.  Buka browser → `http://localhost:8888`

2.  Klik **bubble robot** di kanan bawah → panel chatbot terbuka.

3.  Tulis pertanyaan (contoh: *"Bagaimana aturan cuti tahunan?"*).

4.  Bot akan menjawab **hanya berdasarkan isi PDF**.

5.  Jika user kembali membuka website, session akan tetap sama (UUID di localStorage).

6.  Jika user tidak aktif 24 jam → percakapan direset otomatis.

* * * * *

📖 Contoh Redis Command
-----------------------

```
# Lihat semua session:
redis-cli keys "chat:*"

# Cek history user tertentu:

redis-cli lrange chat:<sessionId> 0 -1

# Cek panjang history:
redis-cli llen chat:<sessionId>

```

* * * * *

✨ Catatan
---------

-   Bot hanya menjawab berdasarkan isi **`peraturan-perusahaan.pdf`**.

-   Tidak akan menjawab hal di luar dokumen (AI tidak boleh ngide).

-   Tampilan chat mendukung **Markdown**: bold, list, heading → diformat rapi dengan :
 ```<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>```

* * * * *

📜 Lisensi
----------

MIT License -- bebas digunakan dan dikembangkan sesuai kebutuhan.