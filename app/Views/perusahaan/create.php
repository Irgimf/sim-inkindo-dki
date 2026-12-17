<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center mt-3">
    <div class="col-md-9">
        <div class="card card-custom p-4">
            <h4 class="mb-4 fw-bold" style="color: var(--inkindo-blue);"><?= esc($title); ?></h4>
            <form action="/perusahaan/store" method="post" enctype="multipart/form-data">
<?= csrf_field() ?>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Nama PT <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="nama_pt" required placeholder="Contoh: PT. Inkindo">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Nama PJBU <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="nama_pjbu" required placeholder="Nama Penanggung Jawab Badan Usaha">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">No KTA / NPA <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="no_kta" required placeholder="Contoh: 14642/P/3046.DKI">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Status Keanggotaan</label>
                    <div class="col-sm-9">
                        <select class="form-select" name="status" required>
                            <option value="Penuh" selected>Penuh</option>
                            <option value="Biasa">Biasa</option>
                            <option value="Afiliasi">Afiliasi</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Kualifikasi <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <select class="form-select" name="kualifikasi" required>
                            <option value="">Pilih Kualifikasi</option>
                            <option value="Kecil">Kecil</option>
                            <option value="Menengah">Menengah</option>
                            <option value="Besar">Besar</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Wilayah DKI Jakarta</label>
                    <div class="col-sm-9">
                        <select class="form-select" name="wilayah" required>
                            <option value="Jakarta Selatan">Jakarta Selatan</option>
                            <option value="Jakarta Pusat">Jakarta Pusat</option>
                            <option value="Jakarta Barat">Jakarta Barat</option>
                            <option value="Jakarta Timur">Jakarta Timur</option>
                            <option value="Jakarta Utara">Jakarta Utara</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Alamat Domisili PT <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="alamat_pt" rows="2" required placeholder="Alamat domisili lengkap perusahaan"></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Alamat Surat-menyurat</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="alamat_surat" rows="2" placeholder="Kosongkan jika sama dengan alamat domisili"></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">No. Telepon &amp; Fax</label>
                    <div class="col-sm-5 mb-2 mb-sm-0">
                        <input type="text" class="form-control" name="telepon" placeholder="No. Telepon (Contoh: 021-7942940)">
                    </div>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="fax" placeholder="No. Fax">
                    </div>
                </div>
                <div class="mb-4 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Email &amp; Website</label>
                    <div class="col-sm-5 mb-2 mb-sm-0">
                        <input type="email" class="form-control" name="email" placeholder="email@perusahaan.co.id">
                    </div>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="website" placeholder="www.perusahaan.co.id">
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold mb-3" style="color: var(--inkindo-blue);"><i class="bi bi-globe2 me-1"></i> Data Halaman Profil Perusahaan (Web Publik)</h6>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Logo Perusahaan</label>
                    <div class="col-sm-9">
                        <input type="file" class="form-control" name="logo_file" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Deskripsi Perusahaan</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="deskripsi" rows="3" placeholder="Profil singkat perusahaan yang akan tampil di web publik..."></textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">PIC Perusahaan (Nama &amp; No WA)</label>
                    <div class="col-sm-5 mb-2 mb-sm-0">
                        <input type="text" class="form-control" name="nama_pic" placeholder="Nama PIC">
                    </div>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="no_pic" placeholder="No WA PIC (contoh: 0812...)">
                    </div>
                </div>
                <div class="mb-4 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Company Profile (PDF)</label>
                    <div class="col-sm-9">
                        <input type="file" class="form-control" name="company_profile_pdf_file" accept=".pdf,application/pdf">
                        <div class="form-text">Opsional. Format PDF, maks. 10 MB. Pengalaman perusahaan &amp; SBU dapat langsung dilengkapi setelah data tersimpan.</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-9 offset-sm-3">
                        <button type="submit" class="btn btn-inkindo px-4">Simpan Data</button>
                        <a href="/perusahaan" class="btn btn-secondary ms-2">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
