# PlayZone

PS5 gaming lounge booking portal built with CodeIgniter 4 and MySQL. ICT600 group project.

Customers register as Personal or Corporate, book a 2-hour session and pay through a mock FPX form. The administrator manages bookings and customers and views the revenue report.

**Live website:** https://thealyss.alwaysdata.net/playzone/

## Run it on a laptop

Only needed to change or test the code. You need XAMPP (PHP 8.2 or newer, with `intl` enabled), Composer and Git.

1. Run these commands.

   ```
   git clone https://github.com/TheAlyss/PlayZone.git
   cd PlayZone
   composer install
   ```

2. Copy `.env.example` and name the copy `.env`.
3. Start MySQL in XAMPP, create a database named `playzone_db`, and import `database/playzone.sql`. The sample accounts are listed at the top of that file.
4. Run `php spark serve`, then open http://localhost:8080.

## Where things are

| Folder | What is inside |
| --- | --- |
| `app/Views` | Pages (HTML) |
| `public/css/style.css` | Colours, fonts and design |
| `public/images` | Logo and facility photos |
| `app/Controllers` | Page logic |
| `app/Models` | Database queries and validation rules |
| `app/Filters` | Login and role checks |
| `app/Config/Routes.php` | List of URLs |
| `database/playzone.sql` | Tables and sample data |

## Team

| Name | Role | Work on the system |
| --- | --- | --- |
| Muhamad Aiman bin Zulmahjedi | Project Leader & Back-End Developer | Database, login, booking, payment and admin functions, security, deployment |
| Muhammad Danial Haziq bin Hermansyah | Front-End Developer & System Analyst | Design of the Home, About, Games & Facilities, Website Policy, Profile, Booking and Payment pages |
| Aimar Rifqi bin Ahmad Tamizi | Front-End Developer & UI Designer | Theme and visual style of every page, including Log In, Register and Admin |
