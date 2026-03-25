<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="css/indexstyle.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php include "header.php" ; ?>
    <div class="contact-container">

    <h2 id="heading">Contact Us</h2>

    <div class="contact-box">

        <!-- Form -->
        <div class="contact-form">
            <form>
                <input type="text" placeholder="Enter Your Name">
                <input type="email" placeholder="Enter Your Email">
                <input type="text" placeholder="Subject">
                <textarea placeholder="Your Message"></textarea>

                <button type="submit">Send Message</button>
            </form>
        </div>

        <!-- Info -->
        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p>📍 Address: Lucknow, India</p>
            <p>📧 Email: info@localservices.com</p>
            <p>📞 Phone: +91 9555850464</p>

            <div class="social">
             <p>Follow Us</p>
             <a href="https://facebook.com" class="social-btn fb" target="_blank">Facebook </a>
             <a href="https://instagram.com" class="social-btn insta" target="_blank">Instagram</a>
            <a href="https://wa.me/919876543210" class="social-btn whatsapp" target="_blank">WhatsApp</a>
           </div>
        </div>

    </div>
</div>
<?php include "footer.php" ; ?>
</body>
</html>