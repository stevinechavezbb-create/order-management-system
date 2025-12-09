<?php
session_start();

// initialize accounts array if not present
if(!isset($_SESSION['accounts'])) {
    $_SESSION['accounts'] = [];
    // optional: create a demo account
    $_SESSION['accounts']['admin'] = password_hash('admin123', PASSWORD_DEFAULT);
}

$errors = [];
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if($username === '' || $password === '' || $confirm === '') {
        $errors[] = 'All fields are required.';
    } elseif($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    } elseif(isset($_SESSION['accounts'][$username])) {
        $errors[] = 'Username already exists.';
    } else {
        // store hashed password in session accounts
        $_SESSION['accounts'][$username] = password_hash($password, PASSWORD_DEFAULT);
        $success = 'Registration successful. You may <a href="login.php">login now</a>.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Order System</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Register</h2>
    <?php
    if($errors) {
        echo '<ul style="color:red;">';
        foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>';
        echo '</ul>';
    }
    if($success) {
        echo '<p style="color:green;">'.$success.'</p>';
    }
    ?>
    <form method="POST">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        Confirm: <input type="password" name="confirm" required><br><br>
        <input type="submit" value="Register">
    </form>
    <p>Already have an account? <a href="login.php">Login here</a>.</p>
</body>
</html>