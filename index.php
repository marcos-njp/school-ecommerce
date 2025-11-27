<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSimply | Premium Tech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top bg-white/90 backdrop-blur border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark tracking-tight" href="index.php">
                <i class="fa-solid fa-shapes text-primary me-2"></i>ShopSimply.
            </a>
            <button class="btn btn-light position-relative rounded-circle" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
                <i class="fa-solid fa-bag-shopping"></i>
                <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark border border-white">0</span>
            </button>
        </div>
    </nav>


    <header class="py-5 bg-light border-bottom">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1">
                    <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill fw-bold">NEW ARRIVALS</span>
                    <h1 class="display-4 fw-bolder text-dark mb-3 ls-tight">Equip your workspace <br>with excellence.</h1>
                    <p class="lead text-muted mb-4" style="max-width: 500px;">Curated technology for professionals. Free shipping on all orders over ₱5,000.</p>

                    <div class="input-group shadow-sm rounded-3 overflow-hidden bg-white p-1" style="max-width: 400px;">
                        <span class="input-group-text bg-white border-0 ps-3"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="search-input" class="form-control border-0 shadow-none" placeholder="Search products..." onkeyup="handleSearch(event)">
                    </div>
                </div>


            </div>
        </div>
    </header>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
            <div class="d-flex gap-2 overflow-auto" id="category-filters">
                <button class="btn btn-dark rounded-pill px-4 shadow-sm" onclick="filterCategory('All', this)">All Products</button>
                <button class="btn btn-outline-secondary border-0 rounded-pill px-3 small" onclick="filterCategory('Smartphones', this)">Smartphones</button>
                <button class="btn btn-outline-secondary border-0 rounded-pill px-3 small" onclick="filterCategory('Laptops', this)">Laptops</button>
                <button class="btn btn-outline-secondary border-0 rounded-pill px-3 small" onclick="filterCategory('Accessories', this)">Accessories</button>
            </div>
            <select id="sort-select" class="form-select form-select-sm w-auto border-0 fw-bold bg-light" onchange="fetchProducts(1)">
                <option value="default">Sort: Featured</option>
                <option value="price_asc">Price: Low to High</option>
                <option value="popularity">Popularity</option>
            </select>
        </div>
    </div>

    <div class="container py-5">
        <div id="product-list" class="row">
        </div>

        <div class="d-flex justify-content-center mt-4">
            <nav>
                <ul class="pagination" id="pagination-controls"></ul>
            </nav>
        </div>
    </div>

    <div class="offcanvas offcanvas-end border-0 shadow-lg" tabindex="-1" id="cartOffcanvas" style="width: 400px;">
        <div class="offcanvas-header border-bottom bg-white py-4">
            <h5 class="offcanvas-title fw-bold ls-tight">Shopping Bag (<span id="cart-count-header">0</span>)</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body p-4">
            <div id="cart-items" class="d-flex flex-column gap-4">
            </div>
        </div>

        <div class="offcanvas-header d-block bg-light border-top p-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Subtotal</span>
                <span class="fw-bold text-dark" id="cart-total">₱0.00</span>
            </div>
            <p class="text-muted small mb-4" style="font-size: 0.75rem;">Shipping & taxes calculated at checkout.</p>

            <button onclick="goToCheckout()" class="btn btn-dark w-100 py-3 fw-bold shadow-sm d-flex justify-content-between align-items-center px-4">
                <span>Checkout</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>

</html>