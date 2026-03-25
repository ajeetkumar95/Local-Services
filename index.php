<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Local Services</title>
    <link rel="stylesheet" href="css/indexstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<!-- Navbar -->
<?php include "header.php"; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Find Trusted Services Near You</h1>
        <p>Search for Plumber, Electrician, AC Repair & More</p>

        <div class="search-box">
            <input type="text" placeholder="Enter your area or pincode">
            <button class="search-btn">Search</button>
        </div>
    </div>

    <!-- Slider dots -->
    <div class="hero-dots">
        <span class="dot active" data-index="0"></span>
        <span class="dot" data-index="1"></span>
        <span class="dot" data-index="2"></span>
    </div>
</section>

<!-- Services -->
<section class="services">
    <h2>Our Services</h2>
    <div class="service-box">

        <div class="card">
            <img src="image/plumber.png" alt="">
            <p>Plumber</p>
        </div>

        <div class="card">
        <img src="image/electrician.png" alt="">
        <p>Electrician</p></div>

        <div class="card">
        <img src="image/acimage.png" alt="">
        <p>AC Repair</p></div>

        <div class="card">
        <img src="image/carpentary.png" alt="">
        <p>Carpenter</p></div>

        <div class="card">
            <img src="image/waterTap.png" alt="">
            <p>Water Repair</p></div>
    </div>
</section>

<!-- Providers -->
<section class="providers">
    <h2>Available Service Providers Near You</h2>

    <div class="provider-box">

        <div class="provider-card">
            <div class="div-img">
            <img src="image/plumber1.0.png" id="img-provider" alt="">
            </div>
            <div class="Provider-details">
            <h3>Rohit Sharma</h3>
            <p>Area: Alambagh</p>
            <p>Rating: ⭐⭐⭐⭐⭐</p>
            <button><i class="fa-solid fa-phone"></i> Call</button>
            <button class="whatsapp"><i class="fa-brands fa-whatsapp"></i> WhatsApp</button>
            </div>
        </div>
        
        <div class="provider-card">
            <div class="div-img">
            <img src="image/acrepair1.0.png" id="img-provider" alt="">
            </div>
            <div class="Provider-details">
            <h3>Vikram Singh</h3>
            <p>Aria: Gomti Nagar</p>
            <p>Rating: ⭐⭐⭐⭐⭐</p>
            <button><i class="fa-solid fa-phone"></i> Call</button>
            <button class="whatsapp"><i class="fa-brands fa-whatsapp"></i> WhatsApp</button>
            </div>
        </div>

        <div class="provider-card">
            <div class="div-img">
            <img src="image/plumber1.0.png" id="img-provider" alt="">
            </div>
            <div class="Provider-details">
            <h3>Amit Verma</h3>
            <p>Area: Indiranagar</p>
            <p>Rating: ⭐⭐⭐⭐⭐</p>
            <button><i class="fa-solid fa-phone"></i> Call</button>
            <button class="whatsapp"><i class="fa-brands fa-whatsapp"></i> WhatsApp</button>
            </div>
        </div>
</section>
<section class="why-choose">
    <h2>Why Choose Our Workers</h2>

    <div class="why-container">

        <div class="why-box">
           <i class="fa-solid fa-check-double"></i>
            <h3>Verified Professionals</h3>
            <p>All workers are trusted & background verified.</p>
        </div>

        <div class="why-box">
            <i class="fa-solid fa-truck-fast"></i>
            <h3>Quick Service</h3>
            <p>Get fast service at your doorstep anytime.</p>
        </div>

        <div class="why-box">
           <i class="fa-solid fa-hand-holding-dollar"></i>
            <h3>Affordable Pricing</h3>
            <p>Best quality service at budget-friendly rates.</p>
        </div>

        <div class="why-box">
           <i class="fa-solid fa-phone"></i>
            <h3>24/7 Support</h3>
            <p>We are available anytime for urgent needs.</p>
        </div>

    </div>
</section>


<!-- Footer -->
 <?php include "footer.php" ; ?>
<script>
const hero = document.querySelector('.hero');
const dots = document.querySelectorAll('.hero-dots .dot');

const images = [
    'image/aa.jpg',
    'image/jj.jpg',
    'image/heroimage.jpg'
];

let current = 0;
let interval;

// Function to show a specific image
function showImage(index) {
    current = index;
    hero.style.backgroundImage = `url(${images[current]})`; // set background
    dots.forEach(dot => dot.classList.remove('active')); // remove active from all
    dots[current].classList.add('active'); // highlight current dot
}

// Function for auto-slide
function nextImage() {
    let nextIndex = (current + 1) % images.length;
    showImage(nextIndex);
}

// Start automatic slider
function startSlider() {
    interval = setInterval(nextImage, 5000); // 5 seconds
}

// Stop slider
function stopSlider() {
    clearInterval(interval);
}

// Initialize first image
showImage(0);
startSlider();

// Make all dots clickable
dots.forEach(dot => {
    dot.addEventListener('click', () => {
        stopSlider(); // stop temporarily
        showImage(parseInt(dot.dataset.index)); // jump to clicked image
        startSlider(); // resume auto-slide
    });
});
</script>
</body>
</html>