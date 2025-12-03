<?php
   include("../includes/db.php");
   
   $alert_message = "";
   
   if ($_SERVER["REQUEST_METHOD"] === "POST") {
       $name = $_POST['name'];
       $email = $_POST['email'];
       $subject = $_POST['subject'];
       $message = $_POST['message'];
   
       $insert = "insert into contact_messages (name, email, subject, message)
                  values ('$name', '$email', '$subject', '$message')";
   
       if (mysqli_query($conn, $insert)) {
           $alert_message = "Message sent successfully!";
       } else {
           $alert_message = "Something went wrong!";
       }
   }
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Contact Us</title>
      <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
      <link rel="stylesheet" href="../Assets/css/contact.css">
   </head>
   <body>
      <header>
         <?php include("../includes/header.php"); ?>
      </header>
      <section class="contact-section container">
         <div class="row justify-content-center">
            <div class="col-lg-6 mb-4">
               <div class="contact-card text-center ">
                  <h3 class="contact-heading">Contact Information</h3>
                  <p>We would love to hear from you! Reach out with any questions,feedback,or orders.</p>
                  <div class="contact-info text-start mt-4">
                     <p><i class="bi bi-geo-alt-fill"></i> Navsari Municipal Corporation, Navsari</p>
                     <p><i class="bi bi-telephone-fill"></i> +91 98765 43210</p>
                     <p><i class="bi bi-envelope-fill"></i> naturedrop@gmail.com</p>
                     <p><i class="bi bi-clock-fill"></i> Mon - Sat: 9 AM - 6 PM</p>
                  </div>
                  <!-- Google Map -->
                  <div class="map-container">
                     <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3683.0211580000004!2d73.39853931452838!3d20.94687640497316!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04fe4a0414dbf%3A0xf9d7ff3f6d7e0d29!2sNavsari%20Municipal%20Corporation!5e0!3m2!1sen!2sin!4v1701470700000!5m2!1sen!2sin" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                     </iframe>
                  </div>
               </div>
            </div>
            <div class="col-lg-6">
               <div class="contact-card">
                  <h3 class="contact-heading text-center">Send Your Message</h3>
                  <?php if ($alert_message != ""): ?>
                  <div class="alert alert-info"><?= $alert_message; ?></div>
                  <?php endif; ?>
                  <form action="" method="POST">
                     <div class="row g-3">
                        <div class="col-md-6">
                           <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6">
                           <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="col-md-6">
                           <input type="text" name="mobile" class="form-control" placeholder="Mobile">
                        </div>
                        <div class="col-md-6">
                           <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                        </div>
                        <div class="col-12">
                           <textarea name="message" rows="5" class="form-control" placeholder="Leave a message here" required></textarea>
                        </div>
                     </div>
                     <div class="mt-4 text-center">
                        <button type="submit" class="contact-btn text-white">Send Message <i class="bi bi-send-fill"></i></button>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </section>
      <footer>
         <?php include("../includes/footer.php"); ?>
      </footer>
   </body>
</html>