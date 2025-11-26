<?php
session_start();
include 'Database.php';
include 'User.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userObj = new User();
$user = $userObj->getUserById($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الملف الشخصي</title>
    <link rel="stylesheet" href="style.css">
    <!-- أيقونات Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(to right, #eef2f7, #d9e2f0);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .profile-card {
            background: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            text-align: center;
            width: 400px;
        }
        .profile-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #4a90e2;
        }
        .profile-card h2 {
            margin-bottom: 10px;
            color: #333;
        }
        .profile-card p {
            margin: 8px 0;
            font-size: 15px;
            color: #555;
        }
        .profile-card a {
            display: inline-block;
            margin: 8px 5px;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            background: #4a90e2;
            color: white;
            font-size: 14px;
            transition: 0.3s;
        }
        .profile-card a:hover {
            background: #357ab7;
        }
        .icon {
            margin-left: 5px;
            color: #4a90e2;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <img src="uploads/<?php echo $user['profile_image']; ?>" alt="صورة المستخدم">
        <h2><i class="fa-solid fa-user icon"></i> مرحبا, <?php echo $user['first_name']; ?></h2>

        <p><i class="fa-solid fa-envelope icon"></i> البريد: <?php echo $user['email']; ?></p>
        <p><i class="fa-solid fa-location-dot icon"></i> العنوان: <?php echo $user['address']; ?></p>
        <p><i class="fa-solid fa-phone icon"></i> الهاتف: <?php echo $user['mobile']; ?></p>

        <a href="edit.php?id=<?php echo $user['id']; ?>"><i class="fa-solid fa-pen-to-square"></i> تعديل البيانات</a>
        
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a href="users.php"><i class="fa-solid fa-users"></i> إدارة المستخدمين</a>
        <?php endif; ?>
        
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> تسجيل خروج</a>
    </div>
</body>
</html>
