```php
<?php

session_start();

/* Store username before destroying session */
$username = $_SESSION["username"] ?? "User";

/* Destroy session */
session_unset();
session_destroy();

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Logged Out | EventFlow</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

body {

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
    linear-gradient(
        135deg,
        #1e1038,
        #4c1d95,
        #7c3aed,
        #c026d3
    );

    overflow: hidden;

}


/* Background circles */

.circle {

    position: fixed;

    border-radius: 50%;

    background:
    rgba(255,255,255,.08);

}

.circle.one {

    width: 300px;
    height: 300px;

    top: -100px;
    left: -80px;

}

.circle.two {

    width: 400px;
    height: 400px;

    bottom: -180px;
    right: -100px;

}


/* Main card */

.logout-card {

    width: 450px;

    max-width: 90%;

    background:
    rgba(255,255,255,.96);

    padding: 45px 40px;

    border-radius: 30px;

    text-align: center;

    position: relative;

    z-index: 2;

    box-shadow:
    0 30px 80px
    rgba(0,0,0,.25);

    animation:
    cardIn .7s ease;

}


/* Animation */

@keyframes cardIn {

    from {

        opacity: 0;

        transform:
        translateY(30px)
        scale(.95);

    }

    to {

        opacity: 1;

        transform:
        translateY(0)
        scale(1);

    }

}


/* Logo */

.logo {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    width: 70px;
    height: 70px;

    border-radius: 22px;

    background:
    linear-gradient(
        135deg,
        #7c3aed,
        #ec4899
    );

    color: white;

    font-size: 30px;

    box-shadow:
    0 12px 30px
    rgba(124,58,237,.35);

    margin-bottom: 22px;

}


/* Check */

.check {

    width: 58px;
    height: 58px;

    margin:
    0 auto 20px;

    border-radius: 50%;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #dcfce7;

    color: #16a34a;

    font-size: 25px;

    animation:
    pop .5s ease .3s both;

}

@keyframes pop {

    from {

        transform: scale(0);

    }

    to {

        transform: scale(1);

    }

}


/* Text */

h1 {

    color: #241b35;

    font-size: 29px;

    margin-bottom: 10px;

}

.message {

    color: #777;

    font-size: 14px;

    line-height: 1.7;

    margin-bottom: 28px;

}


/* Username */

.user {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 9px 15px;

    background: #f3efff;

    color: #6d28d9;

    border-radius: 20px;

    font-size: 13px;

    font-weight: 600;

    margin-bottom: 25px;

}


/* Button */

.login-btn {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    width: 100%;

    padding: 14px;

    border-radius: 13px;

    text-decoration: none;

    color: white;

    font-weight: 600;

    background:
    linear-gradient(
        135deg,
        #7c3aed,
        #a855f7
    );

    box-shadow:
    0 10px 25px
    rgba(124,58,237,.3);

    transition: .3s;

}

.login-btn:hover {

    transform:
    translateY(-3px);

    box-shadow:
    0 15px 30px
    rgba(124,58,237,.4);

}


/* Footer */

.footer {

    margin-top: 25px;

    font-size: 11px;

    color: #aaa;

}

</style>

</head>


<body>


<div class="circle one"></div>

<div class="circle two"></div>


<div class="logout-card">


    <div class="logo">

        <i class="fa-solid fa-calendar-days"></i>

    </div>


    <div class="check">

        <i class="fa-solid fa-check"></i>

    </div>


    <h1>
        See You Soon! 👋
    </h1>


    <p class="message">

        You have been successfully logged out
        of your EventFlow account.

        <br>

        Thank you for using EventFlow.

    </p>


    <div class="user">

        <i class="fa-solid fa-user"></i>

        <?php

        echo htmlspecialchars($username);

        ?>

    </div>


    <a
        href="index.php"
        class="login-btn"
    >

        <i class="fa-solid fa-right-to-bracket"></i>

        Return to Login

    </a>


    <div class="footer">

        EventFlow • Event Management Portal

    </div>


</div>


</body>

</html>
```