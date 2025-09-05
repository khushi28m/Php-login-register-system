
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/utils.css">
    
    <title>Blogverse</title>
</head>
<body>
    <?php
    include('header.php');
    ?>
    <div class="container">
        <img src="image/final.jpg" style="width: 100%;">
        <div class="box">BLOGVERSE</div>
    </div>
     
    <div class="home-articles">
      

<div class="wrapper">
    <div class="form-box login">
        <h2>Login</h2>
        <form action="#">
            <div class="input-box">
                <span class="icon"></span>
                <input type="email" required>
                <label>Email</label>
            </div> 
            <div class="input-box">
                <span class="icon"></span>
                <input type="password" required>
                <label>Password</label>
            </div>
            <div class="remember-forgot">
                <label><input type="checkbox">
                Remember me!</label>
                <a href="#">Forgot Password?</a>
            </div>
            <button type="submit" class="btn1">Login</button>
            <div class="login-register">
                <p>Don't have an Account? <a href="#" class="register-link">Register</a></p>
            </div>
        </form>
    </div>

    <div class="form-box register">
        <h2>Registration</h2>
        <form action="#">
            <div class="input-box">
                <span class="icon"></span>
                <input type="text" required>
                <label>Username</label>
            </div> 
            <div class="input-box">
                <span class="icon"></span>
                <input type="email" required>
                <label>Email</label>
            </div> 
            <div class="input-box">
                <span class="icon"></span>
                <input type="password" required>
                <label>Password</label>
            </div>
            <div class="remember-forgot">
                <label><input type="checkbox">
                I agree to the terms & conditions</label>
                <a href="#">Forgot Password?</a>
            </div>
            <button type="submit" class="btn1">Register</button>
            <div class="login-register">
                <p> Already have an account? <a href="#" class="login-link">Login</a></p>
            </div>
        </form>
    </div>

</div>
<script src="script.js"></script>
    </div>
   
        
        <div class="footer max-width-2 m-auto">

        </div>


    
    
</body>
</html>