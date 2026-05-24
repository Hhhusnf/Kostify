<?php
class Tagihan {
    protected $koneksi;

    public function __construct($db_obj) {
        $this->koneksi = $db_obj->koneksi;
    }

    public function hitungTotalPemasukan() {
        $query = "SELECT SUM(total_tagihan) as total_kas FROM tagihan WHERE status_bayar = 'lunas'";
        $hasil = mysqli_query($this->koneksi, $query);
        $data = mysqli_fetch_assoc($hasil);
        return $data['total_kas'] ? $data['total_kas'] : 0;
    }

    public function getDetailTagihanUser($id_user) {
        $query = "SELECT tagihan.*, penghuni.nama_lengkap, kamar.nomor_kamar, kamar.harga 
                  FROM tagihan 
                  JOIN penghuni ON tagihan.id_penghuni = penghuni.id_penghuni 
                  JOIN kamar ON penghuni.id_kamar = kamar.id_kamar
                  WHERE penghuni.id_user = '$id_user' 
                  ORDER BY tagihan.status_bayar ASC, tagihan.id_tagihan DESC LIMIT 1";
                  
        $hasil = mysqli_query($this->koneksi, $query);
        return mysqli_fetch_assoc($hasil);
    }
}
?>