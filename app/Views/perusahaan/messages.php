<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 mt-2">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--inkindo-blue);">
            <i class="bi bi-envelope-paper-fill me-2"></i><?= esc($title); ?>
        </h3>
        <p class="text-muted small mb-0">
            Daftar pesan yang dikirim pengunjung melalui tombol <strong>Kontak Kami</strong> pada halaman profil perusahaan di Web Profile.
        </p>
    </div>
    <?php if (!empty($unreadCount)): ?>
        <span class="badge rounded-pill bg-primary px-3 py-2"><?= (int) $unreadCount; ?> Pesan Belum Dibaca</span>
    <?php endif; ?>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc((string) session()->getFlashdata('pesan')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-body p-4">
        <?php if (empty($messages)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                <h6 class="fw-bold text-dark">Belum Ada Pesan Masuk</h6>
                <p class="small mb-0">Pesan dari calon klien melalui tombol <strong>Kontak Kami</strong> di halaman perusahaan Anda akan tampil di sini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <?php if (!empty($isAdmin)): ?>
                                <th width="18%">Tujuan PT</th>
                            <?php endif; ?>
                            <th width="18%">Pengirim / PIC</th>
                            <th width="18%">Kontak</th>
                            <th>Pesan</th>
                            <th width="12%">Waktu</th>
                            <th width="10%" class="text-center">Status</th>
                            <th width="13%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $idx => $msg): ?>
                            <?php $mId = (int) $msg['id']; $isRead = (int) ($msg['is_read'] ?? 0) === 1; ?>
                            <tr class="<?= $isRead ? '' : 'table-primary bg-opacity-10 fw-semibold'; ?>">
                                <td><?= $idx + 1; ?></td>
                                <?php if (!empty($isAdmin)): ?>
                                    <td class="small"><?= esc($msg['nama_pt'] ?? '-'); ?></td>
                                <?php endif; ?>
                                <td>
                                    <div class="text-dark"><?= esc($msg['nama_pic']); ?></div>
                                    <small class="text-muted"><?= esc($msg['nama_perusahaan']); ?></small>
                                </td>
                                <td class="small">
                                    <div><i class="bi bi-envelope me-1 text-primary"></i><?= esc($msg['email_perusahaan']); ?></div>
                                    <div><i class="bi bi-telephone me-1 text-success"></i><?= esc($msg['no_telepon']); ?></div>
                                </td>
                                <td class="small" style="max-width: 260px;">
                                    <div class="text-truncate" style="max-width: 250px;"><?= esc($msg['pesan']); ?></div>
                                </td>
                                <td class="small text-muted"><?= !empty($msg['created_at']) ? date('d M Y H:i', strtotime((string) $msg['created_at'])) : '-'; ?></td>
                                <td class="text-center">
                                    <?php if ($isRead): ?>
                                        <span class="badge bg-light text-secondary border rounded-pill">Dibaca</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary rounded-pill">Baru</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" data-bs-toggle="modal" data-bs-target="#viewMsgModal<?= $mId; ?>">
                                            Baca
                                        </button>
                                        <a href="/perusahaan/messages/delete/<?= $mId; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2.5" onclick="return confirm('Hapus pesan ini?');">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php foreach ($messages as $msg): ?>
    <?php $mId = (int) $msg['id']; $isRead = (int) ($msg['is_read'] ?? 0) === 1; ?>
    <div class="modal fade" id="viewMsgModal<?= $mId; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-light border-bottom px-4 py-3">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Detail Pesan Masuk</h5>
                        <small class="text-muted">Dari <?= esc($msg['nama_pic']); ?> — <?= esc($msg['nama_perusahaan']); ?></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3 small">
                        <div><strong>Perusahaan Pengirim:</strong> <?= esc($msg['nama_perusahaan']); ?></div>
                        <div><strong>Nama PIC:</strong> <?= esc($msg['nama_pic']); ?></div>
                        <div><strong>Email:</strong> <?= esc($msg['email_perusahaan']); ?></div>
                        <div><strong>No. Telepon:</strong> <?= esc($msg['no_telepon']); ?></div>
                    </div>
                    <div class="p-3 rounded-3 border bg-light" style="white-space: pre-wrap; font-size: 14px;"><?= esc($msg['pesan']); ?></div>
                </div>
                <div class="modal-footer bg-light border-top px-4 py-3 d-flex justify-content-between">
                    <?php if (!$isRead): ?>
                        <form action="/perusahaan/messages/read/<?= $mId; ?>" method="post" class="m-0">
<?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
                                <i class="bi bi-check2-all me-1"></i> Tandai Sudah Dibaca
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="small text-muted"><i class="bi bi-check2-circle text-success me-1"></i> Sudah dibaca</span>
                    <?php endif; ?>
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?= $this->endSection() ?>
