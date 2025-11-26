<?php
session_start();
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // التحقق من البريد وكلمة المرور للأدمن فقط
    if ($email === "Rula@gmail.com" && $password === "Rula") {
        $_SESSION['user_id'] = 1; // يمكنك وضع أي رقم ثابت كمُعرف للأدمن
        $_SESSION['role'] = "admin";
        header("Location: users.php");
        exit;
    } else {
        $message = "Invalid credentials! Only admin can login here.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .container {
            background: rgb(164, 202, 246);
            padding: 40px 35px;
            border-radius: 25px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            color: #222;
            font-weight: 700;
            font-size: 26px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ccc;
            border-radius: 12px;
            font-size: 15px;
        }

        input:focus {
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52,152,219,0.3);
            outline: none;
        }

        button {
            background: linear-gradient(135deg, #f7971e, #ffd200);
            color: #fff;
            font-weight: 600;
            padding: 14px 25px;
            border-radius: 50px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 5px 18px rgba(0,0,0,0.15);
            transition: transform 0.2s, box-shadow 0.2s, background 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            background: linear-gradient(135deg, #ffd200, #f7971e);
        }

        p.error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }

        a.back-btn {
            display: inline-block;
            margin-top: 15px;
            color: #6a11cb;
            font-weight: 600;
            text-decoration: none;
            font-size: 14px;
        }

        a.back-btn:hover {
            color: #2575fc;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Login</h2>
        <?php if($message): ?>
            <p class="error"><?php echo $message; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="email" placeholder="Admin Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="welcome.php" class="back-btn">&larr; Back to Welcome</a>
    </div>
</body>
</html>
