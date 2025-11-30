<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Kategori & Menu -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-kenda-red text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Kategori Menu
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="javascript:void(0)" class="list-group-item list-group-item-action active kategori-item" data-kategori="all">
                            <i class="fas fa-th-large me-2"></i>Semua Menu
                        </a>
                        <?php foreach ($kategori as $kat): ?>
                        <a href="javascript:void(0)" class="list-group-item list-group-item-action kategori-item" data-kategori="<?= $kat->id_kategori ?>">
                            <i class="fas fa-utensils me-2"></i><?= $kat->nama_kategori ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Pencarian Menu -->
            <div class="card mt-3">
                <div class="card-body">
                    <div class="input-group">
                        <input type="text" class="form-control" id="searchMenu" placeholder="Cari menu...">
                        <button class="btn btn-kenda" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- List Pending Transaksi -->
            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Pending Transaksi
                        <span class="badge bg-danger float-end" id="pending-count"><?= count($pending_list) ?></span>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush" id="pending-list-container" style="max-height: 400px; overflow-y: auto;">
                        <?php if(empty($pending_list)): ?>
                        <div class="text-center py-3 text-muted">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <p class="mb-0">Tidak ada pending</p>
                        </div>
                        <?php else: ?>
                            <?php foreach($pending_list as $pending): 
                                $items = json_decode($pending->keranjang_data);
                                $total_items = 0;
                                foreach($items as $item) {
                                    $total_items += $item->jumlah;
                                }
                            ?>
                            <div class="list-group-item pending-item" data-id="<?= $pending->id_pending ?>">
                                <div class="d-flex w-100 justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1"><?= $pending->no_pending ?></h6>
                                        <p class="mb-1 small">
                                            <span class="badge bg-primary"><?= $total_items ?> items</span>
                                            <span class="text-success fw-bold">Rp <?= number_format($pending->total_harga, 0, ',', '.') ?></span>
                                        </p>
                                        <small class="text-muted">
                                            <?= date('H:i', strtotime($pending->created_at)) ?>
                                            <?php if($pending->catatan): ?>
                                            • <?= $pending->catatan ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-sm btn-success btn-load-pending" data-id="<?= $pending->id_pending ?>" title="Load ke Keranjang">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger btn-delete-pending" data-id="<?= $pending->id_pending ?>" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Area Menu -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-kenda text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-utensils me-2"></i>Daftar Menu
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row" id="menu-container">
                        <?php foreach ($menu as $item): ?>
                        <div class="col-md-6 col-lg-4 mb-3 menu-item" data-kategori="<?= $item->id_kategori ?>" data-nama="<?= strtolower($item->nama_menu) ?>">
                            <div class="card menu-card h-100" data-id="<?= $item->id_menu ?>" data-nama="<?= $item->nama_menu ?>" data-harga="<?= $item->harga_jual ?>" data-stok="<?= $item->stok_tersedia ?>">
                                <?php if($item->foto): ?>
                                <img src="<?= base_url('uploads/menu/'.$item->foto) ?>" class="card-img-top menu-img" alt="<?= $item->nama_menu ?>" style="height: 120px; object-fit: cover;">
                                <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 120px;">
                                    <i class="fas fa-utensils fa-3x text-muted"></i>
                                </div>
                                <?php endif; ?>
                                <div class="card-body p-2">
                                    <h6 class="card-title mb-1"><?= $item->nama_menu ?></h6>
                                    <p class="card-text text-success mb-1 fw-bold">Rp <?= number_format($item->harga_jual, 0, ',', '.') ?></p>
                                    <small class="text-muted">Stok: <?= $item->stok_tersedia ?> <?= $item->satuan ?></small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pesan jika tidak ada menu -->
                    <div id="no-menu" class="text-center d-none">
                        <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada menu yang ditemukan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Area Keranjang & Pembayaran -->
        <div class="col-md-4">
            <!-- Keranjang Belanja -->
            <div class="card">
                <div class="card-header bg-kenda text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja
                        <span class="badge bg-warning float-end" id="cart-count">0</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div id="keranjang-container">
                        <div class="text-center text-muted py-4" id="empty-cart">
                            <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                            <p>Keranjang kosong</p>
                        </div>
                        <div id="cart-items" class="d-none">
                            <!-- Items akan ditambahkan via JavaScript -->
                        </div>
                    </div>
                    
                    <!-- Total & Aksi -->
                    <div class="border-top pt-3 mt-3">
                        <div class="row mb-2">
                            <div class="col-6">Subtotal:</div>
                            <div class="col-6 text-end">
                                <span id="subtotal">Rp 0</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6 fw-bold">Total:</div>
                            <div class="col-6 text-end fw-bold">
                                <span id="total-harga" class="text-success">Rp 0</span>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button class="btn btn-kenda" id="btn-bayar" data-bs-toggle="modal" data-bs-target="#modalBayar" disabled>
                                <i class="fas fa-cash-register me-2"></i>Proses Pembayaran
                            </button>
                            <button class="btn btn-warning" id="btn-simpan-pending" disabled>
                                <i class="fas fa-save me-2"></i>Simpan sebagai Pending
                            </button>
                            <button class="btn btn-outline-danger" id="btn-reset">
                                <i class="fas fa-trash me-2"></i>Reset Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-3">
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-outline-kenda w-100" id="btn-kitchen">
                                <i class="fas fa-tv me-2"></i>Kitchen
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-kenda w-100" id="btn-laporan">
                                <i class="fas fa-chart-bar me-2"></i>Laporan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pembayaran -->
<div class="modal fade" id="modalBayar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-kenda text-white">
                <h5 class="modal-title">
                    <i class="fas fa-cash-register me-2"></i>Pembayaran
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-bayar">
                    <div class="mb-3">
                        <label class="form-label">Total Belanja</label>
                        <input type="text" class="form-control form-control-lg text-success fw-bold" id="modal-total" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select class="form-select" id="metode-bayar" required>
                            <option value="">Pilih metode...</option>
                            <option value="tunai">Tunai</option>
                            <option value="qris">QRIS</option>
                            <option value="debit">Kartu Debit</option>
                            <option value="kredit">Kartu Kredit</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah Bayar</label>
                        <input type="number" class="form-control form-control-lg" id="jumlah-bayar" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <input type="text" class="form-control form-control-lg text-info fw-bold" id="kembalian" readonly>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-kenda-red" id="btn-proses-bayar">
                    <i class="fas fa-check me-2"></i>Proses Transaksi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Simpan Pending -->
<div class="modal fade" id="modalSimpanPending" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-save me-2"></i>Simpan sebagai Pending
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-simpan-pending">
                    <div class="mb-3">
                        <label class="form-label">Total Belanja</label>
                        <input type="text" class="form-control fw-bold text-success" id="pending-total" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="pending-catatan" rows="3" placeholder="Tambahkan catatan..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" id="btn-simpan-pending-final">
                    <i class="fas fa-save me-2"></i>Simpan Pending
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Struk -->
<div class="modal fade" id="modalStruk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Struk Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                <h5 class="text-success">Transaksi Berhasil!</h5>
                <p class="mb-1">No. Transaksi:</p>
                <h6 class="text-primary" id="struk-no-transaksi"></h6>
                <p class="mb-1">Kembalian:</p>
                <h6 class="text-info" id="struk-kembalian"></h6>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-kenda" id="btn-print-struk">
                    <i class="fas fa-print me-2"></i>Cetak Struk
                </button>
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
    z-index: 1061;
}

/* Tambahkan margin-top untuk modal jika navbar fixed */
@media (min-width: 576px) {
    .modal-dialog {
        margin-top: 3rem !important;
    }
}

/* Pastikan modal tampil di atas semua elemen */
.modal-content {
    z-index: 1062;
    position: relative;
}

/* Style kustom untuk kategori */
.menu-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.menu-card:hover {
    transform: translateY(-2px);
    border-color: #dc3545;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.pending-item {
    border-left: 4px solid #ffc107;
    background: #fffbf0;
    transition: all 0.3s ease;
}

.pending-item:hover {
    background: #fff3cd;
    transform: translateX(2px);
}

.btn-load-pending:hover {
    background: #198754;
    color: white;
}

.btn-delete-pending:hover {
    background: #dc3545;
    color: white;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quantity-btn {
    width: 30px;
    height: 30px;
    border: 1px solid #ddd;
    background: #f8f9fa;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.quantity-btn:hover {
    background: #e9ecef;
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

.btn-kenda-red {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-kenda-red:hover {
    background-color: #c82333;
    border-color: #bd2130;
    color: white;
}

.bg-kenda {
    background-color: #dc3545 !important;
}

.bg-kenda-red {
    background-color: #dc3545 !important;
}

.btn-outline-kenda {
    color: #dc3545;
    border-color: #dc3545;
}

.btn-outline-kenda:hover {
    background-color: #dc3545;
    color: white;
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

/* Fix untuk navbar fixed */
body.modal-open {
    overflow: hidden;
    padding-right: 0 !important;
}

/* Pastikan modal backdrop menutupi seluruh layar */
.modal-backdrop.show {
    opacity: 0.5;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let keranjang = [];
    const baseUrl = '<?= site_url() ?>';

    // Elements
    const menuContainer = document.getElementById('menu-container');
    const cartItems = document.getElementById('cart-items');
    const emptyCart = document.getElementById('empty-cart');
    const subtotalEl = document.getElementById('subtotal');
    const totalHargaEl = document.getElementById('total-harga');
    const btnBayar = document.getElementById('btn-bayar');
    const btnSimpanPending = document.getElementById('btn-simpan-pending');
    const btnReset = document.getElementById('btn-reset');

    // Fix untuk modal z-index
    function fixModalZIndex() {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.style.zIndex = '1060';
        });
        
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => {
            backdrop.style.zIndex = '1050';
        });
        
        const modalDialogs = document.querySelectorAll('.modal-dialog');
        modalDialogs.forEach(dialog => {
            dialog.style.zIndex = '1061';
        });
    }

    // Panggil fix saat modal ditampilkan
    document.querySelectorAll('[data-bs-toggle="modal"]').forEach(button => {
        button.addEventListener('click', function() {
            setTimeout(fixModalZIndex, 10);
        });
    });

    // Filter kategori
    document.querySelectorAll('.kategori-item').forEach(item => {
        item.addEventListener('click', function() {
            document.querySelectorAll('.kategori-item').forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            
            const kategoriId = this.dataset.kategori;
            filterMenu(kategoriId);
        });
    });

    // Pencarian menu
    document.getElementById('searchMenu').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        filterMenuBySearch(searchTerm);
    });

    // Tambah menu ke keranjang
    menuContainer.addEventListener('click', function(e) {
        const menuCard = e.target.closest('.menu-card');
        if (menuCard) {
            const menuData = {
                id_menu: menuCard.dataset.id,
                nama_menu: menuCard.dataset.nama,
                harga: parseInt(menuCard.dataset.harga),
                stok: parseInt(menuCard.dataset.stok)
            };
            
            tambahKeKeranjang(menuData);
        }
    });

    // Reset keranjang
    btnReset.addEventListener('click', function() {
        if (confirm('Yakin ingin mengosongkan keranjang?')) {
            keranjang = [];
            updateKeranjang();
        }
    });

    // Proses pembayaran
    document.getElementById('btn-proses-bayar').addEventListener('click', prosesPembayaran);

    // Simpan pending
    document.getElementById('btn-simpan-pending').addEventListener('click', function() {
        if (keranjang.length === 0) {
            alert('Keranjang kosong!');
            return;
        }
        
        const total = keranjang.reduce((sum, item) => sum + item.subtotal, 0);
        document.getElementById('pending-total').value = `Rp ${formatRupiah(total)}`;
        document.getElementById('pending-catatan').value = '';
        
        const modal = new bootstrap.Modal(document.getElementById('modalSimpanPending'));
        modal.show();
        setTimeout(fixModalZIndex, 10);
    });

    // Simpan pending final
    document.getElementById('btn-simpan-pending-final').addEventListener('click', simpanPendingFinal);

    // Load pending ke keranjang
    document.querySelectorAll('.btn-load-pending').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const idPending = this.dataset.id;
            loadPendingToCart(idPending);
        });
    });

    // Hapus pending
    document.querySelectorAll('.btn-delete-pending').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const idPending = this.dataset.id;
            hapusPending(idPending);
        });
    });

    // Quick actions
    document.getElementById('btn-kitchen').addEventListener('click', function() {
        window.location.href = baseUrl + 'kitchen-display';
    });

    document.getElementById('btn-laporan').addEventListener('click', function() {
        window.location.href = baseUrl + 'laporan-harian';
    });

    // Hitung kembalian
    document.getElementById('jumlah-bayar').addEventListener('input', function() {
        hitungKembalian();
    });

    function filterMenu(kategoriId) {
        const menuItems = document.querySelectorAll('.menu-item');
        menuItems.forEach(item => {
            if (kategoriId === 'all' || item.dataset.kategori === kategoriId) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        checkMenuVisibility();
    }

    function filterMenuBySearch(searchTerm) {
        const menuItems = document.querySelectorAll('.menu-item');
        menuItems.forEach(item => {
            const menuName = item.dataset.nama;
            if (menuName.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        checkMenuVisibility();
    }

    function checkMenuVisibility() {
        const visibleItems = document.querySelectorAll('.menu-item[style="display: block"]');
        const noMenu = document.getElementById('no-menu');
        
        if (visibleItems.length === 0) {
            noMenu.classList.remove('d-none');
        } else {
            noMenu.classList.add('d-none');
        }
    }

    function tambahKeKeranjang(menu) {
        const existingItem = keranjang.find(item => item.id_menu == menu.id_menu);
        
        if (existingItem) {
            if (existingItem.jumlah >= menu.stok) {
                alert('Stok tidak mencukupi!');
                return;
            }
            existingItem.jumlah++;
            existingItem.subtotal = existingItem.jumlah * existingItem.harga;
        } else {
            if (menu.stok < 1) {
                alert('Stok habis!');
                return;
            }
            keranjang.push({
                id_menu: menu.id_menu,
                nama_menu: menu.nama_menu,
                harga: menu.harga,
                jumlah: 1,
                subtotal: menu.harga
            });
        }
        
        updateKeranjang();
    }

    function updateKeranjang() {
        // Update cart count
        document.getElementById('cart-count').textContent = keranjang.length;
        
        // Update tampilan keranjang
        if (keranjang.length === 0) {
            emptyCart.classList.remove('d-none');
            cartItems.classList.add('d-none');
            btnBayar.disabled = true;
            btnSimpanPending.disabled = true;
        } else {
            emptyCart.classList.add('d-none');
            cartItems.classList.remove('d-none');
            btnBayar.disabled = false;
            btnSimpanPending.disabled = false;
            
            // Render items
            cartItems.innerHTML = '';
            keranjang.forEach((item, index) => {
                const itemEl = document.createElement('div');
                itemEl.className = 'cart-item';
                itemEl.innerHTML = `
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${item.nama_menu}</h6>
                            <p class="mb-1 text-muted">Rp ${formatRupiah(item.harga)}</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-item" data-index="${index}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div class="quantity-controls">
                            <button class="quantity-btn decrease" data-index="${index}">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="mx-2 fw-bold">${item.jumlah}</span>
                            <button class="quantity-btn increase" data-index="${index}">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <span class="fw-bold text-success">Rp ${formatRupiah(item.subtotal)}</span>
                    </div>
                `;
                cartItems.appendChild(itemEl);
            });
            
            // Add event listeners untuk quantity controls
            document.querySelectorAll('.decrease').forEach(btn => {
                btn.addEventListener('click', function() {
                    updateQuantity(parseInt(this.dataset.index), -1);
                });
            });
            
            document.querySelectorAll('.increase').forEach(btn => {
                btn.addEventListener('click', function() {
                    updateQuantity(parseInt(this.dataset.index), 1);
                });
            });
            
            document.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', function() {
                    removeFromCart(parseInt(this.dataset.index));
                });
            });
        }
        
        // Update total
        updateTotal();
    }

    function updateQuantity(index, change) {
        const item = keranjang[index];
        const newQuantity = item.jumlah + change;
        
        if (newQuantity < 1) {
            removeFromCart(index);
            return;
        }
        
        // Cek stok
        const menuCard = document.querySelector(`.menu-card[data-id="${item.id_menu}"]`);
        const stok = parseInt(menuCard.dataset.stok);
        
        if (newQuantity > stok) {
            alert('Stok tidak mencukupi!');
            return;
        }
        
        item.jumlah = newQuantity;
        item.subtotal = item.jumlah * item.harga;
        updateKeranjang();
    }

    function removeFromCart(index) {
        keranjang.splice(index, 1);
        updateKeranjang();
    }

    function updateTotal() {
        const subtotal = keranjang.reduce((sum, item) => sum + item.subtotal, 0);
        const total = subtotal;
        
        subtotalEl.textContent = `Rp ${formatRupiah(subtotal)}`;
        totalHargaEl.textContent = `Rp ${formatRupiah(total)}`;
        
        // Update modal
        document.getElementById('modal-total').value = `Rp ${formatRupiah(total)}`;
    }

    function hitungKembalian() {
        const total = keranjang.reduce((sum, item) => sum + item.subtotal, 0);
        const bayar = parseInt(document.getElementById('jumlah-bayar').value) || 0;
        const kembalian = bayar - total;
        
        document.getElementById('kembalian').value = kembalian >= 0 ? 
            `Rp ${formatRupiah(kembalian)}` : 'Kurang bayar!';
    }

    function prosesPembayaran() {
        const totalHarga = keranjang.reduce((sum, item) => sum + item.subtotal, 0);
        const totalBayar = parseInt(document.getElementById('jumlah-bayar').value) || 0;
        const metodeBayar = document.getElementById('metode-bayar').value;
        
        if (!metodeBayar) {
            alert('Pilih metode pembayaran!');
            return;
        }
        
        if (totalBayar < totalHarga) {
            alert('Jumlah bayar kurang!');
            return;
        }
        
        // Prepare data
        const data = {
            total_harga: totalHarga,
            total_bayar: totalBayar,
            metode_bayar: metodeBayar,
            keranjang: JSON.stringify(keranjang)
        };
        
        // Show loading
        const btn = document.getElementById('btn-proses-bayar');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
        btn.disabled = true;
        
        // Send AJAX request
        fetch(baseUrl + 'pos/proses_transaksi', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.status === 'success') {
                // Show success modal
                document.getElementById('struk-no-transaksi').textContent = result.no_transaksi;
                document.getElementById('struk-kembalian').textContent = `Rp ${formatRupiah(result.kembalian)}`;
                
                // Close payment modal
                const modalBayar = bootstrap.Modal.getInstance(document.getElementById('modalBayar'));
                modalBayar.hide();
                
                // Show receipt modal
                const modalStruk = new bootstrap.Modal(document.getElementById('modalStruk'));
                modalStruk.show();
                setTimeout(fixModalZIndex, 10);
                
                // Reset keranjang
                keranjang = [];
                updateKeranjang();
                
                // Reset form
                document.getElementById('form-bayar').reset();
                
                // Refresh pending list setelah bayar berhasil
                refreshPendingList();
                
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memproses transaksi');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }

    function simpanPendingFinal() {
        const totalHarga = keranjang.reduce((sum, item) => sum + item.subtotal, 0);
        const catatan = document.getElementById('pending-catatan').value;
        
        const data = {
            total_harga: totalHarga,
            keranjang: JSON.stringify(keranjang),
            catatan: catatan
        };
        
        const btn = document.getElementById('btn-simpan-pending-final');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        btn.disabled = true;
        
        fetch(baseUrl + 'pos/simpan_pending', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.status === 'success') {
                alert('Transaksi berhasil disimpan sebagai pending! No: ' + result.no_pending);
                keranjang = [];
                updateKeranjang();
                
                // Refresh pending list setelah simpan pending
                refreshPendingList();
                
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalSimpanPending'));
                modal.hide();
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyimpan pending');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }

    function loadPendingToCart(idPending) {
        if (keranjang.length > 0 && !confirm('Keranjang sudah berisi items. Timpa dengan pending transaksi?')) {
            return;
        }
        
        fetch(baseUrl + 'pos/get_pending/' + idPending)
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    const pending = result.data;
                    const items = JSON.parse(pending.keranjang_data);
                    
                    // Load items ke keranjang
                    keranjang = items;
                    updateKeranjang();
                    
                    alert('Pending transaksi berhasil dimuat ke keranjang!');
                    
                    // Hapus pending dari list setelah dimuat
                    hapusPending(idPending);
                } else {
                    alert('Gagal memuat pending transaksi');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memuat pending');
            });
    }

    function hapusPending(idPending) {
        if (!confirm('Yakin hapus pending transaksi?')) {
            return;
        }
        
        fetch(baseUrl + 'pos/hapus_pending/' + idPending)
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    // Remove from UI
                    const pendingItem = document.querySelector(`.pending-item[data-id="${idPending}"]`);
                    if (pendingItem) {
                        pendingItem.remove();
                    }
                    
                    // Update pending count
                    refreshPendingList();
                    
                    alert('Pending transaksi berhasil dihapus');
                } else {
                    alert('Gagal menghapus pending transaksi');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus pending');
            });
    }

    function refreshPendingList() {
        const pendingContainer = document.getElementById('pending-list-container');
        const pendingCount = document.getElementById('pending-count');
        
        fetch(baseUrl + 'pos/get_all_pending_ajax')
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    const pendingList = result.data;
                    pendingCount.textContent = pendingList.length;
                    
                    if (pendingList.length === 0) {
                        pendingContainer.innerHTML = `
                            <div class="text-center py-3 text-muted">
                                <i class="fas fa-clock fa-2x mb-2"></i>
                                <p class="mb-0">Tidak ada pending</p>
                            </div>
                        `;
                    } else {
                        let html = '';
                        pendingList.forEach(pending => {
                            const items = JSON.parse(pending.keranjang_data);
                            const total_items = items.reduce((sum, item) => sum + item.jumlah, 0);
                            
                            html += `
                                <div class="list-group-item pending-item" data-id="${pending.id_pending}">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">${pending.no_pending}</h6>
                                            <p class="mb-1 small">
                                                <span class="badge bg-primary">${total_items} items</span>
                                                <span class="text-success fw-bold">Rp ${formatRupiah(pending.total_harga)}</span>
                                            </p>
                                            <small class="text-muted">
                                                ${new Date(pending.created_at).toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'})}
                                                ${pending.catatan ? '• ' + pending.catatan : ''}
                                            </small>
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-sm btn-success btn-load-pending" data-id="${pending.id_pending}" title="Load ke Keranjang">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger btn-delete-pending" data-id="${pending.id_pending}" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        pendingContainer.innerHTML = html;
                        
                        // Re-attach event listeners
                        document.querySelectorAll('.btn-load-pending').forEach(btn => {
                            btn.addEventListener('click', function(e) {
                                e.stopPropagation();
                                loadPendingToCart(this.dataset.id);
                            });
                        });
                        
                        document.querySelectorAll('.btn-delete-pending').forEach(btn => {
                            btn.addEventListener('click', function(e) {
                                e.stopPropagation();
                                hapusPending(this.dataset.id);
                            });
                        });
                    }
                }
            })
            .catch(error => {
                console.error('Error refreshing pending list:', error);
            });
    }

    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Print struk
    document.getElementById('btn-print-struk').addEventListener('click', function() {
        window.print();
    });

    // Panggil fix modal saat pertama kali load
    setTimeout(fixModalZIndex, 100);
});
</script>