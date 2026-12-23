<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyExperienceModel extends Model
{
    protected $table            = 'company_experiences';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'company_id',
        'sbu_id',
        'nama_pekerjaan',
        'pemberi_tugas',
        'alamat_pemberi_tugas',
        'lokasi',
        'no_kontrak',
        'tgl_kontrak',
        'no_bast',
        'tgl_bast',
        'nilai_proyek',
        'tanggal_mulai',
        'tanggal_selesai',
        'tahun_proyek',
        'lama_proyek',
        'deskripsi',
        'gambar',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
