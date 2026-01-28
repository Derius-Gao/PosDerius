@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
<h2 class="mb-4">Transaksi Penjualan</h2>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Scan Barcode / Pilih Produk</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" id="barcode-input" class="form-control form-control-lg" placeholder="Scan barcode atau ketik barcode..." autofocus>
                </div>
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-sm table-eclipse align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cart-items">
                            <!-- Cart items will be added here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-total">
            <div class="card-header">
                <h5>Total</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Subtotal</label>
                    <input type="text" id="subtotal" class="form-control subtotal-field" value="Rp 0" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Uang Bayar</label>
                    <input type="number" id="payment-amount" class="form-control" min="0" step="1000" value="0">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kembalian</label>
                    <input type="text" id="change-amount" class="form-control subtotal-field" value="Rp 0" readonly>
                </div>
                <button type="button" id="process-transaction" class="btn btn-success w-100" disabled>
                    <i class="bi bi-check-circle"></i> Proses Transaksi
                </button>
                <button type="button" id="clear-cart" class="btn btn-outline-danger w-100 mt-2">
                    <i class="bi bi-x-circle"></i> Hapus Semua
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Otorisasi Leader Kasir untuk hapus item -->
<div class="modal fade" id="leaderApprovalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="leaderApprovalForm">
                <div class="modal-header">
                    <h5 class="modal-title">Otorisasi Leader Kasir</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">
                        Untuk menghapus item dari daftar transaksi, minta Leader/Kepala Kasir memasukkan email dan password akun mereka.
                    </p>
                    <div class="mb-2">
                        <label for="leader-password" class="form-label">Password</label>
                        <input type="password" id="leader-password" class="form-control" required>
                    </div>
                    <div id="leader-approval-error" class="text-danger small"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-shield-lock"></i> Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card-total {
    background: radial-gradient(circle at top left, rgba(37, 99, 235, 0.28), rgba(15, 23, 42, 0.98));
}

.card-total .form-label {
    color: #fdfcf7;
}

.subtotal-field {
    background: rgba(15, 23, 42, 0.95);
    color: #fdfcf7;
    border-color: rgba(148, 163, 184, 0.6);
}

.subtotal-field:read-only {
    cursor: default;
}
</style>

@push('scripts')
<script>
let cart = [];
let pendingDeleteProductId = null;
let products = @json($products);

document.getElementById('barcode-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const barcode = this.value.trim();
        if (barcode) {
            addProductByBarcode(barcode);
            this.value = '';
        }
    }
});

function addProductByBarcode(barcode) {
    const product = products.find(p => p.barcode === barcode);
    if (!product) {
        alert('Produk tidak ditemukan!');
        return;
    }
    if (product.stock <= 0) {
        alert('Stok produk habis!');
        return;
    }
    addToCart(product);
}

function addToCart(product) {
    const existingItem = cart.find(item => item.id === product.id);
    if (existingItem) {
        if (existingItem.quantity >= product.stock) {
            alert('Stok tidak mencukupi!');
            return;
        }
        existingItem.quantity++;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: parseFloat(product.selling_price),
            quantity: 1,
            stock: product.stock
        });
    }
    updateCartDisplay();
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    updateCartDisplay();
}

function requestRemoveFromCart(productId) {
    pendingDeleteProductId = productId;
    const errorEl = document.getElementById('leader-approval-error');
    const pwdEl = document.getElementById('leader-password');
    if (errorEl) errorEl.textContent = '';
    if (pwdEl) pwdEl.value = '';

    const modalEl = document.getElementById('leaderApprovalModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
}

function updateQuantity(productId, change) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        const newQuantity = item.quantity + change;
        if (newQuantity <= 0) {
            requestRemoveFromCart(productId);
        } else if (newQuantity > item.stock) {
            alert('Stok tidak mencukupi!');
        } else {
            item.quantity = newQuantity;
            updateCartDisplay();
        }
    }
}

function updateCartDisplay() {
    const cartItems = document.getElementById('cart-items');
    cartItems.innerHTML = '';
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<tr><td colspan="5" class="text-center">Keranjang kosong</td></tr>';
        document.getElementById('process-transaction').disabled = true;
    } else {
        cart.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.name}</td>
                <td>Rp ${item.price.toLocaleString('id-ID')}</td>
                <td>
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <input type="number" class="form-control text-center" value="${item.quantity}" min="1" max="${item.stock}" onchange="setQuantity(${item.id}, this.value)">
                        <button class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                </td>
                <td>Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</td>
                <td><button class="btn btn-sm btn-danger" onclick="requestRemoveFromCart(${item.id})"><i class="bi bi-trash"></i></button></td>
            `;
            cartItems.appendChild(row);
        });
        document.getElementById('process-transaction').disabled = false;
    }
    
    updateTotals();
}

function setQuantity(productId, quantity) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        const qty = parseInt(quantity);
        if (qty <= 0) {
            requestRemoveFromCart(productId);
        } else if (qty > item.stock) {
            alert('Stok tidak mencukupi!');
            updateCartDisplay();
        } else {
            item.quantity = qty;
            updateCartDisplay();
        }
    }
}

function updateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    document.getElementById('subtotal').value = 'Rp ' + subtotal.toLocaleString('id-ID');
    
    const paymentAmount = parseFloat(document.getElementById('payment-amount').value) || 0;
    const change = paymentAmount - subtotal;
    document.getElementById('change-amount').value = 'Rp ' + (change >= 0 ? change.toLocaleString('id-ID') : '0');
}

document.getElementById('payment-amount').addEventListener('input', updateTotals);

// Handle leader approval form submit
const leaderApprovalForm = document.getElementById('leaderApprovalForm');
if (leaderApprovalForm) {
    leaderApprovalForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const password = document.getElementById('leader-password').value;
        const errorEl = document.getElementById('leader-approval-error');

        if (!pendingDeleteProductId) {
            if (errorEl) errorEl.textContent = 'Tidak ada item yang dipilih untuk dihapus.';
            return;
        }

        fetch('{{ route("transactions.authorize-delete-item") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ password })
        })
            .then(async response => {
                const data = await response.json();
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Otorisasi gagal.');
                }
                return data;
            })
            .then(() => {
                const modalEl = document.getElementById('leaderApprovalModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();

                if (pendingDeleteProductId !== null) {
                    removeFromCart(pendingDeleteProductId);
                    pendingDeleteProductId = null;
                }
            })
            .catch(err => {
                if (errorEl) errorEl.textContent = err.message;
            });
    });
}

document.getElementById('process-transaction').addEventListener('click', function() {
    if (cart.length === 0) {
        alert('Keranjang kosong!');
        return;
    }
    
    const paymentAmount = parseFloat(document.getElementById('payment-amount').value) || 0;
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    if (paymentAmount < subtotal) {
        alert('Jumlah pembayaran tidak mencukupi!');
        return;
    }
    
    const items = cart.map(item => ({
        product_id: item.id,
        quantity: item.quantity
    }));
    
    fetch('{{ route("transactions.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            items: items,
            payment_amount: paymentAmount
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '{{ route("transactions.show", ":id") }}'.replace(':id', data.transaction.id);
        } else {
            alert(data.message || 'Terjadi kesalahan!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan!');
    });
});

document.getElementById('clear-cart').addEventListener('click', function() {
    if (confirm('Hapus semua item dari keranjang?')) {
        cart = [];
        updateCartDisplay();
        document.getElementById('payment-amount').value = '0';
        updateTotals();
    }
});

updateCartDisplay();
</script>
@endpush
@endsection
