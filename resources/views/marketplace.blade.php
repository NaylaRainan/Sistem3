@extends('layouts.marketplace')

@section('content')
<!-- Flash Sale Section -->
<div class="container mb-4">
    <div class="flash-sale">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-2"><i class="fas fa-bolt"></i> FLASH SALE</h4>
                <p class="mb-0">Diskon hingga 50% untuk produk terpilih!</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="flash-sale-timer justify-content-end">
                    <span>Berakhir dalam:</span>
                    <div class="timer-box" id="hours">23</div>
                    <span>:</span>
                    <div class="timer-box" id="minutes">59</div>
                    <span>:</span>
                    <div class="timer-box" id="seconds">59</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Category Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="category-sidebar">
                <h6 class="mb-3"><i class="fas fa-th-large"></i> Kategori</h6>
                <div id="categoryList">
                    <div class="category-item active" data-category="all" onclick="filterByCategory('all')">
                        <i class="fas fa-border-all"></i> Semua Produk
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Filter Bar -->
            <div class="filter-bar">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap">
                            <button class="filter-btn active" data-sort="newest">Terbaru</button>
                            <button class="filter-btn" data-sort="popular">Terlaris</button>
                            <button class="filter-btn" data-sort="price-low">Harga Terendah</button>
                            <button class="filter-btn" data-sort="price-high">Harga Tertinggi</button>
                            <button class="filter-btn" data-stock="available">Tersedia</button>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="text-muted">
                            <span class="real-time-indicator"></span>
                            <span id="productCount">0</span> produk ditemukan
                        </span>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="row g-3" id="productsGrid">
                <!-- Loading Spinner -->
                <div class="col-12">
                    <div class="loading-spinner show">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat produk...</p>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-4">
                <button class="btn btn-outline-success" id="loadMoreBtn" onclick="loadMoreProducts()" style="display: none;">
                    <i class="fas fa-plus"></i> Muat Lebih Banyak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Featured Categories Section -->
<section class="py-5 bg-white mt-5" id="categories">
    <div class="container">
        <h3 class="text-center mb-4">Kategori Populer</h3>
        <div class="row g-3" id="featuredCategories">
            <!-- Categories will be loaded here -->
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h3 class="mb-3">Dapatkan Penawaran Terbaik</h3>
        <p class="text-muted mb-4">Daftar newsletter kami dan dapatkan diskon 10% untuk pembelian pertama</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Masukkan email Anda">
                    <button class="btn btn-success" type="button">Daftar</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Detail Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="productModalLabel">Detail Produk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="text-center">
                            <img id="modalProductImage" src="" alt="" class="img-fluid rounded mb-3" style="max-height: 300px;">
                            <div id="modalProductStockBadge" class="badge"></div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <h4 id="modalProductName" class="mb-2"></h4>
                        <p class="text-muted mb-3">SKU: <span id="modalProductSku"></span></p>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Harga Jual:</label>
                            <div id="modalProductSellingPrice" class="fs-4 text-success fw-bold"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Stok Tersedia:</label>
                            <div id="modalProductStock" class="fs-5"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Kategori:</label>
                            <div id="modalProductCategory"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Deskripsi:</label>
                            <p id="modalProductDescription" class="text-muted"></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Satuan:</label>
                            <span id="modalProductUnit"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" id="modalAddToCartBtn">
                    <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentPage = 1;
    let hasMoreProducts = true;
    let currentCategory = 'all';
    let currentSort = 'newest';
    let searchQuery = '';

    // Render categories
    function renderCategories(categories) {
        const categoryList = document.getElementById('categoryList');
        const featuredCategories = document.getElementById('featuredCategories');
        
        // Clear existing categories (keep 'All Products')
        const allProductsItem = categoryList.querySelector('[data-category="all"]');
        categoryList.innerHTML = '';
        if (allProductsItem) {
            categoryList.appendChild(allProductsItem);
        }
        
        // Sidebar categories
        categories.forEach(category => {
            const categoryItem = document.createElement('div');
            categoryItem.className = 'category-item';
            categoryItem.setAttribute('data-category', category.id);
            categoryItem.innerHTML = `
                <i class="fas fa-${getCategoryIcon(category.name)}"></i> ${category.name}
            `;
            categoryItem.onclick = () => filterByCategory(category.id);
            categoryList.appendChild(categoryItem);
        });
        
        // Featured categories
        featuredCategories.innerHTML = categories.slice(0, 6).map(category => `
            <div class="col-md-2 col-sm-4">
                <div class="text-center p-3 border rounded category-card" onclick="filterByCategory('${category.id}')" style="cursor: pointer;">
                    <div class="mb-2">
                        <i class="fas fa-${getCategoryIcon(category.name)} fa-2x" style="color: ${category.color}"></i>
                    </div>
                    <h6>${category.name}</h6>
                    <small class="text-muted">${category.product_count || 0} produk</small>
                </div>
            </div>
        `).join('');
    }

    // Get category icon
    function getCategoryIcon(categoryName) {
        const icons = {
            'Elektronik': 'tv',
            'Komputer & Aksesoris': 'laptop',
            'Networking': 'wifi',
            'Software': 'compact-disc',
            'Aksesoris': 'headphones'
        };
        return icons[categoryName] || 'box';
    }

    // Render products
    function renderProducts(productsData, append = false) {
        const productsGrid = document.getElementById('productsGrid');
        const loadingSpinner = document.querySelector('.loading-spinner');
        
        if (!append) {
            productsGrid.innerHTML = '';
        }
        
        const productsHTML = productsData.map(product => {
            const stockStatus = getStockStatus(product.current_stock, product.min_stock);
            const discount = calculateDiscount(product.purchase_price, product.selling_price);
            
            return `
                <div class="col-lg-4 col-md-6">
                    <div class="product-card" data-product-id="${product.id}">
                        ${product.image ? 
                            `<img src="/storage/products/${product.image}" alt="${product.name}" class="product-image">` :
                            `<div class="product-image">
                                <i class="fas fa-box fa-3x text-muted"></i>
                            </div>`
                        }
                        
                        ${stockStatus === 'out' ? '<div class="product-badge">Habis</div>' : ''}
                        ${stockStatus === 'low' ? '<div class="stock-badge low">Stok Rendah</div>' : ''}
                        ${stockStatus === 'normal' ? `<div class="stock-badge" data-stock-product-id="${product.id}">${product.current_stock} tersisa</div>` : ''}
                        
                        <div class="product-info">
                            <h6 class="product-name">${product.name}</h6>
                            <div class="product-rating">
                                <span class="stars">${generateStars(4.5)}</span>
                                <span class="rating-count">(12)</span>
                            </div>
                            <div class="product-price">Rp ${formatNumber(product.selling_price)}</div>
                            ${discount > 0 ? `<div class="product-original-price">Rp ${formatNumber(product.purchase_price)}</div>` : ''}
                            <div class="product-location">
                                <i class="fas fa-map-marker-alt"></i> Jakarta
                            </div>
                            <div class="d-flex gap-2">
                                <button class="view-btn" onclick="viewProduct(${product.id})">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                                <button class="cart-btn" onclick="addToCart(${product.id})" ${stockStatus === 'out' ? 'disabled' : ''}>
                                    <i class="fas fa-shopping-cart"></i> 
                                    ${stockStatus === 'out' ? 'Stok Habis' : 'Tambah'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        
        // Render immediately without delay
        if (append) {
            productsGrid.insertAdjacentHTML('beforeend', productsHTML);
        } else {
            productsGrid.innerHTML = productsHTML;
        }
        
        loadingSpinner.classList.remove('show');
        updateProductCount(productsData.length);
    }

    // Get stock status
    function getStockStatus(currentStock, minStock) {
        if (currentStock <= 0) return 'out';
        if (currentStock <= minStock) return 'low';
        return 'normal';
    }

    // Calculate discount
    function calculateDiscount(purchasePrice, sellingPrice) {
        return purchasePrice > sellingPrice ? 
            Math.round(((purchasePrice - sellingPrice) / purchasePrice) * 100) : 0;
    }

    // Generate stars
    function generateStars(rating) {
        const fullStars = Math.floor(rating);
        const halfStar = rating % 1 >= 0.5;
        let stars = '';
        
        for (let i = 0; i < fullStars; i++) {
            stars += '★';
        }
        if (halfStar) {
            stars += '☆';
        }
        
        return stars;
    }

    // Format number
    function formatNumber(num) {
        return num.toLocaleString('id-ID');
    }

    // Update product count
    function updateProductCount(count) {
        document.getElementById('productCount').textContent = count;
    }

    // View product details
    function viewProduct(productId) {
        fetch(`/api/products/public?product_id=${productId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const product = data.data;
                    
                    // Populate modal with product data
                    document.getElementById('modalProductImage').src = product.image ? `/storage/products/${product.image}` : '/images/no-image.png';
                    document.getElementById('modalProductImage').alt = product.name;
                    document.getElementById('modalProductName').textContent = product.name;
                    document.getElementById('modalProductSku').textContent = product.sku;
                    document.getElementById('modalProductSellingPrice').textContent = `Rp ${formatNumber(product.selling_price)}`;
                    document.getElementById('modalProductStock').textContent = `${product.current_stock} ${product.unit}`;
                    document.getElementById('modalProductCategory').textContent = product.category;
                    document.getElementById('modalProductDescription').textContent = product.description || 'Tidak ada deskripsi';
                    document.getElementById('modalProductUnit').textContent = product.unit;
                    
                    // Update stock badge
                    const stockBadge = document.getElementById('modalProductStockBadge');
                    if (product.current_stock <= 0) {
                        stockBadge.textContent = 'Habis';
                        stockBadge.className = 'badge bg-danger';
                    } else if (product.current_stock <= product.min_stock) {
                        stockBadge.textContent = 'Stok Rendah';
                        stockBadge.className = 'badge bg-warning';
                    } else {
                        stockBadge.textContent = 'Tersedia';
                        stockBadge.className = 'badge bg-success';
                    }
                    
                    // Update add to cart button
                    const addToCartBtn = document.getElementById('modalAddToCartBtn');
                    addToCartBtn.onclick = () => addToCart(product.id);
                    addToCartBtn.disabled = product.current_stock <= 0;
                    
                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('productModal'));
                    modal.show();
                }
            })
            .catch(error => {
                console.error('Error fetching product details:', error);
            });
    }

    // Add product to cart
    function addToCart(productId) {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', 1);
        
        fetch('/cart/add', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Berhasil', data.message || 'Produk ditambahkan ke keranjang', 'success');
                // Update cart count immediately from response
                const cartCount = document.getElementById('cartCount');
                if (cartCount && data.cart_count !== undefined) {
                    cartCount.textContent = data.cart_count;
                    cartCount.style.display = data.cart_count > 0 ? 'inline-block' : 'none';
                }
            } else {
                showNotification('Gagal', data.message || 'Gagal menambahkan produk ke keranjang', 'error');
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            showNotification('Error', 'Terjadi kesalahan saat menambahkan produk', 'error');
        });
    }

    // Update cart count in navbar
    function updateCartCount() {
        fetch('/cart')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const cartCount = document.getElementById('cartCount');
                    if (cartCount) {
                        const count = data.cart_count || 0;
                        cartCount.textContent = count;
                        // Show/hide badge based on count
                        if (count > 0) {
                            cartCount.style.display = 'inline-block';
                        } else {
                            cartCount.style.display = 'none';
                        }
                    }
                }
            })
            .catch(error => console.error('Error updating cart count:', error));
    }

    // Show notification
    function showNotification(title, message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            <strong>${title}</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Filter by category
    function filterByCategory(categoryId) {
        currentCategory = categoryId;
        currentPage = 1;
        
        // Update active state
        document.querySelectorAll('.category-item').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelector(`[data-category="${categoryId}"]`).classList.add('active');
        
        loadProducts(false);
    }

    // Sort products
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            currentSort = this.getAttribute('data-sort');
            currentPage = 1;
            loadProducts(false);
        });
    });

    // Load products with filters
    function loadProducts(append = false) {
        const loadingSpinner = document.querySelector('.loading-spinner');
        loadingSpinner.classList.add('show');
        
        let url = `/api/products/public?page=${currentPage}`;
        
        if (currentCategory !== 'all') {
            url += `&category=${currentCategory}`;
        }
        
        if (currentSort) {
            url += `&sort=${currentSort}`;
        }
        
        if (searchQuery) {
            url += `&search=${searchQuery}`;
        }
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderProducts(data.data, append);
                    hasMoreProducts = data.data.length === 15;
                    document.getElementById('loadMoreBtn').style.display = hasMoreProducts ? 'block' : 'none';
                }
            })
            .catch(error => {
                console.error('Error loading products:', error);
                loadingSpinner.classList.remove('show');
            });
    }

    // Load more products
    function loadMoreProducts() {
        currentPage++;
        loadProducts(true);
    }

    // Search functionality
    function searchProducts() {
        searchQuery = document.getElementById('searchInput').value;
        currentPage = 1;
        loadProducts(false);
    }

    // Flash sale timer
    function startFlashSaleTimer() {
        let hours = 23;
        let minutes = 59;
        let seconds = 59;
        
        setInterval(() => {
            seconds--;
            if (seconds < 0) {
                seconds = 59;
                minutes--;
                if (minutes < 0) {
                    minutes = 59;
                    hours--;
                    if (hours < 0) {
                        hours = 23;
                    }
                }
            }
            
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }, 1000);
    }

    // Load categories from API
    function loadCategories() {
        fetch('/api/categories/public')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderCategories(data.data);
                }
            })
            .catch(error => console.error('Error loading categories:', error));
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        startFlashSaleTimer();
        loadCategories();
        loadProducts();
    });

    // Real-time product updates (images and stock)
    let previousProductsData = [];

    function updateProductsRealtime(productsData) {
        productsData.forEach(product => {
            const productCard = document.querySelector(`.product-card[data-product-id="${product.id}"]`);
            
            if (productCard) {
                const prevProduct = previousProductsData.find(p => p.id === product.id);
                
                // Update image if changed
                const imageContainer = productCard.querySelector('.product-image');
                if (imageContainer) {
                    const currentImage = imageContainer.tagName === 'IMG' ? imageContainer.src : null;
                    const newImageUrl = product.image ? `/storage/products/${product.image}` : null;
                    
                    if (product.image && (!currentImage || !currentImage.includes(product.image))) {
                        // Image changed or added - update with animation
                        const newImg = document.createElement('img');
                        newImg.src = `${newImageUrl}?t=${Date.now()}`;
                        newImg.alt = product.name;
                        newImg.className = 'product-image product-image-update';
                        newImg.style.opacity = '0';
                        newImg.style.transform = 'scale(0.8)';
                        newImg.style.transition = 'all 0.5s ease';
                        
                        imageContainer.parentNode.replaceChild(newImg, imageContainer);
                        
                        // Fade in animation
                        setTimeout(() => {
                            newImg.style.opacity = '1';
                            newImg.style.transform = 'scale(1)';
                        }, 50);
                    } else if (!product.image && currentImage) {
                        // Image removed - show placeholder
                        const placeholder = document.createElement('div');
                        placeholder.className = 'product-image';
                        placeholder.innerHTML = '<i class="fas fa-box fa-3x text-muted"></i>';
                        imageContainer.parentNode.replaceChild(placeholder, imageContainer);
                    }
                }
                
                // Update stock badge
                const stockBadge = productCard.querySelector('.stock-badge, [data-stock-product-id]');
                if (stockBadge) {
                    const oldStock = parseInt(stockBadge.textContent) || 0;
                    const newStock = product.current_stock;
                    
                    if (oldStock !== newStock) {
                        const stockStatus = newStock <= 0 ? 'out' : (newStock <= product.min_stock ? 'low' : 'normal');
                        
                        stockBadge.textContent = stockStatus === 'out' ? 'Habis' : 
                                                (stockStatus === 'low' ? 'Stok Rendah' : `${newStock} tersisa`);
                        stockBadge.className = `stock-badge ${stockStatus === 'out' ? 'out' : (stockStatus === 'low' ? 'low' : '')}`;
                        stockBadge.setAttribute('data-stock-product-id', product.id);
                        
                        // Add animation
                        stockBadge.style.transform = 'scale(1.2)';
                        setTimeout(() => stockBadge.style.transform = 'scale(1)', 300);
                        
                        // Update button state
                        const cartBtn = productCard.querySelector('.cart-btn');
                        if (cartBtn) {
                            if (stockStatus === 'out') {
                                cartBtn.disabled = true;
                                cartBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Stok Habis';
                            } else {
                                cartBtn.disabled = false;
                                cartBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Tambah ke Keranjang';
                            }
                        }
                        
                        // Show notification
                        if (stockStatus === 'low' && prevProduct && prevProduct.current_stock > product.min_stock) {
                            showNotification('Stok Rendah', `Stok ${product.name} tersisa ${newStock} unit`, 'warning');
                        }
                    }
                }
            }
        });
        
        previousProductsData = productsData;
    }

    // Fetch and update products periodically
    function fetchProductsUpdate() {
        fetch('/api/products/public?realtime=1')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateProductsRealtime(data.data);
                }
            })
            .catch(error => console.error('Error updating products:', error));
    }

    // Initial load
    fetch('/api/products/public?realtime=1')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                previousProductsData = data.data;
            }
        });

    // Update every 5 seconds for real-time feel
    setInterval(fetchProductsUpdate, 5000);

    // Add CSS for image update animation and view button
    const style = document.createElement('style');
    style.textContent = `
        .product-image-update {
            animation: imageUpdatePulse 0.5s ease;
        }
        
        @keyframes imageUpdatePulse {
            0% { opacity: 0; transform: scale(0.8); }
            50% { transform: scale(1.05); }
            100% { opacity: 1; transform: scale(1); }
        }
        
        .stock-badge {
            transition: all 0.3s ease;
        }
        
        .view-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            flex: 1;
        }
        
        .view-btn:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .view-btn:active {
            transform: translateY(0);
        }
    `;
    document.head.appendChild(style);
</script>
@endsection
