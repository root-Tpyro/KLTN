<?php
include "models/CommentsModel.php";

class CommentsController extends Controller
{
    use CommentsModel;

    public function index()
    {
        $data = $this->modelRead();
        $numPage = $this->modelTotalPage();

        // Load view
        $this->loadView("CommentsView.php", [
            "data" => $data,
            "numPage" => $numPage
        ]);
    }

    public function reply()
    {
        // Lấy dữ liệu POST
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $admin_reply = isset($_POST['admin_reply']) ? trim($_POST['admin_reply']) : "";

        // Kiểm tra ID hợp lệ
        if ($id <= 0) {
            header("location:index.php?controller=comments&action=index&error=invalid_id");
            exit;
        }

        // Kiểm tra nội dung phản hồi
        if ($admin_reply === "") {
            header("location:index.php?controller=comments&action=index&error=empty_reply");
            exit;
        }

        // Cập nhật phản hồi admin
        try {
            $this->updateReply($id, $admin_reply);
            header("location:index.php?controller=comments&action=index&reply=success");
        } catch (Exception $e) {
            header("location:index.php?controller=comments&action=index&error=update_failed");
        }
        exit;
    }

    public function detail()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        if ($id <= 0) {
            header("location:index.php?controller=comments&action=index&error=invalid_id");
            exit;
        }

        $record = $this->getComment($id);
        if (!$record) {
            header("location:index.php?controller=comments&action=index&error=not_found");
            exit;
        }

        $this->loadView("CommentDetailView.php", ["record" => $record]);
    }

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
