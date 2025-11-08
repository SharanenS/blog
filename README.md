# PHP MySQL Blog Application

This project is a simple blog application using PHP, MySQL, HTML, CSS, and JavaScript.

Features:
- User registration, login, logout
- User roles (basic) and authorization so users can only manage their own posts
- Create, read, update, delete blog posts
- Markdown editor for writing posts (SimpleMDE)
- Responsive UI with blue/white/blue-grey liquid glass style

Local setup:
1. Install PHP (7.4+) and MySQL or use XAMPP/WAMP.
2. Create a MySQL database, e.g., `blog_app`.
3. Import `db/schema.sql` into the database.
4. Update `config.php` with your DB credentials.
5. (Optional) Install Composer dependencies for Markdown rendering and sanitization:

```powershell
cd 'D:\Sem03\Web programming 2\blog'
composer install
```

6. Put the `blog` folder into your web server document root (htdocs or www) or run PHP built-in server for quick testing:

```powershell
php -S localhost:8000
```

7. Visit `http://localhost/blog/` (or `http://localhost:8000/` if using built-in server).

Hosting (InfinityFree example):
1. Create an account at InfinityFree (https://infinityfree.net/) and create a new hosting site.
2. In the control panel, create a MySQL database and note the host, DB name, username, and password.
3. Upload the contents of the `blog` folder to the `htdocs` directory of your InfinityFree site using the file manager or FTP.
4. Import `db/schema.sql` using the control panel's phpMyAdmin tool.
5. Edit `config.php` on the server to use the hosting DB credentials and set `'base_url' => '/'` if needed.
6. Ensure files are readable and visit your public URL.

Note: Some free hosts restrict Composer usage; if so run `composer install` locally and upload the `vendor/` directory.

3-minute demo script (MP4):
This script keeps the demo concise and covers all required flows. Aim for ~3 minutes total.

0:00–0:20 — Intro
- Show the hosted URL in the browser address bar and a quick site overview (home page).

0:20–0:50 — Registration & Login
- Click Register and create a short test user (or show demo user credentials).
- Log in and show a brief confirmation (flash message).

0:50–1:40 — Create a Post
- Open "New Post", enter a title and some Markdown content (header, bold, link, image if you want).
- Save and show the single-post page with rendered content.

1:40–2:20 — Edit & Update
- Click Edit, change text, save, and show update (flash message + updated content).

2:20–2:50 — Delete
- Delete the post, then show it removed from the list.

2:50–3:00 — Close
- Show the hosted URL again and provide a short wrap-up line.

Recording tips:
- Use OBS Studio or Windows Game Bar to record. Record at 720p or 1080p. Keep audio minimal — speak the steps clearly.
- Export as MP4. Keep file size reasonable by using 720p if bandwidth limited.

Security notes:
- Passwords use PHP password_hash().
- Use prepared statements to prevent SQL injection.
- Sanitize HTML output; markdown rendering uses parsedown with HTML sanitization recommended.
