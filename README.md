# Campus Student & Major Directory 🎓🏫

Sistem Manajemen Data Mahasiswa dan Program Studi Kampus berbasis **Laravel**. Dirancang untuk mengelola repositori data induk mahasiswa, pemetaan jurusan, dan dashboard direktori kampus terpadu.

---

## ✨ Fitur Utama

- 👨‍🎓 **Direktori Mahasiswa**: Pendataan profil, NIM, status akademik, dan jurusan mahasiswa.
- 🏛️ **Manajemen Jurusan**: Pengelolaan jurusan, program studi, dan fakultas.
- 📊 **Dashboard Informasi**: Tampilan ringkasan statistik mahasiswa terdaftar.

---

## 📁 Struktur Direktori

```text
campus-student-directory/
├── app/
│   ├── Http/Controllers/    # MahasiswaController, dsb.
│   └── Models/              # Mahasiswa, Jurusan, User
├── database/migrations/     # Skema tabel mahasiswas & jurusans
├── resources/views/         # Antarmuka tampilan Blade
├── routes/web.php           # Routing aplikasi
└── README.md
```

---

## 🚀 Panduan Menjalankan

```bash
git clone https://github.com/sulthan3849/campus-student-directory.git
cd campus-student-directory
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```
