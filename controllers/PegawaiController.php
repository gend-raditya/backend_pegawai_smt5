<?php
require_once __DIR__ . '/../models/Pegawai.php';

class PegawaiController {
    private $pegawai;

    public function __construct($conn) {
        $this->pegawai = new Pegawai($conn);
    }

    public function index() {
        $stmt = $this->pegawai->readAll();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"));
        $this->pegawai->nama = $data->nama ?? '';
        $this->pegawai->email = $data->email ?? '';
        $this->pegawai->telepon = $data->telepon ?? '';
        $this->pegawai->jabatan = $data->jabatan ?? '';
        $this->pegawai->alamat = $data->alamat ?? '';

        if ($this->pegawai->create()) {
            echo json_encode(["message" => "Data pegawai berhasil ditambah"]);
        } else {
            echo json_encode(["error" => "Gagal tambah data"]);
        }
    }

    public function update() {
        $data = json_decode(file_get_contents("php://input"));
        $this->pegawai->id = $_GET['id'] ?? 0;
        $this->pegawai->nama = $data->nama ?? '';
        $this->pegawai->email = $data->email ?? '';
        $this->pegawai->telepon = $data->telepon ?? '';
        $this->pegawai->jabatan = $data->jabatan ?? '';
        $this->pegawai->alamat = $data->alamat ?? '';

        if ($this->pegawai->update()) {
            echo json_encode(["message" => "Data pegawai berhasil diupdate"]);
        } else {
            echo json_encode(["error" => "Gagal update data"]);
        }
    }

    public function destroy() {
        $this->pegawai->id = $_GET['id'] ?? 0;
        if ($this->pegawai->delete()) {
            echo json_encode(["message" => "Data pegawai dihapus"]);
        } else {
            echo json_encode(["error" => "Gagal hapus data"]);
        }
    }
}
