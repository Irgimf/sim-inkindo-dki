<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CompanyExperienceModel;
use App\Models\CompanyMessageModel;
use App\Models\CompanyModel;

class Perusahaan extends BaseController
{
    protected $companyModel;
    protected $experienceModel;
    protected $messageModel;

    public function __construct()
    {
        CompanyModel::ensureProfileSchema();
        $this->companyModel    = new CompanyModel();
        $this->experienceModel = new CompanyExperienceModel();
        $this->messageModel    = new CompanyMessageModel();
    }

    private function handleLogoUpload($file): ?string
    {
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return null;
        }
        $ext = strtolower((string) $file->getClientExtension());
        $mime = strtolower((string) $file->getMimeType());
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($ext, $allowedExt, true) || !in_array($mime, $allowedMime, true)) {
            return null;
        }
        if ($file->getSize() > 3 * 1024 * 1024 || @getimagesize($file->getTempName()) === false) {
            return null;
        }
        $dir = FCPATH . 'cms_uploads' . DIRECTORY_SEPARATOR . 'companies';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $newName = 'logo_' . bin2hex(random_bytes(12)) . '.' . $ext;
        $file->move($dir, $newName);
        $relativePath = 'cms_uploads/companies/' . $newName;
        $this->syncFileToInkindoWeb($relativePath);
        return $relativePath;
    }

    private function handleExperienceImageUpload($file): ?string
    {
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return null;
        }
        $ext = strtolower((string) $file->getClientExtension());
        $mime = strtolower((string) $file->getMimeType());
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($ext, $allowedExt, true) || !in_array($mime, $allowedMime, true)) {
            return null;
        }
        if ($file->getSize() <= 0 || $file->getSize() > 5 * 1024 * 1024 || @getimagesize($file->getTempName()) === false) {
            return null;
        }
        $dir = FCPATH . 'cms_uploads' . DIRECTORY_SEPARATOR . 'companies' . DIRECTORY_SEPARATOR . 'experiences';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $newName = 'exp_' . bin2hex(random_bytes(12)) . '.' . $ext;
        $file->move($dir, $newName);
        $fullPath = $dir . DIRECTORY_SEPARATOR . $newName;
        $optimizedPath = $this->optimizeToWebp($fullPath);
        $relativePath = 'cms_uploads/companies/experiences/' . basename($optimizedPath);
        $this->syncFileToInkindoWeb($relativePath);
        return $relativePath;
    }

    private function handlePdfUpload($file): ?string
    {
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return null;
        }
        $ext = strtolower((string) $file->getClientExtension());
        $mime = strtolower((string) $file->getMimeType());
        if ($ext !== 'pdf' || !in_array($mime, ['application/pdf', 'application/x-pdf'], true)) {
            return null;
        }
        if ($file->getSize() > 10 * 1024 * 1024) {
            return null;
        }
        $dir = FCPATH . 'cms_uploads' . DIRECTORY_SEPARATOR . 'companies';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $newName = 'compro_' . bin2hex(random_bytes(12)) . '.pdf';
        $file->move($dir, $newName);
        $relativePath = 'cms_uploads/companies/' . $newName;
        $this->syncFileToInkindoWeb($relativePath);
        return $relativePath;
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
            'title'     => 'Data Perusahaan',
            'companies' => $companies,
        ];
        return view('perusahaan/index', $data);
    }

    public function onboarding()
    {
        $role = session()->get('role');
        $userId = session()->get('id');

        if ($role === 'user') {
            $existing = $this->companyModel->where('user_id', $userId)->first();
            if ($existing) {
                return redirect()->to('/perusahaan');
            }
        }

        $userModel = new \App\Models\UserModel();
        $user = $userId ? $userModel->find($userId) : null;

        return view('perusahaan/onboarding', [
            'title'     => 'Lengkapi Data Perusahaan',
            'userEmail' => $user['email'] ?? session()->get('username') ?? '',
        ]);
    }

    public function create()
    {
        $role = session()->get('role');
        $userId = session()->get('id');

        if ($role === 'user') {
            $existing = $this->companyModel->where('user_id', $userId)->first();
            if ($existing) {
                session()->setFlashdata('pesan', 'Anda sudah memiliki data perusahaan. Satu akun hanya untuk satu perusahaan.');
                return redirect()->to('/perusahaan');
            }
        }

        return view('perusahaan/create', [
            'title' => 'Tambah Data Perusahaan',
        ]);
    }

    public function store()
    {
        $role   = session()->get('role');
        $userId = session()->get('id');

        if ($role === 'user') {
            $existing = $this->companyModel->where('user_id', $userId)->first();
            if ($existing) {
                session()->setFlashdata('pesan', 'Anda sudah memiliki data perusahaan. Satu akun hanya untuk satu perusahaan.');
                return redirect()->to('/perusahaan');
            }
        }

        $rules = [
            'nama_pt'     => 'required|max_length[255]',
            'no_kta'      => 'required|max_length[100]',
            'kualifikasi' => 'required|in_list[Besar,Menengah,Kecil]',
            'alamat_pt'   => 'required|max_length[1000]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $namaPt = trim((string) $this->request->getVar('nama_pt'));
        $slug = CompanyModel::generateUniqueSlug($namaPt);

        $logoPath = $this->handleLogoUpload($this->request->getFile('logo_file'));
        $pdfPath  = $this->handlePdfUpload($this->request->getFile('company_profile_pdf_file'));

        $this->companyModel->save([
            'user_id'             => $userId,
            'nama_pt'             => $namaPt,
            'slug'                => $slug,
            'nama_pjbu'           => trim((string) $this->request->getVar('nama_pjbu')) ?: '-',
            'no_kta'              => trim((string) $this->request->getVar('no_kta')),
            'status'              => trim((string) $this->request->getVar('status')) ?: 'Penuh',
            'kualifikasi'         => trim((string) $this->request->getVar('kualifikasi')),
            'wilayah'             => trim((string) $this->request->getVar('wilayah')) ?: 'Jakarta Selatan',
            'kategori_sbu'        => '-',
            'alamat_pt'           => trim((string) $this->request->getVar('alamat_pt')),
            'alamat_surat'        => trim((string) $this->request->getVar('alamat_surat')) ?: trim((string) $this->request->getVar('alamat_pt')),
            'telepon'             => trim((string) $this->request->getVar('telepon')) ?: '-',
            'fax'                 => trim((string) $this->request->getVar('fax')) ?: '-',
            'email'               => trim((string) $this->request->getVar('email')) ?: '-',
            'website'             => $this->normalizeSafeWebsite((string) $this->request->getVar('website')),
            'logo'                => $logoPath,
            'deskripsi'           => trim((string) $this->request->getVar('deskripsi')) ?: null,
            'nama_pic'            => trim((string) $this->request->getVar('nama_pic')) ?: null,
            'no_pic'              => trim((string) $this->request->getVar('no_pic')) ?: null,
            'company_profile_pdf' => $pdfPath,
        ]);

        $newCompanyId = (int) $this->companyModel->getInsertID();
        if ($newCompanyId > 0) {
            $this->companyModel->syncCompanyToMember($newCompanyId);
        }

        session()->setFlashdata('pesan', 'Data perusahaan berhasil ditambahkan dan disinkronkan ke Direktori Anggota.');
        return redirect()->to('/perusahaan');
    }

    public function edit($id)
    {
        $company = $this->companyModel->find($id);
        if (!$company) {
            return redirect()->to('/perusahaan');
        }

        if (session()->get('role') === 'user' && $company['user_id'] != session()->get('id')) {
            return redirect()->to('/perusahaan');
        }

        $experiences = $this->experienceModel
            ->where('company_id', (int) $id)
            ->findAll();

        usort($experiences, static function (array $a, array $b): int {
            $extractKey = static function (array $row): string {
                $end = trim((string) ($row['tanggal_selesai'] ?? ''));
                if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $end, $m)) {
                    return $m[1] . $m[2] . $m[3];
                }
                if (preg_match('/^(\d{4})-(\d{2})$/', $end, $m)) {
                    return $m[1] . $m[2] . '31';
                }
                $start = trim((string) ($row['tanggal_mulai'] ?? ''));
                if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $start, $m)) {
                    return $m[1] . $m[2] . $m[3];
                }
                if (preg_match('/^(\d{4})-(\d{2})$/', $start, $m)) {
                    return $m[1] . $m[2] . '01';
                }
                $hay = trim((string) ($row['tahun_proyek'] ?? '') . ' ' . (string) ($row['lama_proyek'] ?? ''));
                if ($hay !== '' && preg_match_all('/\b((?:19|20)\d{2})\b/', $hay, $ym) && !empty($ym[1])) {
                    return max(array_map('intval', $ym[1])) . '0000';
                }
                return '00000000';
            };
            $cmp = strcmp($extractKey($b), $extractKey($a));
            return $cmp !== 0 ? $cmp : (((int) ($b['id'] ?? 0)) <=> ((int) ($a['id'] ?? 0)));
        });

        $db = \Config\Database::connect();
        $companySbus = $db->table('sbu')
            ->where('company_id', (int) $id)
            ->orderBy('jenis_sbu', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
        $sbuMap = [];
        foreach ($companySbus as &$sbuRow) {
            $sec = \App\Libraries\SbuCatalog::resolveSector((string) ($sbuRow['kode_kbli'] ?? ''), (string) ($sbuRow['jenis_sbu'] ?? ''));
            $sbuRow['sector_name'] = $sec['name'];
            $sbuRow['jenis_label'] = ($sec['jenis'] === 'Non Jasa Konstruksi') ? 'Non Jasa Konstruksi' : 'Jasa Konstruksi';
            $sbuMap[(int) $sbuRow['id']] = $sbuRow;
        }
        unset($sbuRow);

        return view('perusahaan/edit', [
            'title'       => 'Edit Data Perusahaan & Profil Web',
            'company'     => $company,
            'experiences' => $experiences,
            'companySbus' => $companySbus,
            'sbuMap'      => $sbuMap,
        ]);
    }

    public function update($id)
    {
        $company = $this->companyModel->find($id);
        if (!$company) {
            return redirect()->to('/perusahaan');
        }
        if (session()->get('role') === 'user' && $company['user_id'] != session()->get('id')) {
            return redirect()->to('/perusahaan');
        }

        $rules = [
            'nama_pt'     => 'required|max_length[255]',
            'no_kta'      => 'required|max_length[100]',
            'kualifikasi' => 'required|in_list[Besar,Menengah,Kecil]',
            'alamat_pt'   => 'required|max_length[1000]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $namaPt = trim((string) $this->request->getVar('nama_pt'));
        $slug = trim((string) ($company['slug'] ?? ''));
        if ($slug === '' || $namaPt !== trim((string) ($company['nama_pt'] ?? ''))) {
            $slug = CompanyModel::generateUniqueSlug($namaPt, (int) $id);
        }

        $logoPath = $company['logo'] ?? null;
        $uploadedLogo = $this->handleLogoUpload($this->request->getFile('logo_file'));
        if ($uploadedLogo !== null) {
            $logoPath = $uploadedLogo;
        }

        $pdfPath = $company['company_profile_pdf'] ?? null;
        if ($this->request->getPost('remove_pdf')) {
            $pdfPath = null;
        }
        $uploadedPdf = $this->handlePdfUpload($this->request->getFile('company_profile_pdf_file'));
        if ($uploadedPdf !== null) {
            $pdfPath = $uploadedPdf;
        }

        $this->companyModel->update($id, [
            'nama_pt'             => $namaPt,
            'slug'                => $slug,
            'nama_pjbu'           => trim((string) $this->request->getVar('nama_pjbu')) ?: '-',
            'no_kta'              => trim((string) $this->request->getVar('no_kta')),
            'status'              => trim((string) $this->request->getVar('status')) ?: ($company['status'] ?? 'Penuh'),
            'kualifikasi'         => trim((string) $this->request->getVar('kualifikasi')),
            'wilayah'             => trim((string) $this->request->getVar('wilayah')) ?: ($company['wilayah'] ?? 'Jakarta Selatan'),
            'alamat_pt'           => trim((string) $this->request->getVar('alamat_pt')),
            'alamat_surat'        => trim((string) $this->request->getVar('alamat_surat')) ?: trim((string) $this->request->getVar('alamat_pt')),
            'telepon'             => trim((string) $this->request->getVar('telepon')) ?: '-',
            'fax'                 => trim((string) $this->request->getVar('fax')) ?: '-',
            'email'               => trim((string) $this->request->getVar('email')) ?: '-',
            'website'             => $this->normalizeSafeWebsite((string) $this->request->getVar('website')),
            'logo'                => $logoPath,
            'deskripsi'           => trim((string) $this->request->getVar('deskripsi')) ?: null,
            'nama_pic'            => trim((string) $this->request->getVar('nama_pic')) ?: null,
            'no_pic'              => trim((string) $this->request->getVar('no_pic')) ?: null,
            'company_profile_pdf' => $pdfPath,
        ]);

        $this->companyModel->syncCompanyToMember((int) $id);

        session()->setFlashdata('pesan', 'Data perusahaan & profil halaman web berhasil diperbarui.');
        return redirect()->to('/perusahaan/edit/' . (int) $id);
    }

    public function delete($id)
    {
        $company = $this->companyModel->find($id);
        if (!$company) {
            return redirect()->to('/perusahaan');
        }
        if (session()->get('role') === 'user' && $company['user_id'] != session()->get('id')) {
            return redirect()->to('/perusahaan');
        }

        $this->companyModel->deleteCompanyAndMember((int) $id);
        session()->setFlashdata('pesan', 'Data perusahaan berhasil dihapus.');
        return redirect()->to('/perusahaan');
    }

    // --- PENGALAMAN PERUSAHAAN ---

    private function formatExperienceDateId(?string $raw): string
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return '';
        }
        $months = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
            '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
        ];
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $raw, $m)) {
            $mon = $months[$m[2]] ?? $m[2];
            return ((int) $m[3]) . ' ' . $mon . ' ' . $m[1];
        }
        if (preg_match('/^(\d{4})-(\d{2})$/', $raw, $m)) {
            $mon = $months[$m[2]] ?? $m[2];
            return $mon . ' ' . $m[1];
        }
        return $raw;
    }

    private function buildExperiencePeriodMeta(string $mulai, string $selesai): array
    {
        $mulai = trim($mulai);
        $selesai = trim($selesai);

        $valid = static fn (string $v): string => (preg_match('/^\d{4}-\d{2}(-\d{2})?$/', $v) ? $v : '');
        $mulai = $valid($mulai);
        $selesai = $valid($selesai);

        $yStart = $mulai !== '' ? substr($mulai, 0, 4) : '';
        $yEnd   = $selesai !== '' ? substr($selesai, 0, 4) : '';
        if ($yStart !== '' && $yEnd !== '') {
            $tahun = ($yStart === $yEnd) ? $yStart : ($yStart . ' - ' . $yEnd);
        } else {
            $tahun = $yStart ?: ($yEnd ?: null);
        }

        $fmtStart = $this->formatExperienceDateId($mulai);
        $fmtEnd   = $this->formatExperienceDateId($selesai);
        if ($fmtStart !== '' && $fmtEnd !== '') {
            $periode = $fmtStart . ' - ' . $fmtEnd;
        } else {
            $periode = $fmtStart ?: ($fmtEnd ?: null);
        }

        return [
            'tanggal_mulai'   => $mulai !== '' ? $mulai : null,
            'tanggal_selesai' => $selesai !== '' ? $selesai : null,
            'tahun_proyek'    => $tahun,
            'lama_proyek'     => $periode,
        ];
    }

    private function resolveValidSbuIdForCompany(int $companyId): array
    {
        $isSbu = strtolower(trim((string) $this->request->getPost('is_sbu_project')));
        if ($isSbu !== 'ya') {
            return ['ok' => true, 'sbu_id' => null, 'error' => null];
        }

        $sbuId = (int) $this->request->getPost('sbu_id');
        if ($sbuId <= 0) {
            return ['ok' => false, 'sbu_id' => null, 'error' => 'Silakan pilih SBU milik perusahaan untuk proyek SBU.'];
        }

        $db = \Config\Database::connect();
        $row = $db->table('sbu')
            ->select('id')
            ->where('id', $sbuId)
            ->where('company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$row) {
            return ['ok' => false, 'sbu_id' => null, 'error' => 'SBU yang dipilih tidak valid untuk perusahaan ini.'];
        }

        return ['ok' => true, 'sbu_id' => $sbuId, 'error' => null];
    }

    public function storeExperience($companyId)
    {
        $company = $this->companyModel->find((int) $companyId);
        if (!$company || (session()->get('role') === 'user' && $company['user_id'] != session()->get('id'))) {
            return redirect()->to('/perusahaan');
        }

        $namaPekerjaan = trim((string) $this->request->getPost('nama_pekerjaan'));
        if ($namaPekerjaan === '') {
            session()->setFlashdata('error', 'Nama pekerjaan / proyek wajib diisi.');
            return redirect()->to('/perusahaan/edit/' . (int) $companyId . '#pengalaman-section');
        }

        $sbuRes = $this->resolveValidSbuIdForCompany((int) $companyId);
        if (!$sbuRes['ok']) {
            session()->setFlashdata('error', $sbuRes['error']);
            return redirect()->to('/perusahaan/edit/' . (int) $companyId . '#pengalaman-section');
        }

        $gambarPath = $this->handleExperienceImageUpload($this->request->getFile('gambar_file'));
        $period = $this->buildExperiencePeriodMeta(
            (string) $this->request->getPost('tanggal_mulai'),
            (string) $this->request->getPost('tanggal_selesai')
        );

        $this->experienceModel->insert([
            'company_id'      => (int) $companyId,
            'sbu_id'          => $sbuRes['sbu_id'],
            'nama_pekerjaan'  => $namaPekerjaan,
            'pemberi_tugas'   => trim((string) $this->request->getPost('pemberi_tugas')) ?: null,
            'lokasi'          => trim((string) $this->request->getPost('lokasi')) ?: null,
            'nilai_proyek'    => trim((string) $this->request->getPost('nilai_proyek')) ?: null,
            'tanggal_mulai'   => $period['tanggal_mulai'],
            'tanggal_selesai' => $period['tanggal_selesai'],
            'tahun_proyek'    => $period['tahun_proyek'],
            'lama_proyek'     => $period['lama_proyek'],
            'deskripsi'       => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'gambar'          => $gambarPath,
        ]);

        session()->setFlashdata('pesan', 'Pengalaman perusahaan berhasil ditambahkan.');
        return redirect()->to('/perusahaan/edit/' . (int) $companyId . '#pengalaman-section');
    }

    public function updateExperience($id)
    {
        $exp = $this->experienceModel->find((int) $id);
        if (!$exp) {
            return redirect()->to('/perusahaan');
        }
        $company = $this->companyModel->find((int) $exp['company_id']);
        if (!$company || (session()->get('role') === 'user' && $company['user_id'] != session()->get('id'))) {
            return redirect()->to('/perusahaan');
        }

        $namaPekerjaan = trim((string) $this->request->getPost('nama_pekerjaan'));
        if ($namaPekerjaan === '') {
            session()->setFlashdata('error', 'Nama pekerjaan / proyek wajib diisi.');
            return redirect()->to('/perusahaan/edit/' . (int) $company['id'] . '#pengalaman-section');
        }

        $sbuRes = $this->resolveValidSbuIdForCompany((int) $company['id']);
        if (!$sbuRes['ok']) {
            session()->setFlashdata('error', $sbuRes['error']);
            return redirect()->to('/perusahaan/edit/' . (int) $company['id'] . '#pengalaman-section');
        }

        $gambarPath = $exp['gambar'] ?? null;
        if ($this->request->getPost('remove_gambar')) {
            $gambarPath = null;
        }
        $uploadedImg = $this->handleExperienceImageUpload($this->request->getFile('gambar_file'));
        if ($uploadedImg !== null) {
            $gambarPath = $uploadedImg;
        }

        $period = $this->buildExperiencePeriodMeta(
            (string) $this->request->getPost('tanggal_mulai'),
            (string) $this->request->getPost('tanggal_selesai')
        );

        $this->experienceModel->update((int) $id, [
            'sbu_id'          => $sbuRes['sbu_id'],
            'nama_pekerjaan'  => $namaPekerjaan,
            'pemberi_tugas'   => trim((string) $this->request->getPost('pemberi_tugas')) ?: null,
            'lokasi'          => trim((string) $this->request->getPost('lokasi')) ?: null,
            'nilai_proyek'    => trim((string) $this->request->getPost('nilai_proyek')) ?: null,
            'tanggal_mulai'   => $period['tanggal_mulai'],
            'tanggal_selesai' => $period['tanggal_selesai'],
            'tahun_proyek'    => $period['tahun_proyek'],
            'lama_proyek'     => $period['lama_proyek'],
            'deskripsi'       => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'gambar'          => $gambarPath,
        ]);

        session()->setFlashdata('pesan', 'Pengalaman perusahaan berhasil diperbarui.');
        return redirect()->to('/perusahaan/edit/' . (int) $company['id'] . '#pengalaman-section');
    }

    public function deleteExperience($id)
    {
        $exp = $this->experienceModel->find((int) $id);
        if (!$exp) {
            return redirect()->to('/perusahaan');
        }
        $company = $this->companyModel->find((int) $exp['company_id']);
        if (!$company || (session()->get('role') === 'user' && $company['user_id'] != session()->get('id'))) {
            return redirect()->to('/perusahaan');
        }

        $this->experienceModel->delete((int) $id);
        session()->setFlashdata('pesan', 'Pengalaman perusahaan berhasil dihapus.');
        return redirect()->to('/perusahaan/edit/' . (int) $company['id'] . '#pengalaman-section');
    }

    // --- PESAN MASUK PERUSAHAAN ANGGOTA ---

    public function messages()
    {
        $role = session()->get('role');
        $userId = (int) session()->get('id');
        $db = \Config\Database::connect();

        $builder = $db->table('company_messages m')
            ->select('m.*, c.nama_pt, c.slug AS company_slug')
            ->join('companies c', 'c.id = m.company_id', 'inner')
            ->orderBy('m.created_at', 'DESC')
            ->orderBy('m.id', 'DESC');

        if ($role !== 'admin') {
            $builder->where('c.user_id', $userId);
        }

        $messages = $builder->get()->getResultArray();
        $unreadCount = 0;
        foreach ($messages as $msg) {
            if ((int) ($msg['is_read'] ?? 0) === 0) {
                $unreadCount++;
            }
        }

        return view('perusahaan/messages', [
            'title'       => 'Pesan Masuk Perusahaan',
            'messages'    => $messages,
            'unreadCount' => $unreadCount,
            'isAdmin'     => ($role === 'admin'),
        ]);
    }

    public function markMessageRead($id)
    {
        $msg = $this->messageModel->find((int) $id);
        if (!$msg) {
            return redirect()->to('/perusahaan/messages');
        }
        $company = $this->companyModel->find((int) $msg['company_id']);
        if (!$company || (session()->get('role') !== 'admin' && (int) $company['user_id'] !== (int) session()->get('id'))) {
            return redirect()->to('/perusahaan/messages');
        }

        $this->messageModel->update((int) $id, ['is_read' => 1]);
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'ok']);
        }
        return redirect()->to('/perusahaan/messages');
    }

    public function deleteMessage($id)
    {
        $msg = $this->messageModel->find((int) $id);
        if (!$msg) {
            return redirect()->to('/perusahaan/messages');
        }
        $company = $this->companyModel->find((int) $msg['company_id']);
        if (!$company || (session()->get('role') !== 'admin' && (int) $company['user_id'] !== (int) session()->get('id'))) {
            return redirect()->to('/perusahaan/messages');
        }

        $this->messageModel->delete((int) $id);
        session()->setFlashdata('pesan', 'Pesan berhasil dihapus.');
        return redirect()->to('/perusahaan/messages');
    }
}
