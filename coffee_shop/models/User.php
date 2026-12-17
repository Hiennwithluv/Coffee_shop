
<?php

class User extends BaseModel
{
    // Tìm tài khoản theo email
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm tài khoản
    public function insert($data)
    {
        $sql = "INSERT INTO users
                (name, email, password, phone, address, role)
                VALUES
                (:name, :email, :password, :phone, :address, :role)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':name', $data['name']);
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':password', $data['password']);
        $stmt->bindValue(':phone', $data['phone']);
        $stmt->bindValue(':address', $data['address']);
        $stmt->bindValue(':role', 'customer');

        return $stmt->execute();
    }
}
