<style>
    body {
        background: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    .kitchen-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }

    .header {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
    }

    .clock {
        font-size: 2.5rem;
        font-weight: bold;
        color: #dc3545;
        text-align: center;
        margin-bottom: 5px;
    }

    .date {
        font-size: 1.1rem;
        color: #6c757d;
        text-align: center;
        margin-bottom: 20px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 10px;
    }

    .stat-card {
        background: white;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #dc3545;
    }

    .stat-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: #dc3545;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #6c757d;
        margin-top: 5px;
    }

    .orders-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
    }

    .order-column {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
    }

    .column-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e9ecef;
    }

    .column-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: #343a40;
    }

    .order-count {
        background: #dc3545;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .order-card {
        background: white;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
        border-left: 4px solid;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }

    .order-card.menunggu {
        border-left-color: #ffc107;
        background: linear-gradient(135deg, #fff 0%, #fffbf0 100%);
    }

    .order-card.diproses {
        border-left-color: #fd7e14;
        background: linear-gradient(135deg, #fff 0%, #fff3e8 100%);
    }

    .order-card.selesai {
        border-left-color: #198754;
        background: linear-gradient(135deg, #fff 0%, #f0f9f0 100%);
    }

    .order-card.dibatalkan {
        border-left-color: #dc3545;
        background: linear-gradient(135deg, #fff 0%, #fef0f0 100%);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .order-info h3 {
        margin: 0 0 5px 0;
        color: #343a40;
        font-size: 1.1rem;
    }

    .order-time {
        color: #6c757d;
        font-size: 0.85rem;
    }

    .order-status {
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: bold;
        text-transform: uppercase;
        position: relative;
        z-index: 1;
    }

    .status-menunggu {
        background: #ffc107;
        color: #000;
    }

    .status-diproses {
        background: #fd7e14;
        color: white;
    }

    .status-selesai {
        background: #198754;
        color: white;
    }

    .status-dibatalkan {
        background: #dc3545;
        color: white;
    }

    .order-items {
        margin-bottom: 12px;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px solid #f1f3f4;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-name {
        flex: 1;
        color: #495057;
        font-size: 0.9rem;
    }

    .item-quantity {
        background: #6c757d;
        color: white;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: bold;
        margin-left: 10px;
    }

    .order-actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .btn-kitchen {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.8rem;
    }

    .btn-selesai {
        background: #198754;
        color: white;
    }

    .btn-selesai:hover {
        background: #157347;
    }

    .btn-batal {
        background: #dc3545;
        color: white;
    }

    .btn-batal:hover {
        background: #bb2d3b;
    }

    .btn-proses {
        background: #fd7e14;
        color: white;
    }

    .btn-proses:hover {
        background: #e56f0c;
    }

    .empty-state {
        text-align: center;
        padding: 30px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .empty-state h3 {
        margin: 0 0 8px 0;
        color: #6c757d;
        font-size: 1.1rem;
    }

    .empty-state p {
        margin: 0;
        font-size: 0.9rem;
    }

    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #198754;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: translateX(400px);
        transition: transform 0.3s ease;
        z-index: 1000;
        font-weight: 500;
    }

    .notification.show {
        transform: translateX(0);
    }

    .notification.error {
        background: #dc3545;
    }

    .urgent {
        animation: urgentPulse 1s infinite;
        border: 2px solid #dc3545;
    }

    @keyframes urgentPulse {
        0% { border-color: #dc3545; }
        50% { border-color: transparent; }
        100% { border-color: #dc3545; }
    }

    .timer {
        font-size: 0.75rem;
        color: #dc3545;
        font-weight: bold;
        margin-top: 4px;
    }

    @media (max-width: 768px) {
        .orders-container {
            grid-template-columns: 1fr;
        }
        
        .clock {
            font-size: 2rem;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .kitchen-container {
            padding: 10px;
        }
    }
</style>

<div class="kitchen-container">
    <!-- Header -->
    <div class="header">
        <div class="clock" id="liveClock">00:00:00</div>
        <div class="date" id="liveDate">Hari, 01 Januari 2024</div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number" id="count-menunggu">0</div>
                <div class="stat-label">Menunggu Diproses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="count-diproses">0</div>
                <div class="stat-label">Sedang Dimasak</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="count-selesai">0</div>
                <div class="stat-label">Siap Diantar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="count-total">0</div>
                <div class="stat-label">Total Pesanan</div>
            </div>
        </div>
    </div>

    <!-- Orders Container -->
    <div class="orders-container">
        <!-- Column: Menunggu -->
        <div class="order-column">
            <div class="column-header">
                <div class="column-title">
                    <i class="fas fa-clock me-2"></i>Menunggu Diproses
                </div>
                <div class="order-count" id="count-waiting">0</div>
            </div>
            <div id="orders-menunggu">
                <div class="empty-state">
                    <i class="fas fa-concierge-bell"></i>
                    <h3>Tidak ada pesanan</h3>
                    <p>Semua pesanan sudah diproses</p>
                </div>
            </div>
        </div>

        <!-- Column: Sedang Dimasak -->
        <div class="order-column">
            <div class="column-header">
                <div class="column-title">
                    <i class="fas fa-utensils me-2"></i>Sedang Dimasak
                </div>
                <div class="order-count" id="count-cooking">0</div>
            </div>
            <div id="orders-diproses">
                <div class="empty-state">
                    <i class="fas fa-blender"></i>
                    <h3>Tidak ada pesanan</h3>
                    <p>Belum ada pesanan yang sedang dimasak</p>
                </div>
            </div>
        </div>

        <!-- Column: Siap Diantar -->
        <div class="order-column">
            <div class="column-header">
                <div class="column-title">
                    <i class="fas fa-check-circle me-2"></i>Siap Diantar
                </div>
                <div class="order-count" id="count-ready">0</div>
            </div>
            <div id="orders-selesai">
                <div class="empty-state">
                    <i class="fas fa-check-double"></i>
                    <h3>Tidak ada pesanan</h3>
                    <p>Belum ada pesanan yang siap diantar</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notification -->
<div class="notification" id="notification"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseUrl = '<?= site_url() ?>';
    let orders = [];
    let soundEnabled = true;

    // Update clock
    function updateClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('id-ID');
        const date = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        document.getElementById('liveClock').textContent = time;
        document.getElementById('liveDate').textContent = date;
    }

    // Play notification sound
    function playNotificationSound() {
        if (soundEnabled) {
            // Simple beep sound using Web Audio API
            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.value = 800;
                oscillator.type = 'sine';
                
                gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
                
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.5);
            } catch (e) {
                console.log('Audio not supported');
            }
        }
    }

    // Show notification
    function showNotification(message, isError = false) {
        const notification = document.getElementById('notification');
        notification.textContent = message;
        notification.className = `notification ${isError ? 'error' : ''} show`;
        
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    }

    // Calculate time ago
    function timeAgo(timestamp) {
        const now = new Date();
        const past = new Date(timestamp);
        const diff = Math.floor((now - past) / 1000); // difference in seconds
        
        if (diff < 60) return 'Baru saja';
        if (diff < 3600) return `${Math.floor(diff / 60)} menit lalu`;
        if (diff < 86400) return `${Math.floor(diff / 3600)} jam lalu`;
        return `${Math.floor(diff / 86400)} hari lalu`;
    }

    // Calculate cooking time
    function calculateCookingTime(startTime) {
        const now = new Date();
        const start = new Date(startTime);
        const diff = Math.floor((now - start) / 60000); // difference in minutes
        return `${diff} menit`;
    }

    // Load orders from server
    function loadOrders() {
        console.log('Loading orders from:', baseUrl + 'pos/get_kitchen_orders');
        
        fetch(baseUrl + 'pos/get_kitchen_orders')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Orders data received:', data);
                
                if (data.status === 'success') {
                    // Check for new orders
                    const newOrderCount = data.orders.filter(newOrder => 
                        !orders.find(oldOrder => oldOrder.id_transaksi === newOrder.id_transaksi)
                    ).length;
                    
                    if (newOrderCount > 0 && orders.length > 0) {
                        playNotificationSound();
                        showNotification(`${newOrderCount} pesanan baru!`);
                    }
                    
                    orders = data.orders;
                    renderOrders();
                    updateStats();
                } else {
                    console.error('Error in response:', data.message);
                    showNotification('Gagal memuat pesanan!', true);
                }
            })
            .catch(error => {
                console.error('Error loading orders:', error);
                showNotification('Error memuat pesanan!', true);
            });
    }

    // Update order status
    function updateOrderStatus(orderId, newStatus) {
        console.log('Updating order:', orderId, 'to:', newStatus);
        
        fetch(baseUrl + 'pos/update_status_pesanan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id_transaksi=${orderId}&status=${newStatus}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showNotification('Status pesanan berhasil diupdate!');
                loadOrders(); // Reload orders
            } else {
                showNotification('Gagal mengupdate status pesanan!', true);
            }
        })
        .catch(error => {
            console.error('Error updating order:', error);
            showNotification('Terjadi kesalahan!', true);
        });
    }

    // Render orders to DOM
    function renderOrders() {
        const waitingContainer = document.getElementById('orders-menunggu');
        const cookingContainer = document.getElementById('orders-diproses');
        const readyContainer = document.getElementById('orders-selesai');
        
        // Clear containers
        waitingContainer.innerHTML = '';
        cookingContainer.innerHTML = '';
        readyContainer.innerHTML = '';
        
        // Count orders by status
        const waitingCount = orders.filter(order => order.status_pesanan === 'menunggu').length;
        const cookingCount = orders.filter(order => order.status_pesanan === 'diproses').length;
        const readyCount = orders.filter(order => order.status_pesanan === 'selesai').length;
        
        console.log('Order counts:', { waitingCount, cookingCount, readyCount });
        
        // Update column counts
        document.getElementById('count-waiting').textContent = waitingCount;
        document.getElementById('count-cooking').textContent = cookingCount;
        document.getElementById('count-ready').textContent = readyCount;
        
        // Render waiting orders
        const waitingOrders = orders.filter(order => order.status_pesanan === 'menunggu');
        if (waitingOrders.length === 0) {
            waitingContainer.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-concierge-bell"></i>
                    <h3>Tidak ada pesanan</h3>
                    <p>Semua pesanan sudah diproses</p>
                </div>
            `;
        } else {
            waitingOrders.forEach(order => {
                waitingContainer.appendChild(createOrderCard(order));
            });
        }
        
        // Render cooking orders
        const cookingOrders = orders.filter(order => order.status_pesanan === 'diproses');
        if (cookingOrders.length === 0) {
            cookingContainer.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-blender"></i>
                    <h3>Tidak ada pesanan</h3>
                    <p>Belum ada pesanan yang sedang dimasak</p>
                </div>
            `;
        } else {
            cookingOrders.forEach(order => {
                cookingContainer.appendChild(createOrderCard(order));
            });
        }
        
        // Render ready orders
        const readyOrders = orders.filter(order => order.status_pesanan === 'selesai');
        if (readyOrders.length === 0) {
            readyContainer.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-check-double"></i>
                    <h3>Tidak ada pesanan</h3>
                    <p>Belum ada pesanan yang siap diantar</p>
                </div>
            `;
        } else {
            readyOrders.forEach(order => {
                readyContainer.appendChild(createOrderCard(order));
            });
        }
    }

    // Create order card element
    function createOrderCard(order) {
        const card = document.createElement('div');
        card.className = `order-card ${order.status_pesanan}`;
        
        // Add urgent class if order is waiting for more than 10 minutes
        const orderTime = new Date(order.tanggal_transaksi);
        const now = new Date();
        const waitTime = (now - orderTime) / 60000; // minutes
        if (order.status_pesanan === 'menunggu' && waitTime > 10) {
            card.classList.add('urgent');
        }
        
        // Format items
        let itemsHtml = '';
        if (order.items && order.items.length > 0) {
            itemsHtml = order.items.map(item => `
                <div class="order-item">
                    <span class="item-name">${item.nama_menu || item.nama}</span>
                    <span class="item-quantity">${item.jumlah}x</span>
                </div>
            `).join('');
        } else {
            itemsHtml = '<div class="text-muted text-center">Tidak ada detail items</div>';
        }
        
        const actionsHtml = getOrderActions(order);
        
        card.innerHTML = `
            <div class="order-header">
                <div class="order-info">
                    <h3>${order.no_transaksi || 'No Transaksi'}</h3>
                    <div class="order-time">
                        <i class="far fa-clock me-1"></i>${timeAgo(order.tanggal_transaksi)}
                    </div>
                    ${order.status_pesanan === 'diproses' ? 
                        `<div class="timer">
                            <i class="fas fa-stopwatch me-1"></i>${calculateCookingTime(order.tanggal_transaksi)}
                        </div>` : ''
                    }
                </div>
                <div class="order-status status-${order.status_pesanan}">
                    ${getStatusText(order.status_pesanan)}
                </div>
            </div>
            <div class="order-items">
                ${itemsHtml}
            </div>
            <div class="order-actions">
                ${actionsHtml}
            </div>
        `;
        
        return card;
    }

    // Get status text in Indonesian
    function getStatusText(status) {
        const statusMap = {
            'menunggu': 'Menunggu',
            'diproses': 'Dimasak',
            'selesai': 'Siap',
            'dibatalkan': 'Batal'
        };
        return statusMap[status] || status;
    }

    // Get action buttons based on order status
    function getOrderActions(order) {
        switch (order.status_pesanan) {
            case 'menunggu':
                return `
                    <button class="btn-kitchen btn-proses" onclick="updateOrderStatus(${order.id_transaksi}, 'diproses')">
                        <i class="fas fa-play me-1"></i>Proses
                    </button>
                    <button class="btn-kitchen btn-batal" onclick="updateOrderStatus(${order.id_transaksi}, 'dibatalkan')">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                `;
            case 'diproses':
                return `
                    <button class="btn-kitchen btn-selesai" onclick="updateOrderStatus(${order.id_transaksi}, 'selesai')">
                        <i class="fas fa-check me-1"></i>Selesai
                    </button>
                `;
            case 'selesai':
                return `
                    <span class="text-success">
                        <i class="fas fa-check-circle me-1"></i>Siap Diantar
                    </span>
                `;
            default:
                return '';
        }
    }

    // Update statistics
    function updateStats() {
        const menungguCount = orders.filter(order => order.status_pesanan === 'menunggu').length;
        const diprosesCount = orders.filter(order => order.status_pesanan === 'diproses').length;
        const selesaiCount = orders.filter(order => order.status_pesanan === 'selesai').length;
        const totalCount = orders.length;
        
        document.getElementById('count-menunggu').textContent = menungguCount;
        document.getElementById('count-diproses').textContent = diprosesCount;
        document.getElementById('count-selesai').textContent = selesaiCount;
        document.getElementById('count-total').textContent = totalCount;
    }

    // Initialize
    updateClock();
    loadOrders();
    
    // Update clock every second
    setInterval(updateClock, 1000);
    
    // Reload orders every 5 seconds
    setInterval(loadOrders, 5000);
    
    // Make functions global for onclick events
    window.updateOrderStatus = updateOrderStatus;
});
</script>