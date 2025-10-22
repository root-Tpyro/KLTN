<?php
trait CartModel
{
    public function cartAdd($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            // Nếu đã có sp trong giỏ hàng thì tăng số lượng lên 1
            $_SESSION['cart'][$id]['number']++;
        } else {
            // Lấy thông tin sản phẩm từ CSDL
            $conn = Connection::getInstance();
            $query = $conn->prepare("select * from products where id=:id");
            $query->execute(array("id" => $id));
            $query->setFetchMode(PDO::FETCH_OBJ);
            $product = $query->fetch();

            // Tính giá sau giảm
            $finalPrice = $product->price;
            if ($product->discount > 0) {
                $finalPrice = $product->price - ($product->price * $product->discount / 100);
            }

            // Lưu vào session
            $_SESSION['cart'][$id] = array(
                'id'        => $id,
                'name'      => $product->name,
                'photo'     => $product->photo,
                'number'    => 1,
                'price'     => $finalPrice,          // ✅ giá sau khi giảm
                'old_price' => $product->price       // (nếu muốn hiển thị giá gốc gạch ngang)
            );
        }
    }

    /**
     * Cập nhật số lượng sản phẩm
     * @param int
     * @param int
     */
    public function cartUpdate($id, $number)
    {
        if ($number == 0) {
            //xóa sp ra khỏi giỏ hàng
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['number'] = $number;
        }
    }
    /**
     * Xóa sản phẩm ra khỏi giỏ hàng
     * @param int
     */
    public function cartDelete($id)
    {
        unset($_SESSION['cart'][$id]);
    }
    /**
     * Tổng giá trị giỏ hàng
     */
    public function cartTotal()
    {
        $total = 0;
        foreach ($_SESSION['cart'] as $product) {
            $total += $product['price'] * $product['number'];
        }
        return $total;
    }
    /**
     * Số sản phẩm có trong giỏ hàng
     */
    public function cartNumber()
    {
        $number = 0;
        foreach ($_SESSION['cart'] as $product) {
            $number += $product['number'];
        }
        return $number;
    }
    /**
     * Danh sách sản phẩm trong giỏ hàng
     */
    public function cartList()
    {
        return $_SESSION['cart'];
    }
    /**
     * Xóa giỏ hàng
     */
    public function cartDestroy()
    {
        $_SESSION['cart'] = array();
    }
    //=============
    //checkout

}
