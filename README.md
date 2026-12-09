# Tugas 1 & 2 - REST API Wilayah (City & District)

- Nama : Ni Putu Febriana Pradipta Ningrat
- NIM  : 24010110092
## Perhitungan nomor provinsi
Nomor provinsi = (dua digit terakhir NIM mod 38) + 1
24010110092, 2 digit dibelakang = 92 (perhitungan 38x2 = 76, 92-76 = 16 +1 = 17-> Bali) 


## Daftar Endpoint
Semua URL diawali `/api` dan dikirim dengan header `Accept: application/json`.

### City
| Method | URL | Keterangan |
|---|---|---|
| GET | /cities | Daftar kota, paginasi 10, urut code |
| GET | /provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /cities/{city} | Detail kota + province |
| POST | /cities | Tambah kota |
| PUT/PATCH | /cities/{city} | Ubah kota |
| DELETE | /cities/{city} | Hapus kota (409 jika masih punya kecamatan) |

### District
| Method | URL | Keterangan |
|---|---|---|
| GET | /districts | Daftar kecamatan, paginasi 10, urut code |
| GET | /cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /districts/{district} | Detail kecamatan + city |
| POST | /districts | Tambah kecamatan |
| PUT/PATCH | /districts/{district} | Ubah kecamatan |
| DELETE | /districts/{district} | Hapus kecamatan |

## Menjalankan
    composer install
    cp .env.example .env && php artisan key:generate
    php artisan migrate:fresh --seed
    php artisan serve
