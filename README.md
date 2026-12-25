<p align="center">
  <img src="docs/screenshots/banner.png" width="100%" alt="A price tag that reads: CampusKart, the campus marketplace where an admin checks every student and every listing. Behind it, the home page on a computer and on a phone.">
</p>

<h1 align="center">CampusKart</h1>

<p align="center">
  A marketplace where university students buy and sell the things they no longer need:<br>
  books, calculators, laptops, watches and more.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8-07394c?logo=php&logoColor=white" alt="PHP 8">
  <img src="https://img.shields.io/badge/MySQL_%2F_MariaDB-PDO-07394c?logo=mariadb&logoColor=white" alt="MySQL or MariaDB through PDO">
  <img src="https://img.shields.io/badge/JavaScript-no_framework-07394c?logo=javascript&logoColor=white" alt="JavaScript, no framework">
  <img src="https://img.shields.io/badge/Apache-XAMPP-07394c?logo=xampp&logoColor=white" alt="Apache, XAMPP">
  <img src="https://img.shields.io/badge/Pattern-custom_MVC-355aff" alt="Custom MVC">
</p>

<p align="center">
  <a href="#a-look-inside"><b>Screenshots</b></a> &nbsp;|&nbsp;
  <a href="#features"><b>Features</b></a> &nbsp;|&nbsp;
  <a href="#run-it-on-your-computer"><b>Run it</b></a> &nbsp;|&nbsp;
  <a href="#demo-accounts"><b>Demo accounts</b></a> &nbsp;|&nbsp;
  <a href="#how-the-code-is-organised"><b>Code</b></a>
</p>

---

Selling a used textbook in a public group means dealing with strangers. CampusKart keeps it on campus. An admin checks each student ID before the account opens, and checks each item before anyone can see it.

I built it for the **Web Technologies** course at **American International University-Bangladesh (AIUB)**, in plain PHP with no framework.

```mermaid
flowchart LR
    A["Student signs up"] --> B{"Admin checks<br>the student"}
    B -- Approved --> C["Student posts an item<br>with a photo"]
    C --> D{"Admin checks<br>the item"}
    D -- Approved --> E["Item goes live"]
    E -- "Seller edits it" --> D
    E --> F["Buyer shows interest<br>or sends a message"]
    F ~~~ G["&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"]
    style G fill:none,stroke:none
```

## A look inside

### Find something

Search by name, then narrow the list by price, category or date.

<img src="docs/screenshots/home.png" width="100%" alt="Home page with product cards, a search box and a filter panel">

### Check the item, then talk to the seller

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/product.png" alt="Product page for a Raspberry Pi 5 with its price, condition, description and seller"></td>
    <td width="50%"><img src="docs/screenshots/messages.png" alt="Inbox with a conversation about the price of a Raspberry Pi 5"></td>
  </tr>
  <tr>
    <td>Price, condition and seller on one page. <b>I'm Interested</b> gives the seller your number, and you can take it back.</td>
    <td>One conversation per person. Every message shows which item it is about.</td>
  </tr>
</table>

### Keep the marketplace clean

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/admin-dashboard.png" alt="Admin dashboard with counts of waiting students and items"></td>
    <td width="50%"><img src="docs/screenshots/admin-approvals.png" alt="Admin page with two items waiting to be approved or rejected"></td>
  </tr>
  <tr>
    <td>The dashboard shows how many students and items are waiting.</td>
    <td>A new item waits here until an admin approves or rejects it.</td>
  </tr>
</table>

### Use it on a phone

<img src="docs/screenshots/phones.png" width="100%" alt="Home, product and inbox pages on three phones">

<details>
<summary><b>More screenshots</b></summary>
<br>

**The seller's view: who is interested, and how to reach them**

<img src="docs/screenshots/buyers.png" width="100%" alt="A seller's own item with a list of interested buyers and their phone numbers">

**The admin's user list**

<img src="docs/screenshots/admin-users.png" width="100%" alt="Admin list of all users with their ID, contact details and status">

</details>

<sub>Every person, phone number and conversation in these pictures is made up.</sub>

## Features

**For students**

- Sign in with a student ID or an email address
- Get title suggestions while typing in the search box
- Sell in six categories: Books, Stationery, Electronics, Accessories, Furniture and Home Rent
- Add a photo to every item: one without a photo is refused
- Edit or delete your own items: an edited item goes back to the admin for a new check
- See which buyers are interested in your item, with their phone numbers
- Reply to messages without reloading the page
- See the newest items from other students under Notifications
- Reset a forgotten password with a security question

**For admins**

- Approve or reject new students and new items
- Search users by student ID or name, and items by title or category
- Edit or delete users, delete items, and create other admins
- Open the student view to see what students see

**Security**

- Passwords are stored hashed, never as plain text
- Every value reaches the database through a prepared statement
- User text is escaped before it is shown on a page
- Admin actions carry a CSRF token
- Item photos are opened and checked, so a renamed file is refused
- Five wrong security answers lock the password reset for 15 minutes

## Run it on your computer

You need [XAMPP](https://www.apachefriends.org/) with PHP 8, and Git.

**1. Get the code.** Put it in XAMPP's web folder:

```bash
cd C:/xampp/htdocs
git clone https://github.com/Crux-15/CampusKart.git
```

On a Mac the folder is `/Applications/XAMPP/htdocs`.

**2. Start Apache and MySQL** in the XAMPP Control Panel.

**3. Import the demo database.** Open <http://localhost/phpmyadmin>, choose **Import** on the start page, and pick this file:

```
CampusKart/app/models/campuskart_demo.sql
```

It creates the `campuskart_db` database with made-up students, items and messages. You don't need to create anything first.

**4. Open <http://localhost/CampusKart>** and sign in with one of the accounts below.

### Demo accounts

| Role | Email | ID | Password |
|---|---|---|---|
| Admin | `admin@campuskart.aiub` | `00-00000-0` | `123456` |
| Student | `student@campuskart.aiub` | `25-10001-1` | `123456` |

These are for trying it out on your own computer. Never put them on a public server.

To see the whole flow, sell something as the student, then sign in as the admin and approve it.

<details>
<summary><b>Something not working?</b></summary>
<br>

| What you see | What to do |
|---|---|
| `Connection error` | Start MySQL in XAMPP and check that `campuskart_db` exists. If your MySQL has a password, add it in [`app/config/database.php`](app/config/database.php). |
| `Table 'interests' already exists` during the import | You already have a `campuskart_db`. The import stopped and changed nothing. |
| Pages open without styling, or links lead nowhere | The folder must be called `CampusKart`. To use another name or port, change `URLROOT` in [`public/index.php`](public/index.php) and `RewriteBase` in [`public/.htaccess`](public/.htaccess). |
| `Unknown column 'reset_attempts'` | Your database is from an older version. Run the command below once. |

```sql
ALTER TABLE users
  ADD reset_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  ADD reset_locked_until DATETIME DEFAULT NULL;
```

</details>

## How the code is organised

Every request goes to [`public/index.php`](public/index.php). It splits the address into a controller, a method and a value, so `/products/show/8` runs `ProductsController::show(8)`.

```
CampusKart/
├── app/
│   ├── config/
│   │   ├── database.php              Database connection
│   │   ├── helpers.php               Escaping, CSRF and price helpers
│   │   └── Test/                     Selenium scripts
│   ├── controllers/
│   │   ├── AdminController.php       Dashboard, approvals, users
│   │   ├── PagesController.php       Home page
│   │   ├── ProductsController.php    Items, search, interest
│   │   └── UsersController.php       Sign-in, profile, messages
│   ├── models/
│   │   ├── User.php, Product.php, Message.php
│   │   └── campuskart_demo.sql       Demo database
│   └── views/                        Pages for admin, products, users
├── docs/screenshots/                 Pictures in this README
└── public/
    ├── index.php                     Entry point and router
    ├── css/                          Page styles, plus theme.css for the shared look
    ├── js/                           Search, inbox and form scripts
    └── img/                          Logo and uploaded photos
```

<details>
<summary><b>Main addresses</b></summary>
<br>

| Address | Page |
|---|---|
| `/users/login` | Sign in |
| `/users/register` | Sign up |
| `/users/forgot_password` | Reset a password |
| `/pages/index` | Home page |
| `/products/show/{id}` | One item |
| `/products/add` | Sell an item |
| `/products/listings` | Your own items |
| `/users/messages` | Inbox |
| `/users/account` | Your profile |
| `/admin/index` | Admin dashboard |
| `/admin/pending_users` | Students waiting for approval |
| `/admin/pending_products` | Items waiting for approval |
| `/admin/users` | All users |
| `/admin/products` | All items |
| `/admin/create_admin` | Create an admin |

</details>

<details>
<summary><b>Browser tests</b></summary>
<br>

Four [Selenium](https://www.selenium.dev/) scripts in [`app/config/Test`](app/config/Test) click through the site in Chrome: sign up, sell an item, approve an item and create an admin. They add real rows, so run them on the demo database only.

```bash
pip install selenium
python app/config/Test/ApproveProduct.py
```

Before you run `CreateSell.py`, change its sign-in to the demo student and `image_path` to a photo on your computer.

</details>

## Author

**SADMAN SAKIB**<br>
B.Sc. in Computer Science, American International University-Bangladesh (AIUB)

[![LinkedIn](https://img.shields.io/badge/LinkedIn-SADMAN_SAKIB-355aff)](https://www.linkedin.com/in/sadmaan-sakib/)
[![GitHub](https://img.shields.io/badge/GitHub-Crux--15-07394c?logo=github&logoColor=white)](https://github.com/Crux-15)

## License

© 2026 **SADMAN SAKIB**. All rights reserved.

This project was made for the Web Technologies course at AIUB. The code, design and related assets belong to the author. You may not copy, reproduce, distribute, modify or use any part of it for commercial purposes without written permission from the author. Plagiarism and code theft will be treated as copyright violations.

If you would like to use or reference this project, please ask first on LinkedIn or GitHub.
