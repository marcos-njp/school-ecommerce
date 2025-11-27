<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | ShopSimply</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        .order-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            transition: all 0.2s ease-in-out;
        }
        .order-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            transform: translateY(-2px);
        }
        .order-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="index.php">
                <i class="fa-solid fa-shapes text-primary me-2"></i>ShopSimply.
            </a>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-light rounded-pill px-3" title="Back to Shop">
                    <i class="fa-solid fa-store me-1"></i> Shop
                </a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="container py-5">
        <div class="mb-4">
            <h2 class="fw-bolder text-dark mb-1">Order History</h2>
            <p class="text-muted">A record of all your completed purchases.</p>
        </div>

        <!-- Orders List Container -->
        <div class="row g-4" id="orders-container">
            <!-- Loading Spinner -->
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-2">Fetching your orders...</p>
            </div>
        </div>
    </div>

    <!-- JavaScript to Fetch and Render Orders -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const container = document.getElementById('orders-container');
            
            fetch('api/my-orders.php')
                .then(response => response.json())
                .then(data => {
                    container.innerHTML = ''; // Clear spinner

                    if (data.length === 0) {
                        container.innerHTML = `
                            <div class="col-12 text-center py-5">
                                <div class="opacity-50">
                                    <i class="fa-solid fa-file-invoice fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No orders found.</h5>
                                    <p class="text-muted small">Your purchase history will appear here.</p>
                                </div>
                            </div>`;
                        return;
                    }

                    // Loop through each order
                    data.forEach(order => {
                        // Format the date
                        const date = new Date(order.created_at).toLocaleDateString('en-US', {
                            year: 'numeric', month: 'long', day: 'numeric'
                        });

                        // Build the HTML for the items list
                        let itemsHtml = '';
                        order.items.forEach(item => {
                            itemsHtml += `
                                <div class="d-flex justify-content-between small mb-2">
                                    <span class="text-muted">${item.quantity}x ${item.name}</span>
                                    <span class="text-muted">₱${parseFloat(item.price_at_purchase).toLocaleString()}</span>
                                </div>`;
                        });

                        // Create the order card
                        const card = `
                            <div class="col-12">
                                <div class="card order-card">
                                    <div class="card-header order-header p-3 px-4 d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-bold text-dark">Order #${order.id}</span>
                                            <small class="text-muted ms-2">(${date})</small>
                                        </div>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                            ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                                        </span>
                                    </div>
                                    <div class="card-body p-4">
                                        <h6 class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.7rem;">Items</h6>
                                        ${itemsHtml}
                                    </div>
                                    <div class="card-footer bg-white p-3 px-4 border-0 d-flex justify-content-end align-items-center">
                                        <span class="text-muted me-2">Total Paid:</span>
                                        <span class="fw-bold text-primary fs-5">₱${parseFloat(order.total_amount).toLocaleString()}</span>
                                    </div>
                                </div>
                            </div>
                        `;
                        container.innerHTML += card;
                    });
                })
                .catch(err => {
                    console.error('Error fetching orders:', err);
                    container.innerHTML = '<div class="alert alert-danger">Could not load orders.</div>';
                });
        });
    </script>
</body>
</html>