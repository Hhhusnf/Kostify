<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "kostifyup_db"; 
    public $koneksi;

    public function __construct() {
        $this->koneksi = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
        if (!$this->koneksi) {
            die("Koneksi Error: " . mysqli_connect_error());
        }
    }
}
?>