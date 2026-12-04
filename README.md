# Richard Luxury Hotel

A PHP + MySQL starter platform for a luxury hotel in Lagos. It includes a responsive public website, room/space/service discovery, booking request flow, and a simple admin area.

## Requirements
- PHP 8.1+
- MySQL 8+ (or MariaDB)
- Apache/Nginx, or PHP's built-in server for local development
- VS Code

## Run locally
1. Extract the ZIP and open this folder in VS Code.
2. Create a MySQL database named `richard_luxury_hotel`.
3. Import `database/schema.sql` using phpMyAdmin or the MySQL CLI.
4. Copy `config/config.example.php` to `config/config.php` and update the database credentials.
5. From the project folder, run:
   ```bash
   php -S localhost:8000
   ```
6. Open `http://localhost:8000`.

The app uses `index.php` as its front controller. Apache deployments should point the document root to this folder and enable PHP.

## Admin access
For the first local setup, create an admin account using the password hash generator:
```bash
php -r "echo password_hash('ChangeThisPassword!', PASSWORD_DEFAULT), PHP_EOL;"
```
Then insert the generated hash:
```sql
INSERT INTO admins (name, email, password_hash)
VALUES ('Hotel Administrator', 'admin@richardluxuryhotel.com', 'PASTE_HASH_HERE');
```
Visit `/admin/login.php`. Change the password immediately after setup.

## Included features
- Responsive hotel landing page with hero video support and gallery
- Room, private-space and service catalogue
- Booking request form with guest, date, room/space and service selections
- Server-side validation and prepared SQL statements
- Admin login, dashboard, booking status updates
- SQL schema and sample catalogue content

## Important before launch
This is a development starter, not a production-ready reservation/payment system. Before accepting real bookings:
- Add CSRF protection and rate limiting to all public forms.
- Add email/SMS confirmations and a proper password reset flow.
- Integrate a payment provider (e.g. Paystack for NGN cards and an appropriate international card option); never store card details.
- Add availability/overbooking controls using database transactions and date-overlap checks.
- Configure HTTPS, secure cookies, backups, logging, and production secrets.
- Replace demo imagery with licensed hotel photography and add your real address, policies, tax details and contact information.
- Have a qualified developer review security and local compliance.

## Media
Place licensed hotel media in `assets/media/`.
- `hotel-hero.mp4` is the optional hero video. If it is absent, the site displays its image fallback.
- Replace the remote Unsplash image URLs in `index.php` with your own images before launch.
