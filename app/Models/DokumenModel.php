<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumenModel extends Model
{
    protected $table = 'dokumen';
    protected $primaryKey = 'id_dokumen';

    protected $allowedFields = [
        'file_path',      // nama file asli atau hasil rename
        'uploaded_at'
    ];
}