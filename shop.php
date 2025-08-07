<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$is_logged_in = isset($_SESSION['username']) && !empty($_SESSION['username']);
$username_display = $is_logged_in ? htmlspecialchars($_SESSION['username']) : 'User';
?>



<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

// Connect to DB
$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
  die("Connection failed: " . mysqli_connect_error());
}


// Get all active products
$product_query = "SELECT * FROM products WHERE status = 'active'";
$product_result = mysqli_query($connect, $product_query);

$product_result = mysqli_query($connect, "SELECT COUNT(*) AS total_products FROM products WHERE status = 'active'");
$product_data = mysqli_fetch_assoc($product_result);

// Total orders
$order_result = mysqli_query($connect, "SELECT COUNT(*) AS total_orders FROM orders");
$order_data = mysqli_fetch_assoc($order_result);

// Total revenue (calculated from products.price joined by product_id)
$revenue_query = "
    SELECT SUM(products.price) AS total_revenue
    FROM orders
    JOIN products ON orders.product_id = products.id
";
$revenue_result = mysqli_query($connect, $revenue_query);
$revenue_data = mysqli_fetch_assoc($revenue_result);

// Fetch all active products for Products tab
$product_list_result = mysqli_query($connect, "SELECT * FROM products WHERE status = 'active' ORDER BY id DESC");
?>


<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TealLuxe</title>
  <link rel="stylesheet" href="./css/style.css">
  <link rel="stylesheet" href="./css/shop.css">
  <link rel="shortcut icon" href="./src/images/java-logo.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

  <!--header start-->

  <header>
      <nav class="navbar">
        <div class="logo_img">
          <a href="./index.php">
            <img src="./src/images/java-logo.png" alt="logo_img">
            <h4 class="logo">TealLuxe Shop</h4>
          </a>
        </div>

        <input type="checkbox" id="nav-btn">
        <label for="nav-btn" class="nav-icon">
          <i class="bi bi-list open-icon"></i>
          <i class="bi bi-x close-icon"></i>
        </label>

        <ul class="nav-links">
          <li><a class="blink" href="./index.php">Home</a></li>
          <li><a class="active" href="./shop.php">Shop</a></li>
          <li><a class="blink" href="./about.php">About Us</a></li>
          <!-- <li><a class="blink" href="#">Offers</a></li> -->
          <li><a class="blink" href="./contact.php">Contact Us</a></li>
        </ul>

        <div class="search-cart">
          <form class="search-box" onsubmit="return validateSearch()">
            <input type="text" id="search-input" placeholder=" " autocomplete="off" required>
            <button type="submit"><i class="bi bi-search"></i></button>
          </form>

          <!-- Profile / Auth area -->
          <div class="profile-wrapper" style="position: relative; margin-left: 36px;">
            <div class="profile-button" style="display:flex; align-items:center; gap:8px; cursor:pointer; padding:6px 10px; background:#f0f8f8; color:#555; border-radius:6px;">
              <i class="bi bi-person-circle" style="font-size:24px; color:#00675f;"></i>
              <div style="display:flex; flex-direction: column; line-height:1;">
                <span style="font-weight:600;"><?php echo $is_logged_in ? $username_display : 'Hello User'; ?></span>
                <?php if (!$is_logged_in): ?>
                  <small style="font-size:10px; color:#555;">Sign in or Register</small>
                <?php endif; ?>
              </div>
              <i class="bi bi-chevron-down" style="margin-left:4px; color:#00675f;"></i>
            </div>

            <div class="dropdown-content" style="position:absolute; top:110%; right:0; background:#fff; color:#555; border:1px solid #009191ff; box-shadow:0 8px 24px rgba(0,0,0,0.08); border-radius:8px; padding:12px; min-width:220px; display:none; z-index:10;">
              <?php if (!$is_logged_in): ?>
                <div class="greeting" style="margin-bottom:8px;">
                  <strong>Hello User</strong>
                  <p style="margin:4px 0 8px; font-size:12px;">To access your account</p>
                  <a href="register.php" class="primary-btn" style="display:inline-block; background:teal; color:#fff; padding:8px 14px; border-radius:6px; text-decoration:none; font-weight:600; width:85%; text-align:center;">Sign Up</a>
                  <p style="text-align:center;"></p>
                  <a href="login.php" class="primary-btn" style="display:inline-block; background:teal; color:#fff; padding:8px 14px; border-radius:6px; text-decoration:none; font-weight:600; width:85%; text-align:center;">Login</a>
                </div>
              <?php else: ?>
                <div class="greeting" style="margin-bottom:8px;">
                  <div style="display:flex; align-items:center; gap:8px;">
                    <div class="bi bi-person-circle" style="margin-left:4px; color:#00675f;"></div>
                    <div>
                      <strong><?php echo $username_display; ?></strong><br>
                      <?php if (isset($_SESSION['mobile'])): ?>
                        <span style="font-size:12px; color:#555;"><?php echo htmlspecialchars($_SESSION['mobile']); ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
                <hr style="border:none; border-top:1px solid #00a1a1ff; margin:8px 0;">
                <!-- <a href="orders.php" class="dropdown-link" style="display:block; padding:8px 6px; color:#1f3d4d; text-decoration:none; border-radius:4px; font-size:14px; margin:4px 0;">My Orders</a> -->
                <!-- <a href="delete_account.php" class="dropdown-link" style="display:block; padding:8px 6px; color:#1f3d4d; text-decoration:none; border-radius:4px; font-size:14px; margin:4px 0;">Delete Account</a> -->
                <a href="logout.php" class="dropdown-link logout-link" style="display:block; padding:8px 6px; color:#c0392b; text-decoration:none; border-radius:4px; font-size:14px; margin:4px 0;">
                  <i class="bi bi-box-arrow-right" style="margin-left: 10px; color: red; font-size: 20px;"></i> Logout
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </nav>
    </header>

  <!--header ends-->

  <main>

    <!--category section starts-->

    <section id="product-circle-section">
      <div class="circle-column">

        <div class="circle-item">
          <div class="circle">
            <div class="text-circle">Under ₹ 99</div>
          </div>
          <p>Under <br> ₹99</p>
        </div>

        <div class="circle-item">
          <div class="circle star-circle">⭐</div>
          <p>Top <br> Rated</p>
        </div>

        <div class="circle-item">
          <div class="circle"><img src="./src/images/underarm_cream.png" alt="Under Arm Creams"></div>
          <p>Under Arm <br> Creams</p>
        </div>

        <div class="circle-item">
          <div class="circle"><img src="./src/images/face_makeup.png" alt="Face Makeup Combo"></div>
          <p>Face <br> Makeup</p>
        </div>

        <div class="circle-item">
          <div class="circle"><img src="./src/images/body_lotion.png" alt="Body Lotions & Creams"></div>
          <p>Body <br> Lotions </p>
        </div>

        <div class="circle-item">
          <div class="circle"><img src="./src/images/makeup_combo.png" alt="Makeup Combo"></div>
          <p>Makeup <br> Combo</p>
        </div>

        <div class="circle-item">
          <div class="circle"><img src="./src/images/face_wash.png" alt="Face Wash"></div>
          <p>Face <br> Wash</p>
        </div>

        <div class="circle-item">
          <div class="circle"><img src="./src/images/makeup_kit.png" alt="Makeup Kits"></div>
          <p>Makeup <br>Kits</p>
        </div>
    </section>

    <!--category section ends-->


    <section id="banner">
      <div class="wrapper">
        <div class="banner_content">
          <h3>Filter Products</h3>

          <div class="filter-group">
            <p><strong>Skin Type</strong></p>
            <label><input type="checkbox" class="skin-type" value="Normal"> Normal</label><br>
            <label><input type="checkbox" class="skin-type" value="Oily"> Oily</label><br>
            <label><input type="checkbox" class="skin-type" value="Dry"> Dry</label><br>
          </div>

          <div class="filter-group">
            <a><strong>Price Range</strong></a>
            <input type="range" min="50" max="1000" step="50" value="1000" class="range-input" id="priceRange">
            <p>Up to ₹<span id="priceValue">1000</span></p>
          </div>

          <div class="filter-group">
            <a><strong>Makeup Type</strong></a><br>
            <label><input type="checkbox" class="filter-input" data-type="makeup" value="Eyes"> Eyes</label><br>
            <label><input type="checkbox" class="filter-input" data-type="makeup" value="Face"> Face</label><br>
            <label><input type="checkbox" class="filter-input" data-type="makeup" value="Nails"> Nails</label><br>
            <label><input type="checkbox" class="filter-input" data-type="makeup" value="Lips"> Lips</label><br>
            <label><input type="checkbox" class="filter-input" data-type="makeup" value="Hair"> Hair</label><br>
          </div>

          <div class="filter-group">
            <a><strong>Makeup Color</strong></a><br>
            <label><input type="checkbox" class="filter-input" data-type="color" value="Red"> <span
                class="color red"></span> Red</label><br>
            <label><input type="checkbox" class="filter-input" data-type="color" value="Pink"> <span
                class="color pink"></span> Pink</label><br>
            <label><input type="checkbox" class="filter-input" data-type="color" value="Brown"> <span
                class="color brown"></span> Brown</label><br>
            <label><input type="checkbox" class="filter-input" data-type="color" value="Purple"> <span
                class="color purple"></span> Purple</label><br>
            <label><input type="checkbox" class="filter-input" data-type="color" value="Coral"> <span
                class="color coral"></span>
              Coral</label><br>
            <label><input type="checkbox" class="filter-input" data-type="color" value="Black"> <span
                class="color black"></span> Black</label><br>
          </div>

          <div class="filter-group apply-buttons">
            <button class="apply" onclick="applyFilters()">Apply</button>
            <button class="reset" onclick="resetFilters()">Reset</button>
          </div>

        </div>
      </div>

      <!-- <div class="banner_img"> -->
      <div class="products">

        <!-- Dynamic Product Cards -->
        <?php while ($row = mysqli_fetch_assoc($product_list_result)): ?>
          <div class="product"
            data-price="<?= $row['price'] ?>"
            data-skin="<?= $row['skin_type'] ?>"
            data-makeup="<?= $row['makeup_type'] ?>"
            data-color="<?= $row['color'] ?>">


            <div class="card">
              <img src="uploads/<?= $row['image'] ?>" alt="<?= $row['name'] ?>" width="240" height="240">
              <h3><?= $row['name'] ?></h3>
              <p>Skin Type: <?= $row['skin_type'] ?></p>
              <div class="rate">
                <h4>₹ <?= $row['price'] ?></h4>
                <p><a>&#9733;</a> <?= $row['rating'] ?> (<?= $row['rating_count'] ?> Ratings)</p>
              </div>

              <a onclick="location.href='buynow.php?product_id=1'" class="btn-info"><button>Buy Now</button> </a>

            </div>
          </div>
        <?php endwhile; ?>

        <!-- <div class="no-stock-message"> <br>
          <br>
          <img src="./src/images/java-logo.png" alt="No products" width="100" height="100" style="opacity: 0.5;" />
          <h3>Sorry! We couldn't find no more products here.</h3><br>
          <p>Try one of these categories</p>
        </div> -->

        <div class="no-stock-message"> <br>
          <br>
          <!-- <img src="./src/images/java-logo.png" alt="No products" width="100" height="100" style="opacity: 0.5;" /> -->
          <h3></h3><br>
          <p></p>
        </div>


      </div>
      </div>
      <!-- </div> -->
    </section>

    <script>
      function applyFilters() {
        const maxPrice = document.getElementById('priceRange').value;
        const selectedSkinTypes = Array.from(document.querySelectorAll('.skin-type:checked')).map(cb => cb.value);
        const selectedMakeup = Array.from(document.querySelectorAll('input[data-type="makeup"]:checked')).map(cb => cb.value);
        const selectedColors = Array.from(document.querySelectorAll('input[data-type="color"]:checked')).map(cb => cb.value);

        document.querySelectorAll('.product').forEach(product => {
          const price = parseFloat(product.dataset.price);
          const skin = product.dataset.skin;
          const makeup = product.dataset.makeup;
          const color = product.dataset.color;

          const matchesPrice = price <= maxPrice;
          const matchesSkin = selectedSkinTypes.length === 0 || selectedSkinTypes.includes(skin);
          const matchesMakeup = selectedMakeup.length === 0 || selectedMakeup.includes(makeup);
          const matchesColor = selectedColors.length === 0 || selectedColors.includes(color);

          if (matchesPrice && matchesSkin && matchesMakeup && matchesColor) {
            product.style.display = 'block';
          } else {
            product.style.display = 'none';
          }
        });
      }

      function resetFilters() {
        document.querySelectorAll('.filter-group input[type="checkbox"]').forEach(cb => cb.checked = false);
        document.getElementById('priceRange').value = 1000;
        document.getElementById('priceValue').innerText = 1000;
        applyFilters();
      }

      // Price slider live update
      document.getElementById('priceRange').addEventListener('input', function() {
        document.getElementById('priceValue').innerText = this.value;
      });
    </script>


  </main>

  <!--filter section ends-->

  <!--footer section starts-->


  <footer class="footer">
    <div class="footer-container">
      <div class="footer-column">
        <!-- <h3>TealLuxe</h3> -->
        <div class="lo-go">
          <a href="./index.php"><img src="./src/images/java-logo.png" alt="logo_img">
            <h4 class="logo">TealLuxe</h4>
          </a>
        </div>
        <p>Your trusted partner in skincare excellence.</p>
      </div>

      <div class="footer-column">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="#">Home</a></li>
          <li><a href="./shop.php">Shop</a></li>
          <li><a href="./about.php">About Us</a></li>
          <li><a href="./index.php#skincare-tips-section">Skincare Tips</a></li>
          <li><a href="./contact.php">Offers</a></li>
          <li><a href="./contact.php">Contact Us</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h3>Connect</h3>
        <p><a href="https://mail.google.com/mail/u/0/?tab=rm&ogbl#inbox?compose=DmwnWrRnZMzbkSKxjxfPDxxcmvVflCgQprjLXkPzCkHmqnnfVpxJlHtHPvKGDWkgcFQdKXlzqDkV" target="_blank"><i
              class="bi bi-envelope-fill"> </i>tealluxe@gmail.com</a></p>
        <p><a href="tel:+6380070672"><i class="bi bi-telephone-fill"> </i>+91-63789-73467</a> </p>

        <div class="social-icons">
          <span><a href="https://www.instagram.com/accounts/login/?hl=en" target="_blank"><i
                class="fa-brands fa-square-instagram"></i></a></span>
          <span><a href="https://www.facebook.com/login/" target="_blank"><i class="fa-brands fa-square-facebook"></i>
            </a></span>
          <span><a href="https://www.youtube.com/" target="_blank"><i
                class="fa-brands fa-square-youtube"></i></a></span>
          <span><a href="https://in.pinterest.com/" target="_blank"><i class="fa-brands fa-square-pinterest"></i>
            </a></span>
        </div>
      </div>

      <div class="footer-column">
        <h3>Newsletter</h3>
        <div class="newsletter">
          <form action="subscribe.php" method="POST">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit">Subscribe</button>
          </form>
        </div>

        <a href="https://play.google.com/store/games?device=windows&amp;pli=1" target="_blank"><img
            src="./src/images/google_play.png" alt="Google Play" class="store-badge"></a>
        <a href="https://appstoreconnect.apple.com/login" target="_blank"><img src="./src/images/app_store.png"
            alt="App Store" class="store-badge"></a>
      </div>
    </div>

    <div class="footer-bottom">
      <p><a href="#">&copy; 2025 TealLuxe Beauty. All rights reserved.</a></p>
      <p><a href="#">Terms & Service</a> | <a href="#">Privacy Policy</a></p>
      <p>Design & Developed by <a href="https://www.behance.net/sakthijothi" class="name" target="_blank">Sakthi Jothi</a></p>
    </div>
  </footer>


  <!--footer section ends-->

  <script src="./js/script.js"></script>

  <script>
    // simple hover / click toggle for the dropdown
    const profileWrapper = document.querySelector('.profile-wrapper');
    const dropdown = profileWrapper?.querySelector('.dropdown-content');
    const button = profileWrapper?.querySelector('.profile-button');

    if (button && dropdown) {
      button.addEventListener('click', e => {
        e.stopPropagation();
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
      });
      document.addEventListener('click', () => {
        dropdown.style.display = 'none';
      });
    }
  </script>


</body>

</html>


<?php
if (isset($_POST['logout'])) {
  session_destroy();
  header("Location: login.php");
}
?>