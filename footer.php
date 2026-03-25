<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>footer</title>
    <link rel="stylesheet" href="css/indexstyle.css">
</head>
<body>
    <!-- Footer -->
 <footer>
      <div class="main">
          <div class="first">
        <h1> About Us </h1> 
        <div class="h-line"></div>
        <P>We provide rellable local services at your doorstep. </P>
        </div>
        <div class="v-line"></div>
        <div class="second">
            <h1>Contact Us </h1>
             <div class="h-line2"></div>
            <p> &#9993; Email: infoajeetmayank@gmail.com</p>
            <p> &#9990; Mobile: 7084110442</p>
            <p> &#9990; Mobile: 9555850464</p> 
        </div><button class="gotop" onclick="goTop()">
                 <i class="fa-solid fa-angle-up"></i>
            </button>
      </div> <br> <br>
        <hr>
        <p class="lst">© 2026 Local Services. All rights reserved. </p> <br> <br>
        </footer>
 <script>
// scroll pe button show/hide
window.onscroll = function() {
    let btn = document.getElementById("topBtn");

    if (document.documentElement.scrollTop > 200) {
        btn.style.display = "block";
    } else {
        btn.style.display = "none";
    }
};

// click pe top
function goTop() {
    window.scrollTo({
        top: 0,
        behavior: "smooth" // smooth scroll 
    });
}
</script>
     
</body>
</html>






















