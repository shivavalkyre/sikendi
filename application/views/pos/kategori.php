<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-kenda text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Manajemen Kategori Menu
                    </h5>
                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
                        <i class="fas fa-plus me-1"></i>Tambah Kategori
                    </button>
                </div>
                <div class="card-body">
                    <!-- Alert Notifikasi -->
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Tabel Kategori -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="tableKategori">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Jumlah Menu</th>
                                    <th>Tanggal Dibuat</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($kategori)): ?>
                                    <?php foreach ($kategori as $index => $kat): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="category-icon me-2">
                                                    <i class="fas fa-utensils text-kenda"></i>
                                                </div>
                                                <strong><?= $kat->nama_kategori ?></strong>
                                            </div>
                                        </td>
                                        <td>
                                            <?= $kat->deskripsi ?: '<span class="text-muted">-</span>' ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?= $this->Pos_model->get_jumlah_menu_by_kategori($kat->id_kategori) ?> Menu
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($kat->created_at)) ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" class="btn btn-outline-warning btn-edit" 
                                                        data-bs-toggle="modal" data-bs-target="#modalEditKategori"
                                                        data-id="<?= $kat->id_kategori ?>"
                                                        data-nama="<?= $kat->nama_kategori ?>"
                                                        data-deskripsi="<?= $kat->deskripsi ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-danger btn-hapus" 
                                                        data-id="<?= $kat->id_kategori ?>"
                                                        data-nama="<?= $kat->nama_kategori ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <p>Belum ada kategori menu</p>
                                                <button class="btn btn-kenda btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
                                                    <i class="fas fa-plus me-1"></i>Tambah Kategori Pertama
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
        </div>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-kenda text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2"></i>Tambah Kategori Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('tambah-kategori') ?>" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" 
                               placeholder="Contoh: Makanan Utama, Minuman, Snack" required>
                        <div class="form-text">Nama kategori akan ditampilkan di kasir dan menu</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                  placeholder="Deskripsi singkat tentang kategori ini..." 
                                  rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kenda">
                        <i class="fas fa-save me-2"></i>Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Kategori
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('pos/edit_kategori') ?>" method="POST">
                <input type="hidden" name="id_kategori" id="edit_id_kategori">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-2"></i>Update Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus Kategori -->
<div class="modal fade" id="modalHapusKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <h5>Hapus Kategori?</h5>
                    <p>Anda akan menghapus kategori: <strong id="hapus_nama_kategori"></strong></p>
                    <p class="text-danger small">
                        <i class="fas fa-info-circle me-1"></i>
                        Menu yang terkait dengan kategori ini tidak akan terhapus, tetapi kategori akan dikosongkan.
                    </p>
                </div>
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
/* Fix untuk modal yang tertutup navbar */
.modal {
    z-index: 1060 !important;
}

.modal-backdrop {
    z-index: 1050 !important;
}

.modal-dialog {
    z-index: 1060;
}

/* Tambahkan margin-top untuk modal jika navbar fixed */
@media (min-width: 576px) {
    .modal-dialog {
        margin-top: 3rem !important;
    }
}

/* Style kustom untuk kategori */
.category-icon {
    width: 36px;
    height: 36px;
    background: #f8f9fa;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bg-kenda {
    background-color: #dc3545 !important;
}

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

.text-kenda {
    color: #dc3545 !important;
}

.table-hover tbody tr:hover {
    background-color: rgba(220, 53, 69, 0.05);
}

.btn-group .btn {
    border-radius: 4px !important;
    margin: 0 2px;
}

/* Search box style */
.search-container {
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.25rem 0.75rem;
    border-radius: 0.375rem;
}

.search-container input {
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
}

.search-container input::placeholder {
    color: rgba(255, 255, 255, 0.7);
}

.search-container input:focus {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    color: white;
    box-shadow: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseUrl = '<?= site_url() ?>';
    
    // Edit Kategori - Fill modal data
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            const deskripsi = this.dataset.deskripsi;
            
            document.getElementById('edit_id_kategori').value = id;
            document.getElementById('edit_nama_kategori').value = nama;
            document.getElementById('edit_deskripsi').value = deskripsi;
        });
    });
    
    // Hapus Kategori - Confirmation
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            
            document.getElementById('hapus_nama_kategori').textContent = nama;
            document.getElementById('btnConfirmHapus').href = baseUrl + 'pos/hapus_kategori/' + id;
            
            const modalHapus = new bootstrap.Modal(document.getElementById('modalHapusKategori'));
            modalHapus.show();
        });
    });
    
    // Auto focus pada modal tambah
    const modalTambah = document.getElementById('modalTambahKategori');
    if (modalTambah) {
        modalTambah.addEventListener('shown.bs.modal', function() {
            document.getElementById('nama_kategori').focus();
        });
    }
    
    // Auto focus pada modal edit
    const modalEdit = document.getElementById('modalEditKategori');
    if (modalEdit) {
        modalEdit.addEventListener('shown.bs.modal', function() {
            document.getElementById('edit_nama_kategori').focus();
        });
    }
    
    // Validasi form
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const namaInput = this.querySelector('input[name="nama_kategori"]');
            if (namaInput && !namaInput.value.trim()) {
                e.preventDefault();
                alert('Nama kategori harus diisi!');
                namaInput.focus();
            }
        });
    });
    
    // Search functionality
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'form-control form-control-sm';
    searchInput.placeholder = 'Cari kategori...';
    searchInput.style.maxWidth = '250px';
    searchInput.style.background = 'rgba(255, 255, 255, 0.2)';
    searchInput.style.border = '1px solid rgba(255, 255, 255, 0.3)';
    searchInput.style.color = 'white';
    
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#tableKategori tbody tr');
        
        rows.forEach(row => {
            const namaKategori = row.cells[1].textContent.toLowerCase();
            if (namaKategori.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Add search box to card header
    const cardHeader = document.querySelector('.card-header');
    if (cardHeader) {
        const searchContainer = document.createElement('div');
        searchContainer.className = 'search-container';
        searchContainer.innerHTML = '<i class="fas fa-search text-white me-2"></i>';
        searchContainer.appendChild(searchInput);
        cardHeader.appendChild(searchContainer);
    }
    
    // Additional fix for modal positioning
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('show.bs.modal', function() {
            // Force modal to top
            this.style.zIndex = '1060';
        });
    });
});
</script>