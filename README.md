# Aspirasi Siswa - Platform Pengaduan & Aspirasi Sekolah

Platform web berbasis Laravel untuk memudahkan siswa dalam menyampaikan aspirasi, keluhan, dan ide kreatif demi kemajuan sekolah.

## Cuplikan Layar

![Tampilan Welcome](screenshots/welcome.png)
![Dashboard Admin](screenshots/admin-dashboard.png)
![Dashboard Siswa](screenshots/user-dashboard.png)

## Fitur Utama

- **Dashboard Siswa**: Kirim dan pantau status aspirasi secara real-time.
- **Manajemen Admin**: Tinjau, hapus, dan perbarui status pengerjaan aspirasi.
- **Lampiran Berkas**: Dukungan unggah gambar/dokumen sebagai bukti pendukung.
- **Pembersihan Otomatis**: Menghapus file lama saat diganti atau dihapus untuk menghemat ruang server.
- **UI Responsif**: Tampilan modern yang nyaman diakses dari perangkat mobile maupun desktop.

## Cara Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek di lingkungan lokal Anda:

1.  **Clone Repositori**
    ```bash
    git clone https://github.com/username/habib.git
    cd habib
    ```

2.  **Salin File Konfigurasi Environment**
    ```bash
    cp .env.example .env
    ```
    *Jangan lupa untuk menyesuaikan konfigurasi database di file `.env`.*

3.  **Install Dependensi (PHP & JS)**
    ```bash
    composer install
    npm install && npm run dev
    ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Jalankan Database Migration**
    ```bash
    php artisan migrate
    ```

6.  **Hubungkan Folder Storage**
    ```bash
    php artisan storage:link
    ```

7.  **Jalankan Server Lokal**
    ```bash
    php artisan serve
    ```

## Lisensi

Proyek ini bersifat open-source di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
