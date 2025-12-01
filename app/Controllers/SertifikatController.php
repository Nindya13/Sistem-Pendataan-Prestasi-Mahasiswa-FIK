<?php

namespace App\Controllers;

use App\Models\PrestasiModel;
use App\Models\DokumenModel;

class SertifikatController extends BaseController
{
    protected $prestasiModel;
    protected $dokumenModel;

    public function __construct()
    {
        $this->prestasiModel = new PrestasiModel();
        $this->dokumenModel  = new DokumenModel();
    }

    // VIEW SERTIFIKAT
    public function view($id_prestasi)
    {
        $prestasi = $this->prestasiModel->find($id_prestasi);

        if (!$prestasi || empty($prestasi['id_dokumen'])) {
            return 'Sertifikat tidak ditemukan.';
        }

        $dokumen = $this->dokumenModel->find($prestasi['id_dokumen']);

        return view('public/sertifikat_view', [
            'file' => $dokumen['file_path'] ?? null
        ]);
    }

    // DOWNLOAD SERTIFIKAT
    public function download($id_prestasi)
    {
        $prestasi = $this->prestasiModel->find($id_prestasi);

        if (!$prestasi || empty($prestasi['id_dokumen'])) {
            return redirect()->back()->with('error', 'Sertifikat tidak ditemukan.');
        }

        $dokumen = $this->dokumenModel->find($prestasi['id_dokumen']);

        $path = FCPATH . 'uploads/sertifikat/' . $dokumen['file_path'];

        return $this->response->download($path, null);
    }
}