<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";


/* ================= ADD REGISTRATION ================= */

if (isset($_POST["add_registration"])) {

    $event_id = $_POST["event_id"];
    $participant_id = $_POST["participant_id"];
    $registration_date = $_POST["registration_date"];

    $stmt = $conn->prepare(
        "INSERT INTO registrations
        (event_id, participant_id, registration_date)
        VALUES (?, ?, ?)"
    );

    $stmt->bind_param(
        "iis",
        $event_id,
        $participant_id,
        $registration_date
    );

    $stmt->execute();

    header("Location: registrations.php");
    exit();
}


/* ================= DELETE REGISTRATION ================= */

if (isset($_GET["delete"])) {

    $registration_id = $_GET["delete"];

    $stmt = $conn->prepare(
        "DELETE FROM registrations
         WHERE registration_id = ?"
    );

    $stmt->bind_param(
        "i",
        $registration_id
    );

    $stmt->execute();

    header("Location: registrations.php");
    exit();
}


/* ================= GET EVENTS ================= */

$events = $conn->query(
    "SELECT event_id, event_name
     FROM events
     ORDER BY event_date ASC"
);


/* ================= GET PARTICIPANTS ================= */

$participants = $conn->query(
    "SELECT participant_id, name
     FROM participants
     ORDER BY name ASC"
);


/* ================= GET REGISTRATIONS ================= */

$registrations = $conn->query(
    "SELECT
        registrations.registration_id,
        registrations.registration_date,
        events.event_name,
        participants.name,
        participants.email,
        participants.phone

     FROM registrations

     INNER JOIN events
     ON registrations.event_id = events.event_id

     INNER JOIN participants
     ON registrations.participant_id = participants.participant_id

     ORDER BY registrations.registration_id DESC"
);


/* ================= STATISTICS ================= */

$total_registrations = $conn->query(
    "SELECT COUNT(*) AS total
     FROM registrations"
)->fetch_assoc()["total"];

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Registrations | EventFlow</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

/* ================= GENERAL ================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;

    font-family: "Segoe UI", Arial, sans-serif;
}

body {
    background: #f6f5fb;
    color: #222;
}


/* ================= SIDEBAR ================= */

.sidebar {

    position: fixed;

    left: 0;
    top: 0;

    width: 250px;
    height: 100vh;

    background:
    linear-gradient(
        180deg,
        #24104f,
        #37146d,
        #171029
    );

    padding: 25px 18px;

    box-shadow:
    5px 0 25px
    rgba(0,0,0,0.12);

}


/* LOGO */

.logo {

    display: flex;

    align-items: center;

    gap: 12px;

    color: white;

    font-size: 24px;

    font-weight: bold;

    margin-bottom: 45px;

}

.logo-icon {

    width: 45px;
    height: 45px;

    border-radius: 14px;

    display: flex;

    align-items: center;
    justify-content: center;

    background:
    linear-gradient(
        135deg,
        #8b5cf6,
        #ec4899
    );

    box-shadow:
    0 8px 20px
    rgba(139,92,246,0.4);

}


/* MENU */

.menu-title {

    color: #a99bc5;

    font-size: 11px;

    letter-spacing: 2px;

    margin:
    0 12px 15px;

}

.nav-menu {

    display: flex;

    flex-direction: column;

    gap: 9px;

}

.nav-item {

    display: flex;

    align-items: center;

    gap: 14px;

    padding: 14px;

    color: #d8cfee;

    text-decoration: none;

    border-radius: 14px;

    transition: 0.3s;

}

.nav-item i {

    width: 22px;

    text-align: center;

}

.nav-item:hover {

    background:
    rgba(255,255,255,0.10);

    color: white;

    transform:
    translateX(5px);

}

.nav-item.active {

    background:
    linear-gradient(
        135deg,
        #7c3aed,
        #a855f7
    );

    color: white;

    box-shadow:
    0 10px 25px
    rgba(124,58,237,0.4);

}

.arrow {

    margin-left: auto;

    font-size: 10px;

    opacity: 0.5;

}


/* LOGOUT */

.logout {

    position: absolute;

    bottom: 25px;

    left: 18px;
    right: 18px;

    border-top:
    1px solid
    rgba(255,255,255,0.1);

    padding-top: 18px;

}

.logout a {

    color: #ffb4b4;

}

.logout a:hover {

    background:
    rgba(239,68,68,0.15);

    color: #ff6b6b;

}


/* ================= MAIN ================= */

.main {

    margin-left: 250px;

    padding: 30px 40px;

}


/* TOPBAR */

.topbar {

    display: flex;

    justify-content:
    space-between;

    align-items: center;

    margin-bottom: 25px;

}

.title h1 {

    font-size: 28px;

}

.title p {

    color: #888;

    margin-top: 5px;

}

.user {

    display: flex;

    align-items: center;

    gap: 10px;

    background: white;

    padding: 8px 15px;

    border-radius: 14px;

    box-shadow:
    0 5px 20px
    rgba(0,0,0,0.05);

}

.avatar {

    width: 38px;
    height: 38px;

    border-radius: 50%;

    background:
    linear-gradient(
        135deg,
        #7c3aed,
        #ec4899
    );

    color: white;

    display: flex;

    align-items: center;
    justify-content: center;

    font-weight: bold;

}


/* ================= STATISTICS ================= */

.stat-card {

    width: 270px;

    background: white;

    border-radius: 18px;

    padding: 20px;

    display: flex;

    align-items: center;

    gap: 15px;

    margin-bottom: 25px;

    box-shadow:
    0 7px 25px
    rgba(0,0,0,0.05);

}

.stat-icon {

    width: 50px;
    height: 50px;

    border-radius: 15px;

    background: #f0e9ff;

    color: #7c3aed;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 20px;

}

.stat-card h2 {

    font-size: 25px;

}

.stat-card p {

    color: #888;

    font-size: 13px;

}


/* ================= ADD REGISTRATION ================= */

.add-box {

    background: white;

    border-radius: 22px;

    padding: 28px;

    margin-bottom: 30px;

    box-shadow:
    0 8px 30px
    rgba(0,0,0,0.06);

}

.section-title {

    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 22px;

}

.section-icon {

    width: 43px;
    height: 43px;

    border-radius: 13px;

    background:
    linear-gradient(
        135deg,
        #7c3aed,
        #a855f7
    );

    color: white;

    display: flex;

    align-items: center;
    justify-content: center;

}

.section-title h2 {

    font-size: 20px;

}

.form-grid {

    display: grid;

    grid-template-columns:
    repeat(3,1fr);

    gap: 18px;

}

.field label {

    display: block;

    font-size: 13px;

    font-weight: 600;

    color: #555;

    margin-bottom: 7px;

}

.field select,
.field input {

    width: 100%;

    padding: 13px 15px;

    border:
    1px solid #e4e1ec;

    border-radius: 11px;

    outline: none;

    background: #faf9fc;

    transition: 0.3s;

}

.field select:focus,
.field input:focus {

    border-color: #8b5cf6;

    background: white;

    box-shadow:
    0 0 0 3px
    rgba(139,92,246,0.10);

}

.register-btn {

    margin-top: 20px;

    padding: 13px 25px;

    border: none;

    border-radius: 11px;

    color: white;

    font-size: 14px;

    font-weight: 600;

    cursor: pointer;

    background:
    linear-gradient(
        135deg,
        #7c3aed,
        #a855f7
    );

    box-shadow:
    0 8px 20px
    rgba(124,58,237,0.25);

    transition: 0.3s;

}

.register-btn:hover {

    transform:
    translateY(-2px);

}


/* ================= REGISTRATION HEADER ================= */

.list-header {

    display: flex;

    justify-content:
    space-between;

    align-items: center;

    margin-bottom: 20px;

}

.list-header h2 {

    font-size: 21px;

}

.count {

    background: #f0e9ff;

    color: #7c3aed;

    padding: 7px 13px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: 600;

}


/* ================= TICKET ================= */

.registration-list {

    display: flex;

    flex-direction: column;

    gap: 18px;

}

.ticket {

    background: white;

    border-radius: 20px;

    min-height: 150px;

    display: flex;

    overflow: hidden;

    box-shadow:
    0 8px 25px
    rgba(0,0,0,0.06);

    border:
    1px solid #eee;

    transition: 0.3s;

}

.ticket:hover {

    transform:
    translateY(-4px);

    box-shadow:
    0 15px 35px
    rgba(0,0,0,0.10);

}


/* LEFT */

.ticket-left {

    width: 150px;

    background:
    linear-gradient(
        135deg,
        #5b21b6,
        #9333ea,
        #c026d3
    );

    color: white;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    position: relative;

}

.ticket-icon {

    width: 55px;
    height: 55px;

    border-radius: 17px;

    background:
    rgba(255,255,255,0.16);

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 23px;

    margin-bottom: 10px;

}

.ticket-number {

    font-size: 12px;

    opacity: 0.85;

}


/* MIDDLE */

.ticket-content {

    flex: 1;

    padding: 22px 25px;

}

.event-label {

    color: #8b5cf6;

    font-size: 11px;

    font-weight: bold;

    text-transform: uppercase;

    letter-spacing: 1px;

    margin-bottom: 5px;

}

.ticket-content h3 {

    font-size: 20px;

    color: #29223d;

    margin-bottom: 15px;

}

.info-row {

    display: flex;

    flex-wrap: wrap;

    gap: 20px;

}

.info-item {

    display: flex;

    align-items: center;

    gap: 8px;

    color: #777;

    font-size: 13px;

}

.info-item i {

    color: #8b5cf6;

}


/* PARTICIPANT */

.participant {

    margin-top: 16px;

    padding-top: 13px;

    border-top:
    1px solid #eee;

    display: flex;

    align-items: center;

    gap: 10px;

}

.participant-avatar {

    width: 35px;
    height: 35px;

    border-radius: 50%;

    background: #f0e9ff;

    color: #7c3aed;

    display: flex;

    align-items: center;
    justify-content: center;

    font-weight: bold;

}

.participant-info strong {

    display: block;

    font-size: 13px;

}

.participant-info span {

    color: #999;

    font-size: 11px;

}


/* RIGHT */

.ticket-action {

    width: 150px;

    border-left:
    2px dashed #ddd;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 12px;

    padding: 15px;

}

.registered {

    background: #dcfce7;

    color: #15803d;

    padding: 6px 12px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 600;

}

.delete {

    background: #fee2e2;

    color: #dc2626;

    padding: 9px 15px;

    border-radius: 9px;

    text-decoration: none;

    font-size: 12px;

    font-weight: 600;

    transition: 0.3s;

}

.delete:hover {

    background: #dc2626;

    color: white;

}


/* EMPTY */

.empty {

    background: white;

    padding: 55px;

    border-radius: 20px;

    text-align: center;

    color: #888;

}

.empty i {

    font-size: 50px;

    color: #c4b5fd;

    margin-bottom: 15px;

}


/* ================= RESPONSIVE ================= */

@media(max-width:900px) {

    .form-grid {

        grid-template-columns: 1fr;

    }

    .ticket {

        flex-direction: column;

    }

    .ticket-left {

        width: 100%;

        padding: 20px;

    }

    .ticket-action {

        width: 100%;

        border-left: none;

        border-top:
        2px dashed #ddd;

        flex-direction: row;

    }

}


@media(max-width:800px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;

    }

    .main {

        margin-left: 0;

    }

    .logout {

        position: static;

    }

    .topbar {

        flex-direction: column;

        align-items: flex-start;

        gap: 15px;

    }

}

</style>

</head>


<body>


<!-- ================= SIDEBAR ================= -->

<div class="sidebar">


    <div class="logo">

        <div class="logo-icon">

            <i class="fa-solid fa-calendar-days"></i>

        </div>

        EventFlow

    </div>


    <div class="menu-title">
        MANAGEMENT
    </div>


    <div class="nav-menu">


        <a href="dashboard.php"
           class="nav-item">

            <i class="fa-solid fa-house"></i>

            Dashboard

            <i class="fa-solid fa-chevron-right arrow"></i>

        </a>


        <a href="events.php"
           class="nav-item">

            <i class="fa-solid fa-calendar-check"></i>

            Events

            <i class="fa-solid fa-chevron-right arrow"></i>

        </a>


        <a href="participants.php"
           class="nav-item">

            <i class="fa-solid fa-users"></i>

            Participants

            <i class="fa-solid fa-chevron-right arrow"></i>

        </a>


        <a href="registrations.php"
           class="nav-item active">

            <i class="fa-solid fa-ticket"></i>

            Registrations

            <i class="fa-solid fa-chevron-right arrow"></i>

        </a>


        <a href="payments.php"
           class="nav-item">

            <i class="fa-solid fa-credit-card"></i>

            Payments

            <i class="fa-solid fa-chevron-right arrow"></i>

        </a>


    </div>


    <div class="logout">

        <a href="logout.php"
           class="nav-item">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </div>


</div>


<!-- ================= MAIN ================= -->

<div class="main">


    <!-- TOPBAR -->

    <div class="topbar">


        <div class="title">

            <h1>Registrations</h1>

            <p>
                Manage participant registrations and event tickets.
            </p>

        </div>


        <div class="user">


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


            <strong>

                <?php

                echo htmlspecialchars(
                    $_SESSION["username"]
                );

                ?>

            </strong>


        </div>


    </div>


    <!-- ================= STAT ================= -->

    <div class="stat-card">


        <div class="stat-icon">

            <i class="fa-solid fa-ticket"></i>

        </div>


        <div>

            <h2>

                <?php

                echo $total_registrations;

                ?>

            </h2>

            <p>
                Total Registrations
            </p>

        </div>


    </div>


    <!-- ================= ADD REGISTRATION ================= -->

    <div class="add-box">


        <div class="section-title">


            <div class="section-icon">

                <i class="fa-solid fa-ticket"></i>

            </div>


            <h2>
                Create New Registration
            </h2>


        </div>


        <form method="POST">


            <div class="form-grid">


                <div class="field">

                    <label>
                        Select Event
                    </label>

                    <select
                        name="event_id"
                        required
                    >

                        <option value="">
                            -- Select Event --
                        </option>


                        <?php

                        if ($events->num_rows > 0) {

                            while (
                                $event =
                                $events->fetch_assoc()
                            ) {

                        ?>

                        <option
                            value="<?php
                            echo $event["event_id"];
                            ?>"
                        >

                            <?php

                            echo htmlspecialchars(
                                $event["event_name"]
                            );

                            ?>

                        </option>

                        <?php

                            }

                        }

                        ?>

                    </select>

                </div>


                <div class="field">

                    <label>
                        Select Participant
                    </label>

                    <select
                        name="participant_id"
                        required
                    >

                        <option value="">
                            -- Select Participant --
                        </option>


                        <?php

                        if (
                            $participants->num_rows > 0
                        ) {

                            while (
                                $participant =
                                $participants->fetch_assoc()
                            ) {

                        ?>

                        <option
                            value="<?php
                            echo $participant["participant_id"];
                            ?>"
                        >

                            <?php

                            echo htmlspecialchars(
                                $participant["name"]
                            );

                            ?>

                        </option>

                        <?php

                            }

                        }

                        ?>

                    </select>

                </div>


                <div class="field">

                    <label>
                        Registration Date
                    </label>

                    <input
                        type="date"
                        name="registration_date"
                        value="<?php
                        echo date("Y-m-d");
                        ?>"
                        required
                    >

                </div>


            </div>


            <button
                type="submit"
                name="add_registration"
                class="register-btn"
            >

                <i class="fa-solid fa-ticket"></i>

                Register Participant

            </button>


        </form>


    </div>


    <!-- ================= LIST HEADER ================= -->

    <div class="list-header">


        <h2>
            Registration Tickets
        </h2>


        <span class="count">

            <?php
            echo $total_registrations;
            ?>

            Registrations

        </span>


    </div>


    <!-- ================= TICKETS ================= -->

    <?php

    if ($registrations->num_rows > 0) {

    ?>


    <div class="registration-list">


        <?php

        while (
            $row =
            $registrations->fetch_assoc()
        ) {

            $initial =
            strtoupper(
                substr(
                    $row["name"],
                    0,
                    1
                )
            );

        ?>


        <div class="ticket">


            <!-- LEFT -->

            <div class="ticket-left">


                <div class="ticket-icon">

                    <i class="fa-solid fa-ticket"></i>

                </div>


                <div class="ticket-number">

                    REG #

                    <?php
                    echo $row["registration_id"];
                    ?>

                </div>


            </div>


            <!-- CONTENT -->

            <div class="ticket-content">


                <div class="event-label">
                    EVENT REGISTRATION
                </div>


                <h3>

                    <?php

                    echo htmlspecialchars(
                        $row["event_name"]
                    );

                    ?>

                </h3>


                <div class="info-row">


                    <div class="info-item">

                        <i class="fa-solid fa-calendar"></i>

                        <?php

                        echo date(
                            "d M Y",
                            strtotime(
                                $row["registration_date"]
                            )
                        );

                        ?>

                    </div>


                    <div class="info-item">

                        <i class="fa-solid fa-envelope"></i>

                        <?php

                        echo htmlspecialchars(
                            $row["email"]
                        );

                        ?>

                    </div>


                    <div class="info-item">

                        <i class="fa-solid fa-phone"></i>

                        <?php

                        echo htmlspecialchars(
                            $row["phone"]
                        );

                        ?>

                    </div>


                </div>


                <div class="participant">


                    <div class="participant-avatar">

                        <?php
                        echo $initial;
                        ?>

                    </div>


                    <div class="participant-info">

                        <strong>

                            <?php

                            echo htmlspecialchars(
                                $row["name"]
                            );

                            ?>

                        </strong>


                        <span>
                            Registered Participant
                        </span>

                    </div>


                </div>


            </div>


            <!-- ACTION -->

            <div class="ticket-action">


                <span class="registered">

                    <i class="fa-solid fa-circle-check"></i>

                    Registered

                </span>


                <a
                    class="delete"
                    href="registrations.php?delete=<?php
                    echo $row["registration_id"];
                    ?>"
                    onclick="return confirm(
                        'Are you sure you want to delete this registration?'
                    );"
                >

                    <i class="fa-solid fa-trash"></i>

                    Delete

                </a>


            </div>


        </div>


        <?php

        }

        ?>


    </div>


    <?php

    } else {

    ?>


    <div class="empty">


        <i class="fa-solid fa-ticket"></i>


        <h3>
            No Registrations Yet
        </h3>


        <p>
            Create your first registration using the form above.
        </p>


    </div>


    <?php

    }

    ?>


</div>


</body>

</html>