<?php
include "../includes/db.php";
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$msg = "";
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, image, category, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsss", $name, $price, $image, $category, $description);
    
    if ($stmt->execute()) {
        $msg = "success";
    } else {
        $msg = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Product - Felt Store Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container {
            min-height: 100vh;
            background: #f7f7fb;
        }

        .admin-header {
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            background: var(--light);
            border-radius: 20px;
        }

        .user-info i {
            color: var(--primary);
        }

        .logout-btn {
            padding: 8px 16px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .admin-main {
            padding: 2rem 0;
        }

        .admin-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title i {
            color: var(--primary);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(138, 79, 255, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(138, 79, 255, 0.2);
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }

        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #fc8181;
        }

        .preview-box {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
            text-align: center;
        }

        .preview-box img {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
        }

        .preview-placeholder {
            color: #6c757d;
            font-style: italic;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }

        .back-btn {
            padding: 14px 30px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="admin-container">
    <div class="admin-header">
        <div class="container admin-nav">
            <a href="add_product.php" class="admin-brand">
                <i class="fas fa-store"></i> Felt Store Admin
            </a>
            <div class="admin-user">
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['admin']; ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <div class="container admin-main">
        <?php if ($msg === "success"): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Success!</strong> Product has been added successfully.
                </div>
            </div>
        <?php elseif ($msg === "error"): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Error!</strong> Failed to add product. Please try again.
                </div>
            </div>
        <?php endif; ?>

        <div class="admin-card">
            <h1 class="page-title">
                <i class="fas fa-plus-circle"></i> Add New Product
            </h1>
            
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Product Name *</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               placeholder="Enter product name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price (Rs.) *</label>
                        <input type="number" id="price" name="price" class="form-control" 
                               step="0.01" min="0" placeholder="0.00" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image">Image URL *</label>
                    <input type="text" id="image" name="image" class="form-control" 
                           placeholder="assets/images/product.jpg" 
                           value="assets/images/" required>
                    <small style="color: #6c757d; margin-top: 5px; display: block;">
                        Example: assets/images/product.jpg
                    </small>
                    
                    <div class="preview-box" id="imagePreview">
                        <div class="preview-placeholder">
                            <i class="fas fa-image fa-2x"></i>
                            <p style="margin-top: 10px;">Image preview will appear here</p>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" class="form-control" required>
                        <option value="">Select category</option>
                        <option value="shoes">Shoes</option>
                        <option value="Keychains">Keychains</option>
                        <option value="Coasters">Coasters</option>
                        <option value="Decor">Decor</option>
                        <option value="Accessories">Accessories</option>
                        <option value="Ornaments">Ornaments</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" class="form-control" 
                              placeholder="Enter detailed product description..." 
                              rows="5" required></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="add_product" class="submit-btn">
                        <i class="fas fa-save"></i> Add Product
                    </button>
                    <a href="add_product.php" class="back-btn">
                        <i class="fas fa-redo"></i> Clear Form
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Image preview functionality
const imageInput = document.getElementById('image');
const imagePreview = document.getElementById('imagePreview');

imageInput.addEventListener('input', function() {
    const imageUrl = this.value.trim();
    
    if (imageUrl) {
        // Check if it's a valid image URL pattern
        if (imageUrl.match(/\.(jpeg|jpg|gif|png|webp)$/i)) {
            imagePreview.innerHTML = `
                <img src="${imageUrl}" alt="Preview" onerror="this.style.display='none';">
                <p style="margin-top: 10px; color: #6c757d;">Image Preview</p>
            `;
        } else {
            imagePreview.innerHTML = `
                <div class="preview-placeholder">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    <p style="margin-top: 10px;">Invalid image URL format</p>
                </div>
            `;
        }
    } else {
        imagePreview.innerHTML = `
            <div class="preview-placeholder">
                <i class="fas fa-image fa-2x"></i>
                <p style="margin-top: 10px;">Image preview will appear here</p>
            </div>
        `;
    }
});

// Price formatting
const priceInput = document.getElementById('price');
priceInput.addEventListener('blur', function() {
    const value = parseFloat(this.value);
    if (!isNaN(value)) {
        this.value = value.toFixed(2);
    }
});

// Form validation
const form = document.querySelector('form');
form.addEventListener('submit', function(e) {
    let valid = true;
    
    // Check required fields
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            valid = false;
            field.style.borderColor = '#e53e3e';
        } else {
            field.style.borderColor = '#e2e8f0';
        }
    });
    
    if (!valid) {
        e.preventDefault();
        alert('Please fill in all required fields marked with *');
    }
});

// Add input focus effects
const inputs = document.querySelectorAll('.form-control');
inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.style.borderColor = 'var(--primary)';
        this.style.boxShadow = '0 0 0 3px rgba(138, 79, 255, 0.1)';
    });
    
    input.addEventListener('blur', function() {
        if (!this.checkValidity()) {
            this.style.borderColor = '#e53e3e';
        }
    });
});
</script>
</body>
</html>