<?php
require_once "models/Penyelenggara.php";

class PenyelenggaraController {
    private $conn;
    private $model;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->model = new Penyelenggara($conn);
    }

    public function index() {
        $penyelenggaras = $this->model->getAll();
        include "views/penyelenggara/index.php";
    }

    public function create() {
        include "views/penyelenggara/create.php";
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
            header("Location: ?page=penyelenggara");
            exit;
        }
    }

    public function edit($id) {
        // Ambil penyelenggara berdasarkan ID dan pastikan ada sebelum render view
        $penyelenggara = $this->model->getById($id);
        if (!$penyelenggara) {
            header("Location: ?page=penyelenggara");
            exit;
        }
        include "views/penyelenggara/edit.php";
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST);
            header("Location: ?page=penyelenggara");
            exit;
        }
    }

    public function delete($id) {
        $this->model->delete($id);
        header("Location: ?page=penyelenggara");
        exit;
    }
}
?>
