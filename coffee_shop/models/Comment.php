
<?php

class Comment
{
    public $conn;

    public function __construct()
    {
        $this->conn = (new BaseModel())->getConnection();
    }

    // Lấy danh sách bình luận của một sản phẩm
    public function getByProduct($productId)
    {
        $sql = "SELECT comments.*, users.name AS user_name
                FROM comments
                JOIN users ON users.id = comments.user_id
                WHERE comments.product_id = :product_id
                ORDER BY comments.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thêm bình luận
    public function insert($data)
    {
        $sql = "INSERT INTO comments
                (product_id, user_id, content)
                VALUES
                (:product_id, :user_id, :content)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':product_id', $data['product_id'], PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $data['user_id'], PDO::PARAM_INT);
        $stmt->bindValue(':content', $data['content']);

        return $stmt->execute();
    }
}
