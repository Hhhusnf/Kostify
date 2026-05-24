<?php
class User {
    protected $koneksi;

    public function __construct($db_obj) {
        $this->koneksi = $db_obj->koneksi;
    }

    public function login($user, $pass) {
        $query = mysqli_query($this->koneksi, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
        if (mysqli_num_rows($query) > 0) {
            $data = mysqli_fetch_assoc($query);
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['role'] = $data['role'];
            return $data['role'];
        }
        return false;
    }
}

class Admin extends User {
}
class Penghuni extends User {
}
?>