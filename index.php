<?php
session_start();
include 'includes/db.php';

$page = 'home';

/* INIT CART SAFETY */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$count = count($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>
<head>

    <title>GasGivers Enterprise</title>

    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<!-- HEADER -->
<section id="header">

    <a href="#">
        <img src="logo/234846098-removebg-preview.png"
        class="logo"
        style="width:110px; height:auto;">
    </a>

    <div>

        <ul id="navbar">

            <li><a class="<?php if($page=='home') echo 'active'; ?>" href="index.php">Home</a></li>
            <li><a class="<?php if($page=='shop') echo 'active'; ?>" href="shop.php">Shop</a></li>
            <li><a class="<?php if($page=='about') echo 'active'; ?>" href="about.php">About</a></li>
            <li><a class="<?php if($page=='contact') echo 'active'; ?>" href="contact.php">Contact</a></li>

            <li id="ig-bag">
                <a href="cart.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-count"><?php echo $count; ?></span>
                </a>
            </li>

            <a href="#" id="close">
                <i class="fa-solid fa-xmark"></i>
            </a>

        </ul>

    </div>

    <div id="mobile">

        <a href="cart.php">
            <i class="fa-solid fa-cart-shopping"></i>
        </a>

        <i id="bar" class="fas fa-bars"></i>

    </div>

</section>

<!-- HERO -->
<section id="hero">

    <h4>Best offer</h4>
    <h2>Super value deals</h2>
    <h1>On all products</h1>
    <p>Save more with coupons & up to 50% off!</p>

    <button>
        <a href="login.php">register Now</a>
    </button>

</section>

<!-- FEATURES -->
<section id="features" class="section-p1">
    <div class="fe-box"><img src="assets/fe-box/47712.jpg"><h6>free shipping</h6></div>
    <div class="fe-box"><img src="assets/fe-box/p2.jpg"><h6>24/7 support</h6></div>
    <div class="fe-box"><img src="assets/fe-box/p3.jpg"><h6>online shopping</h6></div>
    <div class="fe-box"><img src="assets/fe-box/p32.jpg"><h6>flash sale</h6></div>
    <div class="fe-box"><img src="assets/fe-box/p5.jpg"><h6>happy sell</h6></div>
    <div class="fe-box"><img src="assets/fe-box/47712.jpg"><h6>black friday deals</h6></div>
</section>

<!-- BANNER -->
<section id="banner" class="section-m1">
    <h4>BEST GAS PRODUCTS</h4>
    <p>Up to <span>70% off</span> - All accessories</p>
</section>

<!-- PRODUCTS -->
<section id="product1" class="section-p1">

    <div class="pro-container">

<?php

$result = $conn->query("
SELECT * FROM products
WHERE display_type = 0
ORDER BY id DESC
");

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
?>

        <div class="pro">

            <img src="uploads/<?php echo $row['image']; ?>">

            <div class="des">
                <span><?php echo $row['name']; ?></span>
                <h5><?php echo $row['description']; ?></h5>
                <h4>KES <?php echo $row['price']; ?></h4>
            </div>

            <div class="buttons">

                <!-- ADD TO CART -->
                <button class="add-cart" data-id="<?php echo $row['id']; ?>">
                    Add to Cart
                </button>

                <!-- BUY NOW -->
                <a href="cart.php?buy=<?php echo $row['id']; ?>">
                    <button class="buy-now">
                        Buy Now
                    </button>
                </a>

            </div>

        </div>

<?php
    }
} else {
    echo "<p>No products available at the moment.</p>";
}
?>

    </div>

</section>

<!-- FOOTER -->
 <footer class="section-p1 section-m1">
     
     <div class="col">
          <img class="logo" src="icons/234183792-removebg-preview.png">
          <p><strong>Adress:</strong> 60200 Meru Road, street 7, meru town</p>
            <p><strong>Phone:+254-</strong>115072559</p>
              <p><strong>opening hours:</strong>8:00 - 16:50 mon - sat</p>
              <div class="follow">
               <h4>follow us</h4>
              <div class="icon">
              <i class="fa-brands fa-facebook"></i>
              <i class="fa-brands fa-whatsapp"></i>
               <i class="fa-brands fa-instagram"></i>
               <i class="fa-brands fa-twitter"></i>
               <i class="fa-brands fa-linkedin"></i>

              </div>
              </div>
          </div>

          <div class ="col">
               <h4>About</h4>
               <a href="#">About us</a>
                <a href="#">Delivery information</a>
                 <a href="#">privacy policy</a>
                  <a href="#">Terms & conditions</a>
                   <a href="#">contact us</a>
          </div>
          
            <div class ="col">
               <h4>About</h4>
               <a href="#">my Account</a>
                <a href="#">sign in</a>
                 <a href="#">view cart</a>
                  <a href="#">track my order</a>
                   <a href="#">help</a>
          </div>
          <div class="col install">
               <h4>Install App</h4>
               <p>From App store or Google play</p>
               <div class="row">
                    <img src="icons/WhatsApp Image 2026-03-10 at 3.01.21 PM.jpeg"alt="">
                        <img src="icons/WhatsApp Image 2026-03-09 at 9.52.57 PM.jpeg"alt="">
               </div>
               <div class ="secured">
               <p>Secured payment gateways</p>
               <img src="icons/Airtel Money Uganda Logo PNG Vector (PDF) Free Download.jpeg"alt="">
               <img src="icons/download.jpeg"alt="">
               <img src="icons/download.png"alt="">
               </div>
               </div>
               <div class="copyright">
               <p>© 2026 lewis patrick.co.ke</p>
          </div>
          
    </footer>

<!-- ✅ FIX: SAME AJAX AS SHOP PAGE -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".add-cart").forEach(button => {

        button.addEventListener("click", function (e) {
            e.preventDefault();

            let id = this.dataset.id;

            fetch("add_to_cart.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "id=" + encodeURIComponent(id)
            })
            .then(res => res.text())
            .then(count => {

                document.querySelectorAll(".cart-count").forEach(el => {
                    el.innerText = count;
                });

            });

        });

    });

});
</script>

          
</body>
</html>