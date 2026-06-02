<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin</title>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

/* ===== RESET ===== */
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* ===== BODY ===== */
body{
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    background: linear-gradient(135deg, #dca7b7, #3f67c6);
}

/* ===== CONTAINER ===== */
.login-container{
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* ===== LOGIN BOX ===== */
.login-box{
    width: 400px;
    background: rgba(255,255,255,0.25);

    backdrop-filter: blur(10px);

    padding: 80px 35px 35px;

    border-radius: 25px;

    position: relative;

    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

/* ===== ICON BULAT ===== */
.user-icon{
    width: 90px;
    height: 90px;

    background: #082f75;

    border-radius: 50%;

    display: flex;
    justify-content: center;
    align-items: center;

    position: absolute;
    top: -45px;
    left: 50%;

    transform: translateX(-50%);

    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.user-icon i{
    color: white;
    font-size: 38px;
}

/* ===== INPUT ===== */
.input-group{
    width: 100%;
    height: 55px;

    display: flex;

    margin-bottom: 18px;
}

/* ICON INPUT */
.input-icon{
    width: 55px;
    background: #082f75;

    display: flex;
    justify-content: center;
    align-items: center;

    color: white;
    font-size: 18px;
}

/* INPUT */
.input-group input{
    width: 100%;

    border: none;
    outline: none;

    background: #46669f;

    padding: 15px;

    color: white;
    font-size: 14px;
}

/* PLACEHOLDER */
.input-group input::placeholder{
    color: rgba(255,255,255,0.8);
}

/* ===== OPTION ===== */
.option-area{
    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-top: 10px;
    margin-bottom: 30px;

    font-size: 13px;
}

.remember{
    color: #444;
}

.remember input{
    margin-right: 5px;
}

.forgot{
    text-decoration: none;
    color: #555;
}

.forgot:hover{
    text-decoration: underline;
}

/* ===== BUTTON ===== */
.login-btn{
    width: 100%;

    padding: 15px;

    border: none;
    border-radius: 0 0 20px 20px;

    background: rgba(255,255,255,0.9);

    color: #082f75;

    font-size: 16px;
    font-weight: 600;

    cursor: pointer;

    transition: 0.3s;

    box-shadow: 0 8px 15px rgba(0,0,0,0.15);
}

.login-btn:hover{
    background: white;
    transform: translateY(-2px);
}

/* ===== ERROR ===== */
.error{
    margin-top: 15px;
    text-align: center;
    color: red;
    font-size: 14px;
}

/* ===== RESPONSIVE ===== */
@media(max-width: 450px){

    .login-box{
        width: 90%;
        padding: 80px 20px 30px;
    }

}

</style>

</head>
<body>

    <div class="login-container">

        <div class="login-box">

            <!-- ICON BULAT -->
            <div class="user-icon">
                <i class="fa-regular fa-user"></i>
            </div>

            <!-- FORM LOGIN -->
            <form action="proses_login.php" method="POST">

                <!-- INPUT EMAIL -->
                <div class="input-group">

                    <div class="input-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <input type="text"
                           name="username"
                           placeholder="Username"
                           required>

                </div>

                <!-- INPUT PASSWORD -->
                <div class="input-group">

                    <div class="input-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <input type="password"
                           name="password"
                           placeholder="Password"
                           required>

                </div>

                <!-- OPTION -->
                <div class="option-area">

                    <label class="remember">
                        <input type="checkbox">
                        Remember me
                    </label>

                    <a href="#" class="forgot">
                        Forgot Password?
                    </a>

                </div>

                <!-- BUTTON LOGIN -->
                <button type="submit" class="login-btn">
                    LOGIN
                </button>

                <!-- ERROR -->
                <?php if(isset($_GET['error'])){ ?>

                    <p class="error">
                        Username atau Password salah!
                    </p>

                <?php } ?>

            </form>

        </div>

    </div>

</body>
</html>