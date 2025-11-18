<?php
class Model {
    protected $db;

    public function __construct() {
        global $koneksi;
        $this->db = $koneksi;
    }
}