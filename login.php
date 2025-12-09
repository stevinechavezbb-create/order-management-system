<?php
session_start();

// if already logged in, go to dashboard
if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if($username === '' || $password === '') {
        $errors[] = 'Please enter username and password.';
    } elseif(!isset($_SESSION['accounts'][$username]) || !password_verify($password, $_SESSION['accounts'][$username])) {
        $errors[] = 'Invalid username or password.';
    } else {
        // login success
        $_SESSION['logged_in'] = true;
        $_SESSION['user'] = $username;
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Order System</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Login</h2>
    <?php
    if($errors) {
        echo '<ul style="color:red;">';
        foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>';
        echo '</ul>';
    }
    ?>
    <form method="POST">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
    <p>No account? <a href="register.php">Register here</a>.</p>
</body>
</html>