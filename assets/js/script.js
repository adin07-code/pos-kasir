// Tambah ke Keranjang
function addToCart(id) {
    $.post('api/add_to_cart.php', { id: id }, function(response) {
        // Reload keranjang
        updateCart();
        // Notifikasi
        showNotification('Produk ditambahkan ke keranjang');
    }).fail(function() {
        showNotification('Gagal menambahkan produk', 'danger');
    });
}

// Update Kuantitas
function updateQty(idx, qty) {
    if (qty < 1) return;
    $.post('api/add_to_cart.php', { 
        action: 'update',
        index: idx,
        qty: qty 
    }, function(response) {
        updateCart();
    });
}

// Hapus dari Keranjang
function removeFromCart(idx) {
    $.post('api/remove_from_cart.php', { index: idx }, function(response) {
        updateCart();
        showNotification('Produk dihapus dari keranjang');
    });
}

// Update tampilan keranjang
function updateCart() {
    $.get('api/get_cart.php', function(html) {
        $('#cart-container').html(html);
    });
}

// Hitung Total dengan Diskon & Pajak
function hitungTotal() {
    let subtotal = getSubtotal();
    let diskonPersen = parseFloat($('#diskon_persen').val()) || 0;
    let pajakPersen = parseFloat($('#pajak_persen').val()) || 0;

    let diskonNominal = (subtotal * diskonPersen) / 100;
    let afterDiskon = subtotal - diskonNominal;
    let pajakNominal = (afterDiskon * pajakPersen) / 100;
    let total = afterDiskon + pajakNominal;

    $('#diskon_nominal').text(formatRupiah(diskonNominal));
    $('#pajak_nominal').text(formatRupiah(pajakNominal));
    $('#total_nominal').text(formatRupiah(total));
}

// Get Subtotal dari keranjang
function getSubtotal() {
    let text = $('#subtotal').text();
    return parseInt(text.replace(/[^\d]/g, ''));
}

// Format Rupiah
function formatRupiah(angka) {
    let formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    });
    return formatter.format(angka);
}

// Checkout / Bayar
function checkout() {
    let diskonPersen = parseFloat($('#diskon_persen').val()) || 0;
    let pajakPersen = parseFloat($('#pajak_persen').val()) || 0;

    $.post('api/checkout.php', {
        diskon_persen: diskonPersen,
        pajak_persen: pajakPersen
    }, function(response) {
        let data = JSON.parse(response);
        if (data.success) {
            // Tampilkan modal dengan hasil transaksi
            let html = `
                <div class="text-center mb-3">
                    <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                </div>
                <p><strong>No. Transaksi:</strong> ${data.no_transaksi}</p>
                <p><strong>Tanggal:</strong> ${data.tanggal}</p>
                <hr>
                <p><strong>Subtotal:</strong> ${formatRupiah(data.subtotal)}</p>
                <p><strong>Diskon:</strong> ${formatRupiah(data.diskon)}</p>
                <p><strong>Pajak:</strong> ${formatRupiah(data.pajak)}</p>
                <h4 class="text-success"><strong>Total:</strong> ${formatRupiah(data.total)}</h4>
            `;
            $('#modal-body-content').html(html);
            new bootstrap.Modal(document.getElementById('modalBayar')).show();
        } else {
            showNotification(data.message || 'Checkout gagal', 'danger');
        }
    }).fail(function() {
        showNotification('Error pada server', 'danger');
    });
}

// Notifikasi Toast
function showNotification(message, type = 'success') {
    const alertDiv = $('<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; width: auto;">' + 
        message + 
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
        '</div>');
    
    $('body').append(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// Hitung total saat halaman load
$(document).ready(function() {
    hitungTotal();
    // Re-hitung setiap ada perubahan diskon/pajak
    $(document).on('change', '#diskon_persen, #pajak_persen', function() {
        hitungTotal();
    });
});
