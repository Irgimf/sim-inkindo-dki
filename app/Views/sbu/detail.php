<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$hasJk  = !empty($jkGroups);
$hasNjk = !empty($njkGroups);
if ($hasJk && $hasNjk) {
    $autoBadgeText  = 'Jasa Konstruksi & Jasa Non Konstruksi';
    $autoBadgeClass = 'bg-primary';
} elseif ($hasJk) {
    $autoBadgeText  = 'Jasa Konstruksi';
    $autoBadgeClass = 'bg-info text-dark';
} elseif ($hasNjk) {
    $autoBadgeText  = 'Jasa Non Konstruksi';
    $autoBadgeClass = 'bg-success';
} else {
    $autoBadgeText  = 'Belum Memiliki SBU';
    $autoBadgeClass = 'bg-secondary';
}
?>

<style>
    .sbu-combo-wrap {
        position: relative;
    }
    .sbu-combo-list {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        z-index: 1080;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14);
        max-height: 260px;
        overflow-y: auto;
        display: none;
    }
    .sbu-combo-list.is-open {
        display: block;
    }
    .sbu-combo-group-hdr {
        padding: 6px 12px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        position: sticky;
        top: 0;
    }
    .sbu-combo-opt {
        padding: 9px 12px;
        font-size: 13.5px;
        color: #0f172a;
        cursor: pointer;
        border-bottom: 1px solid #f8fafc;
        transition: background 0.12s ease;
    }
    .sbu-combo-opt:hover,
    .sbu-combo-opt.is-selected {
        background: #eff6ff;
        color: #0B62A2;
        font-weight: 600;
    }
    .sbu-combo-empty {
        padding: 12px;
        font-size: 13px;
        color: #64748b;
        text-align: center;
    }
    .sbu-sector-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .sbu-sector-card__head {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 18px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <a href="/sbu" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Perusahaan
        </a>
        <h4 class="fw-bold mb-0" style="color: var(--inkindo-blue);">Daftar SBU: <?= esc($company['nama_pt']); ?></h4>
        <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
            <span class="text-muted small">Klasifikasi Otomatis:</span>
            <span class="badge <?= $autoBadgeClass; ?> rounded-pill px-3 py-1"><?= esc($autoBadgeText); ?></span>
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="/perusahaan/edit/<?= (int) $companyId; ?>#pengalaman-section" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-briefcase me-1"></i> Kelola Pengalaman Perusahaan
        </a>
        <button type="button" class="btn btn-inkindo rounded-pill px-3" onclick="openAddSbuModal('Jasa Konstruksi', '')">
            <i class="bi bi-plus-circle me-1"></i> Tambah SBU
        </button>
    </div>
</div>

<div class="alert alert-light border d-flex align-items-start gap-2 mb-4" style="border-radius: 12px;">
    <i class="bi bi-info-circle-fill text-primary mt-1"></i>
    <div class="small text-muted">
        Alur pengisian SBU: pilih <strong>Jenis SBU</strong> terlebih dahulu, lalu ketik/pilih <strong>Sektor</strong> (untuk Jasa Konstruksi) atau <strong>Bidang/Layanan</strong> (untuk Jasa Non Konstruksi), kemudian pilih <strong>Subklasifikasi / Subbidang</strong>. Kode akan terisi otomatis. Setiap sektor/bidang ditampilkan pada kotak terpisah agar rapi.
    </div>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('pesan')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('error')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- ==================== SEKSI 1: JASA KONSTRUKSI ==================== -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary rounded-pill px-3 py-2">Jasa Konstruksi</span>
            <h5 class="fw-bold mb-0 text-dark">SBU Jasa Konstruksi (Per Sektor)</h5>
        </div>
        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" style="background-color: var(--inkindo-blue); border: none;" onclick="openAddSbuModal('Jasa Konstruksi', '')">
            <i class="bi bi-plus-lg me-1"></i> Tambah Sektor / Subklasifikasi JK
        </button>
    </div>

    <?php if (empty($jkGroups)): ?>
        <div class="text-center py-4 px-3 rounded-3" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
            <p class="text-muted small mb-2">Belum ada SBU Jasa Konstruksi yang ditambahkan.</p>
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="openAddSbuModal('Jasa Konstruksi', '')">
                + Tambah SBU Jasa Konstruksi
            </button>
        </div>
    <?php else: ?>
        <?php foreach ($jkGroups as $secCode => $grp): ?>
            <div class="sbu-sector-card">
                <div class="sbu-sector-card__head">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1 fw-bold"><?= esc($grp['code']); ?></span>
                        <h6 class="fw-bold mb-0 text-dark"><?= esc($grp['name']); ?></h6>
                        <span class="badge bg-light text-secondary border rounded-pill"><?= count($grp['items']); ?> Subklasifikasi</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"
                            onclick="openAddSbuModal('Jasa Konstruksi', '<?= esc($grp['code'], 'js'); ?>')">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Subklasifikasi
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="6%" class="ps-3">No</th>
                                <th width="14%">Kode</th>
                                <th>Subklasifikasi</th>
                                <th width="13%">Kualifikasi</th>
                                <th width="14%">Masa Berlaku</th>
                                <th width="13%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($grp['items'] as $i => $s): ?>
                                <tr>
                                    <td class="ps-3 text-muted"><?= $i + 1; ?></td>
                                    <td><span class="badge bg-dark"><?= esc($s['kode_kbli']); ?></span></td>
                                    <td class="fw-semibold text-dark"><?= esc($s['judul_kbli']); ?></td>
                                    <td><span class="badge bg-info text-dark"><?= esc($s['kualifikasi']); ?></span></td>
                                    <td class="small text-muted"><?= !empty($s['masa_berlaku']) ? date('d-m-Y', strtotime((string) $s['masa_berlaku'])) : '-'; ?></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button" class="btn btn-sm btn-warning text-white" title="Edit"
                                                    onclick="openEditSbuModal(<?= (int) $s['id']; ?>, 'Jasa Konstruksi', '<?= esc($grp['code'], 'js'); ?>', '<?= esc($s['kode_kbli'], 'js'); ?>', '<?= esc($s['judul_kbli'], 'js'); ?>', '<?= esc($s['kualifikasi'], 'js'); ?>', '<?= esc($s['masa_berlaku'] ?? '', 'js'); ?>')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a href="/sbu/delete/<?= (int) $s['id']; ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin hapus subklasifikasi SBU ini?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ==================== SEKSI 2: JASA NON KONSTRUKSI ==================== -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success rounded-pill px-3 py-2">Jasa Non Konstruksi</span>
            <h5 class="fw-bold mb-0 text-dark">SBU Jasa Non Konstruksi (Per Bidang / Layanan)</h5>
        </div>
        <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold" onclick="openAddSbuModal('Non Jasa Konstruksi', '')">
            <i class="bi bi-plus-lg me-1"></i> Tambah Bidang / Subbidang NJK
        </button>
    </div>

    <?php if (empty($njkGroups)): ?>
        <div class="text-center py-4 px-3 rounded-3" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
            <p class="text-muted small mb-2">Belum ada SBU Jasa Non Konstruksi yang ditambahkan.</p>
            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="openAddSbuModal('Non Jasa Konstruksi', '')">
                + Tambah SBU Jasa Non Konstruksi
            </button>
        </div>
    <?php else: ?>
        <?php foreach ($njkGroups as $secCode => $grp): ?>
            <div class="sbu-sector-card">
                <div class="sbu-sector-card__head">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 fw-bold"><?= esc($grp['code']); ?></span>
                        <h6 class="fw-bold mb-0 text-dark"><?= esc($grp['name']); ?></h6>
                        <span class="badge bg-light text-secondary border rounded-pill"><?= count($grp['items']); ?> Subbidang/Sublayanan</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold"
                            onclick="openAddSbuModal('Non Jasa Konstruksi', '<?= esc($grp['code'], 'js'); ?>')">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Subbidang
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="6%" class="ps-3">No</th>
                                <th width="14%">Kode SB</th>
                                <th>Subbidang / Sublayanan</th>
                                <th width="13%">Kualifikasi</th>
                                <th width="14%">Masa Berlaku</th>
                                <th width="13%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($grp['items'] as $i => $s): ?>
                                <tr>
                                    <td class="ps-3 text-muted"><?= $i + 1; ?></td>
                                    <td><span class="badge bg-dark"><?= esc($s['kode_kbli']); ?></span></td>
                                    <td class="fw-semibold text-dark"><?= esc($s['judul_kbli']); ?></td>
                                    <td><span class="badge bg-info text-dark"><?= esc($s['kualifikasi']); ?></span></td>
                                    <td class="small text-muted"><?= !empty($s['masa_berlaku']) ? date('d-m-Y', strtotime((string) $s['masa_berlaku'])) : '-'; ?></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button" class="btn btn-sm btn-warning text-white" title="Edit"
                                                    onclick="openEditSbuModal(<?= (int) $s['id']; ?>, 'Non Jasa Konstruksi', '<?= esc($grp['code'], 'js'); ?>', '<?= esc($s['kode_kbli'], 'js'); ?>', '<?= esc($s['judul_kbli'], 'js'); ?>', '<?= esc($s['kualifikasi'], 'js'); ?>', '<?= esc($s['masa_berlaku'] ?? '', 'js'); ?>')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a href="/sbu/delete/<?= (int) $s['id']; ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin hapus subbidang SBU ini?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ==================== MODAL TAMBAH / EDIT SBU (SEARCHABLE DROPDOWN BERTINGKAT) ==================== -->
<div class="modal fade" id="sbuFormModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark mb-0" id="sbuModalTitle">
                    <i class="bi bi-award-fill text-primary me-2"></i>Tambah SBU Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="sbuModalForm" action="/sbu/store" method="post" onsubmit="return validateSbuFormSubmit();">
                <?= csrf_field() ?>
                <input type="hidden" name="company_id" value="<?= (int) $companyId; ?>">
                <input type="hidden" name="kode_kbli" id="sbu_kode_hidden" value="">
                <input type="hidden" name="judul_kbli" id="sbu_judul_hidden" value="">

                <div class="modal-body p-4">
                    <!-- 1. Jenis SBU -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">1. Jenis SBU <span class="text-danger">*</span></label>
                        <select class="form-select" name="jenis_sbu" id="sbu_jenis_select" required>
                            <option value="Jasa Konstruksi">Jasa Konstruksi</option>
                            <option value="Non Jasa Konstruksi">Jasa Non Konstruksi</option>
                        </select>
                    </div>

                    <!-- 2. Sektor / Bidang (Searchable by Title) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small" id="sbu_sector_label">2. Pilih Sektor / Klasifikasi <span class="text-danger">*</span></label>
                        <div class="sbu-combo-wrap">
                            <input type="text" id="sbu_sector_input" class="form-control" placeholder="Ketik judul sektor untuk mencari..." autocomplete="off">
                            <div id="sbu_sector_list" class="sbu-combo-list"></div>
                        </div>
                        <div class="form-text">Ketik judul sektor/bidang (pencarian menggunakan judul, tanpa perlu mengetik kode).</div>
                    </div>

                    <!-- 3. Subklasifikasi / Subbidang (Searchable by Title) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small" id="sbu_sub_label">3. Pilih Subklasifikasi <span class="text-danger">*</span></label>
                        <div class="sbu-combo-wrap">
                            <input type="text" id="sbu_sub_input" class="form-control" placeholder="Pilih sektor terlebih dahulu..." autocomplete="off" disabled>
                            <div id="sbu_sub_list" class="sbu-combo-list"></div>
                        </div>
                    </div>

                    <!-- Preview Otomatis Kode -->
                    <div id="sbu_auto_preview" class="alert alert-primary py-2 px-3 mb-3 d-none" style="border-radius: 10px;">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 small">
                            <div>
                                <span class="text-muted">Kode Otomatis:</span>
                                <strong id="sbu_auto_kode_badge" class="badge bg-dark ms-1">-</strong>
                                <span id="sbu_auto_kbli_wrap" class="ms-2 text-muted d-none">KBLI: <strong id="sbu_auto_kbli_val" class="text-dark">-</strong></span>
                            </div>
                            <span id="sbu_auto_judul_val" class="fw-semibold text-primary">-</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">4. Kualifikasi</label>
                            <select class="form-select" name="kualifikasi" id="sbu_kualifikasi_select">
                                <option value="Kecil">Kecil</option>
                                <option value="Menengah" selected>Menengah</option>
                                <option value="Besar">Besar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">5. Masa Berlaku</label>
                            <input type="date" class="form-control" name="masa_berlaku" id="sbu_masa_berlaku_input" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-inkindo rounded-pill px-4" id="sbuModalSubmitBtn">Simpan SBU</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const SBU_HIERARCHY = <?= json_encode($sbuHierarchy, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

    let selectedJenis = 'Jasa Konstruksi';
    let selectedSectorCode = '';
    let selectedSubKode = '';

    const jenisSelect = document.getElementById('sbu_jenis_select');
    const sectorLabel = document.getElementById('sbu_sector_label');
    const sectorInput = document.getElementById('sbu_sector_input');
    const sectorListEl = document.getElementById('sbu_sector_list');
    const subLabel = document.getElementById('sbu_sub_label');
    const subInput = document.getElementById('sbu_sub_input');
    const subListEl = document.getElementById('sbu_sub_list');
    const kodeHidden = document.getElementById('sbu_kode_hidden');
    const judulHidden = document.getElementById('sbu_judul_hidden');
    const autoPreview = document.getElementById('sbu_auto_preview');
    const autoKodeBadge = document.getElementById('sbu_auto_kode_badge');
    const autoKbliWrap = document.getElementById('sbu_auto_kbli_wrap');
    const autoKbliVal = document.getElementById('sbu_auto_kbli_val');
    const autoJudulVal = document.getElementById('sbu_auto_judul_val');

    function escH(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function updateLabelsForJenis(jenis) {
        if (jenis === 'Non Jasa Konstruksi') {
            sectorLabel.innerHTML = '2. Pilih Bidang / Layanan <span class="text-danger">*</span>';
            sectorInput.placeholder = 'Ketik judul bidang / layanan (cth: Transportasi, Survey, Manajemen)...';
            subLabel.innerHTML = '3. Pilih Subbidang / Sublayanan <span class="text-danger">*</span>';
            subInput.placeholder = selectedSectorCode ? 'Ketik judul subbidang / sublayanan...' : 'Pilih bidang / layanan terlebih dahulu...';
        } else {
            sectorLabel.innerHTML = '2. Pilih Sektor / Klasifikasi <span class="text-danger">*</span>';
            sectorInput.placeholder = 'Ketik judul sektor (cth: Arsitektur, Rekayasa, Bangunan Gedung)...';
            subLabel.innerHTML = '3. Pilih Subklasifikasi <span class="text-danger">*</span>';
            subInput.placeholder = selectedSectorCode ? 'Ketik judul subklasifikasi...' : 'Pilih sektor terlebih dahulu...';
        }
    }

    function clearSubSelection() {
        selectedSubKode = '';
        subInput.value = '';
        kodeHidden.value = '';
        judulHidden.value = '';
        autoPreview.classList.add('d-none');
    }

    function renderSectorDropdown(query = '') {
        const sectors = SBU_HIERARCHY[selectedJenis] || [];
        const q = query.trim().toLowerCase();
        // Pencarian hanya berdasarkan JUDUL sektor/bidang (bukan kode)
        const filtered = sectors.filter(s => !q || String(s.name || '').toLowerCase().includes(q));

        if (filtered.length === 0) {
            sectorListEl.innerHTML = '<div class="sbu-combo-empty">Tidak ada sektor / bidang yang cocok.</div>';
            return;
        }

        let html = '';
        let lastGroup = '';
        filtered.forEach(s => {
            if (s.group && s.group !== lastGroup) {
                lastGroup = s.group;
                html += `<div class="sbu-combo-group-hdr">${escH(s.group)}</div>`;
            }
            const isSel = s.code === selectedSectorCode ? 'is-selected' : '';
            html += `<div class="sbu-combo-opt ${isSel}" data-code="${escH(s.code)}" data-name="${escH(s.name)}">${escH(s.name)}</div>`;
        });
        sectorListEl.innerHTML = html;

        sectorListEl.querySelectorAll('.sbu-combo-opt').forEach(opt => {
            opt.addEventListener('mousedown', (e) => {
                e.preventDefault();
                selectSector(opt.getAttribute('data-code'));
                sectorListEl.classList.remove('is-open');
            });
        });
    }

    function selectSector(secCode, preserveSub = false) {
        const sectors = SBU_HIERARCHY[selectedJenis] || [];
        const found = sectors.find(s => s.code === secCode);
        if (!found) {
            selectedSectorCode = '';
            sectorInput.value = '';
            subInput.disabled = true;
            if (!preserveSub) clearSubSelection();
            updateLabelsForJenis(selectedJenis);
            return;
        }
        selectedSectorCode = found.code;
        sectorInput.value = found.name;
        subInput.disabled = false;
        updateLabelsForJenis(selectedJenis);
        if (!preserveSub) {
            clearSubSelection();
            renderSubDropdown('');
        }
    }

    function renderSubDropdown(query = '') {
        const sectors = SBU_HIERARCHY[selectedJenis] || [];
        const sec = sectors.find(s => s.code === selectedSectorCode);
        const items = sec ? (sec.items || []) : [];
        const q = query.trim().toLowerCase();
        // Pencarian hanya berdasarkan JUDUL subklasifikasi/subbidang (bukan kode)
        const filtered = items.filter(it => !q || String(it.judul || '').toLowerCase().includes(q));

        if (filtered.length === 0) {
            subListEl.innerHTML = '<div class="sbu-combo-empty">Tidak ada subklasifikasi / subbidang yang cocok.</div>';
            return;
        }

        subListEl.innerHTML = filtered.map(it => {
            const isSel = it.kode === selectedSubKode ? 'is-selected' : '';
            return `<div class="sbu-combo-opt ${isSel}" data-kode="${escH(it.kode)}">${escH(it.judul)}</div>`;
        }).join('');

        subListEl.querySelectorAll('.sbu-combo-opt').forEach(opt => {
            opt.addEventListener('mousedown', (e) => {
                e.preventDefault();
                selectSubItem(opt.getAttribute('data-kode'));
                subListEl.classList.remove('is-open');
            });
        });
    }

    function selectSubItem(kode) {
        const sectors = SBU_HIERARCHY[selectedJenis] || [];
        const sec = sectors.find(s => s.code === selectedSectorCode);
        const items = sec ? (sec.items || []) : [];
        const item = items.find(it => it.kode === kode);
        if (!item) {
            clearSubSelection();
            return;
        }
        selectedSubKode = item.kode;
        subInput.value = item.judul;
        kodeHidden.value = item.kode;
        judulHidden.value = item.judul;
        autoKodeBadge.textContent = item.kode;
        autoJudulVal.textContent = item.judul;
        if (item.kbli) {
            autoKbliVal.textContent = item.kbli;
            autoKbliWrap.classList.remove('d-none');
        } else {
            autoKbliWrap.classList.add('d-none');
        }
        autoPreview.classList.remove('d-none');
    }

    jenisSelect.addEventListener('change', () => {
        selectedJenis = jenisSelect.value;
        selectedSectorCode = '';
        sectorInput.value = '';
        subInput.disabled = true;
        clearSubSelection();
        updateLabelsForJenis(selectedJenis);
    });

    sectorInput.addEventListener('focus', () => {
        renderSectorDropdown(sectorInput.value);
        sectorListEl.classList.add('is-open');
    });
    sectorInput.addEventListener('input', () => {
        selectedSectorCode = '';
        subInput.disabled = true;
        clearSubSelection();
        renderSectorDropdown(sectorInput.value);
        sectorListEl.classList.add('is-open');
    });
    sectorInput.addEventListener('blur', () => {
        setTimeout(() => sectorListEl.classList.remove('is-open'), 150);
    });

    subInput.addEventListener('focus', () => {
        if (!selectedSectorCode) return;
        renderSubDropdown(subInput.value);
        subListEl.classList.add('is-open');
    });
    subInput.addEventListener('input', () => {
        selectedSubKode = '';
        kodeHidden.value = '';
        judulHidden.value = '';
        autoPreview.classList.add('d-none');
        renderSubDropdown(subInput.value);
        subListEl.classList.add('is-open');
    });
    subInput.addEventListener('blur', () => {
        setTimeout(() => subListEl.classList.remove('is-open'), 150);
    });

    function openAddSbuModal(defaultJenis = 'Jasa Konstruksi', defaultSectorCode = '') {
        document.getElementById('sbuModalForm').action = '/sbu/store';
        document.getElementById('sbuModalTitle').innerHTML = '<i class="bi bi-award-fill text-primary me-2"></i>Tambah SBU Baru';
        document.getElementById('sbuModalSubmitBtn').textContent = 'Simpan SBU';
        document.getElementById('sbu_kualifikasi_select').value = 'Menengah';
        document.getElementById('sbu_masa_berlaku_input').value = '';

        selectedJenis = defaultJenis === 'Non Jasa Konstruksi' ? 'Non Jasa Konstruksi' : 'Jasa Konstruksi';
        jenisSelect.value = selectedJenis;
        updateLabelsForJenis(selectedJenis);

        if (defaultSectorCode) {
            selectSector(defaultSectorCode, false);
        } else {
            selectedSectorCode = '';
            sectorInput.value = '';
            subInput.disabled = true;
            clearSubSelection();
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('sbuFormModal')).show();
    }

    function openEditSbuModal(id, jenis, secCode, kode, judul, kualifikasi, masaBerlaku) {
        document.getElementById('sbuModalForm').action = '/sbu/update/' + id;
        document.getElementById('sbuModalTitle').innerHTML = '<i class="bi bi-pencil-square text-primary me-2"></i>Edit Data SBU';
        document.getElementById('sbuModalSubmitBtn').textContent = 'Simpan Perubahan';
        document.getElementById('sbu_kualifikasi_select').value = kualifikasi || 'Menengah';
        document.getElementById('sbu_masa_berlaku_input').value = masaBerlaku || '';

        selectedJenis = jenis === 'Non Jasa Konstruksi' ? 'Non Jasa Konstruksi' : 'Jasa Konstruksi';
        jenisSelect.value = selectedJenis;
        updateLabelsForJenis(selectedJenis);

        selectSector(secCode, true);
        selectSubItem(kode);
        if (!selectedSubKode && kode) {
            // Fallback jika data lama
            subInput.disabled = false;
            subInput.value = judul;
            kodeHidden.value = kode;
            judulHidden.value = judul;
            autoKodeBadge.textContent = kode;
            autoJudulVal.textContent = judul;
            autoKbliWrap.classList.add('d-none');
            autoPreview.classList.remove('d-none');
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('sbuFormModal')).show();
    }

    function validateSbuFormSubmit() {
        if (!kodeHidden.value || !judulHidden.value) {
            alert('Silakan pilih Sektor/Bidang dan Subklasifikasi/Subbidang dari daftar dropdown terlebih dahulu.');
            return false;
        }
        return true;
    }
</script>
<?= $this->endSection() ?>
