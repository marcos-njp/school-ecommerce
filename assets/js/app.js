// ==========================================
// GLOBAL STATE & PERSISTENCE
// ==========================================
let localCart = JSON.parse(localStorage.getItem('shopSimplyCart')) || [];
let currentPage = 1;
let currentCategory = 'All';
let currentSearch = '';

// ==========================================
// INITIALIZATION
// ==========================================
document.addEventListener("DOMContentLoaded", () => {
    // Only fetch products if we are on the main shop page
    if (document.getElementById('product-list')) {
        fetchProducts(1);
    }
    updateCartUI(); // Update badge on load
});

// ==========================================
// CORE SHOP LOGIC (Fetch, Search, Filter)
// ==========================================
function handleSearch(e) {
    if (e.key === 'Enter' || e.target.value === '') {
        currentSearch = e.target.value;
        fetchProducts(1);
    }
}

function filterCategory(cat, btnElement) {
    currentCategory = cat;
    document.querySelectorAll('#category-filters button').forEach(btn => {
        btn.className = 'btn btn-outline-secondary border-0 rounded-pill px-3 small'; // Minimal style
    });
    btnElement.className = 'btn btn-dark rounded-pill px-4 shadow-sm';
    fetchProducts(1);
}

function fetchProducts(page = 1) {
    currentPage = page;
    const sortValue = document.getElementById('sort-select').value;
    const productList = document.getElementById('product-list');

    productList.innerHTML = `
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
        </div>`;

    const url = `api/products.php?sort=${sortValue}&page=${page}&search=${currentSearch}&category=${currentCategory}`;

    fetch(url)
        .then(res => res.json())
        .then(data => {
            productList.innerHTML = '';
            const products = data.products;
            
            if (products.length === 0) {
                productList.innerHTML = '<div class="col-12 text-center py-5"><h5 class="text-muted fw-light">No products found.</h5></div>';
                return;
            }

            products.forEach(product => {
                let imageHtml = product.image_url 
                    ? `<img src="${product.image_url}" class="card-img-top p-4" alt="${product.name}" style="height: 200px; object-fit: contain;">`
                    : `<div class="card-img-wrapper bg-light d-flex align-items-center justify-content-center" style="height: 200px;"><i class="fa-solid fa-box-open fa-3x text-muted opacity-25"></i></div>`;

                const card = `
                    <div class="col-md-4 col-lg-3 mb-4">
                        <div class="card h-100 border-0 shadow-sm product-card" style="transition: all 0.2s;">
                            ${imageHtml}
                            <div class="card-body p-4 d-flex flex-column">
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">${product.category}</small>
                                <h6 class="card-title fw-bold text-dark mt-2 mb-1">${product.name}</h6>
                                <p class="card-text text-muted small card-text-clamp mb-3">${product.description ? product.description : "No description available."}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-dark">₱${product.price.toLocaleString()}</span>
                                    <button class="btn btn-dark btn-sm rounded-circle" style="width: 32px; height: 32px;" 
                                            onclick="addToCart(${product.id}, '${product.name}', ${product.price}, '${product.image_url || ''}')">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>`;
                productList.innerHTML += card;
            });
            renderPagination(data.pagination);
        });
}

function renderPagination(meta) {
    const nav = document.getElementById('pagination-controls');
    if (!nav) return;
    nav.innerHTML = ''; 
    // ... (Pagination logic remains the same as previous turn) ...
    // For brevity, assume standard pagination logic here or copy from previous response
    const createBtn = (label, pageNum, isActive, isDisabled) => {
        return `<li class="page-item ${isActive ? 'active' : ''} ${isDisabled ? 'disabled' : ''}">
                <button class="page-link border-0 rounded-circle mx-1 ${isActive ? 'bg-dark text-white' : 'text-dark'}" onclick="fetchProducts(${pageNum})">${label}</button>
            </li>`;
    };
    // Simplified logic for display
    let start = Math.max(1, meta.current_page - 2); 
    let end = Math.min(meta.total_pages, start + 4);
    for (let i = start; i <= end; i++) nav.innerHTML += createBtn(i, i, i === meta.current_page, false);
}

// ==========================================
// CART & CHECKOUT LOGIC
// ==========================================
// ==========================================
// CART & CHECKOUT LOGIC (Fixed)
// ==========================================
function addToCart(id, name, price, image) {
    // 1. Update Local Storage (For UI Persistence)
    localCart.push({ id, name, price, image });
    localStorage.setItem('shopSimplyCart', JSON.stringify(localCart)); 
    updateCartUI();
    
    // 2. SYNC WITH DATABASE (Crucial for Checkout)
    // This was missing, which caused the "Cart is empty" error
    fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            product_id: id, 
            quantity: 1, 
            user_id: 2 // Default user
        })
    }).catch(err => console.error("Sync error:", err));

    // 3. Visual Feedback (Toast)
    // We use the event from the button click to change the icon temporarily
    const btn = event.currentTarget;
    const original = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-check"></i>';
    setTimeout(() => btn.innerHTML = original, 1000);
}

function updateCartUI() {
    // 1. Update Badges
    const count = localCart.length;
    document.querySelectorAll('#cart-count').forEach(el => el.innerText = count);
    
    // Update Header Count inside the Drawer
    const headerCount = document.getElementById('cart-count-header');
    if (headerCount) headerCount.innerText = count;
    
    // 2. Target the Drawer Elements
    const cartList = document.getElementById('cart-items');
    const cartTotal = document.getElementById('cart-total');
    
    if (cartList && cartTotal) {
        cartList.innerHTML = '';
        let total = 0;
        
        // Empty State
        if (count === 0) {
            cartList.innerHTML = `
                <div class="text-center py-5 mt-5 opacity-50">
                    <i class="fa-solid fa-bag-shopping fa-4x mb-3 text-muted"></i>
                    <h6 class="fw-bold">Your bag is empty</h6>
                    <p class="small text-muted">Start adding essentials to your workspace.</p>
                    <button class="btn btn-outline-dark btn-sm mt-3 rounded-pill px-4" data-bs-dismiss="offcanvas">Continue Shopping</button>
                </div>`;
            cartTotal.innerText = "₱0.00";
            return;
        }

        // Render Items
        localCart.forEach((item, index) => {
            total += parseFloat(item.price);
            
            // Determine Image (Real or Icon)
            const imgHtml = item.image 
                ? `<img src="${item.image}" class="img-fluid" style="object-fit: contain; width: 100%; height: 100%;">` 
                : `<i class="fa-solid fa-box-open text-muted fa-lg"></i>`;

            // HTML Structure for Side Drawer Item
            cartList.innerHTML += `
                <div class="d-flex align-items-center position-relative fade-in">
                    <div class="flex-shrink-0 bg-white border rounded-3 d-flex align-items-center justify-content-center p-2" style="width: 80px; height: 80px;">
                        ${imgHtml}
                    </div>
                    
                    <div class="flex-grow-1 ms-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.95rem;">${item.name}</h6>
                                <p class="mb-0 text-primary fw-bold small">₱${item.price.toLocaleString()}</p>
                            </div>
                            <button onclick="removeFromCart(${index})" class="btn btn-link text-muted p-0 opacity-50 hover-danger" title="Remove">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
        });

        cartTotal.innerText = "₱" + total.toLocaleString(undefined, {minimumFractionDigits: 2});
    }
}

function removeFromCart(index) {
    localCart.splice(index, 1);
    localStorage.setItem('shopSimplyCart', JSON.stringify(localCart));
    updateCartUI();
    // If we are on checkout page, reload to update summary
    if (window.location.pathname.includes('checkout.php')) {
        loadCheckoutSummary();
    }
}

function goToCheckout() {
    if (localCart.length === 0) {
        alert("Your bag is empty.");
        return;
    }
    window.location.href = 'checkout.php'; // Redirect to new page
}