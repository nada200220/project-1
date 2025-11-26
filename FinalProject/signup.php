<?php
include 'Database.php';
include 'User.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = new User();
    $message = $user->addUser($_POST, $_FILES['profile_image']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
   
    <div class="container">
        <a href="welcome.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>

        <h2>Create Account</h2>

        <form method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <input type="text" name="first_name" placeholder="First Name" required>
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="text" name="last_name" placeholder="Last Name" required>
                <i class="fas fa-user"></i>
            </div>

            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
                <i class="fas fa-envelope"></i>
            </div>

            <div class="input-group">
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <i class="fas fa-venus-mars"></i>
            </div>

            <div class="input-group">
                <input type="text" name="address" placeholder="Address" required>
                <i class="fas fa-map-marker-alt"></i>
            </div>

            <div class="input-group">
                <input type="text" name="mobile" placeholder="Mobile Number" required>
                <i class="fas fa-phone"></i>
            </div>

            <div class="input-group">
                <input type="text" name="alt_mobile" placeholder="Alternative Mobile (Optional)">
                <i class="fas fa-phone-alt"></i>
            </div>

            <div class="input-group">
                <input type="file" name="profile_image" accept=".jpg" required>
                <i class="fas fa-image"></i>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>

            <button type="submit">Create Account</button>
        </form>

        <p><?php echo $message; ?></p>
        <a href="login.php">Already have an account? Login</a>
    </div>
</body>
</html>
