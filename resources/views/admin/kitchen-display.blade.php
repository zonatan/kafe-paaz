@extends('layouts.admin')

@section('title', 'Display Dapur')
@section('page-title', 'Display Dapur')
@section('breadcrumb', 'Pesanan aktif yang perlu diproses')

@section('topbar-actions')
<div style="display:flex; align-items:center; gap:12px;">
    <span style="font-size:13px; color:var(--text-3);">
        <i class="fas fa-circle" style="color:#27AE60; font-size:9px; animation: pulse 1.5s infinite;"></i>
        Live
    </span>
    <div id="live-clock" style="font-family:monospace; font-size:14px; font-weight:600; color:var(--text-2); background:var(--surface2); padding:5px 14px; border-radius:var(--radius-md); border:1px solid var(--border);"></div>
    <button id="manual-refresh-btn" class="btn btn-outline btn-sm">
        <i class="fas fa-rotate-right"></i> Refresh
    </button>
    <button id="toggle-notification" class="btn btn-outline btn-sm">
        <i class="fas fa-bell"></i> Notifikasi On
    </button>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-left"></i> Manajemen Pesanan
    </a>
</div>
@endsection

@push('head')
<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
}

.kitchen-order-card {
    background: var(--surface);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    overflow: hidden;
    transition: all 0.2s ease;
}

.kitchen-order-card.confirmed {
    border-left: 4px solid #f39c12;
}

.kitchen-order-card.processing {
    border-left: 4px solid #3498db;
}

.kitchen-order-head {
    padding: 16px 18px;
    background: var(--surface2);
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.kitchen-order-body {
    padding: 12px 18px;
    max-height: 400px;
    overflow-y: auto;
}

.kitchen-order-foot {
    padding: 12px 18px;
    border-top: 1px solid var(--border);
    background: var(--surface2);
}

.kitchen-item {
    display: flex;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid var(--border);
}

.kitchen-item:last-child {
    border-bottom: none;
}

.kitchen-item .qty {
    font-weight: 700;
    font-size: 16px;
    color: var(--brand);
    min-width: 40px;
    text-align: center;
    background: var(--surface2);
    border-radius: var(--radius-sm);
    padding: 4px 8px;
    height: fit-content;
}

.timer-badge {
    font-family: monospace;
    font-size: 13px;
    font-weight: 600;
    background: var(--surface);
    padding: 4px 8px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
}

.badge-confirmed {
    background: #fef3e8;
    color: #f39c12;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
}

.badge-processing {
    background: #e8f4fd;
    color: #3498db;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
}

.stat-card {
    background: var(--surface);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
}

.grid-4 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
}

.stat-label {
    font-size: 13px;
    color: var(--text-3);
    margin-bottom: 8px;
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-1);
}

.btn-warning {
    background: #f39c12;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    width: 100%;
}

.btn-warning:hover {
    background: #e67e22;
}

.btn-success {
    background: #27ae60;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    width: 100%;
}

.btn-success:hover {
    background: #229954;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
}

.fa-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endpush

@section('content')
<div id="kitchen-content">
    @include('admin.kitchen-display-content', ['orders' => $orders])
</div>
@endsection

@push('scripts')
<script>
// CSRF Token setup
const csrfToken = '{{ csrf_token() }}';

// ========== VARIABLES ==========
let lastCheckTime = new Date().toISOString();
let notificationEnabled = true;
let audioContext = null;
let autoRefreshInterval = null;
let checkNewOrdersInterval = null;

// ========== INIT SOUND ==========
function initSound() {
    try {
        audioContext = new (window.AudioContext || window.webkitAudioContext)();
    } catch(e) {
        console.log('Web Audio API not supported');
    }
}

function playBeep() {
    if (!notificationEnabled) return;
    
    if (audioContext) {
        try {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = 880;
            gainNode.gain.value = 0.3;
            
            oscillator.start();
            gainNode.gain.exponentialRampToValueAtTime(0.00001, audioContext.currentTime + 0.5);
            oscillator.stop(audioContext.currentTime + 0.5);
            
            if (audioContext.state === 'suspended') {
                audioContext.resume();
            }
        } catch(e) {
            console.log('Play beep error:', e);
        }
    }
}

// ========== CLOCK ==========
function updateClock() {
    const clockEl = document.getElementById('live-clock');
    if (clockEl) {
        const now = new Date();
        clockEl.textContent = 
            String(now.getHours()).padStart(2,'0') + ':' +
            String(now.getMinutes()).padStart(2,'0') + ':' +
            String(now.getSeconds()).padStart(2,'0');
    }
}

// ========== TIMERS ==========
function updateTimers() {
    document.querySelectorAll('.timer-badge[data-order-time]').forEach(el => {
        const start = new Date(el.dataset.orderTime);
        const diff = Math.max(0, Math.floor((Date.now() - start) / 1000));
        const m = Math.floor((diff % 3600) / 60);
        const s = diff % 60;
        
        el.textContent = String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
        
        if (diff > 1200) {
            el.style.color = '#C0392B';
            el.style.background = '#FDECEA';
        } else {
            el.style.color = '';
            el.style.background = '';
        }
    });
}

// ========== SHOW NOTIFICATION ==========
function showNotification(notifications) {
    if (!notifications || notifications.length === 0) return;
    
    const count = notifications.length;
    const first = notifications[0];
    
    playBeep();
    
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideIn 0.3s ease;
        cursor: pointer;
        min-width: 280px;
    `;
    
    toast.innerHTML = `
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="font-size: 32px;">🔔</div>
            <div>
                <div style="font-weight: bold; font-size: 16px; margin-bottom: 4px;">
                    Pesanan Baru!
                </div>
                <div style="font-size: 13px;">
                    ${count} pesanan dari Meja ${first.table_number}
                    ${count > 1 ? `<br><small>+${count - 1} pesanan lainnya</small>` : ''}
                </div>
            </div>
        </div>
    `;
    
    toast.onclick = () => {
        refreshData();
        toast.remove();
    };
    
    document.body.appendChild(toast);
    
    const originalTitle = document.title;
    let blinkCount = 0;
    const blinkInterval = setInterval(() => {
        if (blinkCount >= 10) {
            document.title = originalTitle;
            clearInterval(blinkInterval);
        } else {
            document.title = blinkCount % 2 === 0 ? `🔔 ${count} Pesanan Baru!` : originalTitle;
            blinkCount++;
        }
    }, 500);
    
    setTimeout(() => {
        if (toast.parentNode) {
            toast.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }
    }, 8000);
}

// ========== CHECK NEW ORDERS ==========
async function checkNewOrders() {
    try {
        const response = await fetch(`{{ route('admin.kitchen.check-new') }}?last_check=${encodeURIComponent(lastCheckTime)}`);
        const data = await response.json();
        
        if (data.has_new) {
            lastCheckTime = data.last_check;
            showNotification(data.notifications);
            setTimeout(() => refreshData(), 1000);
        }
    } catch (error) {
        console.error('Check new orders error:', error);
    }
}

// ========== REFRESH DATA ==========
let isRefreshing = false;

async function refreshData() {
    if (isRefreshing) return;
    isRefreshing = true;
    
    const refreshBtn = document.getElementById('manual-refresh-btn');
    if (refreshBtn) {
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    }
    
    try {
        const response = await fetch('{{ route("admin.kitchen.data") }}');
        const data = await response.json();
        
        // Update stats
        const statsContainer = document.querySelector('.grid-4');
        if (statsContainer) {
            statsContainer.innerHTML = `
                <div class="stat-card" style="border-left:3px solid #f39c12; padding:14px 18px;">
                    <div class="stat-label">Menunggu Dimasak</div>
                    <div class="stat-value" style="font-size:28px;">${data.confirmed_count}</div>
                </div>
                <div class="stat-card" style="border-left:3px solid #3498db; padding:14px 18px;">
                    <div class="stat-label">Sedang Dimasak</div>
                    <div class="stat-value" style="font-size:28px;">${data.processing_count}</div>
                </div>
                <div class="stat-card" style="border-left:3px solid #27ae60; padding:14px 18px;">
                    <div class="stat-label">Total Aktif</div>
                    <div class="stat-value" style="font-size:28px;">${data.total_active}</div>
                </div>
                <div class="stat-card" style="padding:14px 18px;">
                    <div class="stat-label">Auto-refresh</div>
                    <div style="font-size:14px; font-weight:600; color:var(--text-2); margin-top:4px;">
                        <i class="fas fa-rotate-right" style="color:var(--brand);"></i>
                        setiap 10 detik
                    </div>
                </div>
            `;
        }
        
        // Update orders grid
        const gridContainer = document.querySelector('[style*="display: grid"]');
        if (gridContainer) {
            if (data.orders.length > 0) {
                let ordersHtml = '';
                data.orders.forEach(order => {
                    ordersHtml += `
                        <div class="kitchen-order-card ${order.status}">
                            <div class="kitchen-order-head">
                                <div>
                                    <div style="font-weight:700; font-size:15px; font-family:monospace;">
                                        #${order.order_number}
                                    </div>
                                    <div style="font-size:12.5px; color:var(--text-3); margin-top:2px;">
                                        <i class="fas fa-border-all" style="margin-right:4px;"></i>Meja ${order.table?.number || '-'}
                                        ${order.customer_name ? `· ${order.customer_name}` : ''}
                                    </div>
                                </div>
                                <div style="text-align:right;">
                                    <div class="timer-badge" data-order-time="${order.created_at}">00:00</div>
                                    <div style="margin-top:4px;">
                                        <span class="badge ${order.status === 'confirmed' ? 'badge-confirmed' : 'badge-processing'}" style="font-size:11px;">
                                            ${order.status === 'confirmed' ? '<i class="fas fa-clock"></i> Menunggu' : '<i class="fas fa-fire"></i> Dimasak'}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="kitchen-order-body">
                                ${order.items.map(item => `
                                    <div class="kitchen-item">
                                        <div class="qty">${item.quantity}</div>
                                        <div style="flex:1;">
                                            <div style="font-weight:600; font-size:14px;">${item.menu?.name || 'Menu tidak tersedia'}</div>
                                            ${item.notes ? `<div style="font-size:12px; color:var(--text-3); font-style:italic; margin-top:2px;">📝 ${item.notes}</div>` : ''}
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="kitchen-order-foot">
                                ${order.status === 'confirmed' ? `
                                    <form onsubmit="submitOrderStatus(event, ${order.id}, 'processing')">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <button type="submit" class="btn-warning">
                                            <i class="fas fa-fire-burner"></i> Mulai Memasak
                                        </button>
                                    </form>
                                ` : `
                                    <form onsubmit="submitOrderStatus(event, ${order.id}, 'ready')">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <button type="submit" class="btn-success">
                                            <i class="fas fa-bell-concierge"></i> Siap Disajikan
                                        </button>
                                    </form>
                                `}
                            </div>
                        </div>
                    `;
                });
                gridContainer.innerHTML = ordersHtml;
            } else {
                gridContainer.innerHTML = `
                    <div class="card" style="margin-top:40px; grid-column: 1/-1;">
                        <div class="empty-state">
                            <div class="icon" style="font-size:52px; margin-bottom:16px;">
                                <i class="fas fa-fire-burner" style="color:#3498db;"></i>
                            </div>
                            <h3 style="margin-bottom:8px;">Dapur Bersih!</h3>
                            <p style="color:var(--text-3);">Tidak ada pesanan aktif yang perlu diproses saat ini.<br>Pesanan baru akan muncul otomatis.</p>
                        </div>
                    </div>
                `;
            }
        }
        
        updateTimers();
        
    } catch (error) {
        console.error('Refresh error:', error);
    } finally {
        isRefreshing = false;
        if (refreshBtn) {
            refreshBtn.innerHTML = '<i class="fas fa-rotate-right"></i>';
        }
    }
}

// ========== SUBMIT ORDER STATUS ==========
window.submitOrderStatus = async function(event, orderId, status) {
    event.preventDefault();
    
    try {
        const response = await fetch(`/admin/orders/${orderId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ status: status })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await refreshData();
        }
    } catch (error) {
        console.error('Submit error:', error);
    }
};

// ========== TOGGLE NOTIFICATION ==========
function toggleNotification() {
    notificationEnabled = !notificationEnabled;
    const btn = document.getElementById('toggle-notification');
    if (btn) {
        btn.innerHTML = notificationEnabled ? 
            '<i class="fas fa-bell"></i> Notifikasi On' : 
            '<i class="fas fa-bell-slash"></i> Notifikasi Off';
    }
    localStorage.setItem('kitchen_notification', notificationEnabled ? 'on' : 'off');
}

// ========== INIT ==========
function init() {
    updateClock();
    setInterval(updateClock, 1000);
    
    updateTimers();
    setInterval(updateTimers, 1000);
    
    autoRefreshInterval = setInterval(refreshData, 10000);
    checkNewOrdersInterval = setInterval(checkNewOrders, 8000);
    
    initSound();
    
    const saved = localStorage.getItem('kitchen_notification');
    if (saved === 'off') {
        notificationEnabled = false;
        const btn = document.getElementById('toggle-notification');
        if (btn) btn.innerHTML = '<i class="fas fa-bell-slash"></i> Notifikasi Off';
    }
    
    const refreshBtn = document.getElementById('manual-refresh-btn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', refreshData);
    }
    
    const toggleBtn = document.getElementById('toggle-notification');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleNotification);
    }
    
    document.body.addEventListener('click', () => {
        if (audioContext && audioContext.state === 'suspended') {
            audioContext.resume();
        }
    }, { once: true });
    
    window.addEventListener('beforeunload', () => {
        if (autoRefreshInterval) clearInterval(autoRefreshInterval);
        if (checkNewOrdersInterval) clearInterval(checkNewOrdersInterval);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
</script>
@endpush