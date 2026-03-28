<?php
include "includes/db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_POST['add_to_cart'])) {
    $pid = intval($_POST['product_id']);

    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid]['quantity']++;
        } else {
            $_SESSION['cart'][$pid] = [
                "id" => $product['id'],
                "name" => $product['name'],
                "price" => $product['price'],
                "image" => $product['image'],
                "quantity" => 1
            ];
        }
    }
    header("Location: cart.php");
    exit;
}

if (isset($_POST['update_qty'])) {
    $pid = intval($_POST['product_id']);
    $action = $_POST['action'];

    if (isset($_SESSION['cart'][$pid])) {
        if ($action === "inc") $_SESSION['cart'][$pid]['quantity']++;
        if ($action === "dec" && $_SESSION['cart'][$pid]['quantity'] > 1) $_SESSION['cart'][$pid]['quantity']--;
    }
    header("Location: cart.php");
    exit;
}

if (isset($_POST['remove_item'])) {
    $pid = intval($_POST['product_id']);
    unset($_SESSION['cart'][$pid]);
    header("Location: cart.php");
    exit;
}

include "includes/header.php";
?>

<section class="section">
    <div class="container">
        <h2>Your Shopping Cart</h2>
        
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="cart-container" style="text-align: center; padding: 4rem 2rem;">
                <i class="fas fa-shopping-cart" style="font-size: 4rem; color: var(--gray-light); margin-bottom: 1rem;"></i>
                <h3 style="margin-bottom: 1rem;">Your cart is empty</h3>
                <p style="color: var(--gray); margin-bottom: 2rem;">Add some beautiful felt products to your cart!</p>
                <a href="products.php" class="btn">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grandTotal = 0;
                        foreach ($_SESSION['cart'] as $item):
                            $total = $item['price'] * $item['quantity'];
                            $grandTotal += $total;
                        ?>
                        <tr>
                            <td>
                                <div class="cart-item-info">
                                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="cart-item-image">
                                    <span><?php echo $item['name']; ?></span>
                                </div>
                            </td>
                            <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <div class="cart-qty-controls">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <input type="hidden" name="action" value="dec">
                                        <button type="submit" name="update_qty" class="cart-qty-btn">-</button>
                                    </form>
                                    <span style="padding: 0 1rem;"><?php echo $item['quantity']; ?></span>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <input type="hidden" name="action" value="inc">
                                        <button type="submit" name="update_qty" class="cart-qty-btn">+</button>
                                    </form>
                                </div>
                            </td>
                            <td>Rs. <?php echo number_format($total, 2); ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="remove_item" class="cart-remove-btn">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="cart-summary">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h3>Subtotal:</h3>
                        <span style="font-size: 1.5rem; font-weight: 600;">Rs. <?php echo number_format($grandTotal, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h3>Shipping:</h3>
                        <span style="font-size: 1.2rem;">Free</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1.5rem; border-top: 2px solid var(--gray-light);">
                        <h2>Grand Total:</h2>
                        <span class="cart-total">Rs. <?php echo number_format($grandTotal, 2); ?></span>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <a href="products.php" class="btn btn-secondary" style="flex: 1;">Continue Shopping</a>
                        <a href="checkout.php" class="btn" style="flex: 1;">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include "includes/footer.php"; ?>