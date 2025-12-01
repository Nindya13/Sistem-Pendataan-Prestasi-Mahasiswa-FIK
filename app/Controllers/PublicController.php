<?php

namespace App\Controllers;

use App\Models\PrestasiModel;

class PublicController extends BaseController
{
    protected $prestasiModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
    }

    // Landing Page
    public function index()
    {
        $latest = $this->prestasiModel->orderBy('tanggal_perolehan', 'DESC')
                                      ->limit(5)
                                      ->findAll();

        return view('public/home', [
            'title' => 'Beranda',
            'latest' => $latest
        ]);
    }

    // List Prestasi
    public function listPrestasi()
    {
        $keyword  = $this->request->getGet('keyword');
        $kategori = $this->request->getGet('kategori');
        $tahun    = $this->request->getGet('tahun');

        $query = $this->prestasiModel;

        if ($keyword) {
            $query = $query->like('nama_lomba', $keyword);
        }

        if ($kategori) {
            $query = $query->where('id_kategori', $kategori);
        }

        if ($tahun) {
            $query = $query->where('YEAR(tanggal_perolehan)', $tahun, false);
        }

        // ambil distinct tahun
        $tahunList = $this->prestasiModel->select("YEAR(tanggal_perolehan) AS tahun")
                          ->groupBy("YEAR(tanggal_perolehan)")
                          ->orderBy("tahun", "DESC")
                          ->findAll();

        $tahunList = array_column($tahunList, 'tahun');

        return view('public/prestasi_list', [
            'title'      => 'Semua Prestasi',
            'prestasi'   => $query->orderBy('tanggal_perolehan', 'DESC')->findAll(),
            'keyword'    => $keyword,
            'kategori'   => $kategori,
            'tahun'      => $tahun,
            'tahunList'  => $tahunList
        ]);
    }

    // Detail Prestasi
    public function detailPrestasi($id)
    {
        $prestasi = $this->prestasiModel->find($id);

        return view('public/prestasi_detail', [
            'title' => 'Detail Prestasi',
            'prestasi' => $prestasi
        ]);
    }
}