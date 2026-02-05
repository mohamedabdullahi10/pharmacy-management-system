<?php
/**
 * POS Console for Cashier
 */
require_once '../config/Database.php';
require_once '../classes/Medicine.php';
require_once '../classes/Sale.php';

use Classes\Medicine;
use Classes\Sale;



$title = "POS";
require_once '../includes/header.php';

$medObj = new Medicine();
$saleObj = new Sale();

?>
<style>
    .product-card {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid transparent !important;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(13, 110, 253, 0.15) !important;
        border-color: rgba(13, 110, 253, 0.3) !important;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    /* Custom Scrollbar for the medicine grid */
    #quickPickGridParent::-webkit-scrollbar {
        width: 6px;
    }
    #quickPickGridParent::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    #quickPickGridParent::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 10px;
    }
    #quickPickGridParent::-webkit-scrollbar-thumb:hover {
        background: #aaa;
    }
</style>


<div class="row g-4 h-100">
    <!-- Left Column: Search and Product Selection -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex align-items-center mb-3">
                    <h5 class="fw-bold mb-0 me-auto">Billing Terminal (Cashier)</h5>
                    <span class="badge bg-light text-primary px-3 py-2 rounded-pill">
                        <i class="fas fa-clock me-2"></i> <?php echo date('H:i'); ?>
                    </span>
                </div>
                
                <div class="position-relative">
                    <span class="position-absolute translate-middle-y top-50 start-0 ps-3 text-muted">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="medSearch" class="form-control form-control-lg border-0 bg-light ps-5 shadow-none" 
                           placeholder="Search or Scan Barcode..." autocomplete="off">
                </div>
            </div>
            
            <div class="card-body px-4 pb-4 overflow-auto" id="quickPickGridParent" style="max-height: 600px;">

                <div class="row g-3" id="quickPickGrid">
                    <!-- Medicine cards will be loaded here -->
                    <div class="col-12 text-center py-5 opacity-50">
                        <div class="spinner-border text-primary mb-3" role="status"></div>
                        <p>Loading medicines...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Cart and Payment -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Order Summary</h5>
                <button class="btn btn-sm btn-link text-danger text-decoration-none p-0" onclick="clearCart()">
                    <i class="fas fa-trash-can"></i> Clear
                </button>
            </div>
            
            <div class="card-body px-4 d-flex flex-column h-100">
                <!-- Cart Container -->
                <div class="flex-grow-1 overflow-auto mb-4" id="cartContainer" style="max-height: 400px;">
                    <div class="text-center py-5 opacity-25" id="emptyCart">
                        <i class="fas fa-shopping-basket fa-4x mb-3"></i>
                        <h6>Empty Cart</h6>
                    </div>
                    <table class="table align-middle d-none" id="cartTable">
                        <tbody id="cartItems">
                            <!-- JS Items -->
                        </tbody>
                    </table>
                </div>
                
                <div class="border-top pt-4">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">CUSTOMER INFO</label>
                        <input type="text" id="customerName" class="form-control bg-light border-0" placeholder="Walk-in Customer" value="Walk-in Customer">
                        <input type="hidden" id="customerSelect" value="">
                        <small class="text-muted">For credit sales, use the button below to select a registered customer</small>
                    </div>
                    
                    <div class="mb-3" id="creditCustomerSection" style="display: none;">
                        <button type="button" class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#selectCustomerModal">
                            <i class="fas fa-user-check me-2"></i> Select Registered Customer
                        </button>
                        <div id="selectedCustomerInfo" class="mt-2 p-2 bg-light rounded d-none">
                            <small class="text-muted">Selected: </small>
                            <strong id="selectedCustomerName"></strong>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold" id="lblSubtotal"><?php echo formatCurrency(0); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted">Discount (%)</span>
                        <input type="number" id="discountInput" class="form-control text-end p-0 bg-transparent border-0" 
                               style="width: 60px; font-weight: bold;" value="0" min="0" max="100" onchange="updateCartTotals()">
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-5 fw-bold text-dark">GRAND TOTAL</span>
                        <span class="fs-4 fw-bold text-primary" id="lblFinalTotal"><?php echo formatCurrency(0); ?></span>
                    </div>
                    
                    <div class="payment-methods mb-4">
                        <label class="small fw-bold text-muted mb-3 d-block">PAYMENT METHOD</label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="payCash" value="cash" checked>
                                <label class="btn btn-outline-primary w-100 py-3 rounded-4" for="payCash">
                                    <i class="fas fa-money-bill-wave d-block mb-1"></i> Cash
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="payCard" value="card">
                                <label class="btn btn-outline-primary w-100 py-3 rounded-4" for="payCard">
                                    <i class="fas fa-credit-card d-block mb-1"></i> Card
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="payCredit" value="credit">
                                <label class="btn btn-outline-danger w-100 py-3 rounded-4" for="payCredit">
                                    <i class="fas fa-hand-holding-dollar d-block mb-1"></i> Credit
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="payOnline" value="online">
                                <label class="btn btn-outline-primary w-100 py-3 rounded-4" for="payOnline">
                                    <i class="fas fa-mobile-screen d-block mb-1"></i> Online
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary btn-lg w-100 py-3 rounded-4 fw-bold shadow-sm" id="btnProcessSale" disabled onclick="submitSale()">
                        PROCESS PAYMENT <i class="fas fa-check-circle ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Customer Selection Modal -->
<div class="modal fade" id="selectCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0">Select Registered Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="text" id="customerSearchInput" class="form-control mb-3" placeholder="Search customer by name or phone...">
                <div id="customerList" style="max-height: 300px; overflow-y: auto;">
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading customers...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let cart = [];

    // Search functionality
    document.getElementById('medSearch').addEventListener('input', function(e) {
        loadMedicines(e.target.value);
    });

    // Auto-focus search on page load
    document.addEventListener('keydown', (e) => {
        if (e.key === 'F2') { 
            document.getElementById('medSearch').focus();
        }
    });

    function loadMedicines(term = '') {
        const grid = document.getElementById('quickPickGrid');
        
        fetch(`<?php echo BASE_URL; ?>ajax/search_meds.php?term=${term}`)
            .then(res => res.json())
            .then(data => {
                // Barcode Auto-Add Logic
                if (term.length >= 3) {
                    const barcodeMatch = data.find(m => m.barcode === term);
                    if (barcodeMatch && data.length === 1) {
                        addToCart(barcodeMatch);
                        document.getElementById('medSearch').value = '';
                        loadMedicines(''); // reset grid
                        return;
                    }
                }

                grid.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(med => {
                        let col = document.createElement('div');
                        col.className = 'col-md-4 col-sm-6';
                        
                        let isLowStock = parseInt(med.total_quantity) <= parseInt(med.min_stock_level);
                        let stockBadgeClass = isLowStock ? 'bg-danger' : 'bg-success-subtle text-success';
                        
                        col.innerHTML = `
                            <div class="card h-100 border-0 shadow-sm rounded-4 product-card cursor-pointer" onclick='addToCart(${JSON.stringify(med).replace(/'/g, "&apos;")})'>
                                <div class="card-body p-3">
                                    <div class="mb-2 d-flex justify-content-between align-items-start">
                                        <span class="badge ${stockBadgeClass} rounded-pill">
                                            ${med.total_quantity} In Stock
                                        </span>
                                        <h6 class="fw-bold mb-0 text-primary">$${parseFloat(med.selling_price).toFixed(2)}</h6>
                                    </div>
                                    <h6 class="fw-bold mb-1 text-truncate" title="${med.name}">${med.name}</h6>
                                    <p class="small text-muted mb-0 text-truncate">${med.generic_name || 'No generic name'}</p>
                                </div>
                            </div>
                        `;
                        grid.appendChild(col);
                    });
                } else {
                    grid.innerHTML = `
                        <div class="col-12 text-center py-5 opacity-50">
                            <i class="fas fa-search fa-3x mb-3"></i>
                            <p>No medicines found matching "${term}"</p>
                        </div>
                    `;
                }
            })
            .catch(err => {
                console.error('Error fetching meds:', err);
                grid.innerHTML = '<div class="col-12 text-center py-5 text-danger">Error loading medicines.</div>';
            });
    }

    function addToCart(med) {
        if (med.total_quantity <= 0) {
            alert("This medicine is out of stock!");
            return;
        }

        let existing = cart.find(i => i.id == med.id);
        if (existing) {
            if (existing.qty < med.total_quantity) {
                existing.qty++;
            } else {
                alert("Cannot add more. Max stock reached.");
            }
        } else {
            cart.push({
                id: med.id,
                name: med.name,
                price: parseFloat(med.selling_price),
                qty: 1,
                max: med.total_quantity
            });
        }
        renderCart();
    }

    function renderCart() {
        let itemsBox = document.getElementById('cartItems');
        let emptyBox = document.getElementById('emptyCart');
        let tableBox = document.getElementById('cartTable');
        let processBtn = document.getElementById('btnProcessSale');
        
        itemsBox.innerHTML = '';
        if (cart.length === 0) {
            emptyBox.classList.remove('d-none');
            tableBox.classList.add('d-none');
            processBtn.disabled = true;
        } else {
            emptyBox.classList.add('d-none');
            tableBox.classList.remove('d-none');
            processBtn.disabled = false;
            
            cart.forEach((item, index) => {
                let tr = document.createElement('tr');
                tr.innerHTML = `
                    <td width="55%">
                        <div class="fw-bold small">${item.name}</div>
                        <small class="text-muted">$${item.price.toFixed(2)}/unit</small>
                    </td>
                    <td width="30%">
                        <div class="input-group input-group-sm">
                            <button class="btn btn-light border-0" onclick="updateQty(${index}, -1)">-</button>
                            <input type="text" class="form-control border-0 text-center fw-bold bg-light" value="${item.qty}" readonly>
                            <button class="btn btn-light border-0" onclick="updateQty(${index}, 1)">+</button>
                        </div>
                    </td>
                    <td width="15%" class="text-end fw-bold">
                        $${(item.price * item.qty).toFixed(2)}
                    </td>
                `;
                itemsBox.appendChild(tr);
            });
        }
        updateCartTotals();
    }

    function updateQty(index, delta) {
        let item = cart[index];
        item.qty += delta;
        if (item.qty <= 0) cart.splice(index, 1);
        else if (item.qty > item.max) item.qty = item.max;
        renderCart();
    }

    function updateCartTotals() {
        let subtotal = cart.reduce((acc, item) => acc + (item.price * item.qty), 0);
        let disc = parseFloat(document.getElementById('discountInput').value) || 0;
        let final = subtotal - (subtotal * (disc / 100));
        
        document.getElementById('lblSubtotal').innerText = '$' + subtotal.toFixed(2);
        document.getElementById('lblFinalTotal').innerText = '$' + final.toFixed(2);
    }

    function clearCart() {
        if (confirm("Clear current order?")) {
            cart = [];
            renderCart();
        }
    }

    function submitSale() {
        const payMethod = document.querySelector('input[name="payment_method"]:checked').value;
        const customerId = document.getElementById('customerSelect').value;
        const customerName = document.getElementById('customerName').value;

        if (payMethod === 'credit' && !customerId) {
            alert("🛑 ERROR: Only registered customers can take items on Credit. Please select a customer from the list.");
            return;
        }

        if (!confirm("Confirm sale and generate receipt?")) return;
        
        const btn = document.getElementById('btnProcessSale');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';

        let subtotal = cart.reduce((acc, item) => acc + (item.price * item.qty), 0);
        let disc = parseFloat(document.getElementById('discountInput').value) || 0;
        let final = subtotal - (subtotal * (disc / 100));

        let data = {
            customer_name: customerName,
            customer_id: customerId, // Added customer ID
            payment_method: payMethod,
            total_amount: subtotal,
            discount: disc,
            final_amount: final,
            items: cart.map(i => ({
                medicine_id: i.id,
                quantity: i.qty,
                price: i.price
            }))
        };

        fetch('<?php echo BASE_URL; ?>ajax/process_sale.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                // Open Receipt in a small popup for thermal printing
                const receiptUrl = `<?php echo BASE_URL; ?>admin/receipt.php?id=${res.id}`;
                const printWin = window.open(receiptUrl, 'Receipt', 'width=400,height=600');
                
                alert("Sale Successful! Invoice: " + res.invoice);
                window.location.reload();
            } else {
                alert("Error: " + (res.message || "Unknown error occurred"));
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        })
        .catch(err => {
            alert("Network error: Could not process sale.");
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
    }

    // Initialize UI
    document.addEventListener("DOMContentLoaded", () => {
        renderCart();
        loadMedicines();

        // Show/hide customer selection button based on payment method
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const creditSection = document.getElementById('creditCustomerSection');
                if (this.value === 'credit') {
                    creditSection.style.display = 'block';
                } else {
                    creditSection.style.display = 'none';
                    // Reset customer selection
                    document.getElementById('customerSelect').value = '';
                    document.getElementById('customerName').value = 'Walk-in Customer';
                    document.getElementById('selectedCustomerInfo').classList.add('d-none');
                }
            });
        });

        // Load customers when modal opens
        const customerModal = document.getElementById('selectCustomerModal');
        customerModal.addEventListener('show.bs.modal', function () {
            loadCustomers('');
        });

        // Customer search
        document.getElementById('customerSearchInput').addEventListener('input', function(e) {
            loadCustomers(e.target.value);
        });
    });

    function loadCustomers(term) {
        const list = document.getElementById('customerList');
        fetch(`<?php echo BASE_URL; ?>ajax/search_customers.php?term=${term}`)
            .then(res => res.json())
            .then(data => {
                list.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(customer => {
                        const div = document.createElement('div');
                        div.className = 'p-3 border-bottom cursor-pointer hover-bg-light';
                        div.style.cursor = 'pointer';
                        div.innerHTML = `
                            <div class="fw-bold">${customer.customer_name}</div>
                            <small class="text-muted">${customer.customer_phone || 'No phone'} • Debt: $${customer.total_debt}</small>
                        `;
                        div.onclick = () => selectCustomer(customer);
                        list.appendChild(div);
                    });
                } else {
                    list.innerHTML = '<div class="text-center py-3 text-muted">No customers found</div>';
                }
            })
            .catch(err => {
                list.innerHTML = '<div class="text-center py-3 text-danger">Error loading customers</div>';
            });
    }

    function selectCustomer(customer) {
        document.getElementById('customerSelect').value = customer.id;
        document.getElementById('customerName').value = customer.customer_name;
        document.getElementById('selectedCustomerName').textContent = customer.customer_name;
        document.getElementById('selectedCustomerInfo').classList.remove('d-none');
        
        // Close modal
        bootstrap.Modal.getInstance(document.getElementById('selectCustomerModal')).hide();
    }
</script>

<?php require_once '../includes/footer.php'; ?>
