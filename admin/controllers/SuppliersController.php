<?php
// controllers/SuppliersController.php

include "models/SuppliersModel.php";

class SuppliersController extends Controller
{
    use SuppliersModel;

    public function index()
    {
        $recordPerPage = 10;
        $numPage = ceil($this->modelTotalRecord() / $recordPerPage);
        $data = $this->modelRead($recordPerPage);
        
        $this->loadView("SuppliersView.php", [
            "data" => $data,
            "numPage" => $numPage
        ]);
    }

    public function create()
    {
        $this->loadView("SuppliersForm.php", [
            "action" => "index.php?controller=suppliers&action=createPost"
        ]);
    }

    public function createPost()
    {
        $this->modelCreate();
        header("location:index.php?controller=suppliers");
    }

    public function update()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $record = $this->modelGetRecord($id);
        $this->loadView("SuppliersForm.php", [
            "record" => $record,
            "action" => "index.php?controller=suppliers&action=updatePost&id=$id"
        ]);
    }

    public function updatePost()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $this->modelUpdate($id);
        header("location:index.php?controller=suppliers");
    }

    public function delete()
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $this->modelDelete($id);
        header("location:index.php?controller=suppliers");
    }
}
?>
