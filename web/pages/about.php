<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>About Us </title>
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
               <img src="../Assets/images/delivery.jpg" alt="Water Delivery" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6">
               <h6 class="text-uppercase fs-4 fw-bold" style="color:#539cb5;">Delivery Service</h6>
               <h2 class="about-title fw-bold">A Trusted Name in the Bottled Water Industry</h2>
               <p>
                  We provide clean, safe, and refreshing bottled water to homes, offices, and businesses.
                  Our commitment to quality and customer satisfaction ensures you always have access to pure drinking water.
               </p>
               <div class="highlight-box">
                  “Trusted by thousands of families and businesses, our bottled water has become the standard for purity and reliability.”
               </div>
               <div class="about-box">
                  <p><span class="icon-check">✔</span> Reliable Delivery - Always on time, at your doorstep.</p>
                  <p><span class="icon-check">✔</span> Quality Assurance - Bottled water meeting international standards.</p>
                  <p><span class="icon-check">✔</span> Customer-Centered - Easy booking and flexible services.</p>
               </div>
            </div>
         </div>
      </section>
      <section class="story-section">
         <div class="story-overlay"></div>
         <div class="container">
            <div class="story-content text-center">
               <h2>Our Story</h2>
               <p>
                  At <strong>NatureDrop</strong>, purity flows from nature to you. Our journey begins deep within
                  pristine mountain springs, where every drop is naturally filtered through layers of mineral-rich
                  rock — giving it its refreshing taste and balanced mineral composition.
               </p>
               <p>
                  Protected from external impurities, NatureDrop water is bottled at the source to preserve its
                  natural freshness and clarity. With every sip, you experience the crisp, calming essence of nature
                  — water as pure as it was meant to be.
               </p>
               <p>
                  NatureDrop stands for quality, sustainability, and care — ensuring every bottle brings you
                  hydration that’s refreshing, clean, and responsibly sourced.
               </p>
            </div>
         </div>
      </section>
      <section class="mission-vision container my-5">
         <div class="row text-center">
            <div class="col-md-6 mb-4">
               <div class="card shadow p-4">
                  <i class="bi bi-bullseye fs-1 text-primary mb-3"></i>
                  <h3>Our Mission</h3>
                  <p>To ensure access to safe and pure drinking water for every home and business while promoting sustainability.</p>
               </div>
            </div>
            <div class="col-md-6 mb-4">
               <div class="card shadow p-4">
                  <i class="bi bi-eye fs-1 text-primary mb-3"></i>
                  <h3>Our Vision</h3>
                  <p>To become the leading water delivery service nationwide, recognized for quality, reliability, and customer satisfaction.</p>
               </div>
            </div>
         </div>
      </section>
      <footer>
         <?php include("../includes/footer.php"); ?>
      </footer>
   </body>
</html>