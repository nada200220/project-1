<?php
session_start();
include 'Database.php';
include 'User.php';

// التحقق من أن المستخدم مسجل كـ admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// جلب الـ ID من الرابط
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // لا يسمح للأدمن يحذف نفسه
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('لا يمكنك حذف حسابك بنفسك!'); window.location='users.php';</script>";
        exit;
    }

    $userObj = new User();
    if ($userObj->deleteUser($id)) {
        echo "<script>alert('تم حذف المستخدم بنجاح'); window.location='users.php';</script>";
    } else {
        echo "<script>alert('فشل الحذف!'); window.location='users.php';</script>";
    }
} else {
    header("Location: users.php");
    exit;
}
?>
