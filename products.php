<?php include "includes/db.php"; ?>
<?php include "includes/header.php"; ?>

<section class="section">
    <div class="container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2>Our Felt Collection</h2>
            <p style="color: var(--gray); max-width: 600px; margin: 0 auto;">
                Discover our handmade felt treasures. Each piece is crafted with care, love, and attention to detail.
            </p>
        </div>

        <?php
        // Get search and filter parameters
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
        $max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 0;
        $category = isset($_GET['category']) ? $_GET['category'] : '';

        // Build SQL query with filters
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($search)) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $search_term = "%$search%";
            $params[] = $search_term;
            $params[] = $search_term;
            $types .= "ss";
        }

        if (!empty($category) && $category !== 'all') {
            $sql .= " AND category = ?";
            $params[] = $category;
            $types .= "s";
        }

        if ($min_price > 0) {
            $sql .= " AND price >= ?";
            $params[] = $min_price;
            $types .= "d";
        }

        if ($max_price > 0 && $max_price > $min_price) {
            $sql .= " AND price <= ?";
            $params[] = $max_price;
            $types .= "d";
        }

        // Get min and max price for range slider
        $priceStmt = $conn->prepare("SELECT MIN(price) as min_price, MAX(price) as max_price FROM products");
        $priceStmt->execute();
        $priceRange = $priceStmt->get_result()->fetch_assoc();
        $globalMinPrice = $priceRange['min_price'] ?: 0;
        $globalMaxPrice = $priceRange['max_price'] ?: 10000;

        // Get unique categories
        $categoryStmt = $conn->prepare("SELECT DISTINCT category FROM products ORDER BY category");
        $categoryStmt->execute();
        $categories = $categoryStmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Prepare and execute main query
        $stmt = $conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $productCount = $result->num_rows;
        ?>

        <!-- Search and Filter Form -->
        <div class="filter-container" style="background: white; border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow); margin-bottom: 2rem;">
            <form method="GET" action="products.php" class="filter-form">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 1rem;">
                    <!-- Search Bar -->
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--dark);">Search Products</label>
                        <div style="position: relative;">
                            <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--gray);"></i>
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                                   placeholder="Search by name or description..." 
                                   style="width: 100%; padding: 12px 15px 12px 45px; border: 2px solid var(--light-gray); border-radius: var(--radius); font-size: 1rem;">
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--dark);">Category</label>
                        <select name="category" style="width: 100%; padding: 12px 15px; border: 2px solid var(--light-gray); border-radius: var(--radius); font-size: 1rem; background: white;">
                            <option value="all" <?php echo ($category === 'all' || empty($category)) ? 'selected' : ''; ?>>All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                        <?php echo ($category === $cat['category']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Price Range Filter -->
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--dark);">Price Range</label>
                    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 150px;">
                            <input type="number" name="min_price" 
                                   value="<?php echo $min_price > 0 ? $min_price : $globalMinPrice; ?>" 
                                   placeholder="Min Price" 
                                   min="0" max="<?php echo $globalMaxPrice; ?>"
                                   style="width: 100%; padding: 12px 15px; border: 2px solid var(--light-gray); border-radius: var(--radius); font-size: 1rem;">
                        </div>
                        <div style="color: var(--gray); font-weight: 600;">to</div>
                        <div style="flex: 1; min-width: 150px;">
                            <input type="number" name="max_price" 
                                   value="<?php echo $max_price > 0 ? $max_price : $globalMaxPrice; ?>" 
                                   placeholder="Max Price" 
                                   min="0" max="<?php echo $globalMaxPrice; ?>"
                                   style="width: 100%; padding: 12px 15px; border: 2px solid var(--light-gray); border-radius: var(--radius); font-size: 1rem;">
                        </div>
                        <div style="min-width: 200px;">
                            <div style="display: flex; gap: 0.5rem;">
                                <button type="submit" class="btn btn-primary" style="flex: 1;">
                                    <i class="fas fa-filter"></i> Apply Filters
                                </button>
                                <a href="products.php" class="btn btn-outline" style="flex: 1;">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </div>
                    <div style="margin-top: 0.5rem; color: var(--gray); font-size: 0.9rem;">
                        Range: Rs. <?php echo number_format($globalMinPrice, 2); ?> - Rs. <?php echo number_format($globalMaxPrice, 2); ?>
                    </div>
                </div>

                <?php if (!empty($search) || !empty($category) || $min_price > 0 || $max_price > 0): ?>
                <div style="background: var(--light); padding: 1rem; border-radius: var(--radius); margin-top: 1rem; border-left: 4px solid var(--primary);">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <strong>Active Filters:</strong>
                            <?php if (!empty($search)): ?>
                                <span class="filter-tag">Search: "<?php echo htmlspecialchars($search); ?>"</span>
                            <?php endif; ?>
                            <?php if (!empty($category) && $category !== 'all'): ?>
                                <span class="filter-tag">Category: <?php echo htmlspecialchars($category); ?></span>
                            <?php endif; ?>
                            <?php if ($min_price > 0): ?>
                                <span class="filter-tag">Min Price: Rs. <?php echo number_format($min_price, 2); ?></span>
                            <?php endif; ?>
                            <?php if ($max_price > 0): ?>
                                <span class="filter-tag">Max Price: Rs. <?php echo number_format($max_price, 2); ?></span>
                            <?php endif; ?>
                        </div>
                        <span style="color: var(--primary); font-weight: 600;">
                            <?php echo $productCount; ?> product<?php echo $productCount !== 1 ? 's' : ''; ?> found
                        </span>
                    </div>
                </div>
                <?php endif; ?>
            </form>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
            <div class="product-stats">
                <span style="background: var(--light); padding: 0.5rem 1rem; border-radius: 20px; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-box"></i> <?php echo $productCount; ?> Product<?php echo $productCount !== 1 ? 's' : ''; ?>
                </span>
            </div>
            
            <div class="product-filters">
                <button class="filter-btn active" data-filter="all">All Products</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $cat['category'])); ?>">
                        <?php echo htmlspecialchars($cat['category']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="products-grid">
            <?php
            if ($productCount > 0):
                while ($row = $result->fetch_assoc()):
                    $categoryClass = strtolower(str_replace(' ', '-', $row['category']));
            ?>
            <div class="product-card" data-category="<?php echo $categoryClass; ?>" data-price="<?php echo $row['price']; ?>">
                <div class="product-image">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>"
                         onerror="this.src='assets/images/placeholder.jpg';">
                    <div class="product-overlay">
                        <a href="product_details.php?id=<?php echo $row['id']; ?>" class="view-btn">
                            <i class="fas fa-eye"></i> Quick View
                        </a>
                    </div>
                </div>
                
                <div class="product-info">
                    <div class="product-category">
                        <i class="fas fa-tag"></i> <?php echo $row['category']; ?>
                    </div>
                    
                    <h3 class="product-title"><?php echo $row['name']; ?></h3>
                    
                    <p class="product-excerpt">
                        <?php 
                        $description = strip_tags($row['description']);
                        echo strlen($description) > 80 ? substr($description, 0, 80) . '...' : $description;
                        ?>
                    </p>
                    
                    <div class="product-footer">
                        <div class="product-price">
                            <span class="current-price">Rs. <?php echo number_format($row['price'], 2); ?></span>
                        </div>
                        
                        <div class="product-actions">
                            <form method="POST" action="cart.php" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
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
            <?php 
                endwhile;
            else: 
            ?>
            <div class="no-products" style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: white; border-radius: var(--radius); box-shadow: var(--shadow-sm);">
                <i class="fas fa-search" style="font-size: 4rem; color: var(--gray-light); margin-bottom: 1rem;"></i>
                <h3>No Products Found</h3>
                <p style="color: var(--gray);">
                    <?php if (!empty($search) || !empty($category) || $min_price > 0 || $max_price > 0): ?>
                        Try adjusting your search or filter criteria.
                    <?php else: ?>
                        Check back soon for our latest felt creations!
                    <?php endif; ?>
                </p>
                <?php if (!empty($search) || !empty($category) || $min_price > 0 || $max_price > 0): ?>
                    <a href="products.php" class="btn btn-primary mt-3" style="margin-top: 1rem;">
                        <i class="fas fa-times"></i> Clear All Filters
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if ($productCount > 8): ?>
        <div style="text-align: center; margin-top: 3rem;">
            <button class="load-more-btn" id="loadMore">
                <i class="fas fa-chevron-down"></i> Load More Products
            </button>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.filter-container {
    animation: fadeInUp 0.6s ease;
}

.filter-form .form-group {
    margin-bottom: 1.5rem;
}

.filter-tag {
    display: inline-block;
    background: var(--primary-light);
    color: var(--primary-dark);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.85rem;
    margin-right: 0.5rem;
    margin-bottom: 0.3rem;
    border: 1px solid var(--primary-light);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 1rem;
}

.product-card {
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s ease;
    position: relative;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow);
}

.product-image {
    position: relative;
    height: 250px;
    overflow: hidden;
    background: var(--light);
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.view-btn {
    background: white;
    color: var(--primary);
    padding: 0.8rem 1.5rem;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.product-card:hover .view-btn {
    transform: translateY(0);
}

.product-info {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-category {
    color: var(--primary);
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.product-title {
    font-size: 1.2rem;
    margin-bottom: 0.8rem;
    color: var(--dark);
    line-height: 1.4;
}

.product-excerpt {
    color: var(--gray);
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    flex: 1;
}

.product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid var(--gray-light);
}

.current-price {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--primary);
}

.product-actions {
    display: flex;
    gap: 0.5rem;
}

.add-to-cart-btn, .details-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.add-to-cart-btn {
    background: var(--primary);
    color: white;
}

.add-to-cart-btn:hover {
    background: var(--primary-dark);
    transform: scale(1.1);
}

.details-btn {
    background: var(--gray-light);
    color: var(--dark);
    text-decoration: none;
}

.details-btn:hover {
    background: var(--gray);
    color: white;
    transform: scale(1.1);
}

.product-filters {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    justify-content: center;
}

.filter-btn {
    padding: 0.6rem 1.2rem;
    border: 2px solid var(--gray-light);
    background: white;
    border-radius: 30px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--gray);
}

.filter-btn:hover, .filter-btn.active {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.load-more-btn {
    padding: 1rem 2.5rem;
    background: white;
    color: var(--primary);
    border: 2px solid var(--primary);
    border-radius: 30px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 auto;
}

.load-more-btn:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
    }
    
    .product-filters {
        justify-content: flex-start;
        overflow-x: auto;
        padding-bottom: 10px;
        -webkit-overflow-scrolling: touch;
    }
    
    .filter-btn {
        flex-shrink: 0;
        white-space: nowrap;
    }
    
    .filter-form .form-group div {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .product-image {
        height: 200px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Product filtering functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            // Filter products
            productCards.forEach(card => {
                if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
    
    // Add to cart animation
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('.add-to-cart-btn');
            const originalHTML = button.innerHTML;
            
            // Animation
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.style.background = 'var(--success)';
            
            // Reset after delay
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => {
                    button.innerHTML = originalHTML;
                    button.style.background = '';
                }, 1000);
            }, 500);
        });
    });
    
    // Load more functionality
    const loadMoreBtn = document.getElementById('loadMore');
    if (loadMoreBtn) {
        let visibleProducts = 8;
        const allProducts = document.querySelectorAll('.product-card');
        
        // Hide products beyond initial limit
        allProducts.forEach((product, index) => {
            if (index >= visibleProducts) {
                product.style.display = 'none';
            }
        });
        
        loadMoreBtn.addEventListener('click', function() {
            // Show next batch of products
            for (let i = visibleProducts; i < visibleProducts + 4 && i < allProducts.length; i++) {
                allProducts[i].style.display = 'block';
                setTimeout(() => {
                    allProducts[i].style.opacity = '1';
                    allProducts[i].style.transform = 'translateY(0)';
                }, 10);
            }
            
            visibleProducts += 4;
            
            // Hide button if all products are visible
            if (visibleProducts >= allProducts.length) {
                this.style.display = 'none';
            }
        });
    }
    
    // Form validation
    const priceInputs = document.querySelectorAll('input[name="min_price"], input[name="max_price"]');
    priceInputs.forEach(input => {
        input.addEventListener('change', function() {
            const minPrice = document.querySelector('input[name="min_price"]').value;
            const maxPrice = document.querySelector('input[name="max_price"]').value;
            
            if (minPrice && maxPrice && parseFloat(minPrice) > parseFloat(maxPrice)) {
                alert('Minimum price cannot be greater than maximum price');
                this.value = '';
            }
        });
    });
    
    // Quick search focus
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            this.parentElement.style.borderColor = 'var(--primary)';
            this.parentElement.querySelector('i').style.color = 'var(--primary)';
        });
        
        searchInput.addEventListener('blur', function() {
            this.parentElement.style.borderColor = '';
            this.parentElement.querySelector('i').style.color = '';
        });
    }
});
</script>

<?php include "includes/footer.php"; ?>