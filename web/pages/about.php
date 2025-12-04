<!DOCTYPE html>
<html>
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About Us</title>
   <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
   <link rel="stylesheet" href="../Assets/css/about.css">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>
<body>

<header>
   <?php include("../includes/header.php"); ?>
</header>

<section class="about-section container my-5">
   <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0">
         <img src="../Assets/images/delivery.jpg" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
         <h6 class="text-uppercase fs-4 fw-bold" style="color:#539cb5;">Delivery Service</h6>
         <h2 class="about-title fw-bold">A Trusted Name in the Bottled Water Industry</h2>
         <p>We provide clean, safe, and refreshing bottled water to homes, offices, and businesses. Our commitment to quality ensures you always have access to pure drinking water.</p>

         <div class="highlight-box">
            “Trusted by thousands of families and businesses, our bottled water is known for purity and reliability.”
         </div>

         <div class="about-box">
            <p><span class="icon-check">✔</span> Reliable Delivery - Always on time.</p>
            <p><span class="icon-check">✔</span> Quality Assurance - International standards.</p>
            <p><span class="icon-check">✔</span> Customer-Centered - Easy booking, flexible service.</p>
         </div>
      </div>
   </div>
</section>

<section class="story-section">
  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT TEXT -->
      <div class="col-md-6">
        <h2 class="story-title" style="font-size: 42px; font-weight: 700; color: #033b69; margin-bottom: 20px;">
          Our Story
        </h2>

        <p class="text-dark">
          At <strong>NatureDrop</strong>, purity flows from nature to you. Our journey begins deep within
          pristine mountain springs, naturally filtered through mineral-rich layers to give a refreshing
          and balanced taste.
        </p>
        <p class="text-dark">
          Protected from impurities, NatureDrop water is bottled at the source to preserve its
          natural freshness and clarity.
        </p>
        <p class="text-dark">
          We stand for honesty, purity, and sustainability—ensuring every bottle delivers
          clean and refreshing hydration.
        </p>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-md-6 text-center">
        <img src="../Assets/images/person1.png" class="story-img" alt="Our Story Image">
      </div>

    </div>
  </div>
</section>

<footer>
   <?php include("../includes/footer.php"); ?>
</footer>

</body>
</html>
