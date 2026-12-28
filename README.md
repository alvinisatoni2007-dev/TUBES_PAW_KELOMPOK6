# WanMoein Space

Aplikasi web Laravel untuk coffee shop: transaksi penjualan, stok bahan baku, belanja, HPP & BEP, dan laporan.

## Menjalankan di laptop
Butuh PHP 8.2+, Composer, Node.js, dan MySQL.

1. Buat database `db_wanmoein`.
2. Di folder proyek jalankan:

```
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Akun demo (password: `password`)
| Peran | Email |
|---|---|
| Pemilik | pemilik@wanmoein.test |
| Staf | staf@wanmoein.test |

## REST API (GET, Basic Auth, khusus pemilik)
| Endpoint | Isi |
|---|---|
| `/api/pembelian`, `/api/pembelian/{id}` | Data belanja bahan |
| `/api/pengguna` | Data pengguna |
| `/api/biaya-tetap` | Biaya tetap |
| `/api/laporan/penjualan` | Ringkasan penjualan |
| `/api/laporan/hpp` | HPP dan BEP |

## Test
```
php artisan test
```