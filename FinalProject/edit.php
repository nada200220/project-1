<?php
session_start();
include 'Database.php';
include 'User.php';

$userObj = new User();
$user = $userObj->getUserById($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = $userObj->updateUser($_GET['id'], $_POST, $_FILES['profile_image']);
    header("Location: profile.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ccc;
            border-radius: 12px;
            font-size: 15px;
            transition: border 0.3s, box-shadow 0.3s;
        }

        input:focus {
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52,152,219,0.3);
            outline: none;
        }

        /* ===== Button same as other pages ===== */
        button {
            background: linear-gradient(135deg, #ff4040, #2575fc);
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
            background: linear-gradient(135deg, #2575fc, #6a11cb);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit User Information</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="first_name" value="<?php echo $user['first_name']; ?>" required placeholder="First Name">
            <input type="text" name="last_name" value="<?php echo $user['last_name']; ?>" required placeholder="Last Name">
            <input type="text" name="address" value="<?php echo $user['address']; ?>" required placeholder="Address">
            <input type="text" name="mobile" value="<?php echo $user['mobile']; ?>" required placeholder="Mobile Number">
            <input type="file" name="profile_image" accept=".jpg">
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
