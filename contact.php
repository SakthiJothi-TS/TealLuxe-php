<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$is_logged_in = isset($_SESSION['username']) && !empty($_SESSION['username']);
$username_display = $is_logged_in ? htmlspecialchars($_SESSION['username']) : 'User';
?>


<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TealLuxe Contact Us</title>
  <link rel="stylesheet" href="./css/style.css">
  <link rel="stylesheet" href="./css/contact.css">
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
            <h4 class="logo">TealLuxe</h4>
          </a>
        </div>

        <input type="checkbox" id="nav-btn">
        <label for="nav-btn" class="nav-icon">
          <i class="bi bi-list open-icon"></i>
          <i class="bi bi-x close-icon"></i>
        </label>

        <ul class="nav-links">
          <li><a class="blink" href="./index.php">Home</a></li>
          <li><a class="blink" href="./shop.php">Shop</a></li>
          <li><a class="blink" href="./about.php">About Us</a></li>
          <!-- <li><a class="blink" href="#">Offers</a></li> -->
          <li><a class="active" href="./contact.php">Contact Us</a></li>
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

            <div class="dropdown-content" style="position:absolute; z-index:10000 !important; top:110%; right:0; background:#fff; color:#555; border:1px solid #009191ff; box-shadow:0 8px 24px rgba(0,0,0,0.08); border-radius:8px; padding:12px; min-width:220px; display:none; z-index:10;">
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

    <!--banner starts-->

    <div class="sticky-banner">
      <p>&#127873;<span>Buy 3 at ₹999</span> on all Moisturizers this week! <span><a href="./shop.html">Shop now</a></span></span></p>
    </div>

    <section class="contact-section">
      <div class="overlay">
        <h1>Contact Us</h1>
        <p>Reach out anytime – your beauty journey matters to us!</p>
        <button>Get Started</button>
      </div>
    </section>

    <!--banner ends-->

    <!--support text starts-->


    <section class="support-text">
      <h2>Glow with Confidence—We’re Always Here for You</h2>
      <p>Your beauty journey starts with our support.</p>
    </section>


    <!--support text ends-->

    <!--form starts-->

    <!-- <section class="contact-section-form">
<form class="form-box">
  <label>Name</label>
  <input type="text" placeholder="Enter your name">

  <label>Email</label>
  <input type="email" placeholder="Enter your email">

  <label>Message</label>
  <textarea placeholder="Type your message here..."></textarea>

  <button type="submit">Send Message</button>
</form>
</section> -->

    <section class="contact-section-form">
      <form class="form-box" method="POST" action="submit_contact.php">
        <label>Name</label>
        <input type="text" name="name" placeholder="Enter your name">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email">

        <label>Message</label>
        <textarea name="message" placeholder="Type your message here..."></textarea>

        <button type="submit">Send Message</button>
      </form>
    </section>


    <!--form ends-->

    <!-- Contact Info starts -->

    <section class="contact-info">
      <div class="info-box">
        <p><a href="https://www.google.com/maps/place/IMAGE+CREATIVE+EDUCATION-2D%263D+Animation%7CVFX%7CDigital+Video+Production+Course+in+Madurai+%7C+UI+UX+Course+%7C+Fullstack+Course/@9.9328378,78.1488145,21z/data=!4m14!1m7!3m6!1s0x3b00c553a9fb384d:0xcc60d2791e24607e!2sIMAGE+CREATIVE+EDUCATION-2D%263D+Animation%7CVFX%7CDigital+Video+Production+Course+in+Madurai+%7C+UI+UX+Course+%7C+Fullstack+Course!8m2!3d9.9328576!4d78.1488547!16s%2Fg%2F11nfvmsg2h!3m5!1s0x3b00c553a9fb384d:0xcc60d2791e24607e!8m2!3d9.9328576!4d78.1488547!16s%2Fg%2F11nfvmsg2h?entry=ttu&g_ep=EgoyMDI1MDYzMC4wIKXMDSoASAFQAw%3D%3D" target="_blank"><i class="bi bi-geo-alt-fill"></i></p>
        <h4>Address</h4>
        <p>kk Nagar , Madurai</p></a>
      </div>
      <div class="info-box">
        <p><a href="tel:+6380070672" target="_blank"><i class="bi bi-telephone-fill"></i></p>
        <h4>Phone</h4>
        <p>+91-67432-64892</p></a>
      </div>
      <div class="info-box">
        <p><a href="https://mail.google.com/mail/u/0/#inbox?compose=new" target="_blank"><i class="bi bi-envelope-fill"></i></a></p>
        <h4>Email</h4>
        <p>tealluxe@gmail.com</p>
      </div>
    </section>

  </main>

  <!-- Contact Info ends -->


  <!--footer starts-->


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

  <!--footer ends-->


  <script src="./js/script.js"></script>

  <script>
    const form = document.querySelector('.form-box');

    form.addEventListener('submit', function(e) {
      e.preventDefault();

      // Remove existing errors
      form.querySelectorAll('.error-msg').forEach(el => el.remove());

      const nameInput = form.querySelector('input[name="name"]');
      const emailInput = form.querySelector('input[name="email"]');
      const messageInput = form.querySelector('textarea[name="message"]');

      let valid = true;

      // Name: non-empty, letters and spaces only
      const nameVal = nameInput.value.trim();
      const namePattern = /^[A-Za-z\s]+$/;
      if (nameVal === '') {
        showError(nameInput, 'Please enter your name');
        valid = false;
      } else if (!namePattern.test(nameVal)) {
        showError(nameInput, 'Name must contain only letters and spaces');
        valid = false;
      }

      // Email: basic format
      const emailVal = emailInput.value.trim();
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (emailVal === '') {
        showError(emailInput, 'Please enter your email');
        valid = false;
      } else if (!emailPattern.test(emailVal)) {
        showError(emailInput, 'Please enter a valid email');
        valid = false;
      }

      // Message: non-empty, optional minimum length
      const msgVal = messageInput.value.trim();
      if (msgVal === '') {
        showError(messageInput, 'Please enter your message');
        valid = false;
      } else if (msgVal.length < 10) {
        showError(messageInput, 'Message must be at least 10 characters'); // optional
        valid = false;
      }

      if (valid) {
        form.submit();
      }
    });

    // Remove error when user starts correcting
    ['input', 'change'].forEach(evt => {
      form.addEventListener(evt, (e) => {
        const target = e.target;
        if (target.closest('input') || target.closest('textarea')) {
          const next = target.nextElementSibling;
          if (next && next.classList.contains('error-msg')) {
            next.remove();
          }
        }
      });
    });

    function showError(el, msg) {
      const error = document.createElement('div');
      error.className = 'error-msg';
      error.textContent = msg;
      error.style.color = 'red';
      error.style.fontSize = '14px';
      error.style.marginTop = '4px';
      el.insertAdjacentElement('afterend', error);
    }
  </script>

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