<?php
session_start();
include 'Database.php';
include 'User.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: profile.php");
    exit;
}

$userObj = new User();
$users = $userObj->getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 30px 20px;
        }

        /* ===== Main Container ===== */
        .container {
            background: rgb(164, 202, 246);
            padding: 30px 35px;
            border-radius: 25px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
            width: 100%;
            max-width: 900px;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            color: #222;
            font-weight: 700;
            font-size: 28px;
        }

        /* ===== Table ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
        }

        table tr:nth-child(even) {
            background-color: rgba(255,255,255,0.3);
        }

        table tr:hover {
            background-color: rgba(255,255,255,0.5);
        }

        /* ===== Images ===== */
        table img {
            border-radius: 50%;
            width: 50px;
            height: 50px;
            object-fit: cover;
        }

        /* ===== Buttons ===== */
        a {
            display: inline-block;
            padding: 8px 15px;
            margin: 2px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            color: #fff;
            transition: transform 0.2s, box-shadow 0.2s, background 0.3s;
        }

        a[href*="edit"] {
            background: linear-gradient(135deg, #ff4040, #2575fc);
        }

        a[href*="edit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            background: linear-gradient(135deg, #2575fc, #6a11cb);
        }

        a[href*="delete"] {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
        }

        a[href*="delete"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            background: linear-gradient(135deg, #ff4b2b, #ff416c);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User List</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><img src="uploads/<?php echo $u['profile_image']; ?>" width="50"></td>
                <td><?php echo $u['first_name'].' '.$u['last_name']; ?></td>
                <td><?php echo $u['email']; ?></td>
                <td><?php echo $u['mobile']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $u['id']; ?>">Edit</a>
                    <a href="delete.php?id=<?php echo $u['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
