<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
    $webBase = rtrim((string) (config('App')->webProfileURL ?? 'http://localhost:8000'), '/');
    $companySlug = trim((string) ($company['slug'] ?? ''));
    $publicProfileUrl = $companySlug !== '' ? ($webBase . '/perusahaan/' . rawurlencode($companySlug)) : ($webBase . '/anggota-terdaftar.html');
    $experiences = $experiences ?? [];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 mt-2">
    <div>
        <a href="/perusahaan" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Perusahaan
        </a>
        <h4 class="fw-bold mb-0" style="color: var(--inkindo-blue);"><?= esc($title); ?></h4>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="/sbu/detail/<?= (int) $company['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
            <i class="bi bi-patch-check me-1"></i> Kelola SBU
        </a>
        <a href="<?= esc($publicProfileUrl); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" style="background-color: var(--inkindo-blue); border: none;">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Perusahaan
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= esc((string) session()->getFlashdata('pesan')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc((string) session()->getFlashdata('error')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form action="/perusahaan/update/<?= (int) $company['id']; ?>" method="post" enctype="multipart/form-data">
<?= csrf_field() ?>
    <!-- BAGIAN 1: DATA POKOK PERUSAHAAN -->
    <div class="card card-custom p-4 mb-4">
        <h5 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--inkindo-blue);">
            <i class="bi bi-building me-2"></i>1. Data Pokok Perusahaan (PT)
        </h5>

        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Nama PT <span class="text-danger">*</span></label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="nama_pt" value="<?= esc($company['nama_pt']); ?>" required>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Nama PJBU <span class="text-danger">*</span></label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="nama_pjbu" value="<?= esc($company['nama_pjbu']); ?>" required>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">No KTA / NPA <span class="text-danger">*</span></label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="no_kta" value="<?= esc($company['no_kta']); ?>" required>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Status Keanggotaan</label>
            <div class="col-sm-9">
                <?php $st = $company['status'] ?? 'Penuh'; ?>
                <select class="form-select" name="status" required>
                    <option value="Penuh" <?= ($st === 'Penuh') ? 'selected' : ''; ?>>Penuh</option>
                    <option value="Biasa" <?= ($st === 'Biasa') ? 'selected' : ''; ?>>Biasa</option>
                    <option value="Afiliasi" <?= ($st === 'Afiliasi') ? 'selected' : ''; ?>>Afiliasi</option>
                </select>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Kualifikasi</label>
            <div class="col-sm-9">
                <select class="form-select" name="kualifikasi" required>
                    <option value="Kecil" <?= (strtolower((string) $company['kualifikasi']) === 'kecil') ? 'selected' : ''; ?>>Kecil</option>
                    <option value="Menengah" <?= (strtolower((string) $company['kualifikasi']) === 'menengah') ? 'selected' : ''; ?>>Menengah</option>
                    <option value="Besar" <?= (strtolower((string) $company['kualifikasi']) === 'besar') ? 'selected' : ''; ?>>Besar</option>
                </select>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Wilayah DKI Jakarta</label>
            <div class="col-sm-9">
                <?php $wil = $company['wilayah'] ?? 'Jakarta Selatan'; ?>
                <select class="form-select" name="wilayah" required>
                    <option value="Jakarta Selatan" <?= ($wil === 'Jakarta Selatan') ? 'selected' : ''; ?>>Jakarta Selatan</option>
                    <option value="Jakarta Pusat" <?= ($wil === 'Jakarta Pusat') ? 'selected' : ''; ?>>Jakarta Pusat</option>
                    <option value="Jakarta Barat" <?= ($wil === 'Jakarta Barat') ? 'selected' : ''; ?>>Jakarta Barat</option>
                    <option value="Jakarta Timur" <?= ($wil === 'Jakarta Timur') ? 'selected' : ''; ?>>Jakarta Timur</option>
                    <option value="Jakarta Utara" <?= ($wil === 'Jakarta Utara') ? 'selected' : ''; ?>>Jakarta Utara</option>
                </select>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Klasifikasi SBU</label>
            <div class="col-sm-9">
                <div class="form-control bg-light text-muted d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span><strong><?= esc(($company['kategori_sbu'] ?? '') ?: 'Belum Ada SBU'); ?></strong> <small>(Otomatis terbaca dari daftar SBU perusahaan)</small></span>
                    <a href="/sbu/detail/<?= (int) $company['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-0">Atur SBU</a>
                </div>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Alamat Domisili PT <span class="text-danger">*</span></label>
            <div class="col-sm-9">
                <textarea class="form-control" name="alamat_pt" rows="2" required><?= esc($company['alamat_pt']); ?></textarea>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Alamat Surat-menyurat</label>
            <div class="col-sm-9">
                <textarea class="form-control" name="alamat_surat" rows="2"><?= esc($company['alamat_surat'] ?? $company['alamat_pt']); ?></textarea>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">No. Telepon &amp; Fax</label>
            <div class="col-sm-5 mb-2 mb-sm-0">
                <input type="text" class="form-control" name="telepon" value="<?= esc(($company['telepon'] ?? '-') !== '-' ? $company['telepon'] : ''); ?>" placeholder="No. Telepon">
            </div>
            <div class="col-sm-4">
                <input type="text" class="form-control" name="fax" value="<?= esc(($company['fax'] ?? '-') !== '-' ? $company['fax'] : ''); ?>" placeholder="No. Fax">
            </div>
        </div>
        <div class="mb-0 row">
            <label class="col-sm-3 col-form-label fw-semibold">Email &amp; Website</label>
            <div class="col-sm-5 mb-2 mb-sm-0">
                <input type="email" class="form-control" name="email" value="<?= esc(($company['email'] ?? '-') !== '-' ? $company['email'] : ''); ?>" placeholder="Email Perusahaan">
            </div>
            <div class="col-sm-4">
                <input type="text" class="form-control" name="website" value="<?= esc(($company['website'] ?? '-') !== '-' ? $company['website'] : ''); ?>" placeholder="www.perusahaan.co.id">
            </div>
        </div>
    </div>

    <!-- BAGIAN 2: PENGATURAN HALAMAN PROFIL PERUSAHAAN DI WEB PUBLIK -->
    <div class="card card-custom p-4 mb-4">
        <h5 class="fw-bold mb-1" style="color: var(--inkindo-blue);">
            <i class="bi bi-globe2 me-2"></i>2. Tampilan Halaman Profil Perusahaan (Web Publik)
        </h5>
        <p class="text-muted small mb-3 pb-2 border-bottom">
            Data di bawah ini tampil di halaman profil khusus perusahaan Anda pada <code>inkindo-dki-web</code>.
        </p>

        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Logo Perusahaan</label>
            <div class="col-sm-9">
                <?php if (!empty($company['logo'])): ?>
                    <div class="mb-2 d-flex align-items-center gap-3">
                        <img src="/<?= esc(ltrim((string) $company['logo'], '/')); ?>" alt="Logo PT" style="height: 56px; max-width: 140px; object-fit: contain; border: 1px solid #e2e8f0; border-radius: 8px; padding: 4px; background: #fff;">
                        <small class="text-muted">Logo saat ini terpasang.</small>
                    </div>
                <?php endif; ?>
                <input type="file" class="form-control" name="logo_file" accept=".jpg,.jpeg,.png,.webp">
                <div class="form-text">Opsional. Format JPG/PNG/WEBP, maksimal 3 MB.</div>
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">Tentang / Deskripsi Perusahaan</label>
            <div class="col-sm-9">
                <textarea class="form-control" name="deskripsi" rows="4" placeholder="Ceritakan profil singkat, keahlian utama, dan keunggulan perusahaan Anda..."><?= esc($company['deskripsi'] ?? ''); ?></textarea>
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label fw-semibold">PIC Perusahaan (Nama &amp; No WA)</label>
            <div class="col-sm-5 mb-2 mb-sm-0">
                <input type="text" class="form-control" name="nama_pic" value="<?= esc($company['nama_pic'] ?? ''); ?>" placeholder="Nama PIC">
            </div>
            <div class="col-sm-4">
                <input type="text" class="form-control" name="no_pic" value="<?= esc($company['no_pic'] ?? ''); ?>" placeholder="No WA PIC (contoh: 0812...)">
            </div>
        </div>

        <div class="mb-4 row">
            <label class="col-sm-3 col-form-label fw-semibold">Company Profile (PDF)</label>
            <div class="col-sm-9">
                <?php if (!empty($company['company_profile_pdf'])): ?>
                    <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3 mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                            <span class="small fw-semibold">Company Profile PDF sudah diunggah</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <a href="/<?= esc(ltrim((string) $company['company_profile_pdf'], '/')); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-0">
                                <i class="bi bi-eye me-1"></i> Lihat PDF
                            </a>
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="remove_pdf" value="1" id="removePdfChk">
                                <label class="form-check-label small text-danger" for="removePdfChk">Hapus PDF</label>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <input type="file" class="form-control" name="company_profile_pdf_file" accept=".pdf,application/pdf">
                <div class="form-text">Upload file Company Profile berformat <strong>PDF</strong> (maks. 10 MB). Tombol <em>Lihat Company Profile</em> akan otomatis muncul di atas tombol <em>Kontak Kami</em> pada halaman perusahaan Anda.</div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-9 offset-sm-3">
                <button type="submit" class="btn btn-inkindo px-4 rounded-pill fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Data &amp; Profil Web
                </button>
            </div>
        </div>
    </div>
</form>

<!-- BAGIAN 3: PENGALAMAN PERUSAHAAN -->
<div class="card card-custom p-4 mb-4" id="pengalaman-section">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div>
            <h5 class="fw-bold mb-1" style="color: var(--inkindo-blue);">
                <i class="bi bi-briefcase-fill me-2"></i>3. Pengalaman Perusahaan
            </h5>
            <p class="text-muted small mb-0">Daftar proyek / pengalaman kerja yang tampil pada halaman profil perusahaan Anda.</p>
        </div>
        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" style="background-color: var(--inkindo-blue); border: none;" data-bs-toggle="modal" data-bs-target="#addExperienceModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pengalaman
        </button>
    </div>

    <?php if (empty($experiences)): ?>
        <div class="text-center py-4 px-3 rounded-3" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
            <i class="bi bi-folder-x text-secondary d-block mb-2" style="font-size: 2rem;"></i>
            <p class="text-muted small mb-2">Belum ada data pengalaman perusahaan yang ditambahkan.</p>
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addExperienceModal">
                + Tambah Pengalaman Pertama
            </button>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="4%">No</th>
                        <th>Nama Paket Pekerjaan &amp; Lokasi</th>
                        <th width="20%">Nama &amp; Alamat Pemberi Tugas</th>
                        <th width="16%">No. &amp; Tgl Kontrak</th>
                        <th width="16%">No. &amp; Tgl BAST</th>
                        <th width="13%">Nilai Kontrak (Rp)</th>
                        <th width="11%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $fmtIdDate = static function (?string $raw): string {
                            $v = trim((string) $raw);
                            if ($v === '') return '';
                            $months = [
                                '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
                                '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
                                '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
                            ];
                            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m)) {
                                return ((int) $m[3]) . ' ' . ($months[$m[2]] ?? $m[2]) . ' ' . $m[1];
                            }
                            return $v;
                        };
                    ?>
                    <?php foreach ($experiences as $idx => $exp): ?>
                        <?php $eId = (int) $exp['id']; ?>
                        <tr>
                            <td class="text-muted"><?= $idx + 1; ?></td>
                            <td>
                                <div class="fw-semibold text-dark"><?= esc($exp['nama_pekerjaan']); ?></div>
                                <?php if (!empty($exp['lokasi'])): ?>
                                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i><?= esc($exp['lokasi']); ?></div>
                                <?php endif; ?>
                                <?php $linkedSbu = (!empty($exp['sbu_id']) && isset($sbuMap[(int) $exp['sbu_id']])) ? $sbuMap[(int) $exp['sbu_id']] : null; ?>
                                <?php if ($linkedSbu): ?>
                                    <div class="mt-1">
                                        <span class="badge rounded-pill" style="background: #eff6ff; color: #1d4ed8; font-size: 11px;">
                                            SBU: <?= esc($linkedSbu['kode_kbli'] ?: '-'); ?> &middot; <?= esc($linkedSbu['sector_name']); ?>
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <div class="mt-1">
                                        <span class="badge rounded-pill bg-light text-muted border" style="font-size: 11px;">Non-SBU</span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="small">
                                <div class="fw-semibold text-dark"><?= esc($exp['pemberi_tugas'] ?: '-'); ?></div>
                                <?php if (!empty($exp['alamat_pemberi_tugas'])): ?>
                                    <div class="text-muted" style="font-size: 12px;"><?= esc($exp['alamat_pemberi_tugas']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="small">
                                <div class="text-dark fw-medium"><?= esc($exp['no_kontrak'] ?: '-'); ?></div>
                                <?php $tglK = $fmtIdDate($exp['tgl_kontrak'] ?? ($exp['tanggal_mulai'] ?? '')); ?>
                                <div class="text-muted" style="font-size: 12px;"><?= esc($tglK ?: '-'); ?></div>
                            </td>
                            <td class="small">
                                <div class="text-dark fw-medium"><?= esc($exp['no_bast'] ?: '-'); ?></div>
                                <?php $tglB = $fmtIdDate($exp['tgl_bast'] ?? ($exp['tanggal_selesai'] ?? '')); ?>
                                <div class="text-muted" style="font-size: 12px;"><?= esc($tglB ?: '-'); ?></div>
                            </td>
                            <td class="small fw-semibold text-dark">
                                <?php
                                    $nRaw = (string) ($exp['nilai_proyek'] ?? '');
                                    $nDigits = preg_replace('/[^0-9]/', '', preg_replace('/[,\.]\d{2}$/', '', $nRaw));
                                    echo $nDigits !== '' ? number_format((float) $nDigits, 0, ',', '.') : esc($nRaw ?: '-');
                                ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" data-bs-toggle="modal" data-bs-target="#editExpModal<?= $eId; ?>">Edit</button>
                                    <a href="/perusahaan/experience/delete/<?= $eId; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2.5" onclick="return confirm('Hapus pengalaman ini?');">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL TAMBAH PENGALAMAN -->
<div class="modal fade" id="addExperienceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="/perusahaan/experience/store/<?= (int) $company['id']; ?>" method="post" class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
<?= csrf_field() ?>
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark mb-0"><i class="bi bi-briefcase-fill text-primary me-2"></i>Tambah Pengalaman Perusahaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label fw-semibold small">Nama Paket Pekerjaan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pekerjaan" class="form-control" placeholder="Contoh: Perencanaan Pembangunan Gedung Perkantoran..." required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small">Lokasi Pekerjaan</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: DKI Jakarta">
                    </div>
                </div>
                <div class="p-3 rounded-3 border bg-light mb-3">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small mb-1">Apakah termasuk proyek SBU?</label>
                            <select name="is_sbu_project" class="form-select exp-sbu-toggle" data-target-wrapper="addExpSbuWrapper" data-target-select="addExpSbuSelect">
                                <option value="tidak" selected>Tidak (Non-SBU)</option>
                                <option value="ya">Ya (Proyek SBU)</option>
                            </select>
                        </div>
                        <div class="col-md-7 d-none" id="addExpSbuWrapper">
                            <label class="form-label fw-semibold small mb-1">Pilih SBU Perusahaan <span class="text-danger">*</span></label>
                            <select name="sbu_id" id="addExpSbuSelect" class="form-select">
                                <option value="">-- Pilih SBU yang Dimiliki --</option>
                                <?php foreach (($companySbus ?? []) as $sbuOpt): ?>
                                    <option value="<?= (int) $sbuOpt['id']; ?>">
                                        [<?= esc($sbuOpt['kode_kbli'] ?: '-'); ?>] <?= esc($sbuOpt['judul_kbli'] ?: $sbuOpt['sector_name']); ?> (<?= esc($sbuOpt['jenis_label']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($companySbus)): ?>
                                <div class="form-text text-danger">Perusahaan belum memiliki data SBU terdaftar.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Pemberi Tugas</label>
                    <input type="text" name="pemberi_tugas" class="form-control" placeholder="Contoh: Kementerian PUPR / Pemprov DKI Jakarta">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat Pemberi Tugas</label>
                    <textarea name="alamat_pemberi_tugas" rows="2" class="form-control" placeholder="Contoh: Jl. Pattimura No. 20, Kebayoran Baru, Jakarta Selatan"></textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label fw-semibold small">Nomor Kontrak</label>
                        <input type="text" name="no_kontrak" class="form-control" placeholder="Contoh: HK.02.03/SPK/123/2024">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small">Tanggal Kontrak</label>
                        <input type="date" name="tgl_kontrak" class="form-control">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label fw-semibold small">Nomor Berita Acara Serah Terima (BAST)</label>
                        <input type="text" name="no_bast" class="form-control" placeholder="Contoh: BA.01.02/ST/456/2024">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold small">Tanggal Berita Acara Serah Terima</label>
                        <input type="date" name="tgl_bast" class="form-control">
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold small">Nilai Kontrak (Rp)</label>
                    <input type="text" name="nilai_proyek" class="form-control" placeholder="Contoh: 1.500.000.000">
                    <div class="form-text">Masukkan nominal angka nilai kontrak (contoh: 1.500.000.000).</div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top px-4 py-3">
                <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" style="background-color: var(--inkindo-blue); border: none;">Simpan Pengalaman</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PENGALAMAN -->
<?php foreach ($experiences as $exp): ?>
    <?php $eId = (int) $exp['id']; ?>
    <div class="modal fade" id="editExpModal<?= $eId; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="/perusahaan/experience/update/<?= $eId; ?>" method="post" class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
<?= csrf_field() ?>
                <div class="modal-header bg-light border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Pengalaman Perusahaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small">Nama Paket Pekerjaan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pekerjaan" class="form-control" value="<?= esc($exp['nama_pekerjaan']); ?>" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">Lokasi Pekerjaan</label>
                            <input type="text" name="lokasi" class="form-control" value="<?= esc($exp['lokasi'] ?? ''); ?>">
                        </div>
                    </div>
                    <?php
                        $curSbuId = (int) ($exp['sbu_id'] ?? 0);
                        $isSbuSelected = ($curSbuId > 0 && isset($sbuMap[$curSbuId]));
                        $rawTglKontrak = trim((string) ($exp['tgl_kontrak'] ?? ''));
                        if ($rawTglKontrak === '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim((string) ($exp['tanggal_mulai'] ?? '')))) {
                            $rawTglKontrak = trim((string) $exp['tanggal_mulai']);
                        }
                        $rawTglBast = trim((string) ($exp['tgl_bast'] ?? ''));
                        if ($rawTglBast === '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim((string) ($exp['tanggal_selesai'] ?? '')))) {
                            $rawTglBast = trim((string) $exp['tanggal_selesai']);
                        }
                    ?>
                    <div class="p-3 rounded-3 border bg-light mb-3">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold small mb-1">Apakah termasuk proyek SBU?</label>
                                <select name="is_sbu_project" class="form-select exp-sbu-toggle" data-target-wrapper="editExpSbuWrapper_<?= $eId; ?>" data-target-select="editExpSbuSelect_<?= $eId; ?>">
                                    <option value="tidak" <?= !$isSbuSelected ? 'selected' : ''; ?>>Tidak (Non-SBU)</option>
                                    <option value="ya" <?= $isSbuSelected ? 'selected' : ''; ?>>Ya (Proyek SBU)</option>
                                </select>
                            </div>
                            <div class="col-md-7 <?= $isSbuSelected ? '' : 'd-none'; ?>" id="editExpSbuWrapper_<?= $eId; ?>">
                                <label class="form-label fw-semibold small mb-1">Pilih SBU Perusahaan <span class="text-danger">*</span></label>
                                <select name="sbu_id" id="editExpSbuSelect_<?= $eId; ?>" class="form-select" <?= $isSbuSelected ? 'required' : ''; ?>>
                                    <option value="">-- Pilih SBU yang Dimiliki --</option>
                                    <?php foreach (($companySbus ?? []) as $sbuOpt): ?>
                                        <option value="<?= (int) $sbuOpt['id']; ?>" <?= ((int) $sbuOpt['id'] === $curSbuId) ? 'selected' : ''; ?>>
                                            [<?= esc($sbuOpt['kode_kbli'] ?: '-'); ?>] <?= esc($sbuOpt['judul_kbli'] ?: $sbuOpt['sector_name']); ?> (<?= esc($sbuOpt['jenis_label']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (empty($companySbus)): ?>
                                    <div class="form-text text-danger">Perusahaan belum memiliki data SBU terdaftar.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Pemberi Tugas</label>
                        <input type="text" name="pemberi_tugas" class="form-control" value="<?= esc($exp['pemberi_tugas'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alamat Pemberi Tugas</label>
                        <textarea name="alamat_pemberi_tugas" rows="2" class="form-control"><?= esc($exp['alamat_pemberi_tugas'] ?? ''); ?></textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small">Nomor Kontrak</label>
                            <input type="text" name="no_kontrak" class="form-control" value="<?= esc($exp['no_kontrak'] ?? ''); ?>">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">Tanggal Kontrak</label>
                            <input type="date" name="tgl_kontrak" class="form-control" value="<?= esc($rawTglKontrak); ?>">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small">Nomor Berita Acara Serah Terima (BAST)</label>
                            <input type="text" name="no_bast" class="form-control" value="<?= esc($exp['no_bast'] ?? ''); ?>">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">Tanggal Berita Acara Serah Terima</label>
                            <input type="date" name="tgl_bast" class="form-control" value="<?= esc($rawTglBast); ?>">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Nilai Kontrak (Rp)</label>
                        <input type="text" name="nilai_proyek" class="form-control" value="<?= esc($exp['nilai_proyek'] ?? ''); ?>">
                        <div class="form-text">Masukkan nominal angka nilai kontrak (contoh: 1.500.000.000).</div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" style="background-color: var(--inkindo-blue); border: none;">Update Pengalaman</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>
<script>
document.querySelectorAll('.exp-sbu-toggle').forEach(function (sel) {
    var syncSbuToggle = function () {
        var wrap = document.getElementById(sel.getAttribute('data-target-wrapper'));
        var sbuSel = document.getElementById(sel.getAttribute('data-target-select'));
        var isYa = sel.value === 'ya';
        if (wrap) wrap.classList.toggle('d-none', !isYa);
        if (sbuSel) {
            sbuSel.required = isYa;
            if (!isYa) sbuSel.value = '';
        }
    };
    sel.addEventListener('change', syncSbuToggle);
    syncSbuToggle();
});
</script>
<?= $this->endSection() ?>
