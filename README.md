# Liburutegia – Azterketaren ebazpena

ZIWG moduluko 1. ebaluazioko azterketaren (Liburutegia) ebazpena, Laravel + Breeze erabiliz.

## Zer dago hemen?

- **Modeloak eta erlazioak:** `Generoa` 1:N `Liburua` eta `Egilea` 1:N `Liburua` (`app/Models`).
- **Migrazioak, factory-ak eta seeder-ak:** `database/`.
- **Liburuen CRUDa azal-irudiarekin:** `LiburuaController`, `StoreLiburuaRequest`, `UpdateLiburuaRequest`.
- **Rolak:** `Role` enuma (`admin` / `user`). Liburuak admin-ek bakarrik kudea ditzakete (bestela 403).
- **Testak (Pest):** `tests/Feature/LiburuaTest.php`, `RoleTest.php` eta `DatabaseSeederTest.php`.

## Martxan jartzea

```bash
composer setup                 # menpekotasunak, .env, gakoa, migrazioak eta assets-ak
php artisan migrate:fresh --seed
php artisan storage:link       # azal-irudiak ikusteko
composer run dev
```

Seeder-ak sortzen dituen erabiltzaileak:

| Erabiltzailea | Emaila | Pasahitza |
|---|---|---|
| Admin | `admin@liburutegia.eus` | `Admin-12345` |
| Irakurlea | `irakurlea@liburutegia.eus` | `Admin-12345` |

## Testak

```bash
php artisan test
```

Test hauek zure azterketako proiektura kopia ditzakezu (`database/factories`-eko lau factory-ekin batera) zure soluzioa egiaztatzeko.
