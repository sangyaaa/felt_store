<?php include "includes/db.php"; ?>
<?php include "includes/header.php"; ?>

<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<div class='container'><div class='alert alert-error'>Product not found.</div></div>";
    include "includes/footer.php";
    exit;
}
?>

<section class="section">
    <div class="container">
        <div class="product-detail-container">
            <!-- Left Side: Product Image -->
            <div class="product-detail-image">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            
            <!-- Right Side: Product Information -->
            <div class="product-detail-info">
                <!-- Breadcrumb Navigation -->
                <div class="breadcrumb mb-3">
                    <a href="index.php">Home</a> / 
                    <a href="products.php">Products</a> / 
                    <span><?php echo htmlspecialchars($product['category']); ?></span>
                </div>
                
                <!-- Product Title -->
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <!-- Price -->
                <div class="product-price mb-3">
                    Rs. <?php echo number_format($product['price'], 2); ?>
                </div>
                
                <!-- Product Meta Info -->
                <div class="product-meta mb-4">
                    <div class="product-meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Category: <?php echo htmlspecialchars($product['category']); ?></span>
                    </div>
                    <div class="product-meta-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Availability: <span class="text-success">In Stock</span></span>
                    </div>
                    <div class="product-meta-item">
                        <i class="fas fa-truck"></i>
                        <span>Free Shipping</span>
                    </div>
                </div>
                
                <!-- Product Description -->
                <div class="product-description mb-4">
                    <h3 class="mb-2">Product Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                
                <!-- Add to Cart Form -->
                <form method="POST" action="cart.php" class="mb-3" id="addToCartForm">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg w-full" id="addToCartBtn">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </form>
                
                <!-- Action Buttons -->
                <div class="product-actions flex gap-2">
                    <a href="products.php" class="btn btn-outline flex-1">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                    <a href="cart.php" class="btn btn-secondary flex-1">
                        <i class="fas fa-shopping-cart"></i> View Cart
                    </a>
                </div>
                
                <!-- Additional Product Info -->
                <div class="product-extra-info mt-4">
                    <div class="product-info-item">
                        <i class="fas fa-leaf"></i>
                        <span>Eco-friendly materials</span>
                    </div>
                    <div class="product-info-item">
                        <i class="fas fa-hand-sparkles"></i>
                        <span>Handmade with care</span>
                    </div>
                    <div class="product-info-item">
                        <i class="fas fa-gift"></i>
                        <span>Perfect for gifting</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products Section -->
        <div class="related-products mt-5">
            <h2 class="section-title">You May Also Like</h2>
            <div class="grid">
                <?php
                $relatedStmt = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
                $relatedStmt->bind_param("si", $product['category'], $id);
                $relatedStmt->execute();
                $relatedResult = $relatedStmt->get_result();
                
                if ($relatedResult->num_rows > 0) {
                    while ($related = $relatedResult->fetch_assoc()):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($related['image']); ?>" 
                             alt="<?php echo htmlspecialchars($related['name']); ?>"
                             onerror="this.src='assets/images/placeholder.jpg'">
                        <div class="product-overlay">
                            <a href="product_details.php?id=<?php echo $related['id']; ?>" class="quick-view-btn">
                                <i class="fas fa-eye"></i> Quick View
                            </a>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?php echo htmlspecialchars($related['category']); ?></span>
                        <h3 class="product-title"><?php echo htmlspecialchars($related['name']); ?></h3>
                        <p class="product-excerpt">
                            <?php echo strlen($related['description']) > 80 ? 
                                substr(htmlspecialchars($related['description']), 0, 80) . '...' : 
                                htmlspecialchars($related['description']); ?>
                        </p>
                        <div class="product-footer">
                            <div class="product-price">Rs. <?php echo number_format($related['price'], 2); ?></div>
                            <div class="product-actions">
                                <form method="POST" action="cart.php">
                                    <input type="hidden" name="product_id" value="<?php echo $related['id']; ?>">
                                    <input type="hidden" name="add_to_cart" value="1">
                                    <button type="submit" name="add_to_cart" class="add-to-cart-btn" title="Add to Cart">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                                <a href="product_details.php?id=<?php echo $related['id']; ?>" class="details-btn" title="View Details">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                } else {
                    // Show other products if no related products found
                    $fallbackStmt = $conn->prepare("SELECT * FROM products WHERE id != ? ORDER BY RAND() LIMIT 4");
                    $fallbackStmt->bind_param("i", $id);
                    $fallbackStmt->execute();
                    $fallbackResult = $fallbackStmt->get_result();
                    
                    while ($fallback = $fallbackResult->fetch_assoc()):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($fallback['image']); ?>" 
                             alt="<?php echo htmlspecialchars($fallback['name']); ?>"
                             onerror="this.src='assets/images/placeholder.jpg'">
                        <div class="product-overlay">
                            <a href="product_details.php?id=<?php echo $fallback['id']; ?>" class="quick-view-btn">
                                <i class="fas fa-eye"></i> Quick View
                            </a>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?php echo htmlspecialchars($fallback['category']); ?></span>
                        <h3 class="product-title"><?php echo htmlspecialchars($fallback['name']); ?></h3>
                        <p class="product-excerpt">
                            <?php echo strlen($fallback['description']) > 80 ? 
                                substr(htmlspecialchars($fallback['description']), 0, 80) . '...' : 
                                htmlspecialchars($fallback['description']); ?>
                        </p>
                        <div class="product-footer">
                            <div class="product-price">Rs. <?php echo number_format($fallback['price'], 2); ?></div>
                            <div class="product-actions">
                                <form method="POST" action="cart.php">
                                    <input type="hidden" name="product_id" value="<?php echo $fallback['id']; ?>">
                                    <input type="hidden" name="add_to_cart" value="1">
                                    <button type="submit" name="add_to_cart" class="add-to-cart-btn" title="Add to Cart">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                                <a href="product_details.php?id=<?php echo $fallback['id']; ?>" class="details-btn" title="View Details">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; } ?>
            </div>
        </div>
    </div>
</section>

<style>
/* Product Detail Page Specific Styles */
.product-detail-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    margin-bottom: 3rem;
}

.product-detail-image {
    background: var(--light-gray);
    border-radius: var(--radius-lg);
    overflow: hidden;
    height: 500px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.product-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.product-detail-image:hover img {
    transform: scale(1.02);
}

.product-detail-info {
    display: flex;
    flex-direction: column;
}

.breadcrumb {
    font-size: 0.9rem;
    color: var(--gray);
}

.breadcrumb a {
    color: var(--primary);
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.breadcrumb span {
    color: var(--dark);
    font-weight: 500;
}

.product-title {
    font-size: 2.5rem;
    color: var(--darker);
    margin-bottom: 0.5rem;
}

.product-price {
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary);
}

.product-meta {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 1rem 0;
    border-top: 1px solid var(--light-gray);
    border-bottom: 1px solid var(--light-gray);
}

.product-meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--dark);
}

.product-meta-item i {
    color: var(--primary);
    width: 20px;
}

.text-success {
    color: var(--success);
    font-weight: 600;
}

.product-description {
    line-height: 1.8;
}

.product-description h3 {
    font-size: 1.5rem;
    color: var(--darker);
    margin-bottom: 1rem;
}

.product-description p {
    color: var(--dark);
    font-size: 1.1rem;
    line-height: 1.8;
}

.w-full {
    width: 100%;
}

.flex-1 {
    flex: 1;
}

.product-extra-info {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    background: var(--light);
    padding: 1.5rem;
    border-radius: var(--radius);
    border-left: 4px solid var(--primary);
}

.product-info-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: var(--dark);
}

.product-info-item i {
    color: var(--secondary);
    width: 20px;
}

.related-products {
    padding-top: 3rem;
    border-top: 1px solid var(--light-gray);
}

.related-products .section-title {
    font-size: 2rem;
    margin-bottom: 2rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .product-detail-container {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .product-detail-image {
        height: 400px;
    }
    
    .product-title {
        font-size: 2rem;
    }
    
    .product-price {
        font-size: 1.75rem;
    }
    
    .product-actions {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .product-detail-image {
        height: 300px;
    }
    
    .product-title {
        font-size: 1.75rem;
    }
    
    .product-price {
        font-size: 1.5rem;
    }
}

/* Toast Notification Styles */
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

.toast-success { 
    border-left: 4px solid var(--success); 
}

.toast-error { 
    border-left: 4px solid var(--error); 
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Main add to cart form
    const addToCartForm = document.getElementById('addToCartForm');
    const addToCartBtn = document.getElementById('addToCartBtn');
    
    if (addToCartForm && addToCartBtn) {
        addToCartForm.addEventListener('submit', function(e) {
            // Prevent the default form submission for a moment
            e.preventDefault();
            
            // Store original content
            const originalHTML = addToCartBtn.innerHTML;
            const originalText = addToCartBtn.textContent;
            
            // Show loading state
            addToCartBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding to Cart...';
            addToCartBtn.disabled = true;
            
            // Create a hidden iframe to submit the form without page reload
            const iframe = document.createElement('iframe');
            iframe.name = 'cart-submit-iframe';
            iframe.style.display = 'none';
            document.body.appendChild(iframe);
            
            // Change form target to the iframe
            this.target = 'cart-submit-iframe';
            
            // Submit the form after a small delay for animation
            setTimeout(() => {
                this.submit();
                
                // Show success state
                addToCartBtn.innerHTML = '<i class="fas fa-check"></i> Added Successfully!';
                addToCartBtn.style.background = 'var(--success)';
                
                // Show toast notification
                showToast('Product added to cart!', 'success');
                
                // Update cart badge
                updateCartBadge();
                
                // Reset button after delay
                setTimeout(() => {
                    addToCartBtn.innerHTML = originalHTML;
                    addToCartBtn.style.background = '';
                    addToCartBtn.disabled = false;
                    
                    // Remove the iframe
                    document.body.removeChild(iframe);
                }, 2000);
                
            }, 500);
        });
    }
    
    // Add to cart for related products
    const relatedCartForms = document.querySelectorAll('.related-products form');
    relatedCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = this.querySelector('button[name="add_to_cart"]');
            if (button) {
                const originalHTML = button.innerHTML;
                
                // Show loading state
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.style.background = 'var(--success)';
                
                // Submit form via AJAX
                const formData = new FormData(this);
                
                fetch('cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(() => {
                    // Show success
                    button.innerHTML = '<i class="fas fa-check"></i>';
                    
                    // Show toast
                    showToast('Product added to cart!', 'success');
                    
                    // Update cart badge
                    updateCartBadge();
                    
                    // Reset button
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.style.background = '';
                    }, 1000);
                })
                .catch(error => {
                    console.error('Error:', error);
                    button.innerHTML = '<i class="fas fa-times"></i>';
                    button.style.background = 'var(--error)';
                    
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.style.background = '';
                    }, 1000);
                });
            }
        });
    });
    
    // Update cart badge function
    function updateCartBadge() {
        const badge = document.querySelector('.badge');
        if (badge) {
            let currentCount = parseInt(badge.textContent) || 0;
            badge.textContent = currentCount + 1;
            badge.style.display = 'flex';
            
            // Add animation
            badge.style.animation = 'none';
            setTimeout(() => {
                badge.style.animation = 'pulse 2s infinite';
            }, 10);
        } else {
            // If no badge exists, create one
            const cartLink = document.querySelector('.cart-link');
            if (cartLink) {
                const newBadge = document.createElement('span');
                newBadge.className = 'badge';
                newBadge.textContent = '1';
                cartLink.appendChild(newBadge);
            }
        }
    }
    
    // Toast notification function
    function showToast(message, type = 'success') {
        // Remove existing toasts
        document.querySelectorAll('.toast').forEach(toast => toast.remove());
        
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
    
    // Quick view functionality
    const quickViewBtns = document.querySelectorAll('.quick-view-btn');
    quickViewBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            
            // Add loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            // Navigate after short delay
            setTimeout(() => {
                window.location.href = url;
            }, 300);
        });
    });
});
</script>

<?php include "includes/footer.php"; ?> 