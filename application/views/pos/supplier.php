<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="supplier-container">
    <!-- Header -->
    <div class="card">
        <div class="page-title">
            <i class="fas fa-truck"></i>
            Manajemen Supplier
        </div>
        <p class="text-muted">Kelola data supplier bahan baku</p>
    </div>

    <!-- Form Tambah/Edit Supplier -->
    <div class="card">
        <h4 class="mb-3" id="formTitle"><?= isset($edit_supplier) ? 'Edit Supplier' : 'Tambah Supplier Baru' ?></h4>
        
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

        <form action="<?= isset($edit_supplier) ? site_url('update-supplier/' . $edit_supplier->id_supplier) : site_url('tambah-supplier') ?>" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Nama Supplier *</label>
                        <input type="text" name="nama_supplier" class="form-control" required 
                               value="<?= isset($edit_supplier) ? $edit_supplier->nama_supplier : set_value('nama_supplier') ?>" 
                               placeholder="Nama perusahaan supplier">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Kontak Person</label>
                        <input type="text" name="kontak_person" class="form-control"
                               value="<?= isset($edit_supplier) ? $edit_supplier->kontak_person : set_value('kontak_person') ?>" 
                               placeholder="Nama kontak yang bisa dihubungi">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Telepon *</label>
                        <input type="text" name="telepon" class="form-control" required 
                               value="<?= isset($edit_supplier) ? $edit_supplier->telepon : set_value('telepon') ?>" 
                               placeholder="Nomor telepon supplier">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= isset($edit_supplier) ? $edit_supplier->email : set_value('email') ?>" 
                               placeholder="Alamat email supplier">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Lengkap *</label>
                <textarea name="alamat" class="form-control" rows="3" required 
                          placeholder="Alamat lengkap supplier"><?= isset($edit_supplier) ? $edit_supplier->alamat : set_value('alamat') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Kota</label>
                        <input type="text" name="kota" class="form-control"
                               value="<?= isset($edit_supplier) ? $edit_supplier->kota : set_value('kota') ?>" 
                               placeholder="Kota supplier">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="kode_pos" class="form-control"
                               value="<?= isset($edit_supplier) ? $edit_supplier->kode_pos : set_value('kode_pos') ?>" 
                               placeholder="Kode pos">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif" <?= (isset($edit_supplier) && $edit_supplier->status == 'aktif') ? 'selected' : set_select('status', 'aktif') ?>>Aktif</option>
                            <option value="nonaktif" <?= (isset($edit_supplier) && $edit_supplier->status == 'nonaktif') ? 'selected' : set_select('status', 'nonaktif') ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="2" 
                          placeholder="Informasi tambahan tentang supplier"><?= isset($edit_supplier) ? $edit_supplier->keterangan : set_value('keterangan') ?></textarea>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> <?= isset($edit_supplier) ? 'Update Supplier' : 'Simpan Supplier' ?>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="fas fa-undo"></i> Reset Form
                </button>
                <?php if (isset($edit_supplier)): ?>
                    <a href="<?= site_url('supplier') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Baru
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Daftar Supplier -->
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Daftar Supplier</h4>
            <div>
                <span class="badge bg-primary me-2">
                    Total: <?= count($supplier) ?> Supplier
                </span>
                <a href="<?= site_url('supplier') ?>" class="btn btn-primary">
                    <i class="fas fa-redo"></i> Refresh
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Kota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($supplier)): ?>
                        <?php foreach ($supplier as $index => $sup): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <div>
                                        <strong><?= $sup->nama_supplier ?></strong>
                                        <?php if ($sup->keterangan): ?>
                                            <small class="text-muted d-block"><?= $sup->keterangan ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?= $sup->kontak_person ?: '<span class="text-muted">-</span>' ?>
                                </td>
                                <td>
                                    <a href="tel:<?= $sup->telepon ?>" class="text-decoration-none">
                                        <i class="fas fa-phone"></i> <?= $sup->telepon ?>
                                    </a>
                                </td>
                                <td>
                                    <?php if ($sup->email): ?>
                                        <a href="mailto:<?= $sup->email ?>" class="text-decoration-none">
                                            <i class="fas fa-envelope"></i> <?= $sup->email ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $sup->kota ?: '<span class="text-muted">-</span>' ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $sup->status == 'aktif' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($sup->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?= site_url('edit-supplier/' . $sup->id_supplier) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSupplier(<?= $sup->id_supplier ?>, '<?= addslashes($sup->nama_supplier) ?>')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-truck fa-2x mb-2"></i>
                                <br>
                                Belum ada data supplier
                                <br>
                                <small class="text-muted">Tambahkan supplier pertama Anda menggunakan form di atas</small>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Delete Confirmation -->
<div class="modal fade" id="modalDeleteSupplier" tabindex="-1" aria-labelledby="modalDeleteSupplierLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDeleteSupplierLabel">Konfirmasi Hapus Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus supplier <strong id="deleteSupplierName"></strong>?</p>
                <p class="text-danger"><small>Data yang dihapus tidak dapat dikembalikan.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteSupplier">
                    <i class="fas fa-trash"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function deleteSupplier(id, name) {
    document.getElementById('deleteSupplierName').textContent = name;
    
    // Set delete confirmation action
    document.getElementById('confirmDeleteSupplier').onclick = function() {
        window.location.href = '<?= site_url("hapus-supplier/") ?>' + id;
    };
    
    // Show modal
    var modal = new bootstrap.Modal(document.getElementById('modalDeleteSupplier'));
    modal.show();
}

// Auto refresh setiap 60 detik untuk data real-time
setTimeout(() => {
    location.reload();
}, 60000);
</script>

<style>
.supplier-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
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

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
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
.bg-secondary { background: #6c757d !important; }
.bg-primary { background: #007bff !important; }

.text-muted { color: #6c757d !important; }
.text-decoration-none { text-decoration: none !important; }

.modal-content {
    border-radius: 10px;
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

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

.me-2 {
    margin-right: 0.5rem !important;
}

/* Responsive */
@media (max-width: 768px) {
    .supplier-container {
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
    
    .modal-dialog {
        margin: 10px;
    }
}
</style>