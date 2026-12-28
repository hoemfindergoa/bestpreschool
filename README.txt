BEST PRESCHOOL AND DAYCARE - PHP + MySQL WEBSITE (PHP 7.4 or newer)

1. Upload all files to public_html.
2. phpMyAdmin > choose your empty database > Import > database/bestpreschool.sql
3. config.php: fill in DB_HOST, DB_NAME, DB_USER, DB_PASS.
4. Make the "uploads" folder writable (755 or 775). It holds pictures added in the admin.
5. Open yourdomain.com/admin/ and log in to both accounts. Each asks for a new password.
6. Resend API Key: paste the key and press "Save & send test email".
7. Email Settings: set who receives the enquiries.
8. Site Settings: phone, WhatsApp, email, address (the supplied ones are examples).

Forgot the Super Admin password: see SUPERADMIN_RESET_PASS in config.php.
Backup: Admin > Database & Backup, plus a copy of the "uploads" folder.
Schools from Excel: Admin > School Locations > Import CSV.
Nginx hosting only: block web access to /database, /includes, *.sql and README.txt.

UPDATING FROM AN OLDER VERSION: keep config.php and uploads, upload the other files, then import
database/bestpreschool.sql into your existing database. It only adds what is missing.
