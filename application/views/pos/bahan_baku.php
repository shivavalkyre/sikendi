<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="bahan-baku-container">
    <!-- Header -->
    <div class="card">
        <div class="page-title">
            <i class="fas fa-box"></i>
            Manajemen Bahan Baku
        </div>
        <p class="text-muted">Kelola bahan baku untuk produksi menu</p>
    </div>

    <!-- Form Tambah/Edit Bahan Baku -->
    <div class="card">
        <h4 class="mb-3"><?= isset($edit_mode) ? 'Edit' : 'Tambah' ?> Bahan Baku</h4>
        
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- PERBAIKAN: Gunakan URL yang benar -->
        <form action="<?= isset($edit_mode) ? site_url('pos/update_bahan_baku') : site_url('pos/tambah_bahan_baku') ?>" method="POST">
            <?php if (isset($edit_mode)): ?>
                <input type="hidden" name="id_bahan" value="<?= $bahan_edit->id_bahan ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Nama Bahan *</label>
                        <input type="text" name="nama_bahan" class="form-control" required 
                               value="<?= isset($edit_mode) ? $bahan_edit->nama_bahan : set_value('nama_bahan') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="">Pilih Kategori</option>
                            <option value="daging" <?= set_select('kategori', 'daging', isset($edit_mode) && $bahan_edit->kategori == 'daging') ?>>Daging</option>
                            <option value="sayuran" <?= set_select('kategori', 'sayuran', isset($edit_mode) && $bahan_edit->kategori == 'sayuran') ?>>Sayuran</option>
                            <option value="bumbu" <?= set_select('kategori', 'bumbu', isset($edit_mode) && $bahan_edit->kategori == 'bumbu') ?>>Bumbu</option>
                            <option value="minuman" <?= set_select('kategori', 'minuman', isset($edit_mode) && $bahan_edit->kategori == 'minuman') ?>>Minuman</option>
                            <option value="lainnya" <?= set_select('kategori', 'lainnya', isset($edit_mode) && $bahan_edit->kategori == 'lainnya') ?>>Lainnya</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Stok Awal *</label>
                        <input type="number" name="stok" class="form-control" step="0.01" required 
                               value="<?= isset($edit_mode) ? $bahan_edit->stok : set_value('stok', 0) ?>" <?= isset($edit_mode) ? 'readonly' : '' ?>>
                        <?php if (isset($edit_mode)): ?>
                            <small class="text-muted">Stok tidak dapat diubah. Gunakan fitur Update Stok untuk mengubah jumlah stok.</small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Stok Minimal *</label>
                        <input type="number" name="stok_minimal" class="form-control" step="0.01" required 
                               value="<?= isset($edit_mode) ? $bahan_edit->stok_minimal : set_value('stok_minimal', 0) ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Satuan *</label>
                        <input type="text" name="satuan" class="form-control" required 
                               value="<?= isset($edit_mode) ? $bahan_edit->satuan : set_value('satuan') ?>" placeholder="kg, liter, pcs, etc">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" step="0.01"
                               value="<?= isset($edit_mode) ? $bahan_edit->harga_beli : set_value('harga_beli', 0) ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Supplier</label>
                        <select name="id_supplier" class="form-control">
                            <option value="">Pilih Supplier</option>
                            <?php foreach ($supplier as $sup): ?>
                                <option value="<?= $sup->id_supplier ?>" <?= set_select('id_supplier', $sup->id_supplier, isset($edit_mode) && $bahan_edit->id_supplier == $sup->id_supplier) ?>>
                                    <?= $sup->nama_supplier ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"><?= isset($edit_mode) ? $bahan_edit->keterangan : set_value('keterangan') ?></textarea>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> <?= isset($edit_mode) ? 'Update' : 'Simpan' ?> Bahan Baku
                </button>
                <a href="<?= site_url('pos/bahan_baku') ?>" class="btn btn-primary">
                    <i class="fas fa-sync"></i> Refresh Data
                </a>
                <?php if (isset($edit_mode)): ?>
                    <a href="<?= site_url('pos/bahan_baku') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Daftar Bahan Baku -->
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Daftar Bahan Baku</h4>
            <div>
                <a href="<?= site_url('pos/stok_bahan') ?>" class="btn btn-info">
                    <i class="fas fa-chart-bar"></i> Lihat Stok
                </a>
                <a href="<?= site_url('pos/bahan_baku') ?>" class="btn btn-primary">
                    <i class="fas fa-redo"></i> Refresh
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Bahan</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Harga Beli</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($bahan_baku)): ?>
                        <?php foreach ($bahan_baku as $bahan): ?>
                            <?php
                            // Tentukan status stok
                            $status = 'aman';
                            $status_class = 'success';
                            if ($bahan->stok <= 0) {
                                $status = 'habis';
                                $status_class = 'danger';
                            } elseif ($bahan->stok <= $bahan->stok_minimal) {
                                $status = 'menipis';
                                $status_class = 'warning';
                            }
                            ?>
                            <tr>
                                <td><strong><?= $bahan->kode_bahan ?></strong></td>
                                <td><?= $bahan->nama_bahan ?></td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?= ucfirst($bahan->kategori ?: 'lainnya') ?>
                                    </span>
                                </td>
                                <td>
                                    <div>
                                        <strong><?= number_format($bahan->stok, 2) ?></strong>
                                        <small class="text-muted d-block">Min: <?= number_format($bahan->stok_minimal, 2) ?></small>
                                    </div>
                                </td>
                                <td><?= $bahan->satuan ?></td>
                                <td>Rp <?= number_format($bahan->harga_beli, 0, ',', '.') ?></td>
                                <td>
                                    <?= $bahan->nama_supplier ?: '<span class="text-muted">-</span>' ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $status_class ?>">
                                        <?= ucfirst($status) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?= site_url('pos/edit_bahan_baku/' . $bahan->id_bahan) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button class="btn btn-sm btn-outline-info" onclick="updateStok(<?= $bahan->id_bahan ?>, '<?= $bahan->nama_bahan ?>')">
                                            <i class="fas fa-plus-minus"></i> Stok
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="hapusBahan(<?= $bahan->id_bahan ?>, '<?= $bahan->nama_bahan ?>')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-box-open fa-2x mb-2"></i>
                                <br>
                                Belum ada data bahan baku
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Update Stok -->
<div class="modal fade" id="modalUpdateStok" tabindex="-1" aria-labelledby="modalUpdateStokLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUpdateStokLabel">Update Stok Bahan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formUpdateStok">
                    <input type="hidden" id="update_id_bahan" name="id_bahan">
                    <div class="mb-3">
                        <label class="form-label">Nama Bahan</label>
                        <input type="text" id="update_nama_bahan" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="tipe" class="form-control" required>
                            <option value="masuk">Stok Masuk</option>
                            <option value="keluar">Stok Keluar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" step="0.01" min="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Restok dari supplier, digunakan untuk produksi, dll."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="prosesUpdateStok()">
                    <i class="fas fa-save"></i> Update Stok
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hapus Bahan Baku -->
<div class="modal fade" id="modalHapusBahan" tabindex="-1" aria-labelledby="modalHapusBahanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHapusBahanLabel">Hapus Bahan Baku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus bahan baku <strong id="hapus_nama_bahan"></strong>?</p>
                <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan. Semua data terkait bahan baku ini akan dihapus.</small></p>
                <form id="formHapusBahan">
                    <input type="hidden" id="hapus_id_bahan" name="id_bahan">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="prosesHapusBahan()">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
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

// Panggil init ketika document ready
document.addEventListener('DOMContentLoaded', function() {
    initModalHandlers();
});

function updateStok(id, nama) {
    // Reset form
    document.getElementById('formUpdateStok').reset();
    
    // Set values
    document.getElementById('update_id_bahan').value = id;
    document.getElementById('update_nama_bahan').value = nama;
    
    // Show modal
    var modalElement = document.getElementById('modalUpdateStok');
    var modal = new bootstrap.Modal(modalElement);
    modal.show();
    
    // Force z-index dan posisi
    setTimeout(() => {
        modalElement.style.zIndex = '9999';
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => {
            backdrop.style.zIndex = '9998';
            backdrop.classList.add('show');
        });
    }, 10);
}

function hapusBahan(id, nama) {
    // Set values
    document.getElementById('hapus_id_bahan').value = id;
    document.getElementById('hapus_nama_bahan').textContent = nama;
    
    // Show modal
    var modalElement = document.getElementById('modalHapusBahan');
    var modal = new bootstrap.Modal(modalElement);
    modal.show();
    
    // Force z-index
    setTimeout(() => {
        modalElement.style.zIndex = '9999';
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => {
            backdrop.style.zIndex = '9998';
        });
    }, 10);
}

// PERBAIKAN: Handle form submission untuk update stok
function prosesUpdateStok() {
    const formData = new FormData(document.getElementById('formUpdateStok'));
    
    // Show loading
    const submitBtn = document.querySelector('#modalUpdateStok .btn-primary');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    submitBtn.disabled = true;
    
    // PERBAIKAN: Gunakan URL yang benar
    fetch('<?= site_url("pos/update_stok_bahan") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            showAlert('Stok berhasil diupdate!', 'success');
            
            // Hide modal
            var modal = bootstrap.Modal.getInstance(document.getElementById('modalUpdateStok'));
            modal.hide();
            
            // Reload page after short delay
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showAlert('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Terjadi kesalahan saat update stok', 'error');
    })
    .finally(() => {
        // Restore button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function prosesHapusBahan() {
    const formData = new FormData(document.getElementById('formHapusBahan'));
    
    // Show loading
    const submitBtn = document.querySelector('#modalHapusBahan .btn-danger');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    submitBtn.disabled = true;
    
    // Gunakan URL yang benar sesuai routes
    fetch('<?= site_url("pos/hapus_bahan_baku") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            // Show success message
            showAlert('Bahan baku berhasil dihapus!', 'success');
            
            // Hide modal
            var modal = bootstrap.Modal.getInstance(document.getElementById('modalHapusBahan'));
            modal.hide();
            
            // Reload page after short delay
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showAlert('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Terjadi kesalahan saat menghapus bahan baku', 'error');
    })
    .finally(() => {
        // Restore button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// Fungsi untuk menampilkan alert
function showAlert(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert ${alertClass} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.querySelector('.bahan-baku-container').insertBefore(alertDiv, document.querySelector('.card'));
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentElement) {
            alertDiv.remove();
        }
    }, 5000);
}

// Handle form submission with Enter key
document.getElementById('formUpdateStok').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        prosesUpdateStok();
    }
});

// Auto refresh setiap 30 detik untuk data real-time
setTimeout(() => {
    location.reload();
}, 30000);
</script>

<style>
.bahan-baku-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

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

/* PERBAIKAN UNTUK DROPDOWN */
.dropdown-menu {
    z-index: 9999 !important;
}

.card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border: 1px solid #e9ecef;
}

.page-title {
    font-size: 1.8rem;
    font-weight: bold;
    color: #343a40;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
    font-size: 0.9rem;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn-primary:hover {
    background: #0056b3;
    transform: translateY(-1px);
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #1e7e34;
    transform: translateY(-1px);
}

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn-info:hover {
    background: #138496;
    transform: translateY(-1px);
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background: #e0a800;
    transform: translateY(-1px);
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-1px);
}

.btn-outline-warning {
    border: 1px solid #ffc107;
    color: #ffc107;
    background: transparent;
}

.btn-outline-warning:hover {
    background: #ffc107;
    color: #212529;
    transform: translateY(-1px);
}

.btn-outline-info {
    border: 1px solid #17a2b8;
    color: #17a2b8;
    background: transparent;
}

.btn-outline-info:hover {
    background: #17a2b8;
    color: white;
    transform: translateY(-1px);
}

.btn-outline-danger {
    border: 1px solid #dc3545;
    color: #dc3545;
    background: transparent;
}

.btn-outline-danger:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-1px);
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
}

.table th {
    background: #f8f9fa;
    padding: 12px 15px;
    text-align: left;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #e9ecef;
}

.table td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.table-responsive {
    border-radius: 8px;
    overflow: hidden;
}

.form-group {
    margin-bottom: 1rem;
}

.mb-3 {
    margin-bottom: 1rem !important;
}

.form-label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #495057;
}

.form-control {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
}

.form-control:read-only {
    background-color: #f8f9fa;
    opacity: 1;
}

.alert {
    padding: 10px 15px;
    border-radius: 4px;
    margin-bottom: 15px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.badge {
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}

.bg-success { background: #28a745 !important; }
.bg-warning { background: #ffc107 !important; color: #212529 !important; }
.bg-danger { background: #dc3545 !important; }
.bg-secondary { background: #6c757d !important; }

.text-muted { color: #6c757d !important; }

.modal-header {
    border-bottom: 1px solid #e9ecef;
    padding: 15px 20px;
    background: #f8f9fa;
    border-radius: 10px 10px 0 0;
}

.modal-footer {
    border-top: 1px solid #e9ecef;
    padding: 15px 20px;
    border-radius: 0 0 10px 10px;
}

.modal-title {
    font-weight: 600;
    color: #343a40;
}

.btn-close:focus {
    box-shadow: none;
}

.d-block {
    display: block !important;
}

.btn-group {
    display: flex;
    gap: 5px;
}

.btn-group .btn {
    padding: 6px 12px;
    font-size: 0.8rem;
}

/* PERBAIKAN RESPONSIVE UNTUK MODAL */
@media (max-width: 768px) {
    .bahan-baku-container {
        padding: 10px;
    }
    
    .card {
        padding: 15px;
    }
    
    .table-responsive {
        font-size: 0.85rem;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        font-size: 0.75rem;
        padding: 4px 8px;
    }
    
    /* Perbaikan modal di mobile */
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
    .bahan-baku-container {
        padding: 5px;
    }
    
    .card {
        padding: 10px;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .btn {
        padding: 6px 12px;
        font-size: 0.8rem;
    }
    
    .table th,
    .table td {
        padding: 8px 10px;
        font-size: 0.8rem;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        width: 100%;
        justify-content: center;
        margin-bottom: 5px;
    }
}
</style>