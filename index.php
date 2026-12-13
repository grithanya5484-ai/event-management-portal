<?php

session_start();

include "db.php";

$error = "";

if (isset($_POST["login"])) {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username == "" || $password == "") {

        $error = "Please enter username and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE username = ?"
        );

        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                $_SESSION["username"] = $user["username"];

                header("Location: dashboard.php");
                exit();

            } else {

                $error = "Invalid username or password.";

            }

        } else {

            $error = "Invalid username or password.";

        }

    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Event Management Portal</title>


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            font-family: Arial, Helvetica, sans-serif;

            min-height: 100vh;

            background: linear-gradient(
                135deg,
                #4f20e8,
                #9b32e8
            );

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 25px;

        }


        /* MAIN LOGIN CONTAINER */

        .login-wrapper {

            width: 100%;

            max-width: 1200px;

            min-height: 680px;

            background: white;

            border-radius: 24px;

            overflow: hidden;

            display: flex;

            box-shadow:
                0 25px 60px rgba(0, 0, 0, 0.25);

        }


        /* LEFT IMAGE */

        .left-section {

            width: 50%;

            min-height: 680px;

            background-color: #17152d;

            background-image:
                url("event_left_panel.png");

            background-repeat: no-repeat;

            background-position: center;

            background-size: cover;

        }


        /* RIGHT SIDE */

        .right-section {

            width: 50%;

            min-height: 680px;

            background:
                linear-gradient(
                    135deg,
                    #faf9ff,
                    #eeeaff
                );

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 45px;

        }


        /* LOGIN CARD */

        .login-card {

            width: 100%;

            max-width: 450px;

            background: white;

            padding: 45px 40px;

            border-radius: 22px;

            box-shadow:
                0 15px 40px rgba(
                    80,
                    50,
                    150,
                    0.12
                );

        }


        /* LOGO */

        .logo {

            width: 70px;

            height: 70px;

            margin: 0 auto 20px;

            border-radius: 20px;

            background:
                linear-gradient(
                    135deg,
                    #4f20e8,
                    #9b32e8
                );

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 35px;

            box-shadow:
                0 8px 20px rgba(
                    80,
                    40,
                    200,
                    0.25
                );

        }


        /* TITLE */

        .login-card h1 {

            text-align: center;

            font-size: 30px;

            color: #171725;

            margin-bottom: 10px;

        }


        .subtitle {

            text-align: center;

            color: #77758a;

            font-size: 15px;

            margin-bottom: 30px;

        }


        /* ERROR */

        .error {

            background: #ffe8e8;

            color: #c62828;

            padding: 12px;

            border-radius: 8px;

            margin-bottom: 20px;

            text-align: center;

            font-size: 14px;

        }


        /* INPUT GROUP */

        .input-group {

            margin-bottom: 20px;

        }


        .input-group label {

            display: block;

            font-size: 14px;

            font-weight: bold;

            color: #333;

            margin-bottom: 8px;

        }


        .input-box {

            position: relative;

        }


        .input-icon {

            position: absolute;

            left: 15px;

            top: 50%;

            transform: translateY(-50%);

            font-size: 18px;

        }


        .input-box input {

            width: 100%;

            height: 52px;

            border: 1px solid #d8d5e5;

            border-radius: 11px;

            padding: 0 48px;

            font-size: 15px;

            outline: none;

            background: white;

        }


        .input-box input:focus {

            border-color: #6d28d9;

            box-shadow:
                0 0 0 3px rgba(
                    109,
                    40,
                    217,
                    0.10
                );

        }


        /* PASSWORD EYE */

        .eye {

            position: absolute;

            right: 15px;

            top: 50%;

            transform: translateY(-50%);

            cursor: pointer;

            font-size: 18px;

        }


        /* LOGIN BUTTON */

        .login-button {

            width: 100%;

            height: 52px;

            border: none;

            border-radius: 11px;

            background:
                linear-gradient(
                    90deg,
                    #4f20e8,
                    #a12be8
                );

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            margin-top: 8px;

            transition: 0.3s;

        }


        .login-button:hover {

            transform: translateY(-2px);

            box-shadow:
                0 10px 25px rgba(
                    100,
                    40,
                    220,
                    0.3
                );

        }


        /* CREATE ACCOUNT */

        .create-account {

            text-align: center;

            margin-top: 25px;

            color: #777;

            font-size: 14px;

        }


        .create-account a {

            color: #6d28d9;

            font-weight: bold;

            text-decoration: none;

        }


        .create-account a:hover {

            text-decoration: underline;

        }


        /* FOOTER */

        .footer {

            text-align: center;

            margin-top: 25px;

            color: #aaa;

            font-size: 12px;

        }


        /* RESPONSIVE */

        @media (max-width: 850px) {

            .login-wrapper {

                max-width: 500px;

            }


            .left-section {

                display: none;

            }


            .right-section {

                width: 100%;

                min-height: 650px;

                padding: 30px;

            }

        }


        @media (max-width: 500px) {

            body {

                padding: 10px;

            }


            .login-card {

                padding: 35px 25px;

            }


            .login-card h1 {

                font-size: 25px;

            }

        }

    </style>

</head>


<body>


<div class="login-wrapper">


    <!-- LEFT EVENT IMAGE -->

    <div class="left-section"></div>


    <!-- RIGHT LOGIN SECTION -->

    <div class="right-section">


        <div class="login-card">


            <!-- LOGO -->

            <div class="logo">
                📅
            </div>


            <!-- TITLE -->

            <h1>
                Login to Your Account
            </h1>


            <p class="subtitle">
                Access the Event Management Portal
            </p>


            <!-- ERROR MESSAGE -->

            <?php if ($error != "") { ?>

                <div class="error">

                    <?php
                    echo htmlspecialchars($error);
                    ?>

                </div>

            <?php } ?>


            <!-- LOGIN FORM -->

            <form method="POST">


                <!-- USERNAME -->

                <div class="input-group">

                    <label>
                        Username
                    </label>


                    <div class="input-box">

                        <span class="input-icon">
                            👤
                        </span>


                        <input
                            type="text"
                            name="username"
                            placeholder="Enter your username"
                            required
                        >

                    </div>

                </div>


                <!-- PASSWORD -->

                <div class="input-group">

                    <label>
                        Password
                    </label>


                    <div class="input-box">

                        <span class="input-icon">
                            🔒
                        </span>


                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Enter your password"
                            required
                        >


                        <span
                            class="eye"
                            id="eye"
                            onclick="togglePassword()"
                        >
                            👁️
                        </span>

                    </div>

                </div>


                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    name="login"
                    class="login-button"
                >

                    ➜ &nbsp; Login

                </button>


            </form>


            <!-- CREATE ACCOUNT -->

            <div class="create-account">

                Don't have an account?

                <a href="register.php">
                    Create Account
                </a>

            </div>


            <!-- FOOTER -->

            <div class="footer">

                Event Management Portal © 2026

            </div>


        </div>

    </div>

</div>


<script>

function togglePassword() {

    const password =
        document.getElementById("password");

    const eye =
        document.getElementById("eye");


    if (password.type === "password") {

        password.type = "text";

        eye.textContent = "🙈";

    } else {

        password.type = "password";

        eye.textContent = "👁️";

    }

}

</script>


</body>

</html>