<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\SbuCatalog;
use App\Models\CompanyModel;

class Pencarian extends BaseController
{
    private function extractCompletionKey(array $exp): string
    {
        $bast = trim((string) ($exp['tgl_bast'] ?? ''));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $bast, $m)) {
            return $m[1] . $m[2] . $m[3];
        }

        $end = trim((string) ($exp['tanggal_selesai'] ?? ''));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $end, $m)) {
            return $m[1] . $m[2] . $m[3];
        }
        if (preg_match('/^(\d{4})-(\d{2})$/', $end, $m)) {
            return $m[1] . $m[2] . '31';
        }

        $kontrak = trim((string) ($exp['tgl_kontrak'] ?? ''));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $kontrak, $m)) {
            return $m[1] . $m[2] . $m[3];
        }

        $start = trim((string) ($exp['tanggal_mulai'] ?? ''));
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $start, $m)) {
            return $m[1] . $m[2] . $m[3];
        }
        if (preg_match('/^(\d{4})-(\d{2})$/', $start, $m)) {
            return $m[1] . $m[2] . '01';
        }

        $hay = trim((string) ($exp['tahun_proyek'] ?? '') . ' ' . (string) ($exp['lama_proyek'] ?? ''));
        if ($hay !== '' && preg_match_all('/\b((?:19|20)\d{2})\b/', $hay, $ym) && !empty($ym[1])) {
            return max(array_map('intval', $ym[1])) . '0000';
        }

        return '00000000';
    }

    private function getFilteredResults(array $filters): array
    {
        CompanyModel::ensureProfileSchema();
        $db = \Config\Database::connect();

        $namaPt      = trim((string) ($filters['nama_pt'] ?? ''));
        $kualifikasi = trim((string) ($filters['kualifikasi'] ?? ''));
        $kategoriSbu = trim((string) ($filters['kategori_sbu'] ?? ''));
        $kodeFilter  = trim((string) ($filters['kode_kbli'] ?? ''));
        $minRaw      = trim((string) ($filters['nilai_proyek_min'] ?? ''));
        $maxRaw      = trim((string) ($filters['nilai_proyek_max'] ?? ''));

        $minDigits = preg_replace('/[^0-9]/', '', $minRaw);
        $maxDigits = preg_replace('/[^0-9]/', '', $maxRaw);
        $hasPriceFilter = ($minDigits !== '' || $maxDigits !== '');
        $minVal = $minDigits !== '' ? (float) $minDigits : null;
        $maxVal = $maxDigits !== '' ? (float) $maxDigits : null;

        // Ambil pengalaman proyek dari company_experiences beserta perusahaan & SBU terkait (jika proyek SBU)
        if (!$db->tableExists('company_experiences')) {
            return [];
        }

        $builder = $db->table('company_experiences e');
        $builder->select('e.*, c.nama_pt, c.kualifikasi as c_kualifikasi, s.id as linked_sbu_id, s.jenis_sbu, s.kode_kbli, s.judul_kbli, s.kualifikasi as sbu_kualifikasi');
        $builder->join('companies c', 'c.id = e.company_id', 'inner');
        $builder->join('sbu s', 's.id = e.sbu_id AND s.company_id = e.company_id', 'left');

        if ($namaPt !== '') {
            $builder->like('c.nama_pt', $namaPt);
        }

        $rows = $builder->get()->getResultArray();

        $results = [];
        foreach ($rows as $row) {
            $kodeRaw = trim((string) ($row['kode_kbli'] ?? ''));
            $hasLinkedSbu = !empty($row['linked_sbu_id']) && $kodeRaw !== '';

            if ($hasLinkedSbu) {
                $sec        = SbuCatalog::resolveSector($kodeRaw, (string) ($row['jenis_sbu'] ?? ''));
                $rowJenis   = ($sec['jenis'] === 'Non Jasa Konstruksi') ? 'Non Jasa Konstruksi' : 'Jasa Konstruksi';
                $sectorCode = $sec['code'];
                $sectorName = $sec['name'];
                $kodeOut    = $kodeRaw;
                $judulOut   = trim((string) ($row['judul_kbli'] ?? '')) ?: '-';
                $kualRaw    = trim((string) (($row['sbu_kualifikasi'] ?? '') ?: ($row['c_kualifikasi'] ?? '')));
                $kualOut    = $kualRaw !== '' ? $kualRaw : '-';
            } else {
                // Proyek non-SBU menampilkan "-" untuk Kualifikasi, Kategori SBU, Kode, dan Sektor/Bidang
                $rowJenis   = '-';
                $sectorCode = '';
                $sectorName = '-';
                $kodeOut    = '-';
                $judulOut   = '-';
                $kualOut    = '-';
            }

            if ($kualifikasi !== '' && strcasecmp($kualOut, $kualifikasi) !== 0) {
                continue;
            }

            // Filter Kategori SBU (3 opsi: Semua / Jasa Konstruksi / Non Jasa Konstruksi)
            if ($kategoriSbu === 'Jasa Konstruksi' && (!$hasLinkedSbu || $rowJenis !== 'Jasa Konstruksi')) {
                continue;
            }
            if ($kategoriSbu === 'Non Jasa Konstruksi' && (!$hasLinkedSbu || $rowJenis !== 'Non Jasa Konstruksi')) {
                continue;
            }

            // Filter Sektor/Bidang ATAU Subklasifikasi/Subbidang
            if ($kodeFilter !== '') {
                if (!$hasLinkedSbu) {
                    continue;
                }
                $matchesExactKode = (strcasecmp($kodeOut, $kodeFilter) === 0);
                $matchesSector    = ($sectorCode !== '' && strcasecmp($sectorCode, $kodeFilter) === 0);
                if (!$matchesExactKode && !$matchesSector) {
                    continue;
                }
            }

            // Filter Rentang Nilai Proyek
            if ($hasPriceFilter) {
                $valDigits = preg_replace('/[^0-9]/', '', (string) ($row['nilai_proyek'] ?? ''));
                $valNum = $valDigits !== '' ? (float) $valDigits : 0.0;
                if ($minVal !== null && $valNum < $minVal) {
                    continue;
                }
                if ($maxVal !== null && $valNum > $maxVal) {
                    continue;
                }
            }

            $results[] = [
                'nama_pt'        => (string) ($row['nama_pt'] ?? '-'),
                'c_kualifikasi'  => $kualOut,
                'kategori_sbu'   => $rowJenis,
                'sector_code'    => $sectorCode,
                'sector_name'    => $sectorName,
                'kode_kbli'      => $kodeOut,
                'judul_kbli'     => $judulOut,
                'nama_pekerjaan' => trim((string) ($row['nama_pekerjaan'] ?? '')) ?: '-',
                'nilai_proyek'   => (string) ($row['nilai_proyek'] ?? ''),
                'tahun_proyek'   => (string) ($row['tahun_proyek'] ?? ''),
                '_sort_date'     => $this->extractCompletionKey($row),
            ];
        }

        // Urutkan berdasarkan nilai proyek terbesar (kosong di bawah), lalu proyek terbaru, lalu nama PT
        usort($results, static function (array $a, array $b): int {
            $vaStr = preg_replace('/[^0-9]/', '', $a['nilai_proyek'] ?? '');
            $vbStr = preg_replace('/[^0-9]/', '', $b['nilai_proyek'] ?? '');
            $va = $vaStr !== '' ? (float) $vaStr : -1;
            $vb = $vbStr !== '' ? (float) $vbStr : -1;
            if ($vb !== $va) {
                return $vb <=> $va;
            }
            $cmpDate = strcmp($b['_sort_date'] ?? '00000000', $a['_sort_date'] ?? '00000000');
            if ($cmpDate !== 0) {
                return $cmpDate;
            }
            return strcmp($a['nama_pt'], $b['nama_pt']);
        });

        return $results;
    }

    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $filters = [
            'nama_pt'          => (string) ($this->request->getGet('nama_pt') ?? ''),
            'kualifikasi'      => (string) ($this->request->getGet('kualifikasi') ?? ''),
            'kategori_sbu'     => (string) ($this->request->getGet('kategori_sbu') ?? ''),
            'kode_kbli'        => (string) ($this->request->getGet('kode_kbli') ?? ''),
            'nilai_proyek_min' => (string) ($this->request->getGet('nilai_proyek_min') ?? ''),
            'nilai_proyek_max' => (string) ($this->request->getGet('nilai_proyek_max') ?? ''),
        ];

        $results = $this->getFilteredResults($filters);

        return view('pencarian/index', [
            'title'        => 'Pencarian Khusus',
            'results'      => $results,
            'sbuHierarchy' => SbuCatalog::getHierarchy(),
            'filters'      => $filters,
        ]);
    }

    public function exportExcel()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $filters = [
            'nama_pt'          => (string) ($this->request->getGet('nama_pt') ?? ''),
            'kualifikasi'      => (string) ($this->request->getGet('kualifikasi') ?? ''),
            'kategori_sbu'     => (string) ($this->request->getGet('kategori_sbu') ?? ''),
            'kode_kbli'        => (string) ($this->request->getGet('kode_kbli') ?? ''),
            'nilai_proyek_min' => (string) ($this->request->getGet('nilai_proyek_min') ?? ''),
            'nilai_proyek_max' => (string) ($this->request->getGet('nilai_proyek_max') ?? ''),
        ];

        $results = $this->getFilteredResults($filters);

        $filename = "Export_Data_Pencarian_" . date('Ymd_His') . ".xls";

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>No</th>";
        echo "<th>Nama PT</th>";
        echo "<th>Kualifikasi</th>";
        echo "<th>Kategori SBU</th>";
        echo "<th>Sektor / Bidang</th>";
        echo "<th>Kode</th>";
        echo "<th>Subklasifikasi / Subbidang</th>";
        echo "<th>Nama Pekerjaan</th>";
        echo "<th>Nilai Proyek</th>";
        echo "</tr>";

        $safeCell = static function ($value): string {
            $str = (string) ($value ?? '');
            if ($str !== '' && $str !== '-' && preg_match('/^[=+\-@\t\r]/', $str)) {
                $str = "'" . $str;
            }
            return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };

        $no = 1;
        foreach ($results as $row) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $safeCell($row['nama_pt'] ?? '') . "</td>";
            echo "<td>" . $safeCell($row['c_kualifikasi'] ?? '') . "</td>";
            echo "<td>" . $safeCell($row['kategori_sbu'] ?? '') . "</td>";
            echo "<td>" . $safeCell($row['sector_name'] ?? '-') . "</td>";
            echo "<td>" . $safeCell($row['kode_kbli'] ?? '-') . "</td>";
            echo "<td>" . $safeCell($row['judul_kbli'] ?? '-') . "</td>";
            echo "<td>" . $safeCell($row['nama_pekerjaan'] ?? '-') . "</td>";
            echo "<td>" . $safeCell($row['nilai_proyek'] ?: '-') . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        exit;
    }
}
