<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestasiModel extends Model
{
    protected $table = 'prestasi';
    protected $primaryKey = 'id_prestasi';

    protected $allowedFields = [
        'nim',
        'id_kategori',
        'id_jenjang',
        'nama_lomba',
        'penyelenggara',
        'tanggal_perolehan',
        'deskripsi',
        'id_dokumen',
        'id_verifikasi'
    ];

    // Ambil prestasi terbaru
    public function getLatest($limit = 5)
    {
        return $this->orderBy('tanggal_perolehan', 'DESC')
                    ->findAll($limit);
    }

    // Ambil list tahun untuk filter
    public function getTahunList()
    {
        return $this->select("YEAR(tanggal_perolehan) AS tahun")
                    ->groupBy("YEAR(tanggal_perolehan)")
                    ->orderBy("tahun", "DESC")
                    ->findAll();
    }
}