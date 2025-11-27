<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | ShopSimply</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }

        .form-control,
        .form-select {
            padding: 0.75rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 2px rgba(15, 23, 42, 0.1);
        }

        .summary-card {
            position: sticky;
            top: 2rem;
        }

        /* === RECEIPT MODAL DESIGN === */
        .receipt-modal .modal-content {
            background: transparent;
            border: none;
        }

        .receipt-card {
            background: white;
            border-radius: 0;
            position: relative;
            overflow: hidden;
            filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.15));
            clip-path: polygon(0% 0%, 100% 0%, 100% 100%,
                    97% 98%, 94% 100%, 91% 98%, 88% 100%, 85% 98%, 82% 100%, 79% 98%, 76% 100%, 73% 98%, 70% 100%, 67% 98%, 64% 100%, 61% 98%, 58% 100%, 55% 98%, 52% 100%, 49% 98%, 46% 100%, 43% 98%, 40% 100%, 37% 98%, 34% 100%, 31% 98%, 28% 100%, 25% 98%, 22% 100%, 19% 98%, 16% 100%, 13% 98%, 10% 100%, 7% 98%, 4% 100%, 1% 98%, 0% 100%);
            padding-bottom: 20px;
        }

        .receipt-header {
            background: #0f172a;
            color: white;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
        }

        .receipt-body {
            padding: 2rem;
            text-align: center;
        }

        .dashed-line {
            border-top: 2px dashed #e2e8f0;
            margin: 1.5rem 0;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row g-5">

            <div class="col-lg-7">
                <div class="mb-4">
                    <a href="index.php" class="text-decoration-none text-muted small"><i class="fa-solid fa-arrow-left me-1"></i> Return to Shop</a>
                    <h2 class="fw-bold mt-2">Checkout</h2>
                </div>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body px-4 py-4">
                        <h6 class="fw-bold mb-3"><i class="fa-regular fa-user me-2 text-muted"></i>Contact</h6>
                        <input type="email" class="form-control" value="john.doe@example.com">
                    </div>
                </div>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body px-4 py-4">
                        <h6 class="fw-bold mb-3"><i class="fa-solid fa-truck-fast me-2 text-muted"></i>Shipping</h6>
                        <div class="row g-2">
                            <div class="col-6"><input type="text" class="form-control" value="John"></div>
                            <div class="col-6"><input type="text" class="form-control" value="Doe"></div>
                            <div class="col-12"><input type="text" class="form-control" value="123 Tech Avenue"></div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body px-4 py-4">
                        <h6 class="fw-bold mb-3"><i class="fa-regular fa-credit-card me-2 text-muted"></i>Payment</h6>
                        <div class="alert alert-light border small"><i class="fa-solid fa-lock me-2"></i> Encrypted</div>
                        <input type="text" class="form-control mb-2" value="4242 4242 4242 4242">
                        <div class="row g-2">
                            <div class="col-6"><input type="text" class="form-control" placeholder="MM/YY"></div>
                            <div class="col-6"><input type="text" class="form-control" placeholder="CVV"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card shadow-sm border-0 summary-card">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Order Summary</h5>
                        <div id="checkout-items" class="mb-4 border-bottom pb-3" style="max-height: 300px; overflow-y: auto;"></div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold" id="checkout-subtotal">₱0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4 pt-3 border-top">
                            <span class="h5 fw-bold">Total</span>
                            <span class="h5 fw-bold text-primary" id="checkout-total">₱0.00</span>
                        </div>

                        <button class="btn btn-dark w-100 py-3 fw-bold shadow-sm" onclick="processOrder()" id="pay-btn">Pay Now</button>
                        <p class="text-center text-muted small mt-3"><i class="fa-solid fa-shield-halved me-1"></i> Secure Checkout</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade receipt-modal" id="successModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="receipt-card">
                    <div class="receipt-header">
                        <div class="bg-success bg-opacity-25 rounded-circle d-inline-flex p-3 mb-3">
                            <i class="fa-solid fa-check fa-2x text-success"></i>
                        </div>
                        <h4 class="fw-bold mb-0">Payment Successful</h4>
                        <p class="small opacity-75 mb-0">Thank you for your purchase!</p>
                    </div>
                    <div class="receipt-body">
                        <p class="text-muted small text-uppercase fw-bold mb-1">Order Reference</p>
                        <h2 class="fw-bold text-dark mb-0" id="success-order-id">#0000</h2>

                        <div class="dashed-line"></div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="text-muted">Amount Paid</span>
                            <span class="fw-bold fs-4 text-primary" id="success-total">₱0.00</span>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="orders.php" class="btn btn-dark py-2">Track Order</a>
                            <a href="index.php" class="btn btn-outline-secondary border-0 py-2">Return to Shop</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", loadCheckoutSummary);

        function loadCheckoutSummary() {
            const list = document.getElementById('checkout-items');
            const subtotalEl = document.getElementById('checkout-subtotal');
            const totalEl = document.getElementById('checkout-total');
            list.innerHTML = '';
            let total = 0;

            // Kick user out if cart is empty
            if (!localCart || localCart.length === 0) {
                window.location.href = 'index.php';
                return;
            }

            localCart.forEach(item => {
                total += parseFloat(item.price);
                list.innerHTML += `
                    <div class="d-flex align-items-center mb-3">
                        <div class="position-relative me-3">
                             <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="width: 64px; height: 64px;">
                                ${item.image ? `<img src="${item.image}" style="width: 80%; height: 80%; object-fit: contain;">` : '<i class="fa-solid fa-box text-muted"></i>'}
                             </div>
                             <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary" style="font-size: 0.6rem;">1</span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 small fw-bold">${item.name}</h6>
                        </div>
                        <span class="text-muted small">₱${item.price.toLocaleString()}</span>
                    </div>`;
            });

            const formattedTotal = "₱" + total.toLocaleString(undefined, {
                minimumFractionDigits: 2
            });
            subtotalEl.innerText = formattedTotal;
            totalEl.innerText = formattedTotal;
            document.getElementById('success-total').innerText = formattedTotal;
        }

        function processOrder() {
            const btn = document.getElementById('pay-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-2"></i> Processing...';

            // FIXED: Sending items directly to server to prevent "Sync" errors
            fetch('api/orders.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        user_id: 2,
                        items: localCart // Sending the cart from frontend
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Server Error: " + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.message === "Order placed successfully") {
                        document.getElementById('success-order-id').innerText = "#" + data.order_id;

                        // Clear Cart
                        localCart = [];
                        localStorage.setItem('shopSimplyCart', JSON.stringify(localCart));

                        // Show Receipt Modal
                        new bootstrap.Modal(document.getElementById('successModal')).show();
                    } else {
                        alert("Failed: " + data.message);
                        btn.disabled = false;
                        btn.innerText = "Pay Now";
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("System Error: Please check the console for details.");
                    btn.disabled = false;
                    btn.innerText = "Pay Now";
                });
        }
    </script>
</body>

</html>