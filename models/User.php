<?php
class User {
    private $conn;
    private $id;
    private $nama;
    private $email;
    private $password;
    private $role;
    private $photo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Getter
    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getRole() { return $this->role; }
    public function getPhoto() { return $this->photo; }

    // Setter
    private function fillData($data) {
        $this->id       = $data["id"];
        $this->nama     = $data["nama"];
        $this->email    = $data["email"];
        $this->password = $data["password"];
        $this->role     = $data["role"];
        $this->photo    = $data["photo"];
    }

    public function register($nama, $email, $password, $role) {
        $query = "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssss", $nama, $email, $password, $role);

        return $stmt->execute();
    }

    public function login($email) {
        $query = "SELECT * FROM users WHERE email = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            $this->fillData($result);
        }

        return $result;
    }

    public function getById($user_id) {
        $query = "SELECT * FROM users WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();
        if ($result) {
            $this->fillData($result);
        }
        return $result;
    }

    public function updatePhoto($user_id, $filename) {
        $query = "UPDATE users SET photo = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("si", $filename, $user_id);
        return $stmt->execute();
    }

    public function getPhotoByUser($id_user)
    {
        $query = "SELECT photo FROM users WHERE id = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id_user);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

}
