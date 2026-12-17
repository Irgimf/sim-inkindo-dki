<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$activeKat = (string) ($filters['kategori_sbu'] ?? '');
$activeKode = (string) ($filters['kode_kbli'] ?? '');

if ($activeKat === 'Jasa Konstruksi') {
    $subFilterLabel = 'Sektor';
    $subFilterPlaceholder = 'Semua / Ketik sektor...';
} elseif ($activeKat === 'Non Jasa Konstruksi') {
    $subFilterLabel = 'Bidang / Layanan';
    $subFilterPlaceholder = 'Semua / Ketik bidang/layanan...';
} else {
    $subFilterLabel = 'Sektor / Bidang';
    $subFilterPlaceholder = 'Pilih Kategori SBU';
}
$isSubDisabled = ($activeKat !== 'Jasa Konstruksi' && $activeKat !== 'Non Jasa Konstruksi');
?>
<style>
    @media print {
        @page {
            size: landscape;
            margin: 1.5cm;
        }
        body * {
            visibility: hidden;
        }
        #printableArea, #printableArea * {
            visibility: visible;
        }
        #printableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
        #printableArea .card {
            border: none !important;
            box-shadow: none !important;
        }
        #printableArea table {
            width: 100% !important;
        }
        #printableArea th, #printableArea td {
            padding: 12px 10px !important;
            font-size: 12px !important;
            border-bottom: 1px solid #ddd !important;
        }
        #printableArea th {
            background-color: #004a99 !important;
            color: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .badge {
            border: 1px solid #333 !important;
        }
    }

    .pencarian-combo-wrap {
        position: relative;
    }
    .pencarian-combo-input {
        padding-right: 28px !important;
    }
    .pencarian-combo-input:disabled {
        background-color: #e9ecef !important;
        color: #6c757d;
        cursor: not-allowed;
        opacity: 0.85;
    }
    .pencarian-combo-clear {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #94a3b8;
        cursor: pointer;
        padding: 0 3px;
        font-size: 14px;
        line-height: 1;
        display: none;
    }
    .pencarian-combo-clear:hover {
        color: #dc2626;
    }
    .pencarian-combo-list {
        position: absolute;
        left: 0;
        right: 0;
        min-width: 280px;
        top: calc(100% + 4px);
        z-index: 1080;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16);
        max-height: 280px;
        overflow-y: auto;
        display: none;
    }
    .pencarian-combo-list.is-open {
        display: block;
    }
    .pencarian-combo-group {
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475569;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 6px;
    }
    .pencarian-combo-group:hover,
    .pencarian-combo-group.is-selected {
        background: #eff6ff;
        color: #0B62A2;
    }
    .pencarian-combo-opt {
        padding: 8px 12px 8px 20px;
        font-size: 12.5px;
        color: #0f172a;
        cursor: pointer;
        border-bottom: 1px solid #f8fafc;
    }
    .pencarian-combo-opt:hover,
    .pencarian-combo-opt.is-selected {
        background: #eff6ff;
        color: #0B62A2;
        font-weight: 600;
    }
    .pencarian-combo-empty {
        padding: 12px;
        font-size: 12.5px;
        color: #64748b;
        text-align: center;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 mt-2 no-print">
    <h3 class="fw-bold" style="color: var(--inkindo-blue);"><?= esc($title); ?></h3>
</div>

<div class="card card-custom mb-4 no-print" style="position: relative; z-index: 30; overflow: visible;">
    <div class="card-body">
        <form action="/pencarian" method="get" id="pencarianFilterForm">
            <div class="row g-2 align-items-end">
                <div class="col-md col-12">
                    <label class="form-label fw-semibold" style="font-size: 14px;">Nama PT</label>
                    <input type="text" class="form-control form-control-sm" name="nama_pt" value="<?= esc($filters['nama_pt'] ?? '') ?>" placeholder="Cari Nama PT...">
                </div>
                <div class="col-md col-12">
                    <label class="form-label fw-semibold" style="font-size: 14px;">Kualifikasi</label>
                    <select class="form-select form-select-sm" name="kualifikasi">
                        <option value="">Semua</option>
                        <option value="Kecil" <?= (($filters['kualifikasi'] ?? '') === 'Kecil') ? 'selected' : '' ?>>Kecil</option>
                        <option value="Menengah" <?= (($filters['kualifikasi'] ?? '') === 'Menengah') ? 'selected' : '' ?>>Menengah</option>
                        <option value="Besar" <?= (($filters['kualifikasi'] ?? '') === 'Besar') ? 'selected' : '' ?>>Besar</option>
                    </select>
                </div>
                <div class="col-md col-12">
                    <label class="form-label fw-semibold" style="font-size: 14px;">Kategori SBU</label>
                    <select class="form-select form-select-sm" name="kategori_sbu" id="filterKategoriSbu">
                        <option value="" <?= ($activeKat === '') ? 'selected' : '' ?>>Semua SBU</option>
                        <option value="Jasa Konstruksi" <?= ($activeKat === 'Jasa Konstruksi') ? 'selected' : '' ?>>Jasa Konstruksi</option>
                        <option value="Non Jasa Konstruksi" <?= ($activeKat === 'Non Jasa Konstruksi') ? 'selected' : '' ?>>Non Jasa Konstruksi</option>
                    </select>
                </div>
                <div class="col-md col-12">
                    <label class="form-label fw-semibold" style="font-size: 14px;" id="filterSubLabel"><?= esc($subFilterLabel); ?></label>
                    <input type="hidden" name="kode_kbli" id="filterKodeHidden" value="<?= esc($activeKode); ?>">
                    <div class="pencarian-combo-wrap">
                        <input type="text" id="filterKodeSearch" class="form-control form-control-sm pencarian-combo-input" placeholder="<?= esc($subFilterPlaceholder); ?>" autocomplete="off" <?= $isSubDisabled ? 'disabled' : ''; ?>>
                        <button type="button" id="filterKodeClear" class="pencarian-combo-clear" title="Reset pilihan">&times;</button>
                        <div id="filterKodeList" class="pencarian-combo-list"></div>
                    </div>
                </div>
                <div class="col-md-3 col-12">
                    <label class="form-label fw-semibold" style="font-size: 14px;">Rentang Nilai Proyek</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="nilai_proyek_min" value="<?= esc($filters['nilai_proyek_min'] ?? '') ?>" placeholder="Min">
                        <span class="input-group-text">-</span>
                        <input type="text" class="form-control" name="nilai_proyek_max" value="<?= esc($filters['nilai_proyek_max'] ?? '') ?>" placeholder="Max">
                    </div>
                </div>

                <div class="col-md-auto col-12">
                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-inkindo w-100" title="Cari"><i class="bi bi-search"></i></button>
                        <button type="button" class="btn btn-sm btn-secondary w-100" onclick="window.print()" title="Print"><i class="bi bi-printer"></i></button>

                        <?php
                            $exportUrl = '/pencarian/exportExcel';
                            $queryParams = http_build_query($filters ?? []);
                            if (!empty($queryParams)) {
                                $exportUrl .= '?' . $queryParams;
                            }
                        ?>
                        <a href="<?= $exportUrl ?>" class="btn btn-sm btn-success w-100" title="Export Excel"><i class="bi bi-file-earmark-excel"></i></a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div id="printableArea" style="position: relative; z-index: 1;">
    <div class="table-custom-wrap">
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table-custom text-center align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th class="text-start" width="19%">Nama PT</th>
                        <th width="10%">Kualifikasi</th>
                        <th width="12%">Kategori SBU</th>
                        <th width="10%">Kode</th>
                        <th width="19%">
                            <?php if ($activeKat === 'Jasa Konstruksi'): ?>
                                Sektor / Subklasifikasi
                            <?php elseif ($activeKat === 'Non Jasa Konstruksi'): ?>
                                Bidang / Layanan &amp; Subbidang
                            <?php else: ?>
                                Sektor / Subklasifikasi
                            <?php endif; ?>
                        </th>
                        <th width="15%">Nama Pekerjaan</th>
                        <th width="10%">Nilai Proyek</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($results as $row): ?>
                        <tr>
                            <td class="text-muted"><?= $i++; ?></td>
                            <td class="text-start fw-semibold text-dark"><?= esc($row['nama_pt'] ?? '-'); ?></td>
                            <td>
                                <?php $kualRaw = trim((string) ($row['c_kualifikasi'] ?? '-')); ?>
                                <?php if ($kualRaw === '' || $kualRaw === '-'): ?>
                                    <span class="text-muted fw-semibold">-</span>
                                <?php else: ?>
                                    <?php
                                        $k = strtolower($kualRaw);
                                        $bg = 'badge-soft-primary';
                                        if ($k === 'kecil') {
                                            $bg = 'badge-soft-success';
                                        } elseif ($k === 'menengah') {
                                            $bg = 'badge-soft-warning';
                                        } elseif ($k === 'besar') {
                                            $bg = 'badge-soft-danger';
                                        }
                                    ?>
                                    <span class="badge rounded-pill <?= $bg; ?> px-3 py-2"><?= strtoupper(esc($kualRaw)); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php $katRaw = trim((string) ($row['kategori_sbu'] ?? '-')); ?>
                                <?php if ($katRaw === '' || $katRaw === '-'): ?>
                                    <span class="text-muted fw-semibold">-</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill badge-soft-secondary px-3 py-2"><?= esc($katRaw); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php $kodeRaw = trim((string) ($row['kode_kbli'] ?? '-')); ?>
                                <?php if ($kodeRaw === '' || $kodeRaw === '-'): ?>
                                    <span class="text-muted fw-semibold">-</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill badge-soft-secondary px-3 py-2"><?= esc($kodeRaw); ?></span>
                                <?php endif; ?>
                            </td>
                            <?php $judulRaw = trim((string) ($row['judul_kbli'] ?? '-')); ?>
                            <td class="<?= ($judulRaw !== '' && $judulRaw !== '-') ? 'text-start' : 'text-center'; ?> small">
                                <?php if ($judulRaw !== '' && $judulRaw !== '-'): ?>
                                    <div class="fw-semibold text-dark"><?= esc($judulRaw); ?></div>
                                    <?php if (!empty($row['sector_name']) && $row['sector_name'] !== '-'): ?>
                                        <div class="text-muted" style="font-size: 11px;"><?= esc($row['sector_name']); ?></div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted fw-semibold">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small"><?= esc($row['nama_pekerjaan'] ?? '-'); ?></td>
                            <td class="fw-bold text-success">
                                <?php
                                    $n = $row['nilai_proyek'] ?? '';
                                    $nClean = preg_replace('/[^0-9]/', '', $n);
                                    echo $nClean !== '' ? number_format((float) $nClean, 0, ',', '.') : esc($n ?: '-');
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const PENCARIAN_HIERARCHY = <?= json_encode($sbuHierarchy, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

    (function () {
        const sbuSelect   = document.getElementById('filterKategoriSbu');
        const subLabel    = document.getElementById('filterSubLabel');
        const kodeHidden  = document.getElementById('filterKodeHidden');
        const searchInput = document.getElementById('filterKodeSearch');
        const clearBtn    = document.getElementById('filterKodeClear');
        const listEl      = document.getElementById('filterKodeList');

        function escHtml(s) {
            return String(s ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function updateLabelAndPlaceholder(kat) {
            if (kat === 'Jasa Konstruksi') {
                subLabel.textContent = 'Sektor';
                searchInput.placeholder = 'Semua / Ketik sektor...';
                searchInput.disabled = false;
            } else if (kat === 'Non Jasa Konstruksi') {
                subLabel.textContent = 'Bidang / Layanan';
                searchInput.placeholder = 'Semua / Ketik bidang/layanan...';
                searchInput.disabled = false;
            } else {
                subLabel.textContent = 'Sektor / Bidang';
                searchInput.placeholder = 'Pilih Kategori SBU';
                searchInput.disabled = true;
                kodeHidden.value = '';
                searchInput.value = '';
                clearBtn.style.display = 'none';
                listEl.classList.remove('is-open');
            }
        }

        function findInitialLabel(code) {
            if (!code) return '';
            const allCats = ['Jasa Konstruksi', 'Non Jasa Konstruksi'];
            for (const c of allCats) {
                const sectors = PENCARIAN_HIERARCHY[c] || [];
                for (const sec of sectors) {
                    if (sec.code.toUpperCase() === code.toUpperCase()) {
                        return sec.name;
                    }
                    for (const it of (sec.items || [])) {
                        if (it.kode.toUpperCase() === code.toUpperCase()) {
                            return it.judul;
                        }
                    }
                }
            }
            return code;
        }

        function renderComboList(query = '') {
            const kat = sbuSelect.value;
            const cats = kat === 'Jasa Konstruksi'
                ? ['Jasa Konstruksi']
                : (kat === 'Non Jasa Konstruksi' ? ['Non Jasa Konstruksi'] : ['Jasa Konstruksi', 'Non Jasa Konstruksi']);
            const q = String(query || '').trim().toLowerCase();
            const curCode = kodeHidden.value;

            let html = '';
            let matches = 0;

            cats.forEach((catName) => {
                const sectors = PENCARIAN_HIERARCHY[catName] || [];
                const parentHint = (catName === 'Non Jasa Konstruksi') ? 'Semua bidang' : 'Semua sektor';

                sectors.forEach((sec) => {
                    const secMatch = !q || sec.name.toLowerCase().includes(q);
                    const subItems = sec.items || [];
                    const matchedSubs = secMatch
                        ? subItems
                        : subItems.filter(it => it.judul.toLowerCase().includes(q));

                    if (!secMatch && matchedSubs.length === 0) return;
                    matches++;

                    const isGrpSel = (curCode.toUpperCase() === sec.code.toUpperCase()) ? 'is-selected' : '';
                    html += `
                        <div class="pencarian-combo-group ${isGrpSel}" data-code="${escHtml(sec.code)}" data-label="${escHtml(sec.name)}">
                            <span>${escHtml(sec.name)}</span>
                            <span style="font-size:10px;font-weight:600;text-transform:none;color:#64748b;background:#fff;border:1px solid #e2e8f0;padding:1px 7px;border-radius:99px;">${parentHint}</span>
                        </div>
                    `;
                    matchedSubs.forEach((it) => {
                        const isOptSel = (curCode.toUpperCase() === it.kode.toUpperCase()) ? 'is-selected' : '';
                        html += `
                            <div class="pencarian-combo-opt ${isOptSel}" data-code="${escHtml(it.kode)}" data-label="${escHtml(it.judul)}">
                                ${escHtml(it.judul)}
                            </div>
                        `;
                    });
                });
            });

            if (matches === 0) {
                listEl.innerHTML = '<div class="pencarian-combo-empty">Tidak ada pilihan yang cocok.</div>';
                return;
            }

            listEl.innerHTML = html;
            listEl.querySelectorAll('[data-code]').forEach((el) => {
                el.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    kodeHidden.value = el.getAttribute('data-code') || '';
                    searchInput.value = el.getAttribute('data-label') || '';
                    clearBtn.style.display = kodeHidden.value ? 'inline-block' : 'none';
                    listEl.classList.remove('is-open');
                });
            });
        }

        // Init label & existing filter value
        updateLabelAndPlaceholder(sbuSelect.value);
        if (!searchInput.disabled && kodeHidden.value) {
            searchInput.value = findInitialLabel(kodeHidden.value);
            clearBtn.style.display = 'inline-block';
        }

        sbuSelect.addEventListener('change', () => {
            kodeHidden.value = '';
            searchInput.value = '';
            clearBtn.style.display = 'none';
            updateLabelAndPlaceholder(sbuSelect.value);
            if (!searchInput.disabled) {
                renderComboList('');
            }
        });

        searchInput.addEventListener('focus', () => {
            if (searchInput.disabled) return;
            renderComboList(searchInput.value);
            listEl.classList.add('is-open');
        });

        searchInput.addEventListener('input', () => {
            if (searchInput.disabled) return;
            kodeHidden.value = '';
            clearBtn.style.display = searchInput.value ? 'inline-block' : 'none';
            renderComboList(searchInput.value);
            listEl.classList.add('is-open');
        });

        searchInput.addEventListener('blur', () => {
            setTimeout(() => listEl.classList.remove('is-open'), 150);
        });

        clearBtn.addEventListener('click', () => {
            if (searchInput.disabled) return;
            kodeHidden.value = '';
            searchInput.value = '';
            clearBtn.style.display = 'none';
            renderComboList('');
        });
    })();
</script>

<?= $this->endSection() ?>
