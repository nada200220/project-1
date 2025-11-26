<?php
class User {
    private $conn;
    private $table = "users";

    public function __construct() {
        include_once "Database.php";
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // إضافة مستخدم جديد
    public function addUser($data, $file) {
        $first_name = $this->conn->real_escape_string($data['first_name']);
        $last_name = $this->conn->real_escape_string($data['last_name']);
        $email = $this->conn->real_escape_string($data['email']);
        $gender = $this->conn->real_escape_string($data['gender']);
        $address = $this->conn->real_escape_string($data['address']);
        $mobile = $this->conn->real_escape_string($data['mobile']);
        $alt_mobile = $this->conn->real_escape_string($data['alt_mobile']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $role = isset($data['role']) ? $data['role'] : "user"; // يسمح بتعيين الدور

        // رفع الصورة
        $imageName = time() . "_" . basename($file['name']);
        $target = "uploads/" . $imageName;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            $sql = "INSERT INTO $this->table 
                (first_name, last_name, email, gender, address, mobile, alt_mobile, profile_image, password, role) 
                VALUES ('$first_name','$last_name','$email','$gender','$address','$mobile','$alt_mobile','$imageName','$password','$role')";

            if ($this->conn->query($sql)) {
                return "User registered successfully!";
            } else {
                return "Error: " . $this->conn->error;
            }
        } else {
            return "Failed to upload image!";
        }
    }

    // تسجيل الدخول (يدعم admin و user)
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }

    // جلب مستخدم بواسطة ID
    public function getUserById($id) {
        $sql = "SELECT * FROM $this->table WHERE id='$id'";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    // جلب جميع المستخدمين
    public function getAllUsers() {
        $sql = "SELECT * FROM $this->table";
        $result = $this->conn->query($sql);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    // تحديث بيانات مستخدم
    public function updateUser($id, $data, $file) {
        $first_name = $this->conn->real_escape_string($data['first_name']);
        $last_name = $this->conn->real_escape_string($data['last_name']);
        $address = $this->conn->real_escape_string($data['address']);
        $mobile = $this->conn->real_escape_string($data['mobile']);

        // إذا في صورة جديدة
        if (!empty($file['name'])) {
            $imageName = time() . "_" . basename($file['name']);
            $target = "uploads/" . $imageName;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $sql = "UPDATE $this->table SET first_name='$first_name', last_name='$last_name',
                        address='$address', mobile='$mobile', profile_image='$imageName' WHERE id='$id'";
            }
        } else {
            $sql = "UPDATE $this->table SET first_name='$first_name', last_name='$last_name',
                    address='$address', mobile='$mobile' WHERE id='$id'";
        }

        if ($this->conn->query($sql)) {
            return "User updated successfully!";
        } else {
            return "Error: " . $this->conn->error;
        }
    }

    // حذف مستخدم
    public function deleteUser($id) {
        // حذف الصورة
        $user = $this->getUserById($id);
        if ($user && file_exists("uploads/" . $user['profile_image'])) {
            unlink("uploads/" . $user['profile_image']);
        }

        $sql = "DELETE FROM $this->table WHERE id='$id'";
        return $this->conn->query($sql);
    }
}
?>
