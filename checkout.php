<?php
include "includes/db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

if (isset($_POST['place_order'])) {
    $name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];

    $payment_status = ($payment_method === "COD") ? "PENDING" : "PAID";

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, total_amount, payment_method, payment_status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdss", $name, $phone, $address, $total, $payment_method, $payment_status);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    foreach ($_SESSION['cart'] as $item) {
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        $stmt2->execute();
    }

    $_SESSION['cart'] = [];
    header("Location: success.php?order_id=" . $order_id);
    exit;
}

include "includes/header.php";
?>

<section class="section">
    <div class="container">
        <h2>Checkout</h2>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="customer_name">Full Name</label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter your phone number" required>
                </div>
                
                <div class="form-group">
                    <label for="address">Shipping Address</label>
                    <textarea id="address" name="address" class="form-control" placeholder="Enter your complete shipping address" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Payment Method</label>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="COD" checked style="display: none;">
                            <div class="payment-icon">💵</div>
                            <div>
                                <strong>Cash on Delivery</strong>
                                <small style="display: block; color: var(--gray);">Pay when you receive</small>
                            </div>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="eSewa" style="display: none;">
                            <div class="payment-icon" style="color: #38a169;">💳</div>
                            <div>
                                <strong>eSewa</strong>
                                <small style="display: block; color: var(--gray);">Digital wallet</small>
                            </div>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="Khalti" style="display: none;">
                            <div class="payment-icon" style="color: #5a189a;">📱</div>
                            <div>
                                <strong>Khalti</strong>
                                <small style="display: block; color: var(--gray);">Digital wallet</small>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div style="background: var(--light); padding: 1.5rem; border-radius: var(--radius); margin: 1.5rem 0;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Subtotal:</span>
                        <span>Rs. <?php echo number_format($total, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 1.2rem; padding-top: 0.5rem; border-top: 1px solid var(--gray-light);">
                        <span>Total Amount:</span>
                        <span>Rs. <?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
                
                <button type="submit" name="place_order" class="btn" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                    <i class="fas fa-check-circle"></i> Place Order
                </button>
                
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="cart.php" style="color: var(--primary); text-decoration: none;">
                        <i class="fas fa-arrow-left"></i> Return to Cart
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
// Payment option selection
document.querySelectorAll('.payment-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.payment-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        this.classList.add('selected');
        this.querySelector('input[type="radio"]').checked = true;
    });
});

// Set first option as selected by default
document.querySelector('.payment-option').classList.add('selected');
</script>

<?php include "includes/footer.php"; ?>