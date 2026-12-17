<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\SbuModel;
use App\Models\CompanyModel;
use App\Models\SbuProjectModel;
use App\Libraries\SbuCatalog;

class Sbu extends BaseController
{
    protected $sbuModel;
    protected $companyModel;
    protected $sbuProjectModel;

    public function __construct()
    {
        CompanyModel::ensureProfileSchema();
        $this->sbuModel = new SbuModel();
        $this->companyModel = new CompanyModel();
        $this->sbuProjectModel = new SbuProjectModel();
    }

    public function index()
    {
        $role = session()->get('role');
        $userId = session()->get('id');
        
        if ($role === 'admin') {
            $companies = $this->companyModel->findAll();
        } else {
            $companies = $this->companyModel->where('user_id', $userId)->findAll();
        }

        $data = [
            'title' => 'Data SBU (Perusahaan)',
            'companies' => $companies
        ];
        return view('sbu/index', $data);
    }

    public function detail($company_id)
    {
        $role = session()->get('role');
        $currentUserId = session()->get('id');

        $company = $this->companyModel->find($company_id);
        if (!$company) {
            session()->setFlashdata('pesan', 'Data Perusahaan tidak ditemukan.');
            return redirect()->to('/sbu');
        }

        if ($role === 'user' && $company['user_id'] != $currentUserId) {
            return redirect()->to('/sbu');
        }

        // Ambil sbu berdasarkan company_id (kalau belum diupdate company_id-nya di db, maka fallback ke user_id)
        $sbus = $this->sbuModel->where('company_id', $company_id)->findAll();
        if (empty($sbus)) {
             // Fallback to user_id just in case of old data (but this might show all admin's SBUs)
             // Only fallback if the company has user_id and it's an old record.
             // For strict correctness, we should only rely on company_id now.
             // But to prevent data "disappearing" temporarily for users, let's keep it checking company_id.
             // Actually, wait, let's just use company_id. 
        }

        // Ambil hanya proyek milik SBU perusahaan ini (hindari load seluruh tabel sbu_projects)
        $projectsBySbu = [];
        $sbuIds = array_values(array_filter(array_map(static fn ($row) => (int) ($row['id'] ?? 0), $sbus)));
        if (!empty($sbuIds)) {
            $companyProjects = $this->sbuProjectModel->whereIn('sbu_id', $sbuIds)->findAll();
            foreach ($companyProjects as $p) {
                $projectsBySbu[$p['sbu_id']][] = $p;
            }
        }

        $hierarchy = SbuCatalog::getHierarchy();
        $jkGroups = [];
        $njkGroups = [];

        foreach ($sbus as $row) {
            $kode = trim((string) ($row['kode_kbli'] ?? ''));
            $sec = SbuCatalog::resolveSector($kode, (string) ($row['jenis_sbu'] ?? ''));
            $isNjk = ($sec['jenis'] === 'Non Jasa Konstruksi');
            $secCode = $sec['code'];
            $target = $isNjk ? 'njk' : 'jk';

            if ($target === 'jk') {
                if (!isset($jkGroups[$secCode])) {
                    $jkGroups[$secCode] = [
                        'code'  => $secCode,
                        'name'  => $sec['name'],
                        'items' => [],
                    ];
                }
                $jkGroups[$secCode]['items'][] = $row;
            } else {
                if (!isset($njkGroups[$secCode])) {
                    $njkGroups[$secCode] = [
                        'code'  => $secCode,
                        'name'  => $sec['name'],
                        'items' => [],
                    ];
                }
                $njkGroups[$secCode]['items'][] = $row;
            }
        }

        $data = [
            'title'        => 'Detail SBU - ' . $company['nama_pt'],
            'company'      => $company,
            'sbus'         => $sbus,
            'jkGroups'     => $jkGroups,
            'njkGroups'    => $njkGroups,
            'sbuHierarchy' => $hierarchy,
            'companyId'    => $company_id,
        ];
        return view('sbu/detail', $data);
    }

    public function store()
    {
        $role = session()->get('role');
        $companyId = (int) $this->request->getVar('company_id');
        
        $company = $this->companyModel->find($companyId);
        if (!$company) return redirect()->to('/sbu');

        // Cek permission user
        if ($role === 'user' && $company['user_id'] != session()->get('id')) {
            return redirect()->to('/sbu');
        }
        
        $kodeKbli = trim((string) $this->request->getVar('kode_kbli'));
        $catalogItem = SbuCatalog::findByKode($kodeKbli);
        $judulKbli = trim((string) $this->request->getVar('judul_kbli'));
        if ($catalogItem) {
            $kodeKbli = $catalogItem['kode_kbli'];
            $judulKbli = $catalogItem['judul_kbli'];
            $jenisSbu = $catalogItem['jenis_sbu'];
        } else {
            $jenisSbu = CompanyModel::resolveJenisSbu(
                (string) $this->request->getVar('jenis_sbu'),
                $kodeKbli,
                'NJK dan JK'
            );
        }

        if ($kodeKbli === '' || $judulKbli === '') {
            session()->setFlashdata('error', 'Silakan pilih Sektor/Bidang dan Subklasifikasi/Subbidang dari daftar yang tersedia.');
            return redirect()->to('/sbu/detail/' . $companyId);
        }

        // Hindari duplikasi kode SBU yang sama pada perusahaan yang sama
        $duplicate = $this->sbuModel
            ->where('company_id', $companyId)
            ->where('kode_kbli', $kodeKbli)
            ->first();
        if ($duplicate) {
            session()->setFlashdata('error', 'Subklasifikasi / Subbidang "' . $judulKbli . '" sudah terdaftar pada perusahaan ini.');
            return redirect()->to('/sbu/detail/' . $companyId);
        }

        $this->sbuModel->save([
            'user_id'     => $company['user_id'],
            'company_id'  => $companyId,
            'jenis_sbu'   => $jenisSbu,
            'kode_kbli'   => $kodeKbli,
            'judul_kbli'  => $judulKbli,
            'kualifikasi' => $this->request->getVar('kualifikasi'),
            'masa_berlaku'=> $this->request->getVar('masa_berlaku')
        ]);
        $this->companyModel->syncCompanyToMember($companyId);
        session()->setFlashdata('pesan', 'Data SBU (' . $jenisSbu . ') berhasil ditambahkan & klasifikasi perusahaan diperbarui otomatis.');
        return redirect()->to('/sbu/detail/' . $companyId);
    }

    public function update($id)
    {
        $sbu = $this->sbuModel->find($id);
        if (!$sbu) return redirect()->to('/sbu');

        $role = session()->get('role');
        if ($role === 'user' && $sbu['user_id'] != session()->get('id')) {
            return redirect()->to('/sbu');
        }

        $kodeKbli = trim((string) $this->request->getVar('kode_kbli'));
        $catalogItem = SbuCatalog::findByKode($kodeKbli);
        $judulKbli = trim((string) $this->request->getVar('judul_kbli'));
        if ($catalogItem) {
            $kodeKbli = $catalogItem['kode_kbli'];
            $judulKbli = $catalogItem['judul_kbli'];
            $jenisSbu = $catalogItem['jenis_sbu'];
        } else {
            $jenisSbu = CompanyModel::resolveJenisSbu(
                (string) ($this->request->getVar('jenis_sbu') ?? ($sbu['jenis_sbu'] ?? '')),
                $kodeKbli,
                'NJK dan JK'
            );
        }

        $this->sbuModel->update($id, [
            'jenis_sbu'   => $jenisSbu,
            'kode_kbli'   => $kodeKbli,
            'judul_kbli'  => $judulKbli,
            'kualifikasi' => $this->request->getVar('kualifikasi'),
            'masa_berlaku'=> $this->request->getVar('masa_berlaku')
        ]);
        $this->companyModel->syncCompanyToMember((int) $sbu['company_id']);
        session()->setFlashdata('pesan', 'Data SBU berhasil diubah & klasifikasi perusahaan diperbarui otomatis.');
        return redirect()->to('/sbu/detail/' . $sbu['company_id']);
    }

    public function projects($sbu_id)
    {
        $sbu = $this->sbuModel->find($sbu_id);
        if (!$sbu) return redirect()->to('/sbu');

        if (session()->get('role') === 'user' && $sbu['user_id'] != session()->get('id')) {
            return redirect()->to('/sbu');
        }
        
        $company = $this->companyModel->find($sbu['company_id']);
        if (!$company) {
            $company = $this->companyModel->where('user_id', $sbu['user_id'])->first();
        }

        $projects = $this->sbuProjectModel->where('sbu_id', $sbu_id)->findAll();
        
        $data = [
            'title' => 'Daftar Proyek - ' . $sbu['kode_kbli'],
            'sbu' => $sbu,
            'company' => $company,
            'projects' => $projects
        ];

        return view('sbu/projects', $data);
    }

    public function delete($id)
    {
        $sbu = $this->sbuModel->find($id);
        if (!$sbu) return redirect()->to('/sbu');

        if (session()->get('role') === 'user' && $sbu['user_id'] != session()->get('id')) {
            return redirect()->to('/sbu');
        }

        $companyId = (int) $sbu['company_id'];
        // Hapus proyek terkait terlebih dahulu
        $this->sbuProjectModel->where('sbu_id', $id)->delete();
        $this->sbuModel->delete($id);
        $this->companyModel->syncCompanyToMember($companyId);
        session()->setFlashdata('pesan', 'Data SBU berhasil dihapus.');
        return redirect()->to('/sbu/detail/' . $companyId);
    }

    // --- MANAJEMEN PROYEK SBU ---

    public function storeProject($sbu_id)
    {
        $sbu = $this->sbuModel->find($sbu_id);
        if (!$sbu || (session()->get('role') === 'user' && $sbu['user_id'] != session()->get('id'))) {
            return redirect()->to('/sbu');
        }

        $this->sbuProjectModel->save([
            'sbu_id'         => $sbu_id,
            'nama_pekerjaan' => $this->request->getVar('nama_pekerjaan'),
            'nilai_proyek'   => $this->request->getVar('nilai_proyek'),
            'tahun_proyek'   => $this->request->getVar('tahun_proyek'),
            'lama_proyek'    => $this->request->getVar('lama_proyek')
        ]);
        
        session()->setFlashdata('pesan', 'Data Pekerjaan berhasil ditambahkan.');
        return redirect()->to('/sbu/projects/' . $sbu_id);
    }

    public function updateProject($id)
    {
        $project = $this->sbuProjectModel->find($id);
        if (!$project) return redirect()->to('/sbu');

        $sbu = $this->sbuModel->find($project['sbu_id']);
        if (session()->get('role') === 'user' && $sbu['user_id'] != session()->get('id')) {
            return redirect()->to('/sbu');
        }

        $this->sbuProjectModel->update($id, [
            'nama_pekerjaan' => $this->request->getVar('nama_pekerjaan'),
            'nilai_proyek'   => $this->request->getVar('nilai_proyek'),
            'tahun_proyek'   => $this->request->getVar('tahun_proyek'),
            'lama_proyek'    => $this->request->getVar('lama_proyek')
        ]);

        session()->setFlashdata('pesan', 'Data Pekerjaan berhasil diubah.');
        return redirect()->to('/sbu/projects/' . $sbu['id']);
    }

    public function deleteProject($id)
    {
        $project = $this->sbuProjectModel->find($id);
        if (!$project) return redirect()->to('/sbu');

        $sbu = $this->sbuModel->find($project['sbu_id']);
        if (session()->get('role') === 'user' && $sbu['user_id'] != session()->get('id')) {
            return redirect()->to('/sbu');
        }

        $this->sbuProjectModel->delete($id);
        session()->setFlashdata('pesan', 'Data Pekerjaan berhasil dihapus.');
        return redirect()->to('/sbu/projects/' . $sbu['id']);
    }
}
