<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-utensils me-2"></i>Manajemen Menu Warung</h4>
    <button class="btn btn-kenda-red" data-bs-toggle="modal" data-bs-target="#tambahMenuModal">
        <i class="fas fa-plus me-2"></i>Tambah Menu
    </button>
</div>

<!-- Alert Notifikasi -->
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i><?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Card Data Menu -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Daftar Menu</h5>
        <div class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm" id="searchMenu" placeholder="Cari menu..." style="width: 200px;">
            <select class="form-select form-select-sm" id="filterKategori" style="width: 150px;">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategori as $kat): ?>
                    <option value="<?= $kat->id_kategori ?>"><?= $kat->nama_kategori ?></option>
                <?php endforeach; ?>
            </select>
            <select class="form-select form-select-sm" id="filterStatus" style="width: 150px;">
                <option value="">Semua Status</option>
                <option value="tersedia">Tersedia</option>
                <option value="menipis">Menipis</option>
                <option value="habis">Habis</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="tableMenu">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Kode</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga Pokok</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Status</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($menu)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($menu as $item): ?>
                            <?php 
                            $status_class = '';
                            $status_text = '';
                            if ($item->status == 'nonaktif') {
                                $status_class = 'bg-secondary';
                                $status_text = 'Nonaktif';
                            } elseif ($item->stok_tersedia <= 0) {
                                $status_class = 'bg-danger';
                                $status_text = 'Habis';
                            } elseif ($item->stok_tersedia <= $item->stok_minimal) {
                                $status_class = 'bg-warning';
                                $status_text = 'Menipis';
                            } else {
                                $status_class = 'bg-success';
                                $status_text = 'Tersedia';
                            }
                            ?>
                            <tr data-kategori="<?= $item->id_kategori ?>" data-status="<?= strtolower($status_text) ?>">
                                <td><?= $no++ ?></td>
                                <td>
                                    <span class="badge bg-dark"><?= $item->kode_menu ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if($item->foto): ?>
                                            <img src="<?= base_url('uploads/menu/'.$item->foto) ?>" class="rounded me-2 menu-img" alt="<?= $item->nama_menu ?>">
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center me-2 menu-img-placeholder">
                                                <i class="fas fa-utensils text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= $item->nama_menu ?></strong>
                                            <?php if($item->deskripsi): ?>
                                                <br><small class="text-muted"><?= character_limiter($item->deskripsi, 50) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= $item->nama_kategori ?></span>
                                </td>
                                <td>
                                    <span class="text-danger fw-bold">Rp <?= number_format($item->harga_pokok, 0, ',', '.') ?></span>
                                </td>
                                <td>
                                    <span class="text-success fw-bold">Rp <?= number_format($item->harga_jual, 0, ',', '.') ?></span>
                                </td>
                                <td>
                                    <span class="fw-bold"><?= $item->stok_tersedia ?></span>
                                    <?php if($item->stok_minimal > 0): ?>
                                        <br><small class="text-muted">Min: <?= $item->stok_minimal ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= $item->satuan ?></td>
                                <td>
                                    <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                    <br>
                                    <small class="text-muted"><?= $item->status ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-warning btn-edit" 
                                                data-bs-toggle="modal" data-bs-target="#editMenuModal"
                                                data-id="<?= $item->id_menu ?>"
                                                data-kode="<?= $item->kode_menu ?>"
                                                data-nama="<?= $item->nama_menu ?>"
                                                data-kategori="<?= $item->id_kategori ?>"
                                                data-harga-pokok="<?= $item->harga_pokok ?>"
                                                data-harga-jual="<?= $item->harga_jual ?>"
                                                data-stok="<?= $item->stok_tersedia ?>"
                                                data-min-stok="<?= $item->stok_minimal ?>"
                                                data-satuan="<?= $item->satuan ?>"
                                                data-deskripsi="<?= $item->deskripsi ?>"
                                                data-status="<?= $item->status ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-hapus" 
                                                data-id="<?= $item->id_menu ?>"
                                                data-nama="<?= $item->nama_menu ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-utensils fa-3x mb-3"></i>
                                    <p>Belum ada data menu</p>
                                    <button class="btn btn-kenda-red mt-2" data-bs-toggle="modal" data-bs-target="#tambahMenuModal">
                                        <i class="fas fa-plus me-2"></i>Tambah Menu Pertama
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="tambahMenuModal" tabindex="-1" aria-labelledby="tambahMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-kenda text-white">
                <h5 class="modal-title" id="tambahMenuModalLabel">
                    <i class="fas fa-plus me-2"></i>Tambah Menu Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('pos/tambah_menu') ?>" method="POST" enctype="multipart/form-data" id="formTambahMenu">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kode_menu" class="form-label">Kode Menu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kode_menu" name="kode_menu" 
                                       placeholder="Contoh: MKN001" required>
                                <div class="form-text">Kode menu harus unik</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_kategori" class="form-label">Kategori Menu <span class="text-danger">*</span></label>
                                <select class="form-select" id="id_kategori" name="id_kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($kategori as $kat): ?>
                                        <option value="<?= $kat->id_kategori ?>"><?= $kat->nama_kategori ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_menu" name="nama_menu" 
                               placeholder="Masukkan nama menu" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="harga_pokok" class="form-label">Harga Pokok <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="harga_pokok" name="harga_pokok" 
                                           min="0" step="100" placeholder="0" required>
                                </div>
                                <div class="form-text">Biaya bahan baku</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="harga_jual" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="harga_jual" name="harga_jual" 
                                           min="0" step="100" placeholder="0" required>
                                </div>
                                <div class="form-text text-danger" id="hargaWarning" style="display: none;">
                                    <i class="fas fa-exclamation-triangle"></i> Harga jual harus lebih besar dari harga pokok
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                <select class="form-select" id="satuan" name="satuan" required>
                                    <option value="">Pilih Satuan</option>
                                    <option value="porsi">Porsi</option>
                                    <option value="pack">Pack</option>
                                    <option value="gelas">Gelas</option>
                                    <option value="botol">Botol</option>
                                    <option value="mangkok">Mangkok</option>
                                    <option value="piring">Piring</option>
                                    <option value="cup">Cup</option>
                                    <option value="bungkus">Bungkus</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="stok_tersedia" class="form-label">Stok Tersedia</label>
                                <input type="number" class="form-control" id="stok_tersedia" name="stok_tersedia" 
                                       min="0" step="1" value="0">
                                <div class="form-text">Stok awal menu</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="stok_minimal" class="form-label">Minimal Stok</label>
                                <input type="number" class="form-control" id="stok_minimal" name="stok_minimal" 
                                       min="0" step="1" value="0">
                                <div class="form-text">Notifikasi ketika stok mencapai batas minimal</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Menu</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <div class="form-text">Format: JPG, PNG, GIF (Max 2MB)</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Menu</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                  placeholder="Deskripsi tentang menu ini..." rows="3"></textarea>
                    </div>

                    <!-- Komposisi Bahan Baku -->
                    <div class="mb-3">
                        <label class="form-label">Komposisi Bahan Baku (Opsional)</label>
                        <div id="komposisi-container">
                            <div class="komposisi-item row mb-2">
                                <div class="col-md-6">
                                    <select class="form-select bahan-select" name="bahan_baku[0][id_bahan]">
                                        <option value="">Pilih Bahan Baku</option>
                                        <?php if(!empty($bahan_baku)): ?>
                                            <?php foreach($bahan_baku as $bahan): ?>
                                                <option value="<?= $bahan->id_bahan ?>" data-satuan="<?= $bahan->satuan ?>">
                                                    <?= $bahan->nama_bahan ?> (Stok: <?= $bahan->stok ?> <?= $bahan->satuan ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" class="form-control" name="bahan_baku[0][jumlah]" 
                                           placeholder="Jumlah" step="0.01" min="0.01">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control satuan-field" 
                                           placeholder="Satuan" readonly>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-komposisi" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-kenda btn-sm mt-2" id="tambah-komposisi">
                            <i class="fas fa-plus me-1"></i>Tambah Bahan
                        </button>
                        <div class="form-text">Pilih bahan baku dan jumlah yang dibutuhkan untuk membuat menu ini</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kenda" id="btnSimpanMenu">
                        <i class="fas fa-save me-2"></i>Simpan Menu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Menu -->
<div class="modal fade" id="editMenuModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Menu
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('pos/edit_menu') ?>" method="POST" enctype="multipart/form-data" id="formEditMenu">
                <input type="hidden" name="id_menu" id="edit_id_menu">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_kode_menu" class="form-label">Kode Menu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_kode_menu" name="kode_menu" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_id_kategori" class="form-label">Kategori Menu <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_id_kategori" name="id_kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($kategori as $kat): ?>
                                        <option value="<?= $kat->id_kategori ?>"><?= $kat->nama_kategori ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_menu" name="nama_menu" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_harga_pokok" class="form-label">Harga Pokok <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="edit_harga_pokok" name="harga_pokok" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_harga_jual" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="edit_harga_jual" name="harga_jual" required>
                                </div>
                                <div class="form-text text-danger" id="editHargaWarning" style="display: none;">
                                    <i class="fas fa-exclamation-triangle"></i> Harga jual harus lebih besar dari harga pokok
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_satuan" name="satuan" required>
                                    <option value="">Pilih Satuan</option>
                                    <option value="porsi">Porsi</option>
                                    <option value="pack">Pack</option>
                                    <option value="gelas">Gelas</option>
                                    <option value="botol">Botol</option>
                                    <option value="mangkok">Mangkok</option>
                                    <option value="piring">Piring</option>
                                    <option value="cup">Cup</option>
                                    <option value="bungkus">Bungkus</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_stok_tersedia" class="form-label">Stok Tersedia</label>
                                <input type="number" class="form-control" id="edit_stok_tersedia" name="stok_tersedia">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_stok_minimal" class="form-label">Minimal Stok</label>
                                <input type="number" class="form-control" id="edit_stok_minimal" name="stok_minimal">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Status</label>
                                <select class="form-select" id="edit_status" name="status">
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_deskripsi" class="form-label">Deskripsi Menu</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="edit_foto" class="form-label">Foto Menu</label>
                        <input type="file" class="form-control" id="edit_foto" name="foto" accept="image/*">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah foto</div>
                        <div id="currentFoto" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning" id="btnUpdateMenu">
                        <i class="fas fa-save me-2"></i>Update Menu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus Menu -->
<div class="modal fade" id="hapusMenuModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <h5>Hapus Menu?</h5>
                <p>Anda akan menghapus menu: <strong id="hapus_nama_menu"></strong></p>
                <p class="text-danger small">
                    <i class="fas fa-info-circle me-1"></i>
                    Menu akan dinonaktifkan dan tidak muncul di kasir, tetapi data historis tetap tersimpan.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" class="btn btn-danger" id="btnConfirmHapus">
                    <i class="fas fa-trash me-2"></i>Ya, Hapus
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* PERBAIKAN UTAMA UNTUK MODAL - Z-INDEX TINGGI */
.modal {
    z-index: 9999 !important; /* LEBIH TINGGI DARI NAVBAR */
}

.modal-backdrop {
    z-index: 9998 !important;
}

/* Pastikan modal dialog dan content juga tinggi */
.modal-dialog {
    z-index: 10000 !important;
}

.modal-content {
    z-index: 10001 !important;
    border-radius: 10px;
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.bg-kenda { background-color: #dc3545 !important; }
.btn-kenda { 
    background-color: #dc3545; 
    border-color: #dc3545; 
    color: white; 
}
.btn-kenda:hover { 
    background-color: #c82333; 
    border-color: #bd2130; 
    color: white; 
}
.btn-kenda-red { 
    background-color: #dc3545; 
    border-color: #dc3545; 
    color: white; 
}
.btn-outline-kenda { 
    border-color: #dc3545; 
    color: #dc3545; 
}
.btn-outline-kenda:hover { 
    background-color: #dc3545; 
    color: white; 
}

.menu-img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 4px;
}

.menu-img-placeholder {
    width: 40px;
    height: 40px;
    border-radius: 4px;
}

.komposisi-item {
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 10px;
    background-color: #f8f9fa;
    margin-bottom: 10px;
}

.komposisi-item:last-child {
    margin-bottom: 0;
}

.table-hover tbody tr:hover {
    background-color: rgba(220, 53, 69, 0.05);
}

.btn-group .btn {
    border-radius: 4px;
    margin: 0 1px;
}

/* PERBAIKAN RESPONSIVE UNTUK MODAL */
@media (max-width: 768px) {
    .modal-dialog {
        margin: 20px auto;
        max-width: 95%;
    }
    
    /* Pastikan modal tidak tertutup navbar di mobile */
    .modal {
        padding-top: 60px !important; /* Beri jarak dari navbar */
    }
}

/* Tambahan untuk memastikan modal selalu visible dan di atas semua elemen */
.modal.fade.show {
    display: block !important;
    background-color: rgba(0, 0, 0, 0.5);
    padding-left: 0 !important;
}

.modal-backdrop.fade.show {
    opacity: 0.5;
    z-index: 9998 !important;
}

/* Responsive tambahan */
@media (max-width: 480px) {
    .card-header .d-flex {
        flex-direction: column;
        gap: 10px !important;
    }
    
    .card-header .d-flex input,
    .card-header .d-flex select {
        width: 100% !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseUrl = '<?= site_url() ?>';
    let komposisiCount = 1;

    // ========== PERBAIKAN MODAL HANDLER ==========
    
    // Fungsi untuk handle modal dengan z-index management yang lebih baik
    function initModalHandlers() {
        // Pastikan modal selalu di atas
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('show.bs.modal', function () {
                // Set z-index sangat tinggi
                this.style.zIndex = '9999';
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => {
                    backdrop.style.zIndex = '9998';
                });
                
                // Tambahkan class untuk memastikan posisi
                document.body.classList.add('modal-open');
            });
            
            modal.addEventListener('hidden.bs.modal', function () {
                document.body.classList.remove('modal-open');
            });
        });
    }

    // Panggil init modal handlers
    initModalHandlers();

    // ========== TAMBAH MENU ==========
    
    // Auto focus pada modal tambah
    const tambahModal = document.getElementById('tambahMenuModal');
    if (tambahModal) {
        tambahModal.addEventListener('shown.bs.modal', function() {
            document.getElementById('nama_menu').focus();
        });
    }

    // Generate kode menu otomatis
    document.getElementById('id_kategori').addEventListener('change', function() {
        const kodeInput = document.getElementById('kode_menu');
        if (!kodeInput.value) {
            const kategori = this.options[this.selectedIndex].text;
            let prefix = 'MKN'; // Default Makanan
            
            if (kategori.includes('Minuman')) prefix = 'MNM';
            if (kategori.includes('Snack') || kategori.includes('Cemilan')) prefix = 'SNK';
            if (kategori.includes('Dessert') || kategori.includes('Pencuci')) prefix = 'DSR';
            if (kategori.includes('Lainnya')) prefix = 'LNY';
            
            // Generate angka acak
            const random = Math.floor(100 + Math.random() * 900);
            kodeInput.value = prefix + random;
        }
    });

    // Validasi harga jual vs harga pokok
    function validateHarga() {
        const hargaPokok = parseInt(document.getElementById('harga_pokok').value) || 0;
        const hargaJual = parseInt(document.getElementById('harga_jual').value) || 0;
        const warning = document.getElementById('hargaWarning');
        
        if (hargaJual > 0 && hargaJual <= hargaPokok) {
            warning.style.display = 'block';
            return false;
        } else {
            warning.style.display = 'none';
            return true;
        }
    }

    document.getElementById('harga_pokok').addEventListener('input', validateHarga);
    document.getElementById('harga_jual').addEventListener('input', validateHarga);

    // Validasi form tambah menu
    document.getElementById('formTambahMenu').addEventListener('submit', function(e) {
        if (!validateHarga()) {
            e.preventDefault();
            alert('Harga jual harus lebih besar dari harga pokok!');
            document.getElementById('harga_jual').focus();
            return;
        }
        
        // Tampilkan loading
        const btn = document.getElementById('btnSimpanMenu');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        btn.disabled = true;
    });

    // ========== KOMPOSISI BAHAN BAKU ==========
    
    document.getElementById('tambah-komposisi').addEventListener('click', function() {
        const container = document.getElementById('komposisi-container');
        const newItem = document.createElement('div');
        newItem.className = 'komposisi-item row mb-2';
        newItem.innerHTML = `
            <div class="col-md-6">
                <select class="form-select bahan-select" name="bahan_baku[${komposisiCount}][id_bahan]">
                    <option value="">Pilih Bahan Baku</option>
                    <?php if(!empty($bahan_baku)): ?>
                        <?php foreach($bahan_baku as $bahan): ?>
                            <option value="<?= $bahan->id_bahan ?>" data-satuan="<?= $bahan->satuan ?>">
                                <?= $bahan->nama_bahan ?> (Stok: <?= $bahan->stok ?> <?= $bahan->satuan ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control" name="bahan_baku[${komposisiCount}][jumlah]" 
                       placeholder="Jumlah" step="0.01" min="0.01">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control satuan-field" placeholder="Satuan" readonly>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm remove-komposisi">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        container.appendChild(newItem);
        komposisiCount++;

        // Enable remove button untuk semua item
        document.querySelectorAll('.remove-komposisi').forEach(btn => {
            btn.disabled = false;
        });
    });

    // Event delegation untuk komposisi
    document.getElementById('komposisi-container').addEventListener('change', function(e) {
        if (e.target.classList.contains('bahan-select')) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const satuan = selectedOption.dataset.satuan || '';
            const satuanField = e.target.closest('.komposisi-item').querySelector('.satuan-field');
            satuanField.value = satuan;
        }
    });

    document.getElementById('komposisi-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-komposisi') || e.target.closest('.remove-komposisi')) {
            const btn = e.target.classList.contains('remove-komposisi') ? e.target : e.target.closest('.remove-komposisi');
            const items = document.querySelectorAll('.komposisi-item');
            
            if (items.length > 1) {
                btn.closest('.komposisi-item').remove();
                komposisiCount--;
            }
            
            // Disable remove button jika hanya tersisa 1 item
            if (document.querySelectorAll('.komposisi-item').length === 1) {
                document.querySelector('.remove-komposisi').disabled = true;
            }
        }
    });

    // ========== EDIT MENU ==========
    
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            const data = this.dataset;
            
            // Isi form edit dengan data
            document.getElementById('edit_id_menu').value = data.id;
            document.getElementById('edit_kode_menu').value = data.kode;
            document.getElementById('edit_nama_menu').value = data.nama;
            document.getElementById('edit_id_kategori').value = data.kategori;
            document.getElementById('edit_harga_pokok').value = data.hargaPokok;
            document.getElementById('edit_harga_jual').value = data.hargaJual;
            document.getElementById('edit_stok_tersedia').value = data.stok;
            document.getElementById('edit_stok_minimal').value = data.minStok;
            document.getElementById('edit_satuan').value = data.satuan;
            document.getElementById('edit_deskripsi').value = data.deskripsi;
            document.getElementById('edit_status').value = data.status;
            
            // Set action form edit
            document.getElementById('formEditMenu').action = baseUrl + 'pos/edit_menu/' + data.id;
        });
    });

    // Validasi harga untuk edit
    function validateEditHarga() {
        const hargaPokok = parseInt(document.getElementById('edit_harga_pokok').value) || 0;
        const hargaJual = parseInt(document.getElementById('edit_harga_jual').value) || 0;
        const warning = document.getElementById('editHargaWarning');
        
        if (hargaJual > 0 && hargaJual <= hargaPokok) {
            warning.style.display = 'block';
            return false;
        } else {
            warning.style.display = 'none';
            return true;
        }
    }

    document.getElementById('edit_harga_pokok').addEventListener('input', validateEditHarga);
    document.getElementById('edit_harga_jual').addEventListener('input', validateEditHarga);

    document.getElementById('formEditMenu').addEventListener('submit', function(e) {
        if (!validateEditHarga()) {
            e.preventDefault();
            alert('Harga jual harus lebih besar dari harga pokok!');
            document.getElementById('edit_harga_jual').focus();
            return;
        }
        
        // Tampilkan loading
        const btn = document.getElementById('btnUpdateMenu');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memperbarui...';
        btn.disabled = true;
    });

    // ========== HAPUS MENU ==========
    
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            
            document.getElementById('hapus_nama_menu').textContent = nama;
            document.getElementById('btnConfirmHapus').href = baseUrl + 'pos/hapus_menu/' + id;
            
            new bootstrap.Modal(document.getElementById('hapusMenuModal')).show();
        });
    });

    // ========== FILTER DAN PENCARIAN ==========
    
    const searchInput = document.getElementById('searchMenu');
    const filterKategori = document.getElementById('filterKategori');
    const filterStatus = document.getElementById('filterStatus');

    [searchInput, filterKategori, filterStatus].forEach(element => {
        element.addEventListener('input', filterTable);
    });

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const kategoriValue = filterKategori.value;
        const statusValue = filterStatus.value;

        document.querySelectorAll('#tableMenu tbody tr').forEach(row => {
            const namaMenu = row.cells[2].textContent.toLowerCase();
            const kategori = row.dataset.kategori;
            const status = row.dataset.status;

            const matchSearch = namaMenu.includes(searchTerm);
            const matchKategori = !kategoriValue || kategori === kategoriValue;
            const matchStatus = !statusValue || status === statusValue;

            row.style.display = (matchSearch && matchKategori && matchStatus) ? '' : 'none';
        });
    }

    // Reset form ketika modal tambah ditutup
    tambahModal.addEventListener('hidden.bs.modal', function() {
        document.getElementById('formTambahMenu').reset();
        document.getElementById('hargaWarning').style.display = 'none';
        
        // Reset komposisi ke 1 item
        const container = document.getElementById('komposisi-container');
        container.innerHTML = `
            <div class="komposisi-item row mb-2">
                <div class="col-md-6">
                    <select class="form-select bahan-select" name="bahan_baku[0][id_bahan]">
                        <option value="">Pilih Bahan Baku</option>
                        <?php if(!empty($bahan_baku)): ?>
                            <?php foreach($bahan_baku as $bahan): ?>
                                <option value="<?= $bahan->id_bahan ?>" data-satuan="<?= $bahan->satuan ?>">
                                    <?= $bahan->nama_bahan ?> (Stok: <?= $bahan->stok ?> <?= $bahan->satuan ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" class="form-control" name="bahan_baku[0][jumlah]" 
                           placeholder="Jumlah" step="0.01" min="0.01">
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control satuan-field" placeholder="Satuan" readonly>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-komposisi" disabled>
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        komposisiCount = 1;
    });
});
</script>