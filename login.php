<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/indexstyle.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<?php include "header.php" ; ?>
<div class="login-container">
    
    <div class="login-box">
        <h2>Login</h2>
        <p>Access your account</p>

        <form>
            <input type="text" placeholder="Enter Email">
            <input type="password" placeholder="Enter Password">

            <button type="submit" class="login-btn">Login</button>
        </form>

        <p class="extra">
            Don't have an account? <a href="#">Register</a>
        </p>
    </div>

</div>
<?php include "footer.php" ; ?>
</body>
</html>