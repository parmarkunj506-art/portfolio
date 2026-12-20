# Developer Portfolio Website (PHP + MySQL)

## Requirements
- Windows 10/11
- XAMPP with Apache and MySQL
- A modern browser and a code editor such as VS Code

## Installation
1. Extract `developer_portfolio.zip`.
2. Copy the `developer_portfolio` folder into `C:\xampp\htdocs\`.
3. Open XAMPP Control Panel and start **Apache** and **MySQL**.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select the included `database.sql`, then click **Import**.
   - The SQL creates the `developer_portfolio` database and sample project rows.
6. Open `C:\xampp\htdocs\developer_portfolio\includes\db.php`.
7. Check `$username` and `$password`. Default XAMPP is commonly `root` with a blank password. Set your actual MySQL credentials if different.
8. Visit `http://localhost/developer_portfolio/`.

## Customize the portfolio
- Change the sample name, intro and email in `index.php` (search for `Alex Morgan` and `hello@example.com`).
- Edit skill cards directly in `index.php`.
- Add or edit projects in phpMyAdmin -> `developer_portfolio` -> `projects`.
  - `title`, `description`, `tech_stack` are required.
  - `project_url` can be a GitHub/demo URL.
  - `image_url` can be a relative path such as `assets/images/project-one.jpg` or a full HTTPS image URL.
  - Set `is_featured` to `1` to show the project.
- Contact form messages are saved in the `messages` table. View them in phpMyAdmin.

## Folder structure
- `index.php` - portfolio homepage and project listing
- `contact.php` - validates and stores contact form submissions
- `includes/db.php` - PDO database connection
- `database.sql` - database and tables
- `assets/css/style.css` - responsive dark design and animations
- `assets/js/main.js` - mobile menu, reveal animation, counters and card tilt

## Included animations
- Scroll reveal using IntersectionObserver
- Floating code window and info cards
- Rotating orbit rings and decorative badge
- Animated availability pulse and code cursor
- Count-up statistics
- Project hover zoom and pointer tilt
- Smooth scrolling and mobile navigation transitions

## Notes
- Replace all sample portfolio details with your own before submitting.
- This is a starter internship project, not a production-ready CMS. There is no admin login; use phpMyAdmin to manage project records and read messages.
- For public hosting, use HTTPS, a non-root database account, environment-based secrets, spam protection (such as CAPTCHA/rate limiting), and server-side error logging. Do not publish your local XAMPP setup directly.
