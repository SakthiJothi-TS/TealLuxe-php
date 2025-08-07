
<?php
// Get values from URL parameters
$img1 = isset($_GET['img1']) ? $_GET['img1'] : './src/images/shop_card_1.png';
$img2 = isset($_GET['img2']) ? $_GET['img2'] : './src/images/shop_card_2.png';
$img3 = isset($_GET['img3']) ? $_GET['img3'] : './src/images/shop_card_3.png';
$title = isset($_GET['title']) ? $_GET['title'] : 'Unknown Title';
$name = isset($_GET['name']) ? $_GET['name'] : 'Unknown Product';
$skin = isset($_GET['skin']) ? $_GET['skin'] : 'All Types';
$price = isset($_GET['price']) ? $_GET['price'] : '0';
$rating = isset($_GET['rating']) ? $_GET['rating'] : '0.0';
?>


<!DOCTYPE html>
<html>
<head>
  <title>Product View</title>
  <link rel="stylesheet" href="./css/view.css">
</head>
<body>

<div class="product-container">
  <div class="product-image">
    <img id="main-img" src="<?= $img1 ?>" alt="Main Image">
    
    <div class="side-images">
      <img src="<?= $img1 ?>" alt="Image 1"
           onclick="changeProduct(this)"
           data-title="<?= $title ?>"
           data-skin="<?= $skin ?>"
           data-price="<?= $price ?>"
           data-rating="<?= $rating ?>"
           data-name="<?= $name ?>">

      <img src="<?= $img2 ?>" alt="Image 2"
           onclick="changeProduct(this)"
           data-title="<?= $title ?>"
           data-skin="<?= $skin ?>"
           data-price="<?= $price ?>"
           data-rating="<?= $rating ?>"
           data-name="<?= $name ?>">

      <img src="<?= $img3 ?>" alt="Image 3"
           onclick="changeProduct(this)"
           data-title="<?= $title ?>"
           data-skin="<?= $skin ?>"
           data-price="<?= $price ?>"
           data-rating="<?= $rating ?>"
           data-name="<?= $name ?>">
    </div>
  </div>

  <div class="product-details">
    <h1 id="product-name"><?= $name ?></h1>
    <h4 id="product-title"><?= $title ?></h4>
    <p id="product-skin">Skin Type: <?= $skin ?></p>
    <p class="price" id="product-price">₹ <?= $price ?></p>
    <p id="product-rating">Rating: &#9733; <?= $rating ?> (122 Ratings)</p>
  </div>
</div>

<script>
  function changeProduct(el) {
    document.getElementById("main-img").src = el.src;
    document.getElementById("product-title").innerText = el.dataset.title;
    document.getElementById("product-skin").innerText = "Skin Type: " + el.dataset.skin;
    document.getElementById("product-price").innerText = "₹ " + el.dataset.price;
    document.getElementById("product-rating").innerHTML = "Rating: &#9733; " + el.dataset.rating + " (122 Ratings)";
    document.getElementById("product-name").innerText = el.dataset.name;
  }
</script>

</body>
</html>












        <!-- <div class="product" data-skin="Dry" data-makeup="Lips" data-color="Red">
          <div class="card">
            <img src="./src/images/shop_card_9.png" alt="Face Wash">
            <h3>Mantra lipbalm</h3>
            <p> Skin Type: Dry Skin</p>
            <div class="rate">
              <h4>₹ 190</h4><p><a>&#9733;</a>5.5 (122 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-skin="Oily" data-makeup="Face" data-color="Pink">
          <div class="card">
            <img src="./src/images/shop_card_10.png" alt="Face Wash">
            <h3>Lameila Foundation</h3>
            <p> Skin Type: Oily</p>
             <div class="rate">
              <h4>₹ 299</h4><p><a>&#9733;</a>4.9 (244 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-skin="Oily" data-makeup="Face" data-color="Pink">
          <div class="card">
            <img src="./src/images/rose_water.png" alt="Face Wash">
            <h3>Organic Rose Water</h3>
            <p> Skin Type: oily Skin</p>
              <div class="rate">
              <h4>₹ 130</h4><p><a>&#9733;</a>3.9 (314 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-skin="Normal" data-makeup="Nails" data-color="Pink">
          <div class="card">
            <img src="./src/images/shop_card_12.png" alt="Face Wash">
            <h3>LTK Pink Nail Polish</h3>
            <p> Nail Type: Normal</p>
              <div class="rate">
              <h4>₹ 125</h4><p><a>&#9733;</a>2.9 (294 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>
        <div class="product" data-skin="Dry" data-makeup="Lips" data-color="Red">
          <div class="card">
            <img src="./src/images/red_lipstick_1.png" alt="Face Wash">
            <h3>TF Red Lipstick</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 299</h4><p><a>&#9733;</a>5.5 (264 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-skin="Dry" data-makeup="Lips" data-color="Red">
          <div class="card">
            <img src="./src/images/red_lipbalm_1.png" alt="Face Wash">
            <h3>e.l.f Red lipbalm</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 190</h4><p><a>&#9733;</a>7.9 (714 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>
        <div class="product" data-skin="Dry" data-makeup="Eyes" data-color="Black">
          <div class="card">
            <img src="./src/images/eyeliner.png" alt="Face Wash">
            <h3>Carslan Eyeliner</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 220</h4><p><a>&#9733;</a>5.8 (514 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>
        <div class="product" data-skin="Dry" data-makeup="Nails" data-color="Red">
          <div class="card">
            <img src="./src/images/red_nailpolish_1.png" alt="Face Wash">
            <h3>ZOYA Red Nail Polish</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 189</h4><p><a>&#9733;</a>5.4 (614 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>
        <div class="product" data-skin="Dry" data-makeup="Lips" data-color="Coral">
          <div class="card">
            <img src="./src/images/rosegold_1.png" alt="Face Wash">
            <h3>Colorbar Lipstick</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 249</h4><p><a>&#9733;</a>4.9 (654 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-skin="Dry" data-makeup="Lips" data-color="Pink">
          <div class="card">
            <img src="./src/images/pink_lipstick_1.png" alt="Face Wash">
            <h3>Colorpop Lipstick</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 123</h4><p><a>&#9733;</a>5.0 (200 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>
        <div class="product" data-skin="Dry" data-makeup="Eyes" data-color="Coral">
          <div class="card">
            <img src="./src/images/coral_eyeshadow.png" alt="Face Wash">
            <h3>Shedella Eyeshadow</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 499</h4><p><a>&#9733;</a>9.3 (794 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-skin="Oily" data-makeup="Eyes" data-color="Pink">
          <div class="card">
            <img src="./src/images/pink_eyeShadow.png" alt="Face Wash">
            <h3>Rose Blush Eyeshadow</h3>
            <p> Skin Type: Oily</p>
              <div class="rate">
              <h4>₹ 450</h4><p><a>&#9733;</a>3.8 (424 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

            <div class="product" data-skin="Dry" data-makeup="Lips" data-color="Coral">
          <div class="card">
            <img src="./src/images/rosegold_2.png" alt="Face Wash">
            <h3>Mac Lipstick</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 199</h4><p><a>&#9733;</a>3.9 (218 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-skin="Dry" data-makeup="Lips" data-color="Brown">
          <div class="card">
            <img src="./src/images/shop_card_11.png" alt="Face Wash">
            <h3>Plum Lipstick</h3>
            <p> Skin Type: Dry Skin</p>
              <div class="rate">
              <h4>₹ 289</h4><p><a>&#9733;</a>9.9 (414 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-skin="Normal" data-makeup="Eyes" data-color="Black">
          <div class="card">
            <img src="./src/images/eyeliner_2.png" alt="Face Wash">
            <h3>Farmasi Eye pencil</h3>
            <p> Nail Type: Normal</p>
              <div class="rate">
              <h4>₹ 199</h4><p><a>&#9733;</a>3.9 (234 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-price="299" data-makeup="Face" data-skin="Normal">
          <div class="card">
            <img src="./src/images/shop_card_1.png" alt="Face Wash">
            <h3>NYX Face Wash</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 310</h4><p><a>&#9733;</a>6.9 (514 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-price="450" data-makeup="Face" data-skin="Oily">
          <div class="card">
            <img src="./src/images/shop_card_2.png" alt="Moisturizer">
            <h3>Vilvah Moisturizer</h3>
            <p>Skin Type: Oily</p>
              <div class="rate">
             <h4>₹ 450</h4><p><a>&#9733;</a>4.9 (144 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="150" data-makeup="Face" data-skin="Dry">
          <div class="card">
            <img src="./src/images/shop_card_3.png" alt="Cleanser">
            <h3>Pure Cleanser</h3>
            <p>Skin Type: Dry</p>
              <div class="rate">
              <h4>₹ 150</h4><p><a>&#9733;</a>2.9 (224 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

            <div class="product" data-price="600" data-makeup="Face" data-skin="Normal">
          <div class="card">
            <img src="./src/images/shop_card_7.png" alt="Sunscreen">
            <h3>Nivea Sunscreen</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 600</h4><p><a>&#9733;</a>3.9 (314 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Hair" data-skin="Normal" data-color="Brown">
          <div class="card">
            <img src="./src/images/brown_haircolor.png" alt="Sunscreen">
            <h3>Nisha Hair Color</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 600</h4><p><a>&#9733;</a>5.9 (514 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Face" data-skin="Normal">
          <div class="card">
            <img src="./src/images/shop_card_5.png" alt="Sunscreen">
            <h3>Organic Sunscreen</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 650</h4><p><a>&#9733;</a>3.9 (314 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="299" data-makeup="Nails" data-skin="Normal">
          <div class="card">
            <img src="./src/images/Nail_Art_set.png" alt="Face Wash">
            <h3>Nail Art Kit</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 499</h4><p><a>&#9733;</a>7.0 (514 Ratings)</p>
            </div>
            <button>Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Face" data-skin="Normal">
          <div class="card">
            <img src="./src/images/shop_card_8.png" alt="Sunscreen">
            <h3>Lorel Sunscreen</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 666</h4><p><a>&#9733;</a>6.3 (844 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="450" data-makeup="Nails" data-skin="Oily">
          <div class="card">
            <img src="./src/images/Nail_Set.png" alt="Moisturizer">
            <h3>Nail Sets</h3>
            <p>Skin Type: Oily</p>
              <div class="rate">
              <h4>₹ 450</h4><p><a>&#9733;</a>4.9 (314 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        
        <div class="product" data-price="600" data-makeup="Face" data-skin="Normal">
          <div class="card">
            <img src="./src/images/shop_card_6.png" alt="Sunscreen">
            <h3>Lotus Sunscreen</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 433</h4><p><a>&#9733;</a>3.3 (344 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="450" data-makeup="Nails" data-skin="Oily" data-color="Black">
          <div class="card">
            <img src="./src/images/black_nailpolish.png" alt="Moisturizer">
            <h3>Maybeline Nailpolish</h3>
            <p>Skin Type: Oily</p>
              <div class="rate">
              <h4>₹ 243</h4><p><a>&#9733;</a>2.3 (244 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Eyes" data-skin="Normal" data-color="Black">
          <div class="card">
            <img src="./src/images/eyeconic_kajal.png" alt="Sunscreen">
            <h3>Lakme EyeConic Kajal</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 299</h4><p><a>&#9733;</a>6.9 (614 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="150" data-makeup="Nails" data-skin="Dry">
          <div class="card">
            <img src="./src/images/nail_remover.png" alt="Cleanser">
            <h3>Latex Nail Remover</h3>
            <p>Skin Type: Dry</p>
              <div class="rate">
              <h4>₹ 180</h4><p><a>&#9733;</a>3.0 (140 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Eyes" data-skin="Normal" data-color="Black">
          <div class="card">
            <img src="./src/images/eyelash_kit.png" alt="Sunscreen">
            <h3>EyeLash kit</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 899</h4><p><a>&#9733;</a>6.9 (684 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

            <div class="product" data-price="600" data-makeup="Face" data-skin="Normal" data-color="Coral">
          <div class="card">
            <img src="./src/images/facial_scrub.png" alt="Sunscreen">
            <h3>VitaminC Facial Scrub</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 500</h4><p><a>&#9733;</a>6.9 (219 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Eyes" data-skin="Normal" data-color="Black">
          <div class="card">
            <img src="./src/images/eyebrow_pencil.png" alt="Sunscreen">
            <h3>Eyebrow Pencil</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 454</h4><p><a>&#9733;</a>4.3 (844 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

         <div class="product" data-price="600" data-makeup="Lips" data-skin="Normal" data-color="Coral">
          <div class="card">
            <img src="./src/images/lip_liner.png" alt="Sunscreen">
            <h3>NYX Lip Liner</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 450</h4><p><a>&#9733;</a>5.1 (314 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Eyes" data-skin="Normal" data-color="Black">
          <div class="card">
            <img src="./src/images/Maskara.png" alt="Sunscreen">
            <h3>Maybeline Maskara</h3>
            <p>Skin Type: Normal</p>
              <div class="rate">
              <h4>₹ 600</h4><p><a>&#9733;</a>5.9 (274 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

           <div class="product" data-price="600" data-makeup="Face" data-skin="Normal" data-color="Coral">
          <div class="card">
            <img src="./src/images/coral_cream.png" alt="Sunscreen">
            <h3>Medicube Jelly Cream</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 600</h4><p><a>&#9733;</a>4.4 (414 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Eyes" data-skin="Normal" data-color="Red">
          <div class="card">
            <img src="./src/images/red_eyeshadow.png" alt="Sunscreen">
            <h3>Colorpop Eyeshadow</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 600</h4><p><a>&#9733;</a>1.1 (114 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

              <div class="product" data-price="600" data-makeup="Nails" data-skin="Normal" data-color="Coral">
          <div class="card">
            <img src="./src/images/coral_NailPolish.png" alt="Sunscreen">
            <h3>ORLY Nailpolish</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 129</h4><p><a>&#9733;</a>6.9 (314 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Face" data-skin="Normal" data-color="Red">
          <div class="card">
            <img src="./src/images/red_cheek.png" alt="Sunscreen">
            <h3>Sheglam Cheek Blush</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 290</h4><p><a>&#9733;</a>2.8 (114 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

          <div class="product" data-price="600" data-makeup="Eyes" data-skin="Normal" data-color="Purple">
          <div class="card">
            <img src="./src/images/purple_eyeshadow.png" alt="Sunscreen">
            <h3>Lilac Eyeshadow</h3>
            <p>Skin Type: Normal</p>
            <div class="rate">
              <h4>₹ 666</h4><p><a>&#9733;</a>5.3 (444 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Lips" data-skin="Normal" data-color="Pink">
          <div class="card">
            <img src="./src/images/rose_lipbalm.png" alt="Sunscreen">
            <h3>Homemade Lip Balm</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 200</h4><p><a>&#9733;</a>4.9 (124 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Eyes" data-skin="Normal" data-color="Brown">
          <div class="card">
            <img src="./src/images/brown_eyeshadow.png" alt="Sunscreen">
            <h3>Nykka Eyeshadow</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 666</h4><p><a>&#9733;</a>4.3 (324 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        
        <div class="product" data-price="600" data-makeup="Hair" data-skin="Normal" data-color="Purple">
          <div class="card">
            <img src="./src/images/Hair_Seruml.png" alt="Sunscreen">
            <h3>Wepink Hair Serum</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 600</h4><p><a>&#9733;</a>4.9 (414 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Hair" data-skin="Normal" data-color="Brown">
          <div class="card">
            <img src="./src/images/indhulekka_oil.png" alt="Sunscreen">
            <h3>indhulekka Hair Oil</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 999</h4><p><a>&#9733;</a>9.9 (894 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Nails" data-skin="Normal" data-color="Purple">
          <div class="card">
            <img src="./src/images/purple_nailpolish.png" alt="Sunscreen">
            <h3>RISQUE Nailpolish</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 199</h4><p><a>&#9733;</a>4.9 (264 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Face" data-skin="Normal" data-color="Brown">
          <div class="card">
            <img src="./src/images/brown_foundation.png" alt="Sunscreen">
            <h3>MAC Foundation</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 666</h4><p><a>&#9733;</a>6.3 (244 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

           <div class="product" data-price="600" data-makeup="Hair" data-skin="Normal" data-color="Purple">
          <div class="card">
            <img src="./src/images/Hair_Oil.png" alt="Sunscreen">
            <h3>Moroccan Hair Oil</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 630</h4><p><a>&#9733;</a>9.9 (814 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Nails" data-skin="Normal" data-color="Brown">
          <div class="card">
            <img src="./src/images/brown_nailpolish.png" alt="Sunscreen">
            <h3>Sienna Nail Polish</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 190</h4><p><a>&#9733;</a>3.9 (294 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Hair" data-skin="Normal" data-color="Purple">
          <div class="card">
            <img src="./src/images/shampoo.png" alt="Sunscreen">
            <h3>Elvive Hair Shampoo</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 666</h4><p><a>&#9733;</a>6.3 (844 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Face" data-skin="Normal" data-color="Brown">
          <div class="card">
            <img src="./src/images/powder_foundation.png" alt="Sunscreen">
            <h3>Powder Foundation</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 966</h4><p><a>&#9733;</a>3.3 (344 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div>

        <div class="product" data-price="600" data-makeup="Hair" data-skin="Normal" data-color="Purple">
          <div class="card">
            <img src="./src/images/Rosemary_Water.png" alt="Sunscreen">
            <h3>RoseMary Water</h3>
            <p>Skin Type: Normal</p>
             <div class="rate">
              <h4>₹ 566</h4><p><a>&#9733;</a>6.3 (644 Ratings)</p>
            </div>
            <button class="quick-view">Quick View</button>
          </div>
        </div> -->

       
