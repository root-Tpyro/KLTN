<?php


// Load file model
include "models/CategoriesModel.php";

class CategoriesController extends Controller
{
    // Kế thừa model
    use CategoriesModel;

    // --- DANH SÁCH DANH MỤC ---
    public function index()
    {
        $this->authentication();              // Kiểm tra đăng nhập
        $this->authorize("view-categories");  // Phân quyền

        $recordPerPage = 20;
        $numPage = ceil($this->modelTotal() / $recordPerPage);
        $data = $this->modelRead($recordPerPage);
        $this->loadView("CategoriesView.php", ["data" => $data, "numPage" => $numPage]);
    }

    // --- THÊM DANH MỤC ---
    public function create()
    {
        $this->authentication();
        $this->authorize("create-categories");

        $action = "index.php?controller=categories&action=createPost";
        $this->loadView("CategoriesForm.php", ["action" => $action]);
    }

    public function createPost()
    {
        $this->authentication();
        $this->authorize("create-categories");

        $this->modelCreate();
        header("location:index.php?controller=categories");
    }

    // --- CẬP NHẬT DANH MỤC ---
    public function update()
    {
        $this->authentication();
        $this->authorize("update-categories");

        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
        $action = "index.php?controller=categories&action=updatePost&id=$id";
        $record = $this->modelGetRecord($id);
        $this->loadView("CategoriesForm.php", ["record" => $record, "action" => $action]);
    }

    public function updatePost()
    {
        $this->authentication();
        $this->authorize("update-categories");

        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
        $this->modelUpdate($id);
        header("location:index.php?controller=categories");
    }

    // --- XÓA DANH MỤC ---
    public function delete()
    {
        $this->authentication();
        $this->authorize("delete-categories");

        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
        $this->modelDelete($id);
        header("location:index.php?controller=categories");
    }
}
