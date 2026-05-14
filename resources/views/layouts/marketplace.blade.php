<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PT. Netsolutions Infonet - Marketplace Komputer & Elektronik</title>
    <meta name="description" content="Marketplace terpercaya untuk produk komputer, elektronik, dan teknologi dengan harga terbaik">
    <meta name="keywords" content="komputer, laptop, elektronik, networking, software, aksesoris">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-green: #28a745;
            --light-green: #d4edda;
            --dark-green: #155724;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-400: #ced4da;
            --gray-500: #adb5bd;
            --gray-600: #6c757d;
            --gray-700: #495057;
            --gray-800: #343a40;
            --gray-900: #212529;
            --tokopedia-green: #00aa5b;
            --tokopedia-light: #e8f5e9;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--gray-100);
            color: var(--gray-800);
        }
        
        /* Header Styles */
        .navbar-custom {
            background: var(--white);
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            padding: 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--tokopedia-green) !important;
            font-size: 1.5rem;
        }
        
        .search-bar {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-bar input {
            border-radius: 25px;
            border: 2px solid var(--gray-300);
            padding: 10px 50px 10px 20px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .search-bar input:focus {
            border-color: var(--tokopedia-green);
            box-shadow: 0 0 0 3px rgba(0, 170, 91, 0.1);
            outline: none;
        }
        
        .search-bar button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: var(--tokopedia-green);
            color: white;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Category Sidebar */
        .category-sidebar {
            background: var(--white);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 80px;
        }
        
        .category-item {
            padding: 12px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .category-item:hover {
            background: var(--tokopedia-light);
            color: var(--tokopedia-green);
        }
        
        .category-item.active {
            background: var(--tokopedia-green);
            color: white;
        }
        
        .category-item i {
            width: 20px;
            margin-right: 10px;
        }
        
        /* Product Card */
        .product-card {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--danger, #dc3545);
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .stock-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--success, #28a745);
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .stock-badge.low {
            background: var(--warning, #ffc107);
            color: var(--gray-800);
        }
        
        .stock-badge.out {
            background: var(--danger, #dc3545);
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-name {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
            height: 40px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        
        .product-price {
            color: var(--tokopedia-green);
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .product-original-price {
            text-decoration: line-through;
            color: var(--gray-500);
            font-size: 14px;
        }
        
        .product-location {
            color: var(--gray-600);
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .stars {
            color: #ffa500;
            font-size: 12px;
            margin-right: 5px;
        }
        
        .rating-count {
            color: var(--gray-600);
            font-size: 12px;
        }
        
        /* Cart Button */
        .cart-btn {
            background: var(--tokopedia-green);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .cart-btn:hover {
            background: var(--dark-green);
            transform: scale(1.02);
        }
        
        .cart-btn:disabled {
            background: var(--gray-400);
            cursor: not-allowed;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--tokopedia-green) 0%, var(--dark-green) 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        
        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        /* Flash Sale */
        .flash-sale {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .flash-sale-timer {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .timer-box {
            background: rgba(255,255,255,0.2);
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 18px;
        }
        
        /* Filter Bar */
        .filter-bar {
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .filter-btn {
            background: var(--gray-100);
            border: 1px solid var(--gray-300);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            margin-right: 10px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: var(--tokopedia-green);
            color: white;
            border-color: var(--tokopedia-green);
        }
        
        /* Cart Sidebar */
        .cart-sidebar {
            position: fixed;
            right: -400px;
            top: 0;
            width: 400px;
            height: 100vh;
            background: white;
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
            z-index: 1050;
            transition: right 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .cart-sidebar.show {
            right: 0;
        }
        
        .cart-header {
            background: var(--tokopedia-green);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }
        
        .cart-footer {
            background: var(--gray-100);
            padding: 20px;
            border-top: 1px solid var(--gray-300);
        }
        
        /* Loading Animation */
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .loading-spinner.show {
            display: block;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.8rem;
            }
            
            .category-sidebar {
                display: none;
            }
            
            .cart-sidebar {
                width: 100%;
                right: -100%;
            }
            
            .search-bar {
                max-width: 100%;
            }
        }
        
        /* Real-time indicator */
        .real-time-indicator {
            width: 8px;
            height: 8px;
            background: var(--tokopedia-green);
            border-radius: 50%;
            display: inline-block;
            animation: pulse 2s infinite;
            margin-right: 5px;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .stock-update {
            animation: stockUpdate 0.5s ease;
        }
        
        @keyframes stockUpdate {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); background: var(--warning); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-store"></i> Netsolutions
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="search-bar mx-auto">
                    <input type="text" id="searchInput" placeholder="Cari produk, merek, kategori...">
                    <button type="button" onclick="searchProducts()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('marketplace.cart') }}" id="cartLink">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="badge bg-danger" id="cartCount" style="display: none;">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-bell"></i>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> Akun Saya
                        </a>
                        <ul class="dropdown-menu">
                            @guest
                                <li><a class="dropdown-item" href="{{ route('login') }}">Masuk</a></li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Daftar</a></li>
                            @else
                                <li><a class="dropdown-item" href="#">Profil</a></li>
                                <li><a class="dropdown-item" href="#">Pesanan Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Keluar
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            @endguest
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    @if(request()->is('/'))
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title">Selamat Datang di Netsolutions Marketplace</h1>
            <p class="hero-subtitle">Temukan produk komputer dan elektronik terbaik dengan harga terjangkau</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#products" class="btn btn-light btn-lg">
                    <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                </a>
                <a href="#categories" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-th-large"></i> Lihat Kategori
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- Main Content -->
    <main class="container-fluid py-4">
        @yield('content')
    </main>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h5 class="mb-0">
                <i class="fas fa-shopping-cart"></i> Keranjang Belanja
                <span class="real-time-indicator"></span>
            </h5>
            <button type="button" class="btn-close btn-close-white" onclick="toggleCart()"></button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="text-center text-muted py-5">
                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                <p>Keranjang belanja kosong</p>
            </div>
        </div>
        <div class="cart-footer">
            <div class="d-flex justify-content-between mb-3">
                <span>Total:</span>
                <strong id="cartTotal">Rp 0</strong>
            </div>
            <button class="btn btn-success w-100" onclick="checkout()">
                <i class="fas fa-credit-card"></i> Checkout
            </button>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Owl Carousel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    
    <script>
        // Global variables
        let cart = [];
        let products = [];
        let categories = [];
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            loadCategories();
            initializeRealTimeUpdates();
        });
        
        // Load products from API
        function loadProducts() {
            fetch('/api/products/public')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        products = data.data;
                        renderProducts(products);
                    }
                })
                .catch(error => console.error('Error loading products:', error));
        }
        
        // Load categories
        function loadCategories() {
            fetch('/api/categories/public')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        categories = data.data;
                        renderCategories(categories);
                    }
                })
                .catch(error => console.error('Error loading categories:', error));
        }
        
        // Real-time updates
        function initializeRealTimeUpdates() {
            // Update stock levels every 10 seconds
            setInterval(() => {
                fetch('/api/stock/levels')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateStockLevels(data.data);
                        }
                    })
                    .catch(error => console.error('Error updating stock:', error));
            }, 10000);
        }
        
        // Update stock levels in UI
        function updateStockLevels(stockData) {
            stockData.forEach(stock => {
                const stockElements = document.querySelectorAll(`[data-stock-product-id="${stock.id}"]`);
                stockElements.forEach(el => {
                    const oldStock = parseInt(el.textContent);
                    if (oldStock !== stock.current_stock) {
                        el.textContent = stock.current_stock + ' tersisa';
                        el.className = `stock-badge ${stock.status === 'out' ? 'out' : (stock.status === 'low' ? 'low' : '')}`;
                        
                        // Add animation
                        el.classList.add('stock-update');
                        setTimeout(() => el.classList.remove('stock-update'), 500);
                        
                        // Show notification for significant changes
                        if (Math.abs(stock.current_stock - oldStock) > 5) {
                            showNotification('Stok Diperbarui', `Stok produk diperbarui: ${stock.current_stock} tersisa`, 'info');
                        }
                    }
                });
            });
        }
        
        // Toggle cart
        function toggleCart() {
            const cartSidebar = document.getElementById('cartSidebar');
            cartSidebar.classList.toggle('show');
        }
        
        // Add to cart
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;
            
            const existingItem = cart.find(item => item.id === productId);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.selling_price,
                    image: product.image,
                    quantity: 1
                });
            }
            
            updateCartUI();
            showNotification('Ditambahkan ke Keranjang', `${product.name} telah ditambahkan ke keranjang`, 'success');
        }
        
        // Update cart UI
        function updateCartUI() {
            const cartCount = document.getElementById('cartCount');
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            cartCount.textContent = totalItems;
            cartTotal.textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
            
            if (cart.length === 0) {
                cartItems.innerHTML = `
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                        <p>Keranjang belanja kosong</p>
                    </div>
                `;
            } else {
                cartItems.innerHTML = cart.map(item => `
                    <div class="d-flex align-items-center mb-3">
                        <img src="${item.image ? '/storage/products/' + item.image : '/placeholder.png'}" 
                             alt="${item.name}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${item.name}</h6>
                            <small class="text-muted">Rp ${item.price.toLocaleString('id-ID')} x ${item.quantity}</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `).join('');
            }
        }
        
        // Remove from cart
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCartUI();
        }
        
        // Search products
        function searchProducts() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const filtered = products.filter(product => 
                product.name.toLowerCase().includes(searchTerm) ||
                product.sku.toLowerCase().includes(searchTerm) ||
                product.description.toLowerCase().includes(searchTerm)
            );
            renderProducts(filtered);
        }
        
        // Show notification
        function showNotification(title, message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 1060; min-width: 300px;';
            notification.innerHTML = `
                <strong>${title}</strong><br>
                <small>${message}</small>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }
        
        // Checkout
        function checkout() {
            if (cart.length === 0) {
                showNotification('Keranjang Kosong', 'Silakan tambahkan produk ke keranjang terlebih dahulu', 'warning');
                return;
            }
            
            // Redirect to checkout page or show checkout modal
            window.location.href = '/checkout';
        }
        
        // Search on enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchProducts();
            }
        });
        
        // Update cart count on page load
        function updateCartCount() {
            fetch('/cart')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const cartCount = document.getElementById('cartCount');
                        if (cartCount) {
                            const count = data.cart_count || 0;
                            cartCount.textContent = count;
                            // Show badge only when there are items
                            cartCount.style.display = count > 0 ? 'inline-block' : 'none';
                        }
                    }
                })
                .catch(error => console.error('Error updating cart count:', error));
        }
        
        // Update cart count when page loads
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            // Refresh cart count every 10 seconds
            setInterval(updateCartCount, 10000);
        });
    </script>
    
    @yield('scripts')
</body>
</html>
