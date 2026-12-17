
<?php

class Product
{
    public $conn;

    // Kết nối CSDL
    public function __construct()
    {
        $this->conn = (new BaseModel())->getConnection();
    }

    // Lấy danh sách sản phẩm
    public function getAll()
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                ORDER BY p.id DESC";

        $stmt = $this->conn->query($sql);

        return $stmt->fetchAll();
    }

    // Tìm sản phẩm theo ID
    public function find($id)
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE p.id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    // Thêm sản phẩm
    public function insert($data)
    {
        $sql = "INSERT INTO products
                (category_id, name, price, image, description)
                VALUES
                (:category_id, :name, :price, :image, :description)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':category_id', $data['category_id']);
        $stmt->bindValue(':name', $data['name']);
        $stmt->bindValue(':price', $data['price']);
        $stmt->bindValue(':image', $data['image']);
        $stmt->bindValue(':description', $data['description']);

        return $stmt->execute();
    }

    // Cập nhật sản phẩm
    public function update($id, $data)
    {
        $sql = "UPDATE products SET
                category_id = :category_id,
                name = :name,
                price = :price,
                image = :image,
                description = :description
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':category_id', $data['category_id']);
        $stmt->bindValue(':name', $data['name']);
        $stmt->bindValue(':price', $data['price']);
        $stmt->bindValue(':image', $data['image']);
        $stmt->bindValue(':description', $data['description']);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Xóa sản phẩm
    public function destroy($id)
    {
        $sql = "DELETE FROM products WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
