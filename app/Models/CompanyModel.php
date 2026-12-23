<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table            = 'companies';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'member_id',
        'nama_pt',
        'slug',
        'nama_pjbu',
        'no_kta',
        'status',
        'kualifikasi',
        'wilayah',
        'kategori_sbu',
        'alamat_pt',
        'alamat_surat',
        'telepon',
        'fax',
        'email',
        'website',
        'logo',
        'deskripsi',
        'nama_pic',
        'no_pic',
        'company_profile_pdf',
    ];

    /**
     * Map Kategori SBU from CodeIgniter format to Laravel (ProjectWeb) format.
     */
    public static function mapKategoriToLaravel(string $kategori): string
    {
        $kategori = trim($kategori);
        if ($kategori === 'NJK dan JK' || $kategori === 'Jasa Konstruksi dan Non Jasa Konstruksi') {
            return 'Jasa Konstruksi dan Non Jasa Konstruksi';
        }
        if ($kategori === 'Tidak Punya NJK dan JK' || $kategori === 'Tidak Punya Keduanya') {
            return 'Tidak Punya Keduanya';
        }
        if ($kategori === 'Non Jasa Konstruksi') {
            return 'Non Jasa Konstruksi';
        }
        return 'Jasa Konstruksi';
    }

    /**
     * Map Kategori SBU from Laravel (ProjectWeb) format to CodeIgniter format.
     */
    public static function mapKategoriToCi4(string $sbu): string
    {
        $sbu = trim($sbu);
        if ($sbu === 'Jasa Konstruksi dan Non Jasa Konstruksi' || $sbu === 'NJK dan JK') {
            return 'NJK dan JK';
        }
        if ($sbu === 'Tidak Punya Keduanya' || $sbu === 'Tidak Punya NJK dan JK') {
            return 'Tidak Punya NJK dan JK';
        }
        if ($sbu === 'Non Jasa Konstruksi') {
            return 'Non Jasa Konstruksi';
        }
        return 'Jasa Konstruksi';
    }

    /**
     * Determine parent SBU classification label from Kode KBLI for ProjectWeb detail modal.
     */
    public static function getClassificationLabel(string $kodeKbli, string $judulKbli = ''): string
    {
        $kode = strtoupper(trim($kodeKbli));
        if (str_starts_with($kode, 'PR1')) {
            return 'PR1 - Perencanaan Penataan Ruang';
        }
        if (str_starts_with($kode, 'PR2')) {
            return 'PR2 - Pengawasan Penataan Ruang';
        }
        if (str_starts_with($kode, 'AR')) {
            return 'AR - Perencanaan Arsitektur';
        }
        if (str_starts_with($kode, 'RK')) {
            return 'RK - Rekayasa';
        }
        if (str_starts_with($kode, 'AL')) {
            return 'AL - Pengembangan Pemanfaatan Ruang & Lanskap';
        }
        if (str_starts_with($kode, '702')) {
            return '702 - Konsultasi Manajemen dan Bisnis';
        }
        return $judulKbli ? "{$kode} - {$judulKbli}" : $kode;
    }

    /**
     * Ensure `jenis_sbu` column exists on `sbu` table.
     */
    public static function ensureJenisSbuColumn(): void
    {
        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('sbu') && !$db->fieldExists('jenis_sbu', 'sbu')) {
                $db->query("ALTER TABLE `sbu` ADD COLUMN `jenis_sbu` VARCHAR(50) NULL DEFAULT NULL AFTER `company_id`");
            }
        } catch (\Throwable $e) {
            // Ignore if already exists
        }
    }

    /**
     * Ensure extended profile columns on `companies` plus `company_experiences` and `company_messages` tables exist.
     */
    public static function ensureProfileSchema(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        self::ensureJenisSbuColumn();

        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('companies')) {
                $cols = [
                    'slug'                => "ALTER TABLE `companies` ADD COLUMN `slug` VARCHAR(255) NULL DEFAULT NULL AFTER `nama_pt`",
                    'logo'                => "ALTER TABLE `companies` ADD COLUMN `logo` VARCHAR(255) NULL DEFAULT NULL AFTER `website`",
                    'deskripsi'           => "ALTER TABLE `companies` ADD COLUMN `deskripsi` TEXT NULL DEFAULT NULL AFTER `logo`",
                    'nama_pic'            => "ALTER TABLE `companies` ADD COLUMN `nama_pic` VARCHAR(150) NULL DEFAULT NULL AFTER `deskripsi`",
                    'no_pic'              => "ALTER TABLE `companies` ADD COLUMN `no_pic` VARCHAR(100) NULL DEFAULT NULL AFTER `nama_pic`",
                    'company_profile_pdf' => "ALTER TABLE `companies` ADD COLUMN `company_profile_pdf` VARCHAR(255) NULL DEFAULT NULL AFTER `no_pic`",
                ];
                foreach ($cols as $colName => $sql) {
                    if (!$db->fieldExists($colName, 'companies')) {
                        $db->query($sql);
                    }
                }

                // Backfill slugs for existing companies that don't have one yet
                $noSlugRows = $db->table('companies')
                    ->select('id, nama_pt')
                    ->groupStart()
                        ->where('slug IS NULL', null, false)
                        ->orWhere('slug', '')
                    ->groupEnd()
                    ->get()
                    ->getResultArray();
                foreach ($noSlugRows as $row) {
                    $slug = self::generateUniqueSlug((string) ($row['nama_pt'] ?? 'perusahaan'), (int) $row['id']);
                    $db->table('companies')->where('id', (int) $row['id'])->update(['slug' => $slug]);
                }
            }

            if (!$db->tableExists('company_experiences')) {
                $db->query("
                    CREATE TABLE IF NOT EXISTS `company_experiences` (
                        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                        `company_id` INT UNSIGNED NOT NULL,
                        `sbu_id` INT UNSIGNED NULL DEFAULT NULL,
                        `nama_pekerjaan` VARCHAR(255) NOT NULL,
                        `pemberi_tugas` VARCHAR(255) NULL DEFAULT NULL,
                        `alamat_pemberi_tugas` TEXT NULL DEFAULT NULL,
                        `lokasi` VARCHAR(150) NULL DEFAULT NULL,
                        `no_kontrak` VARCHAR(150) NULL DEFAULT NULL,
                        `tgl_kontrak` VARCHAR(30) NULL DEFAULT NULL,
                        `no_bast` VARCHAR(150) NULL DEFAULT NULL,
                        `tgl_bast` VARCHAR(30) NULL DEFAULT NULL,
                        `nilai_proyek` VARCHAR(150) NULL DEFAULT NULL,
                        `tanggal_mulai` VARCHAR(20) NULL DEFAULT NULL,
                        `tanggal_selesai` VARCHAR(20) NULL DEFAULT NULL,
                        `tahun_proyek` VARCHAR(20) NULL DEFAULT NULL,
                        `lama_proyek` VARCHAR(100) NULL DEFAULT NULL,
                        `deskripsi` TEXT NULL DEFAULT NULL,
                        `gambar` VARCHAR(255) NULL DEFAULT NULL,
                        `created_at` DATETIME NULL DEFAULT NULL,
                        `updated_at` DATETIME NULL DEFAULT NULL,
                        PRIMARY KEY (`id`),
                        KEY `idx_company_id` (`company_id`),
                        KEY `idx_sbu_id` (`sbu_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                ");

                // Migrasi satu kali dari sbu_projects ke company_experiences agar data lama tidak hilang
                if ($db->tableExists('sbu_projects') && $db->tableExists('sbu')) {
                    $legacyRows = $db->table('sbu_projects p')
                        ->select('s.company_id, p.nama_pekerjaan, p.nilai_proyek, p.tahun_proyek, p.lama_proyek, p.created_at, p.updated_at')
                        ->join('sbu s', 's.id = p.sbu_id', 'inner')
                        ->get()
                        ->getResultArray();
                    foreach ($legacyRows as $lr) {
                        if (!empty($lr['company_id']) && trim((string) ($lr['nama_pekerjaan'] ?? '')) !== '') {
                            $db->table('company_experiences')->insert([
                                'company_id'     => (int) $lr['company_id'],
                                'nama_pekerjaan' => (string) $lr['nama_pekerjaan'],
                                'nilai_proyek'   => $lr['nilai_proyek'] ?? null,
                                'tahun_proyek'   => $lr['tahun_proyek'] ?? null,
                                'lama_proyek'    => $lr['lama_proyek'] ?? null,
                                'created_at'     => $lr['created_at'] ?? date('Y-m-d H:i:s'),
                                'updated_at'     => $lr['updated_at'] ?? date('Y-m-d H:i:s'),
                            ]);
                        }
                    }
                }
            } else {
                if (!$db->fieldExists('sbu_id', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `sbu_id` INT UNSIGNED NULL DEFAULT NULL AFTER `company_id`");
                }
                if (!$db->fieldExists('alamat_pemberi_tugas', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `alamat_pemberi_tugas` TEXT NULL DEFAULT NULL AFTER `pemberi_tugas`");
                }
                if (!$db->fieldExists('no_kontrak', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `no_kontrak` VARCHAR(150) NULL DEFAULT NULL AFTER `lokasi`");
                }
                if (!$db->fieldExists('tgl_kontrak', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `tgl_kontrak` VARCHAR(30) NULL DEFAULT NULL AFTER `no_kontrak`");
                }
                if (!$db->fieldExists('no_bast', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `no_bast` VARCHAR(150) NULL DEFAULT NULL AFTER `tgl_kontrak`");
                }
                if (!$db->fieldExists('tgl_bast', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `tgl_bast` VARCHAR(30) NULL DEFAULT NULL AFTER `no_bast`");
                }
                if (!$db->fieldExists('gambar', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `gambar` VARCHAR(255) NULL DEFAULT NULL AFTER `deskripsi`");
                }
                if (!$db->fieldExists('tanggal_mulai', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `tanggal_mulai` VARCHAR(20) NULL DEFAULT NULL AFTER `nilai_proyek`");
                }
                if (!$db->fieldExists('tanggal_selesai', 'company_experiences')) {
                    $db->query("ALTER TABLE `company_experiences` ADD COLUMN `tanggal_selesai` VARCHAR(20) NULL DEFAULT NULL AFTER `tanggal_mulai`");
                }
            }

            if (!$db->tableExists('company_messages')) {
                $db->query("
                    CREATE TABLE IF NOT EXISTS `company_messages` (
                        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                        `company_id` INT UNSIGNED NOT NULL,
                        `nama_perusahaan` VARCHAR(255) NOT NULL,
                        `email_perusahaan` VARCHAR(150) NOT NULL,
                        `no_telepon` VARCHAR(100) NOT NULL,
                        `nama_pic` VARCHAR(150) NOT NULL,
                        `pesan` TEXT NOT NULL,
                        `is_read` TINYINT(1) NOT NULL DEFAULT 0,
                        `created_at` DATETIME NULL DEFAULT NULL,
                        PRIMARY KEY (`id`),
                        KEY `idx_company_id` (`company_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                ");
            }
        } catch (\Throwable $e) {
            // Graceful fallback
        }
    }

    public static function generateUniqueSlug(string $namaPt, int $excludeId = 0): string
    {
        $base = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $namaPt) ?? '', '-'));
        if ($base === '') {
            $base = 'perusahaan';
        }
        $db = \Config\Database::connect();
        $slug = $base;
        $counter = 2;
        while (true) {
            $q = $db->table('companies')->where('slug', $slug);
            if ($excludeId > 0) {
                $q->where('id !=', $excludeId);
            }
            if ((int) $q->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $counter;
            $counter++;
        }
    }

    /**
     * Hitung ulang kategori_sbu perusahaan secara otomatis dari daftar SBU yang dimiliki.
     */
    public static function refreshKategoriSbuFromSbus(int $companyId): string
    {
        $db = \Config\Database::connect();
        $rows = $db->table('sbu')->where('company_id', $companyId)->get()->getResultArray();
        $hasJk = false;
        $hasNjk = false;

        foreach ($rows as $r) {
            $resolved = self::resolveJenisSbu(
                $r['jenis_sbu'] ?? null,
                (string) ($r['kode_kbli'] ?? ''),
                'NJK dan JK'
            );
            if ($resolved === 'Non Jasa Konstruksi') {
                $hasNjk = true;
            } else {
                $hasJk = true;
            }
        }

        if ($hasJk && $hasNjk) {
            $kategori = 'NJK dan JK';
        } elseif ($hasJk) {
            $kategori = 'Jasa Konstruksi';
        } elseif ($hasNjk) {
            $kategori = 'Non Jasa Konstruksi';
        } else {
            $kategori = '-';
        }

        $db->table('companies')->where('id', $companyId)->update([
            'kategori_sbu' => $kategori,
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        return $kategori;
    }

    /**
     * Resolve whether an SBU row belongs to 'Jasa Konstruksi' or 'Non Jasa Konstruksi'.
     */
    public static function resolveJenisSbu(?string $jenisSbu, string $kodeKbli = '', string $companyKategori = 'Jasa Konstruksi'): string
    {
        $kat = trim($companyKategori);
        if ($kat === 'Non Jasa Konstruksi') {
            return 'Non Jasa Konstruksi';
        }
        if ($kat === 'Jasa Konstruksi') {
            return 'Jasa Konstruksi';
        }

        // Company has both JK and NJK ('NJK dan JK' / 'Jasa Konstruksi dan Non Jasa Konstruksi')
        $jenis = trim((string) $jenisSbu);
        if ($jenis === 'Non Jasa Konstruksi' || strtoupper($jenis) === 'NJK') {
            return 'Non Jasa Konstruksi';
        }
        if ($jenis === 'Jasa Konstruksi' || strtoupper($jenis) === 'JK') {
            return 'Jasa Konstruksi';
        }

        // Fallback inference from Kode KBLI for legacy rows without explicit jenis_sbu
        $kode = strtoupper(trim($kodeKbli));
        if ($kode !== '' && (preg_match('/^[0-9]/', $kode) || str_starts_with($kode, 'NJK') || str_starts_with($kode, 'SC') || str_starts_with($kode, 'MS'))) {
            return 'Non Jasa Konstruksi';
        }
        return 'Jasa Konstruksi';
    }

    /**
     * Single Source of Truth:
     * `companies`, `sbu`, dan `sbu_projects` kini menjadi sumber data tunggal
     * bagi sim-inkindo-dki maupun inkindo-dki-web, sehingga tidak perlu lagi
     * menduplikasi data ke tabel `members`.
     */
    public function syncCompanyToMember(int $companyId): void
    {
        self::ensureProfileSchema();
        self::refreshKategoriSbuFromSbus($companyId);
    }

    /**
     * Delete a company along with its SBUs, experiences, messages, and SBU projects atomically.
     */
    public function deleteCompanyAndMember(int $companyId): void
    {
        $company = $this->find($companyId);
        if (!$company) {
            return;
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $sbuRows = $db->table('sbu')->select('id')->where('company_id', $companyId)->get()->getResultArray();
        $sbuIds = array_values(array_filter(array_map(static fn ($s) => (int) ($s['id'] ?? 0), $sbuRows)));
        if (!empty($sbuIds)) {
            $db->table('sbu_projects')->whereIn('sbu_id', $sbuIds)->delete();
            $db->table('sbu')->whereIn('id', $sbuIds)->delete();
        }
        if ($db->tableExists('company_experiences')) {
            $db->table('company_experiences')->where('company_id', $companyId)->delete();
        }
        if ($db->tableExists('company_messages')) {
            $db->table('company_messages')->where('company_id', $companyId)->delete();
        }

        $this->delete($companyId);
        $db->transComplete();
    }

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
