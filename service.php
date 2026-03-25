<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service</title>
     <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/indexstyle.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
     <style>
        body{
            margin:0;
            padding:0;
        }
        .service-box{
            height:100vh;
            display:flex;
            justify-content:center;
            align-itemS:center;
        }
        h2{
           position: relative;
           top:200px;
        }
     </style>
</head>
<body>
    <?php include "header.php"; ?>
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

</body>
</html>