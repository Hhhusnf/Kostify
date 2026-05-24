<?php
class FasilitasKos {
    protected $koneksi;

    public function __construct($db_obj) {
        $this->koneksi = $db_obj->koneksi;
    }
}

class Kamar extends FasilitasKos {
    
    private $harga_sewa; 

    public function __construct($db_obj) {
        parent::__construct($db_obj); 
    }

    public function setHargaSewa($hargaBaru) {
        if ($hargaBaru > 0) {
            $this->harga_sewa = $hargaBaru;
            return true;
        }
        return false;
    }

    public function getHargaSewa() {
        return $this->harga_sewa;
    }

    public function tambahKamar($nomor, $harga) {
        $query = "INSERT INTO kamar (nomor_kamar, harga, status) VALUES ('$nomor', '$harga', 'kosong')";
        return mysqli_query($this->koneksi, $query);
    }

    public function tampilKamar() {
        $hasil = mysqli_query($this->koneksi, "SELECT * FROM kamar");
        $data = [];
        while ($baris = mysqli_fetch_assoc($hasil)) { 
            $data[] = $baris; 
        }
        return $data;
    }

    public function hapusKamar($id) {
        $query = "DELETE FROM kamar WHERE id_kamar = '$id'";
        return mysqli_query($this->koneksi, $query);
    }

    public function ambilKamarPerId($id) {
        $query = "SELECT * FROM kamar WHERE id_kamar = '$id'";
        $hasil = mysqli_query($this->koneksi, $query);
        return mysqli_fetch_assoc($hasil);
    }

    public function ubahKamar($id, $nomor, $harga, $status) {
        $query = "UPDATE kamar SET nomor_kamar = '$nomor', harga = '$harga', status = '$status' WHERE id_kamar = '$id'";
        return mysqli_query($this->koneksi, $query);
    }
}
?>