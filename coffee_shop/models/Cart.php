
<?php

class Cart extends BaseModel
{
    // Lấy giỏ hàng của user, nếu chưa có thì tạo mới
    public function getOrCreateCart($userId)
    {
        $sql = "SELECT id FROM carts WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        $cart = $stmt->fetch();

        if ($cart) {
            return $cart['id'];
        }

        $sql = "INSERT INTO carts (user_id) VALUES (:user_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $this->conn->lastInsertId();
    }

    // Thêm sản phẩm vào giỏ hàng
    public function addItem($userId, $productId, $quantity = 1)
    {
        $sql = "SELECT id FROM products WHERE id = :product_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $stmt->execute();

        if (!$stmt->fetch()) {
            return false;
        }

        $cartId = $this->getOrCreateCart($userId);

        $sql = "INSERT INTO cart_details (cart_id, product_id, quantity)
                VALUES (:cart_id, :product_id, :quantity)
                ON DUPLICATE KEY UPDATE quantity = quantity + :quantity";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':cart_id', $cartId, PDO::PARAM_INT);
        $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindValue(':quantity', $quantity, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Lấy danh sách sản phẩm trong giỏ hàng
    public function getItems($userId)
    {
        $sql = "SELECT
                    cd.id AS cart_detail_id,
                    cd.quantity,
                    p.id AS product_id,
                    p.name,
                    p.price,
                    p.image,
                    p.description,
                    c.name AS category_name
                FROM carts ct
                JOIN cart_details cd ON ct.id = cd.cart_id
                JOIN products p ON cd.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE ct.user_id = :user_id
                ORDER BY cd.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Đếm tổng số sản phẩm trong giỏ hàng
    public function getTotalQuantity($userId)
    {
        $sql = "SELECT COALESCE(SUM(cd.quantity), 0) AS total
                FROM carts ct
                JOIN cart_details cd ON ct.id = cd.cart_id
                WHERE ct.user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetch()['total'];
    }

    // Cập nhật số lượng sản phẩm
    public function updateQuantity($userId, $detailId, $quantity)
    {
        $sql = "UPDATE cart_details cd
                JOIN carts ct ON cd.cart_id = ct.id
                SET cd.quantity = :quantity
                WHERE cd.id = :detail_id
                AND ct.user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindValue(':detail_id', $detailId, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Xóa sản phẩm khỏi giỏ hàng
    public function removeItem($userId, $detailId)
    {
        $sql = "DELETE cd
                FROM cart_details cd
                JOIN carts ct ON cd.cart_id = ct.id
                WHERE cd.id = :detail_id
                AND ct.user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':detail_id', $detailId, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
