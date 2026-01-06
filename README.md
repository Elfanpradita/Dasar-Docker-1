# Docker CRUD Artikel (PHP + Apache + MySQL)

Template **CRUD Artikel sederhana** menggunakan **PHP Native**, **Apache**, dan **MySQL** berbasis **Docker**. Cocok untuk belajar CRUD, tugas kuliah, atau dasar migrasi ke Laravel.

---

## Teknologi

* Docker & Docker Compose
* PHP 8.x (Apache)
* MySQL 8.x (auto-init table)

---

## Fitur

* CRUD Artikel (Create, Read, Update, Delete)
* Koneksi database via PDO
* Tabel `artikels` otomatis dibuat saat container pertama kali dijalankan
* Semua konfigurasi via `.env`

---

## Cara Menjalankan

```bash
docker compose up -d --build
```

Akses aplikasi:

```
http://localhost:8080
```

---

## Struktur Singkat

```bash
src/                 # Source code PHP
index.php            # CRUD Artikel
docker/mysql/init/   # Auto create table
```

---

## Catatan

* Script SQL hanya berjalan saat MySQL volume pertama kali dibuat
* Untuk reset database, gunakan `docker compose down -v`

---

✨ Simple, siap pakai, dan mudah dikembangkan
