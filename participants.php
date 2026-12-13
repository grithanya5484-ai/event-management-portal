<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";


/* ADD PARTICIPANT */

if (isset($_POST["add_participant"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];

    $stmt = $conn->prepare(
        "INSERT INTO participants (name, email, phone)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param(
        "sss",
        $name,
        $email,
        $phone
    );

    $stmt->execute();

    header("Location: participants.php");
    exit();
}


/* DELETE PARTICIPANT */

if (isset($_GET["delete"])) {

    $participant_id = $_GET["delete"];

    $stmt = $conn->prepare(
        "DELETE FROM participants WHERE participant_id = ?"
    );

    $stmt->bind_param(
        "i",
        $participant_id
    );

    $stmt->execute();

    header("Location: participants.php");
    exit();
}


/* GET ALL PARTICIPANTS */

$result = $conn->query(
    "SELECT * FROM participants
     ORDER BY participant_id DESC"
);


/* STATISTICS */

$total_participants = $conn->query(
    "SELECT COUNT(*) AS total
     FROM participants"
)->fetch_assoc()["total"];


?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Participants | EventFlow</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

/* ================= GENERAL ================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;

    font-family:
    "Segoe UI",
    Arial,
    sans-serif;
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


/* ================= STAT ================= */

.stat-card {

    background: white;

    border-radius: 18px;

    padding: 20px;

    display: flex;

    align-items: center;

    gap: 15px;

    width: 260px;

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


/* ================= ADD PARTICIPANT ================= */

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


.field input:focus {

    border-color: #8b5cf6;

    background: white;

    box-shadow:
    0 0 0 3px
    rgba(139,92,246,0.10);

}


.add-btn {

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


.add-btn:hover {

    transform:
    translateY(-2px);

}


/* ================= PARTICIPANTS ================= */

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


/* CARDS */

.participant-grid {

    display: grid;

    grid-template-columns:
    repeat(3,1fr);

    gap: 20px;

}


.participant-card {

    background: white;

    border-radius: 20px;

    padding: 22px;

    box-shadow:
    0 8px 25px
    rgba(0,0,0,0.06);

    border:
    1px solid #eee;

    transition: 0.3s;

}


.participant-card:hover {

    transform:
    translateY(-6px);

    box-shadow:
    0 15px 35px
    rgba(0,0,0,0.10);

}


/* PROFILE */

.profile {

    display: flex;

    align-items: center;

    gap: 14px;

    margin-bottom: 20px;

}


.profile-avatar {

    width: 58px;
    height: 58px;

    border-radius: 18px;

    background:
    linear-gradient(
        135deg,
        #7c3aed,
        #c026d3
    );

    color: white;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 22px;

    font-weight: bold;

}


.profile h3 {

    font-size: 17px;

    color: #29223d;

}


.profile small {

    color: #999;

}


/* INFO */

.contact {

    border-top:
    1px solid #eee;

    padding-top: 15px;

}


.contact-item {

    display: flex;

    align-items: center;

    gap: 10px;

    margin: 10px 0;

    font-size: 13px;

    color: #777;

}


.contact-item i {

    width: 22px;

    color: #8b5cf6;

}


/* ACTIONS */

.actions {

    display: flex;

    gap: 8px;

    margin-top: 18px;

}


.edit {

    flex: 1;

    background: #f0e9ff;

    color: #7c3aed;

    padding: 10px;

    border-radius: 9px;

    text-decoration: none;

    text-align: center;

    font-size: 12px;

    font-weight: 600;

}


.delete {

    flex: 1;

    background: #fee2e2;

    color: #dc2626;

    padding: 10px;

    border-radius: 9px;

    text-decoration: none;

    text-align: center;

    font-size: 12px;

    font-weight: 600;

}


.edit:hover {

    background: #7c3aed;

    color: white;

}


.delete:hover {

    background: #dc2626;

    color: white;

}


/* EMPTY */

.empty {

    background: white;

    padding: 50px;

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

@media(max-width:1100px) {

    .participant-grid {

        grid-template-columns:
        repeat(2,1fr);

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

    .form-grid {

        grid-template-columns: 1fr;

    }

    .participant-grid {

        grid-template-columns: 1fr;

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
           class="nav-item active">

            <i class="fa-solid fa-users"></i>

            Participants

            <i class="fa-solid fa-chevron-right arrow"></i>

        </a>


        <a href="registrations.php"
           class="nav-item">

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

            <h1>Participants</h1>

            <p>
                Manage everyone registered for your events.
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

            <i class="fa-solid fa-users"></i>

        </div>


        <div>

            <h2>

                <?php
                echo $total_participants;
                ?>

            </h2>

            <p>
                Total Participants
            </p>

        </div>


    </div>


    <!-- ================= ADD ================= -->

    <div class="add-box">


        <div class="section-title">


            <div class="section-icon">

                <i class="fa-solid fa-user-plus"></i>

            </div>


            <h2>
                Add New Participant
            </h2>


        </div>


        <form method="POST">


            <div class="form-grid">


                <div class="field">

                    <label>
                        Participant Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter full name"
                        required
                    >

                </div>


                <div class="field">

                    <label>
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="example@email.com"
                        required
                    >

                </div>


                <div class="field">

                    <label>
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        placeholder="Enter phone number"
                        required
                    >

                </div>


            </div>


            <button
                type="submit"
                name="add_participant"
                class="add-btn"
            >

                <i class="fa-solid fa-user-plus"></i>

                Add Participant

            </button>


        </form>


    </div>


    <!-- ================= LIST ================= -->

    <div class="list-header">


        <h2>
            All Participants
        </h2>


        <span class="count">

            <?php
            echo $total_participants;
            ?>

            Participants

        </span>


    </div>


    <?php

    if ($result->num_rows > 0) {

    ?>


    <div class="participant-grid">


        <?php

        while ($row = $result->fetch_assoc()) {

            $initial =
            strtoupper(
                substr(
                    $row["name"],
                    0,
                    1
                )
            );

        ?>


        <div class="participant-card">


            <!-- PROFILE -->

            <div class="profile">


                <div class="profile-avatar">

                    <?php
                    echo $initial;
                    ?>

                </div>


                <div>

                    <h3>

                        <?php

                        echo htmlspecialchars(
                            $row["name"]
                        );

                        ?>

                    </h3>


                    <small>

                        Participant
                        #<?php
                        echo $row["participant_id"];
                        ?>

                    </small>

                </div>


            </div>


            <!-- CONTACT -->

            <div class="contact">


                <div class="contact-item">

                    <i class="fa-solid fa-envelope"></i>

                    <?php

                    echo htmlspecialchars(
                        $row["email"]
                    );

                    ?>

                </div>


                <div class="contact-item">

                    <i class="fa-solid fa-phone"></i>

                    <?php

                    echo htmlspecialchars(
                        $row["phone"]
                    );

                    ?>

                </div>


            </div>


            <!-- ACTIONS -->

            <div class="actions">


                <a
                    class="edit"
                    href="edit_participant.php?id=<?php echo $row["participant_id"]; ?>"
                >

                    <i class="fa-solid fa-pen"></i>

                    Edit

                </a>


                <a
                    class="delete"
                    href="participants.php?delete=<?php echo $row["participant_id"]; ?>"
                    onclick="return confirm('Are you sure you want to delete this participant?');"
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


        <i class="fa-solid fa-users"></i>


        <h3>
            No Participants Yet
        </h3>


        <p>
            Add your first participant using the form above.
        </p>


    </div>


    <?php

    }

    ?>


</div>


</body>

</html>