<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyMessageModel extends Model
{
    protected $table            = 'company_messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'company_id',
        'nama_perusahaan',
        'email_perusahaan',
        'no_telepon',
        'nama_pic',
        'pesan',
        'is_read',
        'created_at',
    ];

    protected $useTimestamps = false;
}
