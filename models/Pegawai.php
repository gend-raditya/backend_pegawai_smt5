<?php
class Pegawai {
    private $conn;
    private $table = "pegawai";

    public $id;
    public $nama;
    public $email;
    public $telepon;
    public $jabatan;
    public $alamat;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (nama, email, telepon, jabatan, alamat) 
                  VALUES (:nama, :email, :telepon, :jabatan, :alamat)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telepon", $this->telepon);
        $stmt->bindParam(":jabatan", $this->jabatan);
        $stmt->bindParam(":alamat", $this->alamat);
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET nama=:nama, email=:email, telepon=:telepon, jabatan=:jabatan, alamat=:alamat 
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telepon", $this->telepon);
        $stmt->bindParam(":jabatan", $this->jabatan);
        $stmt->bindParam(":alamat", $this->alamat);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>
