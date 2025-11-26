<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== General Settings ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* ===== Main Box ===== */
        .welcome-box {
            background: rgb(164, 202, 246);
            padding: 50px 40px;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgb(255, 255, 255);
            text-align: center;
            max-width: 450px;
            width: 90%;
            position: relative;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .welcome-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(231, 196, 196, 0.92);
        }

        /* ===== Title ===== */
        .welcome-box h1 {
            font-size: 28px;
            color: #222;
            margin-bottom: 15px;
        }

        .welcome-box h1 i {
            color: #6a11cb;
        }

        /* ===== Paragraph ===== */
        .welcome-box p {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        /* ===== Buttons ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 28px;
            margin: 10px 5px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 6px 15px rgba(255, 255, 255, 0.12);
        }

        .btn i {
            margin-left: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.18);
        }

        .btn-register {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            color: #fff;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.18);
        }

        /* ===== Admin/User Login Buttons ===== */
        .btn-admin {
            background: linear-gradient(135deg, #f7971e, #ffd200);
            color: #fff;
        }

        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.18);
        }

        .btn-user {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            color: #fff;
        }

        .btn-user:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.18);
        }
    </style>
</head>
<body>
    <div class="welcome-box">
        <h1>Welcome to the User System <i class="fas fa-user-shield"></i></h1>
        <p>Manage your account easily. You can login as a normal user or as an admin.</p>
        <a href="login.php?role=user" class="btn btn-user">Login as User <i class="fas fa-user"></i></a>
        <a href="admin.php?role=admin" class="btn btn-admin">Login as Admin <i class="fas fa-user-shield"></i></a>
        <br>
        <a href="signup.php" class="btn btn-register">Sign Up <i class="fas fa-user-plus"></i></a>
    </div>
</body>
</html>
