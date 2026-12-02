
# Personal Finance Management System

A PHP and MySQL-based Personal Finance Management System developed using XAMPP. This application helps users manage their income, expenses, savings, and financial transactions through an interactive dashboard.

## 🚀 Features

### Dashboard
- Personalized dashboard with user name.
- Total income calculation.
- Total expense calculation.
- Available balance calculation.
- Savings percentage.
- Monthly income and expense trend chart.
- Expense breakdown by category.
- Recent transaction history.

### Income Management
- Add income records.
- Manage income details.
- Track total income.

### Expense Management
- Add expense records.
- Manage expense details.
- Categorize expenses.
- Track total expenses.

### Financial Overview
- Automatically calculate balance.
- Monitor savings percentage.
- View monthly financial trends.
- Analyze category-wise expenses.

### User Interface
- Responsive dashboard.
- Dynamic summary cards.
- Interactive charts.
- Success notification messages.
- Navigation bar.
- Customizable dashboard settings.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Page structure |
| CSS3 | Styling and responsive design |
| JavaScript | Interactive functionality |
| Chart.js | Financial charts |
| XAMPP | Local development server |
| phpMyAdmin | Database management |

## 💻 System Requirements

- Windows 10 / Windows 11
- XAMPP Server
- PHP 7.4 or later (depending on project compatibility)
- MySQL / MariaDB
- Web browser (Chrome, Edge, Firefox)
- Code editor (VS Code recommended)

## 📂 Project Structure

```text
Personal-Finance-Management/
│
├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   │   └── layouts/
│   │       ├── header.php
│   │       ├── navbar.php
│   │       └── footer.php
│   │
│   └── helpers/
│
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/
│       ├── js/
│       │   └── charts.js
│       └── images/
│
├── config/
│   └── database.php
│
├── database/
│   └── finance.sql
│
└── README.md
```

*Note: Adjust the folder structure above to match your actual project.*

## ⚙️ Installation and Setup

### Step 1: Install XAMPP

1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP on your computer.
3. Open XAMPP Control Panel.
4. Start the following services:
   - Apache
   - MySQL

### Step 2: Copy the Project

1. Extract your project folder.
2. Copy the project into:

```text
C:\xampp\htdocs\
```

Example:

```text
C:\xampp\htdocs\Personal-Finance-Management\
```

### Step 3: Create the Database

1. Open your browser.
2. Visit:

```text
http://localhost/phpmyadmin/
```

3. Click **New**.
4. Create a database named:

```text
personal_finance
```

5. Select the database.
6. Open the Import tab.
7. Import your SQL file:

```text
database/finance.sql
```

### Step 4: Configure Database Connection

Open your database configuration file.

Example: `config/database.php`

Update the database connection details:

```php
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "personal_finance";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

?>
```

If your MySQL server uses a different port, configure it accordingly.

### Step 5: Run the Project

1. Open XAMPP Control Panel.
2. Start Apache and MySQL.
3. Open your browser.
4. Enter:

```text
http://localhost/Personal-Finance-Management/
```

Your application should now be accessible locally.

If your application uses `public` as its entry point, use:

```text
http://localhost/Personal-Finance-Management/public/
```

## 📊 Dashboard Components

The dashboard displays:

1. **Total Income** – Displays the total amount of income.
2. **Total Expense** – Displays the total amount spent.
3. **Balance** – Displays the remaining amount.
4. **Savings** – Displays the savings percentage.
5. **Monthly Trend** – Visualizes monthly income and expenses.
6. **Expense by Category** – Displays category-wise expense distribution.
7. **Recent Transactions** – Displays the latest financial activities.

## 🔐 Security Features

- Session-based user authentication.
- Output escaping to prevent HTML injection.
- Input validation.
- Database connection error handling.

## 🌐 Local Development URL

```text
http://localhost/Personal-Finance-Management/
```

## 🔮 Future Enhancements

- Export financial reports as PDF.
- Download transaction reports as Excel.
- Monthly budget planning.
- Financial goal tracking.
- Advanced financial analytics.
- Email notifications.
- Improved mobile dashboard.

## 👩‍💻 Development

Developed using PHP, MySQL, HTML, CSS, and JavaScript with XAMPP as the local development environment.

---

**Project:** Personal Finance Management System  
**Backend:** PHP  
**Database:** MySQL  
**Server:** XAMPP  
**Status:** Development
