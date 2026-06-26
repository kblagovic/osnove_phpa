# Sportska oprema - Osnove PHPa

Demo aplikacija za kolegij Osnove PHPa. Trgovina sportske opreme, s upravljanjem baze podataka.

# funkcionalnosti

- registracija i prijava korisnika
- dvije uloge: **admin** (CRUD nad proizvodima) i **user** (samo pregled)
- sigurnost:
  - statements protiv SQL injectiona
  - `password_hash` / `password_verify` (bcrypt)
  - `session_regenerate_id` protiv session fixationa
  - `htmlspecialchars` protiv XSS-a
  - POST za destruktivne akcije (delete)

# alati

-PHP 8.2
-MySQL (MySQLi sučelje)
-XAMPP (Apache + MySQL)

# pokretanje

1. Instalirati XAMPP i pokrenuti Apache + MySQL.
2. Kopirati ovaj folder u `htdocs/`.
3. U phpMyAdmin uvesti `sql/baza.sql`.
4. Otvoriti `http://localhost/osnove_phpa/`.

# pristup

-Admin: korisničko ime `admin`, lozinka `admin123`
-User: kreirati kroz formu za registraciju