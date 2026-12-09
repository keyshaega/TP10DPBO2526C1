# TP10 DPBO 2025/2026 C1 - Sweetcrumb Bakery

## Janji

Saya **Keysha Ega Magani** dengan NIM **2507925** mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek. Untuk keberkahan-Nya, saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Konsep Program

Program ini merupakan implementasi **Object-Oriented Programming (OOP)** menggunakan **PHP Native** dengan arsitektur **Model-View-ViewModel (MVVM)** dan konsep **Pure HTML View**.

Program bernama **Sweetcrumb Bakery**, yaitu aplikasi web sederhana untuk mengelola data operasional toko bakery. Aplikasi menyediakan fitur untuk mengelola kategori produk, produk, pelanggan, dan pesanan.

Arsitektur MVVM membagi program menjadi tiga komponen utama:

1. **Model**

   Model bertanggung jawab terhadap struktur data serta interaksi dengan database. Pada project ini, Model menjalankan operasi pengambilan, penambahan, pengubahan, dan penghapusan data menggunakan PDO.

2. **View**

   View bertanggung jawab menampilkan antarmuka kepada pengguna. Seluruh file View menggunakan format **HTML murni (`.html`)** dan placeholder `{{...}}`. File View tidak berisi tag PHP maupun proses bisnis.

3. **ViewModel**

   ViewModel menjadi penghubung antara Model dan View. ViewModel memproses input, mengambil data dari Model, menyiapkan data untuk ditampilkan, melakukan sanitasi menggunakan `htmlspecialchars()`, serta mengisi placeholder pada template HTML.

   Proses data binding dilakukan dengan membaca template menggunakan `file_get_contents()` dan mengganti placeholder menggunakan `str_replace()`.

### Alur MVVM

```text
          User
           |
           v
     View (.html)
           |
           | Aksi / Request
           v
   ViewModel (.php)
           |
           | Meminta / mengolah data
           v
      Model (.php)
           |
           | Query PDO
           v
      MySQL Database

   Hasil dari Model
           |
           v
      ViewModel
           |
           | Data binding:
           | file_get_contents()
           | str_replace()
           v
     View (.html)
           |
           v
   Tampilan diperbarui
```

## Fitur Program

1. **Dashboard**

   Menampilkan ringkasan jumlah kategori, produk, pelanggan, dan pesanan yang tersimpan di database.

2. **CRUD Kategori**

   Pengguna dapat:
   - Menampilkan seluruh kategori.
   - Menambahkan kategori baru.
   - Mengubah data kategori.
   - Menghapus kategori.

3. **CRUD Produk**

   Pengguna dapat:
   - Menampilkan seluruh produk.
   - Menambahkan produk baru.
   - Mengubah data produk.
   - Menghapus produk.
   - Menghubungkan produk dengan kategori yang tersedia.

4. **CRUD Pelanggan**

   Pengguna dapat:
   - Menampilkan seluruh pelanggan.
   - Menambahkan pelanggan baru.
   - Mengubah data pelanggan.
   - Menghapus pelanggan.

5. **CRUD Pesanan**

   Pengguna dapat:
   - Menampilkan seluruh pesanan.
   - Menambahkan pesanan baru.
   - Mengubah data pesanan.
   - Menghapus pesanan.
   - Menghubungkan pesanan dengan data pelanggan dan produk.

6. **Validasi dan Keamanan Data**

   Program menerapkan beberapa mekanisme untuk menjaga data yang diproses, antara lain:
   - Validasi input pada proses pengelolaan data.
   - PDO prepared statements untuk menjalankan query database.
   - `htmlspecialchars()` untuk melakukan sanitasi output sebelum dimasukkan ke template.
   - Constraint Primary Key dan Foreign Key untuk menjaga konsistensi relasi antartabel.

## Struktur Database

Database yang digunakan bernama `sweetcrumb_bakery` dan terdiri dari empat tabel:

1. **categories**

   Menyimpan data kategori produk.

   Kolom:
   - `id` — Primary Key.
   - `name` — Nama kategori.
   - `description` — Deskripsi kategori.

2. **products**

   Menyimpan data produk bakery.

   Kolom:
   - `id` — Primary Key.
   - `category_id` — Foreign Key yang mengacu pada `categories.id`.
   - `name` — Nama produk.
   - `price` — Harga produk.
   - `stock` — Jumlah stok.
   - `description` — Deskripsi produk.

3. **customers**

   Menyimpan data pelanggan.

   Kolom:
   - `id` — Primary Key.
   - `name` — Nama pelanggan.
   - `phone` — Nomor telepon.
   - `email` — Email pelanggan.
   - `address` — Alamat pelanggan.

4. **orders**

   Menyimpan data pesanan pelanggan.

   Kolom:
   - `id` — Primary Key.
   - `customer_id` — Foreign Key yang mengacu pada `customers.id`.
   - `product_id` — Foreign Key yang mengacu pada `products.id`.
   - `quantity` — Jumlah produk yang dipesan.
   - `order_date` — Tanggal pesanan.
   - `status` — Status pesanan.

### Relasi Antar Tabel

```text
categories
    |
    | 1 : N
    v
 products

customers
    |
    | 1 : N
    v
  orders
    ^
    | N : 1
 products
```

Relasi yang diterapkan:
- `products.category_id` → `categories.id`
- `orders.customer_id` → `customers.id`
- `orders.product_id` → `products.id`

Dengan demikian, database memiliki **4 tabel dan 3 relasi Foreign Key**. Penghapusan data kategori, produk, atau pelanggan yang masih digunakan oleh data lain akan dibatasi oleh constraint database (`ON DELETE RESTRICT`) agar integritas relasi tetap terjaga.

## Penerapan Materi MVVM

Penerapan materi pada project ini mengikuti ketentuan Modul 11: Model-View-ViewModel (MVVM).

| Materi | Penerapan dalam Project |
|---|---|
| Model | Class pada folder `Models/` mengelola query dan interaksi dengan database. |
| View | File pada folder `Views/` menggunakan HTML murni dengan placeholder `{{...}}`. |
| ViewModel | Class pada folder `ViewModels/` menghubungkan Model dengan View dan menyiapkan data untuk ditampilkan. |
| Data Binding | Menggunakan `file_get_contents()` dan `str_replace()` untuk mengisi placeholder pada template HTML. |
| Sanitasi | Menggunakan `htmlspecialchars()` pada data yang ditampilkan ke View. |
| Database | Menggunakan MySQL dengan koneksi PDO. |

## Struktur Folder

```text
TP10DPBO2526C1/
│
├── project/
│   ├── config/
│   │   └── database.php
│   │
│   ├── database/
│   │   └── sweetcrumb_bakery.sql
│   │
│   ├── Models/
│   │   ├── BaseModel.php
│   │   ├── CategoryModel.php
│   │   ├── ProductModel.php
│   │   ├── CustomerModel.php
│   │   └── OrderModel.php
│   │
│   ├── ViewModels/
│   │   ├── BaseViewModel.php
│   │   ├── CategoryViewModel.php
│   │   ├── ProductViewModel.php
│   │   ├── CustomerViewModel.php
│   │   └── OrderViewModel.php
│   │
│   ├── Views/
│   │   ├── layout.html
│   │   ├── dashboard.html
│   │   ├── error.html
│   │   ├── category_list.html
│   │   ├── category_form.html
│   │   ├── category_row.html
│   │   ├── product_list.html
│   │   ├── product_form.html
│   │   ├── product_row.html
│   │   ├── customer_list.html
│   │   ├── customer_form.html
│   │   ├── customer_row.html
│   │   ├── order_list.html
│   │   ├── order_form.html
│   │   └── order_row.html
│   │
│   ├── assets/
│   │   └── style.css
│   │
│   └── index.php
│
├── dokumentasi/
│   └── README.md
│
└── README.md
```

