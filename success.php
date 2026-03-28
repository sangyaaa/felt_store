<?php include "includes/header.php"; ?>
<section class="success">
  <div class="container">
    <h1>🎉 Order Successful!</h1>
    <p>Your order has been placed successfully.</p>
    <p><b>Order ID:</b> <?php echo isset($_GET['order_id']) ? $_GET['order_id'] : ''; ?></p>
    <a href="products.php" class="btn">Continue Shopping</a>
  </div>
</section>
<?php include "includes/footer.php"; ?>
