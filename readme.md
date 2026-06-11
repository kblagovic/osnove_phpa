# Sport oprema - Osnove PHPa

Demo aplikacija za kolegij Osnove PHPa. Trgovina sportske opreme, s upravljanjem podataka.

# Funkcionalnosti

- Registracija i prijava korisnika
- Dvije uloge: **admin** (CRUD nad proizvodima) i **user** (samo pregled)
- Sigurnost:
  - statements protiv SQL injectiona
  - `password_hash` / `password_verify` (bcrypt)
  - `session_regenerate_id` protiv session fixationa
  - `htmlspecialchars` protiv XSS-a
  - POST za destruktivne akcije (delete)

# Tehnologije

-PHP 8.2
-MySQL (MySQLi sučelje)
-XAMPP (Apache + MySQL)

# Pokretanje

1. Instalirati XAMPP i pokrenuti Apache + MySQL.
2. Kopirati ovaj folder u `htdocs/`.
3. U phpMyAdmin uvesti `sql/baza.sql`.
4. Otvoriti `http://localhost/osnove_phpa/`.

# Pristup

-Admin: korisničko ime `admin`, lozinka `admin123`
-User: kreiraj kroz formu za registraciju