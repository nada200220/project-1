<?php
session_start();
include 'Database.php';
include 'User.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = new User();
    $login = $user->login($_POST['email'], $_POST['password']);
    if ($login) {
        $_SESSION['user_id'] = $login['id'];
        $_SESSION['role'] = $login['role'];
        header("Location: profile.php");
        exit;
    } else {
        $message = "Incorrect email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="container">
        <!-- Back Button -->
        <a href="welcome.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>

        <h2>Login</h2>
        <form method="POST">

            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
                <i class="fas fa-envelope"></i>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>

            <!-- Login Button -->
            <div class="form-actions">
                <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
            </div>

            <!-- Signup Link -->
            <div class="form-actions">
                <a href="signup.php" class="signup-link">Don't have an account? Sign Up</a>
            </div>

        </form>

        <!-- Error Message -->
        <p><?php echo $message; ?></p>
    </div>

</body>
</html>
