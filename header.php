<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>header</title>
    <link rel="stylesheet" href="css/indexstyle.css">
    <style>
        /* Loader container */
.loader {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: none; /* hidden initially */
    z-index: 1000;
}

/* The 3 bouncing dots */
.loader span {
    display: inline-block;
    width: 12px;
    height: 12px;
    margin: 0 5px;
    background-color:#004d40; /* you can change color */
    border-radius: 50%;
    animation: bounce 0.6s infinite alternate;
}

/* Stagger animation for 2nd and 3rd dots */
.loader span:nth-child(2) {
    animation-delay: 0.2s;
}
.loader span:nth-child(3) {
    animation-delay: 0.4s;
}

/* Bounce keyframes */
@keyframes bounce {
    from { transform: translateY(0); }
    to { transform: translateY(-15px); }
}
    </style>
</head>
<body>
    <!-- Navbar -->
    <header>
    <div class="logo"><a href="menu.php" class="btn load-btn"><i class="fa-solid fa-bars"></i></a> Local <span>Services</span></div>
    <nav>
<a href="index.php" class="btn load-btn">Home</a>
<a href="service.php" class="btn load-btn">Services</a>
<a href="contact.php" class="btn load-btn">Contact</a>
<a href="login.php" class="btn load-btn">Login</a>
         
<!-- Loader -->
<div id="loader" class="loader">
    <span></span>
    <span></span>
    <span></span>
</div>
    </nav>
</header>

<script>
const btns = document.querySelectorAll('.load-btn'); // all navbar links
const loader = document.querySelector('.loader');

btns.forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault(); // prevent instant navigation
        loader.style.display = 'block'; // show loader

        const link = this.href;
        setTimeout(() => {
            window.location.href = link;
        }, 1500);
    });
});
</script>
</body>
</html>
