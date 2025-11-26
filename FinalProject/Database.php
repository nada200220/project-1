<?php
class Database {
    private $host = "localhost";
    private $db_name = "user_system"; // اسم قاعدة البيانات
    private $username = "root";       // حسب إعدادات XAMPP/Laragon
    private $password = "";
    public $conn;

    // الاتصال
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
            if ($this->conn->connect_error) {
                die("فشل الاتصال: " . $this->conn->connect_error);
            }
        } catch (Exception $e) {
            echo "خطأ بالاتصال: " . $e->getMessage();
        }
        return $this->conn;
    }
}
?>
