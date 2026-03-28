<?php include "includes/db.php"; ?>
<?php include "includes/header.php"; ?>

<!-- Hero Banner Section -->
<section class="hero-banner">
    <div class="hero-content">
        <div class="hero-text fade-in-up">
            <h1>Handmade Felt Treasures</h1>
            <p>Discover beautiful, eco-friendly felt crafts made with love and care. Each piece tells a story of creativity and craftsmanship.</p>
            <a href="products.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag"></i> Explore Our Collection
            </a>
        </div>
        <div class="hero-image fade-in-up">
            <img src="assets/images/hanging1.jpg" alt="Handmade Felt Products Collection" 
                 onerror="this.src='assets/images/placeholder.jpg'">
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Felt Store?</h2>
            <p>We pride ourselves on quality, craftsmanship, and customer satisfaction.</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-hand-sparkles"></i>
                </div>
                <h3>Handmade Quality</h3>
                <p>Each product is carefully crafted by skilled artisans using traditional techniques.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3>Eco-Friendly</h3>
                <p>We use sustainable materials and environmentally friendly production methods.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Free Shipping</h3>
                <p>Enjoy free shipping on all orders within Nepal. Fast and reliable delivery.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Made with Love</h3>
                <p>Every piece is created with passion and attention to detail, ensuring uniqueness.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Handpicked favorites from our collection, crafted with premium materials and attention to detail.</p>
        </div>
        
        <div class="products-grid">
            <?php
            $stmt = $conn->prepare("SELECT * FROM products LIMIT 4");
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()):
            ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" 
                         alt="<?php echo htmlspecialchars($row['name']); ?>"
                         onerror="this.src='assets/images/placeholder.jpg'">
                    <div class="product-overlay">
                        <a href="product_details.php?id=<?php echo $row['id']; ?>" class="quick-view-btn">
                            <i class="fas fa-eye"></i> Quick View
                        </a>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category"><?php echo htmlspecialchars($row['category']); ?></span>
                    <h3 class="product-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="product-excerpt">
                        <?php 
                        echo strlen($row['description']) > 100 ? 
                            substr(htmlspecialchars($row['description']), 0, 100) . '...' : 
                            htmlspecialchars($row['description']);
                        ?>
                    </p>
                    <div class="product-footer">
                        <div class="product-price">Rs. <?php echo number_format($row['price'], 2); ?></div>
                        <div class="product-actions">
                            <form method="POST" action="cart.php" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="add_to_cart" value="1">
                                <button type="submit" name="add_to_cart" class="add-to-cart-btn" title="Add to Cart">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </form>
                            <a href="product_details.php?id=<?php echo $row['id']; ?>" class="details-btn" title="View Details">
                                <i class="fas fa-info-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-secondary btn-lg">
                <i class="fas fa-store"></i> View All Products
            </a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Shop by Category</h2>
            <p>Browse our collection of handmade felt products by category</p>
        </div>
        
        <div class="categories-grid">
            <a href="products.php?category=keychains" class="category-card">
                <div class="category-image">
                    <img src="assets/images/keychains-category.jpg" alt="Keychains"
                         onerror="this.src='assets/images/placeholder.jpg'">
                </div>
                <div class="category-info">
                    <h3>Keychains</h3>
                    <p>Beautiful handmade felt keychains</p>
                </div>
            </a>
            
            <a href="products.php?category=coasters" class="category-card">
                <div class="category-image">
                    <img src="assets/images/coasters-category.jpg" alt="Coasters"
                         onerror="this.src='assets/images/placeholder.jpg'">
                </div>
                <div class="category-info">
                    <h3>Coasters</h3>
                    <p>Practical and decorative felt coasters</p>
                </div>
            </a>
            
            <a href="products.php?category=decor" class="category-card">
                <div class="category-image">
                    <img src="assets/images/decor-category.jpg" alt="Home Decor"
                         onerror="this.src='assets/images/placeholder.jpg'">
                </div>
                <div class="category-info">
                    <h3>Home Decor</h3>
                    <p>Beautiful felt decorations for your home</p>
                </div>
            </a>
            
            <a href="products.php?category=accessories" class="category-card">
                <div class="category-image">
                    <img src="assets/images/accessories-category.jpg" alt="Accessories"
                         onerror="this.src='assets/images/placeholder.jpg'">
                </div>
                <div class="category-info">
                    <h3>Accessories</h3>
                    <p>Stylish felt accessories and purses</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Explore?</h2>
            <p>Browse our complete collection of handmade felt products and find your perfect piece today.</p>
            <a href="products.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-cart"></i> Start Shopping Now
            </a>
        </div>
    </div>
</section>

<style>
/* Hero Banner Styles */
.hero-banner {
    background: linear-gradient(135deg, var(--light) 0%, var(--light-gray) 100%);
    padding: 4rem 0;
    overflow: hidden;
}

.hero-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 2rem;
}

.hero-text h1 {
    font-size: 3.5rem;
    color: var(--darker);
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.hero-text p {
    font-size: 1.25rem;
    color: var(--dark);
    margin-bottom: 2rem;
    line-height: 1.6;
}

.hero-image {
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-xl);
    position: relative;
    height: 400px;
}

.hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.hero-image:hover img {
    transform: scale(1.05);
}

.hero-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(156, 137, 184, 0.1), rgba(244, 162, 97, 0.1));
    pointer-events: none;
}

/* Features Grid */
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.feature-card {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-lg);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: white;
}

.feature-card h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: var(--darker);
}

.feature-card p {
    color: var(--gray);
    line-height: 1.6;
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

/* Categories Grid */
.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.category-card {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    text-decoration: none;
    display: block;
}

.category-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-lg);
}

.category-image {
    height: 200px;
    overflow: hidden;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.category-card:hover .category-image img {
    transform: scale(1.1);
}

.category-info {
    padding: 1.5rem;
    text-align: center;
}

.category-info h3 {
    font-size: 1.5rem;
    color: var(--darker);
    margin-bottom: 0.5rem;
}

.category-info p {
    color: var(--gray);
    font-size: 0.95rem;
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    padding: 5rem 0;
    text-align: center;
    color: white;
}

.cta-content {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 2rem;
}

.cta-content h2 {
    font-size: 3rem;
    color: white;
    margin-bottom: 1.5rem;
}

.cta-content p {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 2rem;
    line-height: 1.6;
}

.cta-section .btn {
    background: white;
    color: var(--primary);
    border: none;
}

.cta-section .btn:hover {
    background: var(--light);
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

/* Animation */
.fade-in-up {
    animation: fadeInUp 0.8s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 1024px) {
    .hero-content {
        gap: 3rem;
    }
    
    .hero-text h1 {
        font-size: 3rem;
    }
    
    .hero-image {
        height: 350px;
    }
}

@media (max-width: 768px) {
    .hero-banner {
        padding: 3rem 0;
    }
    
    .hero-content {
        grid-template-columns: 1fr;
        gap: 3rem;
        text-align: center;
    }
    
    .hero-text h1 {
        font-size: 2.5rem;
    }
    
    .hero-text p {
        font-size: 1.125rem;
    }
    
    .hero-image {
        height: 300px;
        order: -1;
    }
    
    .features-grid,
    .products-grid,
    .categories-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
    
    .cta-content h2 {
        font-size: 2.5rem;
    }
}

@media (max-width: 480px) {
    .hero-text h1 {
        font-size: 2rem;
    }
    
    .hero-text p {
        font-size: 1rem;
    }
    
    .hero-image {
        height: 250px;
    }
    
    .cta-content h2 {
        font-size: 2rem;
    }
    
    .cta-content p {
        font-size: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart functionality for featured products
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = this.querySelector('.add-to-cart-btn');
            if (button) {
                const originalHTML = button.innerHTML;
                const originalBg = button.style.background;
                
                // Show loading state
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.style.background = 'var(--success)';
                button.disabled = true;
                
                // Submit form via fetch
                const formData = new FormData(this);
                
                fetch('cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(() => {
                    // Show success
                    button.innerHTML = '<i class="fas fa-check"></i>';
                    
                    // Update cart badge
                    updateCartBadge();
                    
                    // Show toast notification
                    showToast('Product added to cart!', 'success');
                    
                    // Reset button
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.style.background = originalBg;
                        button.disabled = false;
                    }, 1500);
                })
                .catch(error => {
                    console.error('Error:', error);
                    button.innerHTML = '<i class="fas fa-times"></i>';
                    button.style.background = 'var(--error)';
                    
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.style.background = originalBg;
                        button.disabled = false;
                    }, 1500);
                });
            }
        });
    });
    
    // Update cart badge
    function updateCartBadge() {
        const badge = document.querySelector('.badge');
        if (badge) {
            let count = parseInt(badge.textContent) || 0;
            badge.textContent = count + 1;
            badge.style.display = 'flex';
            
            // Pulse animation
            badge.style.animation = 'none';
            setTimeout(() => {
                badge.style.animation = 'pulse 2s infinite';
            }, 10);
        }
    }
    
    // Toast notification
    function showToast(message, type = 'success') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
            <button class="toast-close">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Add styles if not already added
        if (!document.querySelector('#toast-styles')) {
            const style = document.createElement('style');
            style.id = 'toast-styles';
            style.textContent = `
                .toast {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: white;
                    padding: 1rem 1.5rem;
                    border-radius: var(--radius);
                    box-shadow: var(--shadow-lg);
                    display: flex;
                    align-items: center;
                    gap: 1rem;
                    z-index: 9999;
                    transform: translateX(120%);
                    transition: transform 0.3s ease;
                    max-width: 350px;
                }
                .toast.show {
                    transform: translateX(0);
                }
                .toast-content {
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                    flex: 1;
                }
                .toast-close {
                    background: none;
                    border: none;
                    color: var(--gray);
                    cursor: pointer;
                    padding: 0.25rem;
                    font-size: 1rem;
                }
                .toast-success { border-left: 4px solid var(--success); }
                .toast-error { border-left: 4px solid var(--error); }
            `;
            document.head.appendChild(style);
        }
        
        // Add to DOM
        document.body.appendChild(toast);
        
        // Show toast
        setTimeout(() => toast.classList.add('show'), 10);
        
        // Close button
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.parentElement.removeChild(toast);
                }
            }, 300);
        });
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (toast.classList.contains('show')) {
                toast.classList.remove('show');
                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.parentElement.removeChild(toast);
                    }
                }, 300);
            }
        }, 5000);
    }
    
    // Quick view animation
    const quickViewBtns = document.querySelectorAll('.quick-view-btn');
    quickViewBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const url = this.getAttribute('href');
            if (url) {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                setTimeout(() => {
                    window.location.href = url;
                }, 300);
            }
        });
    });
});
</script>

<?php include "includes/footer.php"; ?>