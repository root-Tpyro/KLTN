<?php
include "models/StockModel.php";

class StockController extends Controller {
    use StockModel;

    // LIST STOCK
    public function index() {
        $recordPerPage = 20;
        $numPage = ceil($this->modelTotal() / $recordPerPage);
        $data = $this->modelRead($recordPerPage);
        $key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

        $this->loadView("StockView.php", [
            "data" => $data,
            "numPage" => $numPage,
            "key" => $key
        ]);
    }

    // DETAIL (nếu cần)
    public function detail() {
        $id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? $_GET["id"] : 0;
        $record = $this->modelGetRecord($id);
        $this->loadView("StockDetailView.php", [
            "record" => $record
        ]);
    }
}
?>
