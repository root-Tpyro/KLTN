<?php
include "models/CommentsModel.php";

class CommentsController extends Controller
{
    use CommentsModel;

    // Danh sách bình luận
    public function index()
    {
        $data = $this->modelRead();
        $numPage = $this->modelTotalPage();

        $this->loadView("CommentsView.php", [
            "data" => $data,
            "numPage" => $numPage
        ]);
    }

    // Hiển thị chi tiết bình luận + xử lý phản hồi
    public function detail()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        if ($id <= 0) {
            header("location:index.php?controller=comments&action=index&error=invalid_id");
            exit;
        }

        // Lấy chi tiết bình luận
        $record = $this->getComment($id);
        if (!$record) {
            header("location:index.php?controller=comments&action=index&error=not_found");
            exit;
        }

        // Lấy thông tin sản phẩm liên quan
        $conn = Connection::getInstance();
        $query = $conn->prepare("
            SELECT products.*, categories.name AS category_name, 
                (SELECT COUNT(*) FROM comments WHERE product_id = products.id) AS total_comments
            FROM products 
            LEFT JOIN categories ON products.category_id = categories.id
            WHERE products.id = :product_id
        ");
        $query->execute([":product_id" => $record->product_id]);
        $product = $query->fetch(PDO::FETCH_OBJ);

        // Gán thông tin sản phẩm vào $record để view dùng trực tiếp
        $record->photo = $product->photo ?? '';
        $record->category_name = $product->category_name ?? '';
        $record->total_comments = $product->total_comments ?? 0;

        // Xử lý POST từ form phản hồi trực tiếp
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_reply'])) {
            $admin_reply = trim($_POST['admin_reply']);
            if ($admin_reply !== "") {
                $this->updateReply($id, $admin_reply);
                header("Location: index.php?controller=comments&action=detail&id=$id&reply=success");
                exit;
            }
        }

        $this->loadView("CommentDetailView.php", ["record" => $record]);
    }

    // Xử lý phản hồi từ index nếu muốn (có thể giữ hoặc bỏ)
    public function reply()
    {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $admin_reply = isset($_POST['admin_reply']) ? trim($_POST['admin_reply']) : "";

        if ($id <= 0 || $admin_reply === "") {
            header("location:index.php?controller=comments&action=index&error=invalid_request");
            exit;
        }

        try {
            $this->updateReply($id, $admin_reply);
            header("location:index.php?controller=comments&action=index&reply=success");
        } catch (Exception $e) {
            header("location:index.php?controller=comments&action=index&error=update_failed");
        }
        exit;
    }
    // Ẩn bình luận
    public function hide()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        if ($id > 0) {
            $this->modelHideComment($id);
            header("location:index.php?controller=comments&action=index&status=hidden");
        } else {
            header("location:index.php?controller=comments&action=index&error=invalid_id");
        }
        exit;
    }

    // Hiển thị bình luận
    public function show()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        if ($id > 0) {
            $this->modelShowComment($id);
            header("location:index.php?controller=comments&action=index&status=visible");
        } else {
            header("location:index.php?controller=comments&action=index&error=invalid_id");
        }
        exit;
    }

}
