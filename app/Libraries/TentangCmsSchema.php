<?php

namespace App\Libraries;

use Config\Database;

/**
 * Ensures Tentang Kami CMS tables exist in MySQL and seeds initial content from inkindo-dki-web.
 */
class TentangCmsSchema
{
    public static function getDefaultProfileData(): array
    {
        return [
            'hero_title'       => 'Tentang Kami',
            'hero_subtitle'    => 'Mengenal lebih dekat profil organisasi, sejarah panjang, visi & misi, kode etik kehormatan profesi, serta struktur kepengurusan DPP INKINDO DKI Jakarta.',
            'hero_image'       => 'assets/jakarta3.jpg',
            'sejarah_heading'  => 'Sejarah INKINDO DKI Jakarta',
            'sejarah_content'  => implode("\n\n", [
                'INKINDO (Ikatan Nasional Konsultan Indonesia) merupakan asosiasi perusahaan konsultan independen yang didirikan pada tanggal 29 Juni 1979, sebagai hasil fusi antara IKINDO (Ikatan Konsultan Indonesia) dan PKTPI (Persatuan Konsultan Teknik Pembangunan Indonesia). Anggota INKINDO tersebar di 33 provinsi di seluruh Indonesia dan total memiliki anggota 7000 perusahaan konsultan.',
                'INKINDO DKI Jakarta terletak di Provinsi Daerah Khusus Ibukota Jakarta, sekarang memiliki anggota aktif 900 perusahaan, merupakan INKINDO provinsi terbesar diantara 33 provinsi di Indonesia. Anggota INKINDO DKI Jakarta dikelompokan dalam 3 (tiga) kualifikasi : Besar (20%), Menengah (45%), dan Kecil (35%). Beberapa anggota INKINDO DKI Jakarta telah menangani banyak proyek-proyek terkemuka, di Indonesia dan di manca negara.',
            ]),
            'sejarah_image'    => 'assets/hero-bg.jpg',
            'visimisi_heading' => 'Visi & Misi',
            'visimisi_bg_image'=> 'assets/jakarta3.jpg',
            'visi_title'       => 'Visi',
            'visi_text'        => 'Gerak Cepat Memajukan Anggota yang Berkelanjutan.',
            'misi_title'       => 'Misi',
            'misi_items_json'  => json_encode([
                'Meningkatkan pelayanan yang proaktif, cepat, mudah, dan terjangkau.',
                'Memperkuat kapasitas dan kolaborasi antara Anggota (pelatihan, akses informasi dan permodalan, SDM).',
                'Memperkuat peran sebagai mitra strategis pemerintah, swasta dan sinergi dengan DPN INKINDO, DPP provinsi lain, mitra kerja, serta asosiasi.',
                'Membina Anggota dalam menghadapi dinamika regulasi.',
                'Menjadikan INKINDO DKI sebagai organisasi yang inovatif, adaptif, transparan dan akuntabel.',
            ], JSON_UNESCAPED_UNICODE),
            'kode_etik_heading'  => 'Kode Etik',
            'kode_etik_subtitle' => 'Dengan menjunjung tinggi Etika Ikatan Nasional Konsultan Indonesia sebagai dasar yang dinamis untuk melayani sesama manusia, maka tiap Anggota Ikatan Nasional Konsultan Indonesia wajib untuk:',
            'kode_etik_items_json' => json_encode([
                'Menjunjung tinggi kehormatan, kemuliaan, dan nama baik profesi konsultan dalam hubungan kerja dengan pemberi tugas sesama rekan konsultan dan masyarakat.',
                'Bertindak jujur, tidak memihak, serta penuh dedikasi melayani pemberi tugas dan masyarakat.',
                'Tukar menukar pengetahuan bidang keahlian secara wajar dengan rekan konsultan dan kelompok profesi serta meningkatkan pengetahuan masyarakat terhadap profesi konsultan sehingga dapat lebih menghayati karya konsultan.',
                'Menghormati prinsip pemberian imbalan jasa yang layak dan memadai bagi konsultan, sehingga dapat dipertanggungjawabkan secara profesional dan moral yang menjamin dapat dilaksanakannya tugas yang dipercayakan memenuhi semua persyaratan yang terkait dengan keahlian, kompetensi, dan integritas tinggi.',
                'Menghargai dan menghormati reputasi profesional rekan konsultan dan setiap perjanjian kerja yang berhubungan dengan profesinya.',
                'Mendapatkan tugas terutama berdasarkan standar keahlian profesional tanpa melalui cara-cara persaingan yang tidak sehat.',
                'Bekerjasama sebagai konsultan hanya dengan rekan konsultan atau tenaga ahli lain yang memiliki integritas tinggi.',
                'Menjalankan asas pembangunan berkelanjutan dalam semua aspek pelayanan jasa konsultan sebagai bagian integral dari tanggungjawabnya terhadap sesama, lingkungan kehidupan yang luas, dan generasi yang akan datang.',
            ], JSON_UNESCAPED_UNICODE),
        ];
    }

    public const STRUKTUR_VERSION = '2026_2030_v5';

    public static function getDefaultUnits(): array
    {
        return [
            [
                'slug'       => 'dpph',
                'nama'       => 'DPPH',
                'deskripsi'  => 'Dewan Pengurus Provinsi Harian INKINDO DKI Jakarta — Masa Bakti 2026 - 2030',
                'intro_text' => null,
                'icon'       => 'account_balance',
                'urutan'     => 1,
            ],
            [
                'slug'       => 'dkp',
                'nama'       => 'DKP',
                'deskripsi'  => 'Dewan Kehormatan Provinsi INKINDO DKI Jakarta — Masa Bakti 2026 - 2030',
                'intro_text' => null,
                'icon'       => 'gavel',
                'urutan'     => 2,
            ],
            [
                'slug'       => 'dpop',
                'nama'       => 'DPOP',
                'deskripsi'  => 'Dewan Pertimbangan Organisasi Provinsi INKINDO DKI Jakarta — Masa Bakti 2026 - 2030',
                'intro_text' => null,
                'icon'       => 'manage_accounts',
                'urutan'     => 3,
            ],
            [
                'slug'       => 'dppl',
                'nama'       => 'DPPL',
                'deskripsi'  => 'Dewan Pengurus Provinsi Lengkap INKINDO DKI Jakarta — Masa Bakti 2026 - 2030',
                'intro_text' => null,
                'icon'       => 'account_tree',
                'urutan'     => 4,
            ],
            [
                'slug'       => 'badan',
                'nama'       => 'Badan Badan',
                'deskripsi'  => 'Badan-Badan Kerja DPP INKINDO DKI Jakarta — Masa Bakti 2026 - 2030',
                'intro_text' => null,
                'icon'       => 'corporate_fare',
                'urutan'     => 5,
            ],
            [
                'slug'       => 'komite',
                'nama'       => 'Komite',
                'deskripsi'  => 'Komite-Komite Kerja DPP INKINDO DKI Jakarta — Masa Bakti 2026 - 2030',
                'intro_text' => null,
                'icon'       => 'groups_3',
                'urutan'     => 6,
            ],
        ];
    }

    public static function ensureInitialized(): void
    {
        try {
            $db = Database::connect();

            if (!$db->tableExists('cms_tentang_profile')) {
                $db->query("
                    CREATE TABLE IF NOT EXISTS `cms_tentang_profile` (
                        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                        `hero_title` VARCHAR(255) NOT NULL DEFAULT 'Tentang Kami',
                        `hero_subtitle` TEXT NULL,
                        `hero_image` VARCHAR(255) NOT NULL DEFAULT 'assets/jakarta3.jpg',
                        `sejarah_heading` VARCHAR(255) NOT NULL DEFAULT 'Sejarah INKINDO DKI Jakarta',
                        `sejarah_content` MEDIUMTEXT NULL,
                        `sejarah_image` VARCHAR(255) NOT NULL DEFAULT 'assets/hero-bg.jpg',
                        `visimisi_heading` VARCHAR(255) NOT NULL DEFAULT 'Visi & Misi',
                        `visimisi_bg_image` VARCHAR(255) NOT NULL DEFAULT 'assets/jakarta3.jpg',
                        `visi_title` VARCHAR(100) NOT NULL DEFAULT 'Visi',
                        `visi_text` TEXT NULL,
                        `misi_title` VARCHAR(100) NOT NULL DEFAULT 'Misi',
                        `misi_items_json` MEDIUMTEXT NULL,
                        `kode_etik_heading` VARCHAR(255) NOT NULL DEFAULT 'Kode Etik',
                        `kode_etik_subtitle` TEXT NULL,
                        `kode_etik_items_json` MEDIUMTEXT NULL,
                        `struktur_version` VARCHAR(30) NULL DEFAULT NULL,
                        `updated_at` DATETIME NULL DEFAULT NULL,
                        PRIMARY KEY (`id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                ");
            } elseif (!$db->fieldExists('struktur_version', 'cms_tentang_profile')) {
                $db->query("ALTER TABLE `cms_tentang_profile` ADD COLUMN `struktur_version` VARCHAR(30) NULL DEFAULT NULL AFTER `kode_etik_items_json`");
            }

            if ((int) $db->table('cms_tentang_profile')->countAllResults() === 0) {
                $profile = self::getDefaultProfileData();
                $profile['updated_at'] = date('Y-m-d H:i:s');
                $db->table('cms_tentang_profile')->insert($profile);
            }

            if (!$db->tableExists('cms_org_units')) {
                $db->query("
                    CREATE TABLE IF NOT EXISTS `cms_org_units` (
                        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                        `slug` VARCHAR(50) NOT NULL,
                        `nama` VARCHAR(100) NOT NULL,
                        `deskripsi` VARCHAR(255) NULL DEFAULT NULL,
                        `intro_text` TEXT NULL,
                        `icon` VARCHAR(100) NOT NULL DEFAULT 'account_balance',
                        `urutan` INT NOT NULL DEFAULT 1,
                        `updated_at` DATETIME NULL DEFAULT NULL,
                        PRIMARY KEY (`id`),
                        UNIQUE KEY `uniq_slug` (`slug`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                ");
            }

            if (!$db->tableExists('cms_org_groups')) {
                $db->query("
                    CREATE TABLE IF NOT EXISTS `cms_org_groups` (
                        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                        `unit_slug` VARCHAR(50) NOT NULL,
                        `nama_kelompok` VARCHAR(255) NOT NULL,
                        `kode_badge` VARCHAR(30) NULL DEFAULT NULL,
                        `tipe_tampilan` VARCHAR(30) NOT NULL DEFAULT 'officers',
                        `section_label` VARCHAR(100) NULL DEFAULT NULL,
                        `is_full_width` TINYINT(1) NOT NULL DEFAULT 0,
                        `urutan` INT NOT NULL DEFAULT 1,
                        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                        `created_at` DATETIME NULL DEFAULT NULL,
                        `updated_at` DATETIME NULL DEFAULT NULL,
                        PRIMARY KEY (`id`),
                        KEY `idx_unit_slug` (`unit_slug`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                ");
            }

            if (!$db->tableExists('cms_org_members')) {
                $db->query("
                    CREATE TABLE IF NOT EXISTS `cms_org_members` (
                        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                        `unit_slug` VARCHAR(50) NOT NULL,
                        `group_id` INT UNSIGNED NULL DEFAULT NULL,
                        `jabatan` VARCHAR(255) NOT NULL,
                        `nama` VARCHAR(255) NOT NULL,
                        `keterangan_badge` VARCHAR(255) NULL DEFAULT NULL,
                        `is_highlight` TINYINT(1) NOT NULL DEFAULT 0,
                        `urutan` INT NOT NULL DEFAULT 1,
                        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                        `created_at` DATETIME NULL DEFAULT NULL,
                        `updated_at` DATETIME NULL DEFAULT NULL,
                        PRIMARY KEY (`id`),
                        KEY `idx_unit_group` (`unit_slug`, `group_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                ");
            } else {
                $db->query("ALTER TABLE `cms_org_members` MODIFY COLUMN `keterangan_badge` VARCHAR(255) NULL DEFAULT NULL");
            }

            $profileRow = $db->table('cms_tentang_profile')->orderBy('id', 'ASC')->get(1)->getRowArray();
            $currentVersion = (string) ($profileRow['struktur_version'] ?? '');
            $unitCount = (int) $db->table('cms_org_units')->countAllResults();

            if ($unitCount === 0 || $currentVersion !== self::STRUKTUR_VERSION) {
                self::syncStructureData($db, $profileRow ? (int) $profileRow['id'] : 0);
            }
        } catch (\Throwable $e) {
            // Ignore DB initialization errors gracefully
        }
    }

    public static function syncStructureData($db = null, int $profileId = 0): void
    {
        $db = $db ?: Database::connect();
        $now = date('Y-m-d H:i:s');

        $db->table('cms_org_members')->emptyTable();
        $db->table('cms_org_groups')->emptyTable();
        $db->table('cms_org_units')->emptyTable();

        $units = self::getDefaultUnits();
        foreach ($units as &$u) {
            $u['updated_at'] = $now;
        }
        unset($u);
        $db->table('cms_org_units')->insertBatch($units);

        self::seedDefaultOrganizationData($db, $now);

        if ($profileId > 0) {
            $db->table('cms_tentang_profile')
                ->where('id', $profileId)
                ->update([
                    'struktur_version' => self::STRUKTUR_VERSION,
                    'updated_at'       => $now,
                ]);
        } else {
            $db->table('cms_tentang_profile')->update([
                'struktur_version' => self::STRUKTUR_VERSION,
                'updated_at'       => $now,
            ]);
        }
    }

    private static function seedDefaultOrganizationData($db, string $now): void
    {
        $insertGroupAndMembers = function (
            string $unitSlug,
            string $groupName,
            ?string $kodeBadge,
            string $tipeTampilan,
            ?string $sectionLabel,
            int $isFullWidth,
            int $groupOrder,
            array $members
        ) use ($db, $now): void {
            $db->table('cms_org_groups')->insert([
                'unit_slug'     => $unitSlug,
                'nama_kelompok' => $groupName,
                'kode_badge'    => $kodeBadge,
                'tipe_tampilan' => $tipeTampilan,
                'section_label' => $sectionLabel,
                'is_full_width' => $isFullWidth,
                'urutan'        => $groupOrder,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $groupId = (int) $db->insertID();

            $rows = [];
            foreach ($members as $idx => $m) {
                $rows[] = [
                    'unit_slug'        => $unitSlug,
                    'group_id'         => $groupId,
                    'jabatan'          => $m['jabatan'],
                    'nama'             => $m['nama'],
                    'keterangan_badge' => $m['pt'] ?? ($m['keterangan_badge'] ?? null),
                    'is_highlight'     => 0,
                    'urutan'           => $idx + 1,
                    'is_active'        => 1,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ];
            }
            if (!empty($rows)) {
                $db->table('cms_org_members')->insertBatch($rows);
            }
        };

        $intiGroups = [
            [
                'nama'    => 'I. Ketua',
                'kode'    => 'I',
                'members' => [
                    [
                        'jabatan'      => 'Ketua',
                        'nama'         => 'Afsdyah Eky Vitalina, S.P., M.Si.',
                        'pt'           => 'PT. Duta Cipta Mandiri Engineering Consultant',
                        'is_highlight' => 1,
                    ],
                ],
            ],
            [
                'nama'    => 'II. Kesekretariatan',
                'kode'    => 'II',
                'members' => [
                    [
                        'jabatan'      => 'Sekretaris',
                        'nama'         => 'Aditya Prakarsa Yasin, B.Sc, M.M.',
                        'pt'           => 'PT. Inacon Luhur Pertiwi',
                        'is_highlight' => 1,
                    ],
                    [
                        'jabatan'      => 'Wakil Sekretaris',
                        'nama'         => 'Jufriady Tanjung S.T., M.T.',
                        'pt'           => 'PT. Kreasi Cipta Konsultan',
                    ],
                ],
            ],
            [
                'nama'    => 'III. Kebendaharaan',
                'kode'    => 'III',
                'members' => [
                    [
                        'jabatan'      => 'Bendahara',
                        'nama'         => 'Tri Murdiatmoko, S.E.',
                        'pt'           => 'PT. Indo Desain Nusantara',
                        'is_highlight' => 1,
                    ],
                    [
                        'jabatan'      => 'Wakil Bendahara',
                        'nama'         => 'Andina Larasati, S.Hum., M.M.',
                        'pt'           => 'PT. Wadantra Nilaitama',
                    ],
                ],
            ],
        ];

        $bidangData = [
            [
                'kode' => '1',
                'nama' => '1. Bidang Pranata Usaha',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. M. Saifullah, S.T., M.M., IPM.', 'pt' => 'PT. Anagata Dhia Karya Mandiri', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Muhammad Aufa Ibadur Rahman, S.E., PMP.', 'pt' => 'PT. Mitra Sinergi Optima'],
                    ['jabatan' => 'Koordinator Bidang Sosialisasi Regulasi', 'nama' => 'Atma Galih Dharmawan, S.T., M.Eng.', 'pt' => 'PT. Dwikarsa Envacotama'],
                    ['jabatan' => 'Koordinator Bidang Identifikasi Permasalahan Regulasi', 'nama' => 'Drs. Manungkar Sihombing', 'pt' => 'PT. Gihon Wahana Cipta'],
                ],
            ],
            [
                'kode' => '2',
                'nama' => '2. Bidang Pelayanan dan Pemberdayaan Anggota',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Pensong S.E., M.Si.', 'pt' => 'PT. Bennatin Surya Cipta', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Toni Haryanto, S.T.', 'pt' => 'PT. Daffa Brother Consultants'],
                    ['jabatan' => 'Koordinator Bidang Pelayanan Administrasi', 'nama' => 'Suratmi Sukanta, S.E., M.M.', 'pt' => 'PT. Rekadesindo Mandiri'],
                    ['jabatan' => 'Koordinator Bidang Peningkatan Kapasitas Anggota Kualifikasi K dan M', 'nama' => 'Ar. Rendra Monardi, IAI.', 'pt' => 'PT. Remon Putra Mandiri'],
                    ['jabatan' => 'Koordinator Bidang Ruang Aspirasi dan Klinik Konsultansi', 'nama' => 'Abdul Wahid, S.Kom.', 'pt' => 'PT. Permata Marga Kreasi'],
                ],
            ],
            [
                'kode' => '3',
                'nama' => '3. Bidang Penguatan Organisasi',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Fakhrudin, M.Si, Psikolog', 'pt' => 'PT. Mitraniaga Cipta Solusi', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Hendri Prasetio, S.IP.', 'pt' => 'PT. Griya Reka Estetika'],
                    ['jabatan' => 'Koordinator Bidang Pengembangan Kapasitas SDM Organisasi', 'nama' => 'Tantias Wiliyanti', 'pt' => 'PT. Adhikara Mitracipta'],
                    ['jabatan' => 'Koordinator Bidang ISO SMM', 'nama' => 'Kondang Wijayanto, S.T.', 'pt' => 'PT. Prospera Consulting Engineers'],
                    ['jabatan' => 'Koordinator Bidang Kelembagaan dan Tata Kelola', 'nama' => 'Mauludino, A.Md.', 'pt' => 'PT. Dekama Sekata'],
                ],
            ],
            [
                'kode' => '4',
                'nama' => '4. Bidang Pengembangan Jasa Konstruksi',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Mangiring Purba', 'pt' => 'PT. Amsecon Berlian Sejahtera', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Yanwar Anang Prabowo', 'pt' => 'PT. Esti Yasagama'],
                    ['jabatan' => 'Koordinator Bidang Sumber Daya Air (SDA)', 'nama' => 'Ir. Sugarjito', 'pt' => 'PT. Inakko Internasional Konsulindo'],
                    ['jabatan' => 'Koordinator Bidang Arsitek dan Perencanaan', 'nama' => 'Ir. Zulfahmi Bachtiar, MM, M.ARS, GP', 'pt' => 'PT. Cipta Mandiri Perencana'],
                    ['jabatan' => 'Koordinator Bidang Jalan, Jembatan dan Transportasi', 'nama' => 'Moses Tahanora, S.Pd.', 'pt' => 'PT. Winsolusi Konsultan'],
                    ['jabatan' => 'Koordinator Bidang Bangunan dan Gedung', 'nama' => 'Darwin Prasetyono S.Sn.', 'pt' => 'PT. Artefak Manajemen Konstruksi'],
                ],
            ],
            [
                'kode' => '5',
                'nama' => '5. Bidang Pengembangan Non Jasa Konstruksi (Non JK)',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Chandra Rambey, M.Sc.', 'pt' => 'PT. Provalindo Nusa', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Diana Harmaini Syafei, S.T.', 'pt' => 'PT. Jagat Rona Semesta'],
                    ['jabatan' => 'Koordinator Bidang Penguatan Regulasi dan Pasar Jasa Konsultansi Non JK', 'nama' => 'Ir. Aprila Ivano', 'pt' => 'PT. Multi Konsulindo Mandiri'],
                    ['jabatan' => 'Koordinator Bidang Penguatan Kapasitas dan Kompetensi Jasa Konsultansi Non JK', 'nama' => 'Wik Rahmat Teguh Wibowo, S.E., M.M.', 'pt' => 'PT. Solusi Optima Perdana'],
                    ['jabatan' => 'Koordinator Bidang Penilai Publik', 'nama' => 'J Ferdinand H Pardede, M.M., Mc.E.Dev.', 'pt' => 'PT. Bina Cendikia Academy'],
                ],
            ],
            [
                'kode' => '6',
                'nama' => '6. Bidang Perencanaan Strategis dan Monitoring',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Rachmadi', 'pt' => 'PT. Rekayasa Teknik Artindo', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Taufan Setia Nusantara, S.E., M.Ec.Dev. MAPPI (Cert.)', 'pt' => 'PT. Idi Kajang Consultants'],
                    ['jabatan' => 'Koordinator Bidang Sinkronisasi Program', 'nama' => 'Ir. Sugiono, M.Si.', 'pt' => 'PT. Saka Adhi Prada'],
                    ['jabatan' => 'Koordinator Bidang Monitoring dan Evaluasi', 'nama' => 'Sunjasmurwatono, S.T.', 'pt' => 'PT. Mulia Karya Sejati Internasional'],
                    ['jabatan' => 'Koordinator Bidang Kajian Isu-Isu Strategis', 'nama' => 'Ir. Tulus Tambunan, M.T.', 'pt' => 'PT. Jaya CM Manggala Pratama'],
                ],
            ],
            [
                'kode' => '7',
                'nama' => '7. Bidang Kerjasama Antar Lembaga',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Agus Sudjatmiko, MKU', 'pt' => 'PT. Artefak Arkindo', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Ir. Irza Ratnasari', 'pt' => 'PT. Perentjana Djaja'],
                    ['jabatan' => 'Koordinator Bidang Kerjasama Lembaga Pemerintah, Swasta dan BUMN', 'nama' => 'Arganto Cahyo Wibowo', 'pt' => 'PT. Inersia Ampak Engineers'],
                    ['jabatan' => 'Koordinator Bidang Kerjasama Asosiasi, Mitra Kerja dan Perguruan Tinggi', 'nama' => 'Teguh Handoko, SKM.', 'pt' => 'PT. Multi Area Desentralisasi Pembangunan (MADEP)'],
                    ['jabatan' => 'Koordinator Bidang Kerjasama dengan DPN dan DPP Provinsi Lain', 'nama' => 'Danang Sektiawan, S.Kom.', 'pt' => 'PT. Rancang Semesta Nusantara'],
                ],
            ],
            [
                'kode' => '8',
                'nama' => '8. Bidang Advokasi dan Perlindungan Anggota',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Dewisari, ST., MT., MM(CSR), IPM', 'pt' => 'PT. Banyoe Laras Semesta', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Dr. Ery Sunandar, S.Si., M.Si., SH., M.H.', 'pt' => 'PT. Jakarta Konsultindo'],
                    ['jabatan' => 'Koordinator Bidang Edukasi dan Advokasi Hukum', 'nama' => 'Ridwan Ikhsan, S.T.', 'pt' => 'PT. Insan Mandiri Konsultan'],
                    ['jabatan' => 'Koordinator Bidang Penanganan Kasus Hukum', 'nama' => 'Ridwan PP Hutapea', 'pt' => 'PT. Reka Spasia Indonesia'],
                ],
            ],
            [
                'kode' => '9',
                'nama' => '9. Bidang Peluang Pasar Internasional',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Mohamad Imam Machfudin, S.T.', 'pt' => 'PT. Cakra Buana Consultants', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Herdiansa Putra, S.P.', 'pt' => 'PT. Phibetha Kalamwijaya'],
                    ['jabatan' => 'Koordinator Bidang Peluang dan Pengembangan Pasar LN, PHLN dan/ Grant', 'nama' => 'Imam Siswohidayat, S.T.', 'pt' => 'PT. Bumi Harmoni Indoguna'],
                    ['jabatan' => 'Koordinator Bidang Peningkatan Kapasitas Pasar Internasional', 'nama' => 'Dudu Abdullah', 'pt' => 'PT. Kogas Driyap Konsultan'],
                ],
            ],
            [
                'kode' => '10',
                'nama' => '10. Bidang Digitalisasi dan Humas',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Munif Sofian, S.Kom.', 'pt' => 'PT. Abdi Nusa Kreasi', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Aditya Tubagus Maulana, S.T.', 'pt' => 'PT. Cakra Buana Aghna'],
                    ['jabatan' => 'Koordinator Bidang Transformasi Digital dan Platform', 'nama' => 'Gunawan Jaya, S.T.', 'pt' => 'PT. Waindo SpecTerra'],
                    ['jabatan' => 'Koordinator Bidang Inovasi Digital Konstruksi Konsultan', 'nama' => 'Aminudin Azis, S.T.', 'pt' => 'PT. Buana Enjiniring'],
                    ['jabatan' => 'Koordinator Bidang Komunikasi Publik dan Media', 'nama' => 'Bayu Vigintan Yuswi, S.P.W.K.', 'pt' => 'PT. Binadaya Inti Dinamika'],
                ],
            ],
            [
                'kode' => '11',
                'nama' => '11. Bidang Environmental, Social and Governance (ESG) dan Keberlanjutan',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Dr. Zefri, M.Si.', 'pt' => 'PT. Geo Mandiri Kreasi', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Achmad Chairul Wafa, S.I.Kom.', 'pt' => 'PT. Prestasi Multi Kreasi'],
                    ['jabatan' => 'Koordinator Bidang Praktik ESG Jasa Konsultansi', 'nama' => 'Ir. Affino Samulano, M.T.', 'pt' => 'PT. Studio Bumi Anam'],
                    ['jabatan' => 'Koordinator Bidang Penguatan Praktik Berkelanjutan', 'nama' => 'Fiqi Ibrahim Saqroth, S.T., M.P.', 'pt' => 'PT. Mitra Skala Utama'],
                ],
            ],
            [
                'kode' => '12',
                'nama' => '12. Bidang Pasar Swasta dan BUMN',
                'members' => [
                    ['jabatan' => 'Wakil Ketua Bidang', 'nama' => 'Ir. Setyo Triyono, S.T., AUt, HAEI, ACPE. P.H.Eng.', 'pt' => 'PT. Sigmatech Tatakarsa', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Sekretaris Bidang', 'nama' => 'Ar. Ir. Doti Windajani M.T., IAI., AA.', 'pt' => 'PT. Quadratura Indonesia'],
                    ['jabatan' => 'Koordinator Bidang Pengembangan Pasar Swasta', 'nama' => 'Ir. Joni Tri Samodra', 'pt' => 'PT. Skemanusa Consultama Teknik'],
                    ['jabatan' => 'Koordinator Bidang Pengembangan Pasar BUMN', 'nama' => 'Dr. Ir. Harun Al Rosyid, M.M., M.T.', 'pt' => 'PT. Indopower Internasional'],
                    ['jabatan' => 'Koordinator Bidang Pengembangan Pasar KPBU', 'nama' => 'Andriansyah Tiawarman K, S.H., M.H.', 'pt' => 'PT. Intratif Cipta Solusi'],
                ],
            ],
        ];

        // 1. DPPH: Inti (I-III) + 12 Bidang-Bidang (hanya Wakil Ketua Bidang & Wakil Sekretaris Bidang)
        $orderCounter = 1;
        foreach ($intiGroups as $grp) {
            $insertGroupAndMembers('dpph', $grp['nama'], $grp['kode'], 'officers', null, 0, $orderCounter++, $grp['members']);
        }
        foreach ($bidangData as $b) {
            $harianBidang = array_slice($b['members'], 0, 2);
            $insertGroupAndMembers(
                'dpph',
                $b['nama'],
                $b['kode'],
                'officers',
                '12 Bidang-Bidang',
                0,
                $orderCounter++,
                $harianBidang
            );
        }

        // 2. DKP
        $insertGroupAndMembers('dkp', 'Dewan Kehormatan Provinsi (DKP)', 'DKP', 'officers', 'Dewan Kehormatan Provinsi (DKP)', 0, 1, [
            ['jabatan' => 'Ketua', 'nama' => 'Ir. Bambang Soendaroe, M.T.'],
            ['jabatan' => 'Wakil Ketua Merangkap Anggota', 'nama' => 'Ir. Mukhsin Moechtar. IPU., ACPE'],
            ['jabatan' => 'Sekretaris Merangkap Anggota', 'nama' => 'Ir. Novia Damayanti, M.B.A.'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Istanto Oerip, IPU.'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Jumadi S. Witopawiro, M.S'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Stefanus Hindarko'],
            ['jabatan' => 'Anggota', 'nama' => 'Dr. Ir. John P. Pantouw, M.S.'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Jasman S.T., M.T.'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Yulianto'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Siti Rochamayanti, M.M.'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Yudi Setiabudi'],
        ]);

        // 3. DPOP
        $insertGroupAndMembers('dpop', 'Dewan Pertimbangan Organisasi Provinsi (DPOP)', 'DPOP', 'officers', 'Dewan Pertimbangan Organisasi Provinsi (DPOP)', 0, 1, [
            ['jabatan' => 'Ketua', 'nama' => 'Imam Hartawan, S.T., M.T.'],
            ['jabatan' => 'Sekretaris', 'nama' => 'Ir. Anton Gerbono'],
            ['jabatan' => 'Anggota', 'nama' => 'Drs. Arry Budiyanto, M.Dev.Plg'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Suwendi, M.Sc.'],
            ['jabatan' => 'Anggota', 'nama' => 'Ir. Endang Nurzaman'],
            ['jabatan' => 'Anggota', 'nama' => 'Jusarwanto, S.E., Ak.'],
            ['jabatan' => 'Anggota', 'nama' => 'Dr. Ir. Lamidi, MTP, M.M.'],
        ]);

        // 4. DPPL (Dewan Pengurus Provinsi Lengkap): Inti (I-III) + 12 Bidang-Bidang lengkap termasuk Koordinator Bidang
        $dpplOrder = 1;
        foreach ($intiGroups as $grp) {
            $insertGroupAndMembers('dppl', $grp['nama'], $grp['kode'], 'officers', null, 0, $dpplOrder++, $grp['members']);
        }
        foreach ($bidangData as $b) {
            $insertGroupAndMembers(
                'dppl',
                $b['nama'],
                $b['kode'],
                'officers',
                '12 Bidang-Bidang',
                0,
                $dpplOrder++,
                $b['members']
            );
        }

        // 5. Badan Badan
        $badanGroups = [
            [
                'nama' => 'Badan Sertifikasi Anggota Provinsi (BSAP) — 1. Dewan Banding/Pengawas',
                'kode' => 'BSAP',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Afsdyah Eky Vitalina, S.P.,M.Si.', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Aditya Prakarsa Yasin, B.Sc, M.M.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Tri Murdiatmoko, S.E.'],
                ],
            ],
            [
                'nama' => 'Badan Sertifikasi Anggota Provinsi (BSAP) — 2. Pengurus',
                'kode' => null,
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Ir. Mangiring Purba', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Munif Sofian, S.Kom.', 'is_highlight' => 1],
                    ['jabatan' => 'Bendahara', 'nama' => 'Andina Larasati, S.Hum., M.M.', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Baharun Nazir, S.E.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Rizky Agung, S.E.'],
                ],
            ],
            [
                'nama' => 'Badan Sertifikasi Anggota Provinsi (BSAP) — 3. Dewan Pemutus',
                'kode' => null,
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Ir. Mangiring Purba', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Suwendi, M.Sc.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Endang Nurzaman'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Siti Rochamayanti, M.M.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Dr. Ir. Agoeng Djoko Pitono, M.Si.'],
                ],
            ],
            [
                'nama' => 'Badan Advokasi dan Mediasi (BAM)',
                'kode' => 'BAM',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Dr. Ery Sunandar, S.Si., M.Si., S.H., M.H.', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Denok Wahyuni, S.H.', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Ismail Yusuf, S.E., M.M.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Warwo, S.T.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Abel Kautsar'],
                    ['jabatan' => 'Anggota', 'nama' => 'Achmad Fahrur Rozi, S.Sos.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Reinhart T.P.Simanjuntak, Dipl, HR, M.T., M.M.'],
                ],
            ],
            [
                'nama' => 'Badan Riset dan Bakti Profesi (BRBP)',
                'kode' => 'BRBP',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Ir. Halomoan Tambun', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Achmad Henrawan, S.T.', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Bayu Sulistianto, S.T'],
                    ['jabatan' => 'Anggota', 'nama' => 'Fahriza, S.P., M.P.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Budhianto'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ishari Thaib, S.E.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Mohammad Kamaruddin, M.T.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Joko Sujatmiko'],
                    ['jabatan' => 'Anggota', 'nama' => 'DR.Ing. Ir. Ar. I Gede Oka Sindhu Pribadi, M.Sc.M.M., IAP., GP., IAI, AA.'],
                ],
            ],
            [
                'nama' => 'Badan Pengembangan Kapasitas Anggota (BPKA)',
                'kode' => 'BPKA',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Derry P Sitorus, AT., S.E.', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Siti Aisyah TW, S.E., M.M', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Zaenal Mustofa Djawahir'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Syaripin'],
                    ['jabatan' => 'Anggota', 'nama' => 'Harsyaf Nurman Djumiril S.T., M.Sc.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Steven Valerian Brouwer, S.T., M.T.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Gerrits S.B.C. Udjung, S.T., M.T.'],
                ],
            ],
            [
                'nama' => 'Badan Pengembangan Usaha (BPU)',
                'kode' => 'BPU',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Islana Jati Waluya, S.E., M.I.Kom.', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Ir. Ratna Ningrum, M.B.A', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Fahmi Anshari'],
                    ['jabatan' => 'Anggota', 'nama' => 'Rahyono, S.Kom'],
                    ['jabatan' => 'Anggota', 'nama' => 'Satrio Rama Widyowicaksono, S.IP., M.Sc.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Rimong Rukmiarta, ST., MT.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Lila Andari'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Tati Lanniari Pulungan'],
                    ['jabatan' => 'Anggota', 'nama' => 'Adung Kurnaen'],
                ],
            ],
        ];
        foreach ($badanGroups as $bdIdx => $bd) {
            $insertGroupAndMembers('badan', $bd['nama'], $bd['kode'], 'officers', 'Badan - Badan Kerja', 0, $bdIdx + 1, $bd['rows']);
        }

        // 6. Komite
        $komiteGroups = [
            [
                'nama' => 'Komite Environmental, Social and Governance (ESG) & Sustainability',
                'kode' => 'K-1',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'S. Herry Putranto', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Ketua', 'nama' => 'Martinus Nata', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Lenny Hidayat, S.Sos., MPP.', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Satrio Dwi Prakoso'],
                    ['jabatan' => 'Anggota', 'nama' => 'Herry Ginanjar'],
                    ['jabatan' => 'Anggota', 'nama' => 'Dr. Rolan Dahlan, S.T., MBA.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Sudjarwo Marsoem'],
                    ['jabatan' => 'Anggota', 'nama' => 'Dr. Zefri, M.Si.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Aan Prayoga, S.T., M.T.'],
                ],
            ],
            [
                'nama' => 'Komite Sertifikasi Laik Fungsi (SLF) Bangunan',
                'kode' => 'K-2',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Ir. Agus Sudjatmiko, MKU', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Ketua', 'nama' => 'Ir. Widyanto, IAI', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Nana Artana, S.T., M.M.', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Dr. Ir. Usman Wijaya, M.T.'],
                    ['jabatan' => 'Anggota', 'nama' => "Ir. Mas'ud Dohim, M.T., M.M., Aut HAEI, IPU, ACPE. P.H.Eng."],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Prijasambada, M.M., M.T.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Cahyono Heri, S.T., M.T.'],
                ],
            ],
            [
                'nama' => 'Komite Mekanikal & Elektrikal (M&E) Bangunan Gedung',
                'kode' => 'K-3',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Ir. Setyo Triyono, S.T., AUt, HAEI, ACPE. P.H.Eng.', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Ir. Joni Tri Samodra', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Rusdi Malin, M.Eng.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Piet Supardi Suryadi, IPU'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Ahmad Yuhani, S.T., M.T., IPU, ASEAN, Eng.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Bambang Tutuko, MM, GP, IPU, ACPE, Asean Eng'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Setiawan Djogan, IPU, ASEAN Eng.'],
                ],
            ],
            [
                'nama' => 'Komite Kerjasama Pemerintah dan Badan Usaha (KPBU)',
                'kode' => 'K-4',
                'rows' => [
                    ['jabatan' => 'Ketua', 'nama' => 'Ir. M. Saifullah, S.T., M.M., IPM.', 'is_highlight' => 1],
                    ['jabatan' => 'Wakil Ketua', 'nama' => 'Prof. Dr. Herawati Zetha Rahman, S.T., M.T.', 'is_highlight' => 1],
                    ['jabatan' => 'Sekretaris', 'nama' => 'Randika Dwirahman, S.T., M.T., PMP., CRMP.', 'is_highlight' => 1],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Noviana, S.T., IPM.'],
                    ['jabatan' => 'Anggota', 'nama' => 'Ir. Rachmadi'],
                    ['jabatan' => 'Anggota', 'nama' => 'Dr. Madayuti Pertiwi, S.H., M.H., CRA. CLI, CPL'],
                    ['jabatan' => 'Anggota', 'nama' => 'Bewadin Kartawan Bima.S.Si.'],
                ],
            ],
        ];
        foreach ($komiteGroups as $kmIdx => $km) {
            $insertGroupAndMembers('komite', $km['nama'], $km['kode'], 'officers', 'Komite - Komite Kerja', 0, $kmIdx + 1, $km['rows']);
        }
    }
}

