# Order Management System (Session-based Login & Registration)

This simple PHP app demonstrates:
- Registration that stores accounts in PHP session (`$_SESSION['accounts']`)
- Login using session-stored accounts
- Session-based order system and order history (saved in `$_SESSION['orders']`)
- No database required

Files:
- index.php -> redirects to login.php
- register.php -> create account (stored in session)
- login.php -> login form
- dashboard.php -> protected page after login
- order.php -> place orders (protected)
- logout.php -> logs out and clears session

How to run locally:
1. Extract files into a folder.
2. Run PHP built-in server from that folder:
   php -S localhost:8000
3. Open browser: http://localhost:8000

Notes:
- Accounts are only saved for the current browser session (server-side session). If the session is cleared, accounts are lost.
- A demo account is created by default:
  username: admin
  password: admin123
