<?php
session_name('user_session');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}
?>


<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tealluxe";

$connect = mysqli_connect($host, $user, $pass, $dbname);
if (!$connect) {
  die("Connection failed: " . mysqli_connect_error());
}

// Total active products
$product_result = mysqli_query($connect, "SELECT COUNT(*) AS total_products FROM products WHERE status = 'active' ORDER BY id ASC");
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Beauty Admin Dashboard</title>
  <link rel="stylesheet" href="../css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <script>
    function confirmDelete() {
      return confirm("Are you sure you want to delete this product?");
    }
  </script>


</head>


<body>
  <!-- Sidebar -->
  <div class="sidebar">

    <div class="profile-wrapper" style="position: relative; display:inline-block;">

      <!-- Admin button -->
      <button type="button" class="profile-button" style="display:flex; align-items:center; gap:8px; cursor:pointer; padding:6px 10px; background:teal; color:white; border-radius:6px; border:none;">
        <i class="bi bi-person-circle" style="font-size:24px; color:white;"></i>
        <div style="display:flex; flex-direction: column; line-height:1.8;">
          <span style="font-weight:600; color:white;">
            <i class="fas fa-user" style="margin-right:5px;"></i> Admin
          </span>

        </div>
        <i class="bi bi-chevron-down" style="margin-left:4px; color:#fff;"></i>
      </button>

      <!-- Dropdown -->
      <div class="dropdown-content" style="position:absolute; top:100%; left:0; background:#fff; color:#555; border:1px solid #009191ff; box-shadow:0 8px 24px rgba(0,0,0,0.08); border-radius:8px; padding:12px; min-width:180px; display:none; z-index:10;">
        <div class="greeting" style="margin-bottom:8px;">
          <strong>Welcome, Admin</strong>
        </div>
        <hr style="border:none; border-top:1px solid #00a1a1ff; margin:8px 0;">

        <!-- Logout link -->
        <a href="../admin/logout.php" class="dropdown-link logout-link" style="display:block; padding:8px 6px; color:#c0392b; text-decoration:none; border-radius:4px; font-size:14px; margin:4px 0;">
          <i class="bi bi-box-arrow-right" style="margin-right:6px; color:red; font-size:16px;"></i> Logout
        </a>
      </div>

    </div>
    <br><br><br>

    <h2 style="color: #176E79;">Dashboard</h2><br>
    <a href="#dashboard" class="nav-link active" data-tab="dashboard">Overview</a>
    <a href="#products" class="nav-link" data-tab="products">Products</a>
    <a href="#orders" class="nav-link" data-tab="orders">Orders</a>
    <a href="#customers" class="nav-link" data-tab="customers">Customers</a>
    <a href="#newsletter" class="nav-link" data-tab="newsletter">Newsletter</a>
    <a href="#contact_messages" class="nav-link" data-tab="contact_messages">Queries</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">



    <!-- Dashboard Tab -->
    <div id="dashboard" class="tab-pane active">
      <h2>Dashboard Overview</h2><br>
      <div class="row">
        <div class="box">
          <h4>Total Products</h4><br>
          <p><?= $product_data['total_products']; ?></p>
        </div>
        <div class="box">
          <h4>Total Orders</h4><br>
          <p><?= $order_data['total_orders']; ?></p>
        </div>
        <div class="box">
          <h4>Total Revenue</h4><br>
          <p>₹<?= number_format($revenue_data['total_revenue'], 2); ?></p>
        </div>
      </div>
    </div>

    <!-- Products Tab -->
    <div id="products" class="tab-pane">
      <h2>Products</h2><br>
      <div class="products">

        <!-- Add Product Card -->
        <div class="product add-product-card">
          <div class="card" onclick="location.href='product.php'">
            <div style="text-align: center;">
              <img src="../src/images/TL_Logo.png" alt="Add Product" style="width: 60px; height: 60px; margin-bottom: 10px;">
              <h4 style="font-size: 20px; font-weight: bold;">
                <span style="font-size: 80px; font-weight: bold;">+</span> Add New Product
              </h4>
            </div>
          </div>
        </div>

        <!-- Dynamic Product Cards -->
        <?php while ($row = mysqli_fetch_assoc($product_list_result)): ?>
          <div class="product" data-price="<?= $row['price'] ?>" data-skin="<?= $row['skin_type'] ?>">
            <div class="card">
              <img src="../uploads/<?= $row['image'] ?>" alt="<?= $row['name'] ?>" width="240" height="240">
              <h3><?= $row['name'] ?></h3>
              <p>Skin Type: <?= $row['skin_type'] ?></p>
              <div class="rate">
                <h4>₹ <?= $row['price'] ?></h4>
                <!-- <p><a>&#9733;</a> <?= $row['rating'] ?> (<?= $row['rating_count'] ?> Ratings)</p> -->
              </div>
              <!-- <a onclick="location.href='buynow.php?product_id=1'" class="btn-info"><button>Buy Now</button> </a> -->
            </div>
            <div class="card-footer">
              <a href="view.php?img=<?= $row['image'] ?>&name=<?= urlencode($row['name']) ?>&skin=<?= $row['skin_type'] ?>&price=<?= $row['price'] ?>" class="btn-info"><button>View</button></a>
              <a href="edit.php?id=<?= $row['id'] ?>" class="btn-warning"><button>Edit</button></a>
              <a href="delete.php?id=<?= $row['id'] ?>" class="btn-danger" onclick="return confirmDelete();">
                <button>Delete</button>
              </a>

            </div>
          </div>
        <?php endwhile; ?>

      </div>
    </div>

    <?php mysqli_close($connect); ?>
  </div>

  <div id="orders" class="tab-pane">
    <div class="orders">
      <h2>Orders</h2><br>

      <?php
      $host = "localhost";
      $user = "root";
      $pass = "";
      $dbname = "tealluxe";

      $connect = mysqli_connect($host, $user, $pass, $dbname);
      if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
      }

      $sql = "SELECT * FROM orders";
      $result = mysqli_query($connect, $sql);

      if (mysqli_num_rows($result) > 0) {
        echo "<table border='0' cellpadding='0' cellspacing='0'>";
        echo "<tr>
              <th>SI.NO</th>
              <th>Customer Name</th>
              <th>Product Name</th>
              <th>Address</th>
              <th>Payment Mode</th>
              <th>Order Date</th>
              <th>Estimated Delivery Date</th>
            </tr>";
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>" . $i . "</td>
                  <td>" . $row['customer_name'] . "</td>
                  <td>" . $row['product_name'] . "</td>
                  <td>" . $row['address'] . "</td>
                  <td>" . $row['payment_mode'] . "</td>
                  <td>" . $row['order_date'] . "</td>
                  <td>" . $row['estimated_date'] . "</td>
                </tr>";
          $i++;
        }
        echo "</table>";
      } else {
        echo "No orders found.";
      }

      mysqli_close($connect);
      ?>
    </div>
  </div>

  <div id="customers" class="tab-pane">
    <div class="customers">
      <h2>Customers</h2><br>

      <?php
      $host = "localhost";
      $user = "root";
      $pass = "";
      $dbname = "tealluxe";

      $connect = mysqli_connect($host, $user, $pass, $dbname);
      if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
      }

      $sql = "SELECT * FROM users";
      $result = mysqli_query($connect, $sql);

      if (mysqli_num_rows($result) > 0) {
        echo "<table border='0' cellpadding='0' cellspacing='0'>";
        echo "<tr>
              <th>SI.NO</th>
              <th>User Name</th>
              <th>Email</th>
              <th>Password</th>
              <th>Phone.No</th>
              <th>Country</th>
              <th>State</th>
              <th>City</th>
              <th>Gender</th>
              <th>Registration Date & Time</th>
            </tr>";
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>" . $i . "</td>
                  <td>" . $row['username'] . "</td>
                  <td>" . $row['email'] . "</td>
                  <td>" . $row['password'] . "</td>
                  <td>" . $row['mobile'] . "</td>
                  <td>" . $row['country'] . "</td>
                  <td>" . $row['state'] . "</td>
                  <td>" . $row['city'] . "</td>
                  <td>" . $row['gender'] . "</td>
                  <td>" . $row['registered_at'] . "</td>
                </tr>";
          $i++;
        }
        echo "</table>";
      } else {
        echo "No orders found.";
      }

      mysqli_close($connect);
      ?>
    </div>
  </div>

  <div id="newsletter" class="tab-pane">
    <div class="customers">
      <h2>Newsletter</h2><br>

      <?php
      $host = "localhost";
      $user = "root";
      $pass = "";
      $dbname = "tealluxe";

      $connect = mysqli_connect($host, $user, $pass, $dbname);
      if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
      }

      $sql = "SELECT * FROM newsletter";
      $result = mysqli_query($connect, $sql);

      if (mysqli_num_rows($result) > 0) {
        echo "<table border='0' cellpadding='0' cellspacing='0'>";
        echo "<tr>
              <th>SI.NO</th>
              <th>Email</th>
              <th>Subscribed At</th>
            </tr>";
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>" . $i . "</td>
                  <td>" . $row['email'] . "</td>
                  <td>" . $row['subscribed_at'] . "</td>
                </tr>";
          $i++;
        }
        echo "</table>";
      } else {
        echo "No subscribers found.";
      }

      mysqli_close($connect);
      ?>
    </div>
  </div>

  <div id="contact_messages" class="tab-pane">
    <div class="customers">
      <h2>Queries</h2><br>

      <?php
      $host = "localhost";
      $user = "root";
      $pass = "";
      $dbname = "tealluxe";

      $connect = mysqli_connect($host, $user, $pass, $dbname);
      if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
      }

      $sql = "SELECT * FROM contact_messages";
      $result = mysqli_query($connect, $sql);

      if (mysqli_num_rows($result) > 0) {
        echo "<table border='0' cellpadding='0' cellspacing='0'>";
        echo "<tr>
              <th>SI.NO</th>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
              <th>Submitted At</th>
            </tr>";
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>" . $i . "</td>
                  <td>" . htmlspecialchars($row['name']) . "</td>
                  <td>" . htmlspecialchars($row['email']) . "</td>
                  <td>" . htmlspecialchars($row['message']) . "</td>
                  <td>" . htmlspecialchars($row['submitted_at']) . "</td>
                </tr>";
          $i++;
        }
        echo "</table>";
      } else {
        echo "No contact messages found.";
      }

      mysqli_close($connect);
      ?>
    </div>
  </div>

  <!-- Tab Navigation Script -->
  <script>
    const links = document.querySelectorAll('.nav-link');
    const tabs = document.querySelectorAll('.tab-pane');

    links.forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        links.forEach(l => l.classList.remove('active'));
        this.classList.add('active');
        tabs.forEach(tab => tab.classList.remove('active'));
        const target = this.getAttribute('data-tab');
        document.getElementById(target).classList.add('active');
      });
    });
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


  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const hash = window.location.hash;

      if (hash) {
        // Activate the tab link
        const tabLink = document.querySelector(`a.nav-link[href="${hash}"]`);
        if (tabLink) {
          // Remove active class from all nav links
          document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
          tabLink.classList.add('active');

          // Remove active/show from all tab panes
          document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active', 'show'));

          // Add active/show to target tab pane
          const targetPane = document.querySelector(hash);
          if (targetPane) {
            targetPane.classList.add('active', 'show');
          }
        }
      }
    });
  </script>



</body>

</html>