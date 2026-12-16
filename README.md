# PlayZone

PS5 gaming lounge booking portal built with CodeIgniter 4 and MySQL. ICT600 group project.

Customers register as Personal or Corporate, book a 2-hour session and pay through a mock FPX form. The administrator manages bookings and customers and views the revenue report.

## Setup on your laptop

You need XAMPP (PHP 8.2 or newer), Composer and Git.

1. Clone the project and open its folder.

   ```
   git clone https://github.com/TheAlyss/PlayZone.git
   cd PlayZone
   ```

2. Download CodeIgniter. If Composer says `ext-intl` is missing, open `php.ini` from XAMPP, remove the `;` in front of `extension=intl`, then run it again.

   ```
   composer install
   ```

3. Copy `.env.example` and name the copy `.env`.

4. Start **Apache** and **MySQL** in XAMPP. Open http://localhost/phpmyadmin, create a database named `playzone_db`, and import `database/playzone.sql`.

5. Start the website, then open http://localhost:8080.

   ```
   php spark serve
   ```

The sample accounts are listed at the top of `database/playzone.sql`. Import the file again any time to reset the data.

## Where things are

| Folder | What is inside |
| --- | --- |
| `app/Views` | Pages (HTML) |
| `public/css/style.css` | Colours, fonts and design |
| `public/images` | Facility photos |
| `app/Controllers` | Page logic |
| `app/Models` | Database queries and validation rules |
| `app/Filters` | Login and role checks |
| `app/Config/Routes.php` | List of URLs |
| `database/playzone.sql` | Tables and sample data |

## Working together

1. Run `git pull` before you start.
2. Change only the pages that are yours. One person looks after `style.css` and `layouts/main.php`.
3. Do not change `name="..."`, `id="..."`, `csrf_field()` or anything inside `<?= ... ?>`.
4. Test the page, then commit and push.
