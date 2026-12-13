<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";


/* =========================
   DASHBOARD COUNTS
========================= */

$event_count = 0;
$participant_count = 0;
$registration_count = 0;
$payment_count = 0;


/* EVENTS */

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM events"
);

if ($result) {

    $row = $result->fetch_assoc();

    $event_count = $row["total"];
}


/* PARTICIPANTS */

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM participants"
);

if ($result) {

    $row = $result->fetch_assoc();

    $participant_count = $row["total"];
}


/* REGISTRATIONS */

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM registrations"
);

if ($result) {

    $row = $result->fetch_assoc();

    $registration_count = $row["total"];
}


/* PAYMENTS */

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM payments"
);

if ($result) {

    $row = $result->fetch_assoc();

    $payment_count = $row["total"];
}


/* =========================
   UPCOMING EVENTS
========================= */

$upcoming_events = $conn->query(
    "SELECT *
     FROM events
     WHERE event_date >= CURDATE()
     ORDER BY event_date ASC, event_time ASC
     LIMIT 4"
);


/* =========================
   RECENT REGISTRATIONS
========================= */

$recent_registrations = $conn->query(
    "SELECT
        registrations.registration_date,
        events.event_name,
        participants.name

     FROM registrations

     INNER JOIN events
     ON registrations.event_id = events.event_id

     INNER JOIN participants
     ON registrations.participant_id = participants.participant_id

     ORDER BY registrations.registration_id DESC

     LIMIT 5"
);

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Event Management Dashboard</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f6f7fb;

            color: #222;

        }


        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {

            position: fixed;

            left: 0;

            top: 0;

            width: 250px;

            height: 100vh;

            background:
                linear-gradient(
                    180deg,
                    #32117c,
                    #611bb5
                );

            color: white;

            padding: 25px 15px;

            z-index: 100;

        }


        .brand {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 10px;

            margin-bottom: 35px;

        }


        .brand-icon {

            width: 45px;

            height: 45px;

            background: rgba(255,255,255,0.15);

            border-radius: 13px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 24px;

        }


        .brand h2 {

            font-size: 18px;

        }


        .brand p {

            font-size: 11px;

            opacity: 0.7;

            margin-top: 3px;

        }


        .menu-title {

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: 1px;

            opacity: 0.55;

            padding: 0 15px;

            margin-bottom: 10px;

        }


        .menu a {

            display: flex;

            align-items: center;

            gap: 14px;

            padding: 13px 15px;

            margin-bottom: 6px;

            color: rgba(255,255,255,0.8);

            text-decoration: none;

            border-radius: 10px;

            font-size: 14px;

            transition: 0.25s;

        }


        .menu a:hover,
        .menu a.active {

            background:
                rgba(255,255,255,0.15);

            color: white;

            transform: translateX(3px);

        }


        .menu-icon {

            width: 22px;

            text-align: center;

            font-size: 18px;

        }


        .logout {

            position: absolute;

            bottom: 25px;

            left: 15px;

            right: 15px;

        }


        .logout a {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 13px 15px;

            background:
                rgba(255,255,255,0.1);

            color: white;

            text-decoration: none;

            border-radius: 10px;

            font-size: 14px;

        }


        .logout a:hover {

            background:
                rgba(255,255,255,0.2);

        }


        /* =========================
           MAIN CONTENT
        ========================= */

        .main {

            margin-left: 250px;

            min-height: 100vh;

            padding: 25px 35px;

        }


        /* =========================
           TOP BAR
        ========================= */

        .topbar {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 30px;

        }


        .topbar h1 {

            font-size: 25px;

            color: #20202d;

        }


        .topbar p {

            color: #888;

            font-size: 13px;

            margin-top: 5px;

        }


        .profile {

            display: flex;

            align-items: center;

            gap: 12px;

            background: white;

            padding: 8px 14px 8px 8px;

            border-radius: 30px;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.06);

        }


        .avatar {

            width: 38px;

            height: 38px;

            border-radius: 50%;

            background:
                linear-gradient(
                    135deg,
                    #5b21b6,
                    #a855f7
                );

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: bold;

        }


        .profile span {

            font-size: 13px;

            font-weight: bold;

        }


        /* =========================
           WELCOME BANNER
        ========================= */

        .welcome-banner {

            background:
                linear-gradient(
                    120deg,
                    #4c1d95,
                    #7c3aed,
                    #a855f7
                );

            border-radius: 18px;

            padding: 30px;

            color: white;

            position: relative;

            overflow: hidden;

            margin-bottom: 25px;

        }


        .welcome-banner::after {

            content: "✦";

            position: absolute;

            right: 50px;

            top: 10px;

            font-size: 130px;

            opacity: 0.08;

        }


        .welcome-banner h2 {

            font-size: 25px;

            margin-bottom: 8px;

        }


        .welcome-banner p {

            font-size: 14px;

            opacity: 0.85;

        }


        /* =========================
           STAT CARDS
        ========================= */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 25px;

        }


        .stat-card {

            background: white;

            border-radius: 15px;

            padding: 20px;

            display: flex;

            align-items: center;

            gap: 15px;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.05);

            transition: 0.25s;

        }


        .stat-card:hover {

            transform: translateY(-5px);

            box-shadow:
                0 12px 30px rgba(0,0,0,0.09);

        }


        .stat-icon {

            width: 52px;

            height: 52px;

            border-radius: 14px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 23px;

        }


        .purple {

            background: #eee8ff;

        }


        .blue {

            background: #e5f1ff;

        }


        .pink {

            background: #ffe7f0;

        }


        .green {

            background: #e3f8ed;

        }


        .stat-info h3 {

            font-size: 25px;

            color: #222;

        }


        .stat-info p {

            color: #888;

            font-size: 12px;

            margin-top: 3px;

        }


        /* =========================
           CONTENT GRID
        ========================= */

        .content-grid {

            display: grid;

            grid-template-columns:
                1.5fr 1fr;

            gap: 20px;

            margin-bottom: 25px;

        }


        .panel {

            background: white;

            border-radius: 15px;

            padding: 22px;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.05);

        }


        .panel-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

        }


        .panel-header h3 {

            font-size: 17px;

        }


        .panel-header a {

            color: #6d28d9;

            text-decoration: none;

            font-size: 12px;

            font-weight: bold;

        }


        /* =========================
           EVENT ITEMS
        ========================= */

        .event-item {

            display: flex;

            align-items: center;

            gap: 15px;

            padding: 13px 0;

            border-bottom:
                1px solid #eee;

        }


        .event-item:last-child {

            border-bottom: none;

        }


        .date-box {

            width: 48px;

            height: 50px;

            border-radius: 10px;

            background: #f0eaff;

            color: #6d28d9;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            flex-shrink: 0;

        }


        .date-box strong {

            font-size: 17px;

        }


        .date-box small {

            font-size: 9px;

            text-transform: uppercase;

        }


        .event-info {

            flex: 1;

        }


        .event-info h4 {

            font-size: 14px;

            margin-bottom: 5px;

        }


        .event-info p {

            font-size: 11px;

            color: #999;

        }


        .event-arrow {

            color: #aaa;

        }


        /* =========================
           REGISTRATIONS
        ========================= */

        .registration-item {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 12px 0;

            border-bottom:
                1px solid #eee;

        }


        .registration-item:last-child {

            border-bottom: none;

        }


        .person-icon {

            width: 38px;

            height: 38px;

            border-radius: 50%;

            background: #eee8ff;

            display: flex;

            align-items: center;

            justify-content: center;

        }


        .person-info {

            flex: 1;

        }


        .person-info strong {

            font-size: 13px;

            display: block;

        }


        .person-info span {

            color: #999;

            font-size: 10px;

        }


        .registration-date {

            color: #777;

            font-size: 10px;

        }


        /* =========================
           QUICK ACTIONS
        ========================= */

        .quick-actions {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 15px;

        }


        .quick-action {

            text-decoration: none;

            color: #333;

            background: #faf9ff;

            border: 1px solid #eee;

            border-radius: 12px;

            padding: 18px;

            text-align: center;

            transition: 0.25s;

        }


        .quick-action:hover {

            border-color: #b89bea;

            background: #f4efff;

            transform: translateY(-3px);

        }


        .quick-action div {

            font-size: 25px;

            margin-bottom: 8px;

        }


        .quick-action span {

            font-size: 12px;

            font-weight: bold;

        }


        /* =========================
           EMPTY STATE
        ========================= */

        .empty {

            text-align: center;

            padding: 25px;

            color: #999;

            font-size: 13px;

        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1100px) {

            .stats {

                grid-template-columns:
                    repeat(2, 1fr);

            }

            .content-grid {

                grid-template-columns: 1fr;

            }

        }


        @media (max-width: 750px) {

            .sidebar {

                width: 70px;

                padding: 15px 10px;

            }


            .brand h2,
            .brand p,
            .menu-title,
            .menu a span {

                display: none;

            }


            .brand {

                justify-content: center;

            }


            .menu a {

                justify-content: center;

                padding: 13px;

            }


            .logout {

                left: 10px;

                right: 10px;

            }


            .logout a {

                justify-content: center;

            }


            .logout a span {

                display: none;

            }


            .main {

                margin-left: 70px;

                padding: 20px;

            }

        }


        @media (max-width: 550px) {

            .stats {

                grid-template-columns: 1fr;

            }


            .quick-actions {

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .topbar {

                align-items: flex-start;

            }


            .profile span {

                display: none;

            }

        }

    </style>

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar">


    <div class="brand">

        <div class="brand-icon">
            📅
        </div>

        <div>

            <h2>EventFlow</h2>

            <p>Management Portal</p>

        </div>

    </div>


    <div class="menu-title">
        Main Menu
    </div>


    <nav class="menu">


        <a
            href="dashboard.php"
            class="active"
        >

            <div class="menu-icon">
                📊
            </div>

            <span>
                Dashboard
            </span>

        </a>


        <a href="events.php">

            <div class="menu-icon">
                📅
            </div>

            <span>
                Events
            </span>

        </a>


        <a href="participants.php">

            <div class="menu-icon">
                👥
            </div>

            <span>
                Participants
            </span>

        </a>


        <a href="registrations.php">

            <div class="menu-icon">
                🎟️
            </div>

            <span>
                Registrations
            </span>

        </a>


        <a href="payments.php">

            <div class="menu-icon">
                💳
            </div>

            <span>
                Payments
            </span>

        </a>

    </nav>


    <div class="logout">

        <a href="logout.php">

            <div>
                🚪
            </div>

            <span>
                Logout
            </span>

        </a>

    </div>


</aside>


<!-- =========================
     MAIN
========================= -->

<main class="main">


    <!-- TOP BAR -->

    <div class="topbar">

        <div>

            <h1>
                Dashboard
            </h1>

            <p>
                Manage your events and activities
                from one place.
            </p>

        </div>


        <div class="profile">

            <div class="avatar">

                <?php

                echo strtoupper(
                    substr(
                        $_SESSION["username"],
                        0,
                        1
                    )
                );

                ?>

            </div>

            <span>

                <?php

                echo htmlspecialchars(
                    $_SESSION["username"]
                );

                ?>

            </span>

        </div>

    </div>


    <!-- WELCOME -->

    <section class="welcome-banner">

        <h2>

            Welcome back,
            <?php
            echo htmlspecialchars(
                $_SESSION["username"]
            );
            ?>
            👋

        </h2>

        <p>
            Here's an overview of your
            event management activity.
        </p>

    </section>


    <!-- STATISTICS -->

    <section class="stats">


        <div class="stat-card">

            <div class="stat-icon purple">
                📅
            </div>

            <div class="stat-info">

                <h3>
                    <?php echo $event_count; ?>
                </h3>

                <p>
                    Total Events
                </p>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon blue">
                👥
            </div>

            <div class="stat-info">

                <h3>
                    <?php echo $participant_count; ?>
                </h3>

                <p>
                    Participants
                </p>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon pink">
                🎟️
            </div>

            <div class="stat-info">

                <h3>
                    <?php echo $registration_count; ?>
                </h3>

                <p>
                    Registrations
                </p>

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon green">
                💳
            </div>

            <div class="stat-info">

                <h3>
                    <?php echo $payment_count; ?>
                </h3>

                <p>
                    Payments
                </p>

            </div>

        </div>


    </section>


    <!-- EVENTS + REGISTRATIONS -->

    <section class="content-grid">


        <!-- UPCOMING EVENTS -->

        <div class="panel">


            <div class="panel-header">

                <h3>
                    📅 Upcoming Events
                </h3>

                <a href="events.php">
                    View All
                </a>

            </div>


            <?php

            if (
                $upcoming_events &&
                $upcoming_events->num_rows > 0
            ) {

                while (
                    $event =
                    $upcoming_events->fetch_assoc()
                ) {

                    $date =
                        strtotime(
                            $event["event_date"]
                        );

            ?>

                <div class="event-item">


                    <div class="date-box">

                        <strong>
                            <?php
                            echo date(
                                "d",
                                $date
                            );
                            ?>
                        </strong>

                        <small>
                            <?php
                            echo date(
                                "M",
                                $date
                            );
                            ?>
                        </small>

                    </div>


                    <div class="event-info">

                        <h4>
                            <?php
                            echo htmlspecialchars(
                                $event["event_name"]
                            );
                            ?>
                        </h4>

                        <p>
                            📍
                            <?php
                            echo htmlspecialchars(
                                $event["venue"]
                            );
                            ?>
                            &nbsp; • &nbsp;
                            ⏰
                            <?php
                            echo date(
                                "h:i A",
                                strtotime(
                                    $event["event_time"]
                                )
                            );
                            ?>
                        </p>

                    </div>


                    <div class="event-arrow">
                        →
                    </div>


                </div>

            <?php

                }

            } else {

            ?>

                <div class="empty">

                    📅

                    <br><br>

                    No upcoming events.

                    <br><br>

                    <a href="events.php">
                        Create your first event
                    </a>

                </div>

            <?php

            }

            ?>


        </div>


        <!-- RECENT REGISTRATIONS -->

        <div class="panel">


            <div class="panel-header">

                <h3>
                    🎟️ Recent Registrations
                </h3>

                <a href="registrations.php">
                    View All
                </a>

            </div>


            <?php

            if (
                $recent_registrations &&
                $recent_registrations->num_rows > 0
            ) {

                while (
                    $registration =
                    $recent_registrations->fetch_assoc()
                ) {

            ?>

                <div class="registration-item">


                    <div class="person-icon">
                        👤
                    </div>


                    <div class="person-info">

                        <strong>

                            <?php
                            echo htmlspecialchars(
                                $registration["name"]
                            );
                            ?>

                        </strong>

                        <span>

                            <?php
                            echo htmlspecialchars(
                                $registration["event_name"]
                            );
                            ?>

                        </span>

                    </div>


                    <div class="registration-date">

                        <?php
                        echo date(
                            "d M",
                            strtotime(
                                $registration[
                                    "registration_date"
                                ]
                            )
                        );
                        ?>

                    </div>


                </div>

            <?php

                }

            } else {

            ?>

                <div class="empty">

                    🎟️

                    <br><br>

                    No registrations yet.

                </div>

            <?php

            }

            ?>


        </div>


    </section>


    <!-- QUICK ACTIONS -->

    <div class="panel">


        <div class="panel-header">

            <h3>
                ⚡ Quick Actions
            </h3>

        </div>


        <div class="quick-actions">


            <a
                href="events.php"
                class="quick-action"
            >

                <div>
                    ➕
                </div>

                <span>
                    Add Event
                </span>

            </a>


            <a
                href="participants.php"
                class="quick-action"
            >

                <div>
                    👤
                </div>

                <span>
                    Add Participant
                </span>

            </a>


            <a
                href="registrations.php"
                class="quick-action"
            >

                <div>
                    🎟️
                </div>

                <span>
                    New Registration
                </span>

            </a>


            <a
                href="payments.php"
                class="quick-action"
            >

                <div>
                    💰
                </div>

                <span>
                    Add Payment
                </span>

            </a>


        </div>


    </div>


</main>


</body>

</html>