# KB-TK Al Fath Semarang Website

A school profile website for KB-TK Islam Al Fath Semarang, a playgroup and kindergarten, with an admin panel for managing news and the gallery.

## Features

- Home page with the three latest news items
- Playgroup (KB), kindergarten (TK), gallery, and contact pages
- News list and details
- Admin panel for news and the gallery

## Tech Stack

- PHP
- MySQL
- Tailwind CSS through a CDN
- AOS (Animate On Scroll)

## Getting Started

Prerequisites: PHP and MySQL, for example through XAMPP.

1. Place the repository inside the `htdocs` folder.
2. Import `admin/database.sql` through phpMyAdmin. This file creates the `kbtk_alfath` database. The connection is configured in `admin/config.php`.
3. Start Apache and MySQL.
4. Open `http://localhost/kbtk-alfath-website/` in a browser.

## Notes

- On a database created from an earlier `database.sql`, run `ALTER TABLE berita ADD COLUMN excerpt VARCHAR(255) NULL AFTER konten;` in phpMyAdmin. Without this column, saving news fails.
- The default login is `admin` with password `admin123`. Change it before publishing the site: `php admin/set_password.php admin`.
- If your database was created from an earlier `database.sql`, the old password hash no longer works. Run the command above to set a new password.
- A static version is available in [kbtk-alfath-website-v2](https://github.com/rifkihariyanto25/kbtk-alfath-website-v2).

## License

Copyright (c) 2025 RAFFZ Project. All rights reserved. See [LICENSE](LICENSE). Contact: [Rifki Aditya Hariyanto](https://github.com/rifkihariyanto25).

