<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

$message = "";

/* Add Event */
if (isset($_POST["add_event"])) {

    $event_name = $_POST["event_name"];
    $event_date = $_POST["event_date"];
    $event_time = $_POST["event_time"];
    $venue = $_POST["venue"];
    $description = $_POST["description"];

    $sql = "INSERT INTO events
            (event_name, event_date, event_time, venue, description)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $event_name,
        $event_date,
        $event_time,
        $venue,
        $description
    );

    if ($stmt->execute()) {
        $message = "Event added successfully!";
    } else {
        $message = "Error adding event!";
    }
}

/* Delete Event */
if (isset($_GET["delete"])) {

    $event_id = $_GET["delete"];

    $sql = "DELETE FROM events WHERE event_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();

    header("Location: events.php");
    exit();
}

/* Get Events */
$result = $conn->query(
    "SELECT * FROM events ORDER BY event_date ASC"
);

/* Event statistics */
$total_events = $conn->query(
    "SELECT COUNT(*) AS total FROM events"
)->fetch_assoc()["total"];

$upcoming_events = $conn->query(
    "SELECT COUNT(*) AS total FROM events WHERE event_date >= CURDATE()"
)->fetch_assoc()["total"];

$past_events = $conn->query(
    "SELECT COUNT(*) AS total FROM events WHERE event_date < CURDATE()"
)->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Events | EventFlow</title>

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
    5px 0 25px rgba(0,0,0,0.12);

}

/* Logo */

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

/* Menu */

.menu-title {

    color: #a99bc5;

    font-size: 11px;

    letter-spacing: 2px;

    margin: 0 12px 15px;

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

/* Logout */

.logout {

    position: absolute;

    bottom: 25px;

    left: 18px;
    right: 18px;

    border-top:
    1px solid rgba(255,255,255,0.1);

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

/* Topbar */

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

/* ================= STATS ================= */

.stats {

    display: grid;

    grid-template-columns:
    repeat(3,1fr);

    gap: 18px;

    margin-bottom: 25px;

}

.stat {

    background: white;

    border-radius: 18px;

    padding: 20px;

    display: flex;

    align-items: center;

    gap: 15px;

    box-shadow:
    0 7px 25px
    rgba(0,0,0,0.05);

    transition: 0.3s;

}

.stat:hover {

    transform:
    translateY(-4px);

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

.stat h2 {

    font-size: 25px;

}

.stat p {

    color: #888;

    font-size: 13px;

}

/* ================= ADD EVENT ================= */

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

.section-title-icon {

    width: 42px;
    height: 42px;

    border-radius: 12px;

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
    repeat(2,1fr);

    gap: 18px;

}

.field {

    position: relative;

}

.field.full {

    grid-column:
    span 2;

}

.field label {

    display: block;

    font-size: 13px;

    font-weight: 600;

    color: #555;

    margin-bottom: 7px;

}

.field input,
.field textarea {

    width: 100%;

    padding: 13px 15px;

    border: 1px solid #e4e1ec;

    border-radius: 11px;

    outline: none;

    background: #faf9fc;

    transition: 0.3s;

}

.field input:focus,
.field textarea:focus {

    border-color: #8b5cf6;

    background: white;

    box-shadow:
    0 0 0 3px
    rgba(139,92,246,0.10);

}

.field textarea {

    resize: vertical;

}

/* Button */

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

    box-shadow:
    0 12px 25px
    rgba(124,58,237,0.35);

}

/* Success */

.message {

    background: #dcfce7;

    color: #15803d;

    padding: 12px 15px;

    border-radius: 10px;

    margin-bottom: 18px;

    font-size: 14px;

}

/* ================= EVENTS ================= */

.events-header {

    display: flex;

    justify-content:
    space-between;

    align-items: center;

    margin-bottom: 20px;

}

.events-header h2 {

    font-size: 21px;

}

.event-count {

    background: #f0e9ff;

    color: #7c3aed;

    padding: 7px 13px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: 600;

}

/* Cards */

.events-grid {

    display: grid;

    grid-template-columns:
    repeat(3,1fr);

    gap: 20px;

}

.event-card {

    background: white;

    border-radius: 20px;

    overflow: hidden;

    box-shadow:
    0 8px 25px
    rgba(0,0,0,0.06);

    transition: 0.3s;

    border:
    1px solid #eee;

}

.event-card:hover {

    transform:
    translateY(-6px);

    box-shadow:
    0 15px 35px
    rgba(0,0,0,0.10);

}

/* Card top */

.card-top {

    height: 90px;

    background:
    linear-gradient(
        135deg,
        #5b21b6,
        #9333ea,
        #c026d3
    );

    color: white;

    padding: 18px;

    position: relative;

}

.calendar-icon {

    width: 48px;
    height: 48px;

    border-radius: 13px;

    background:
    rgba(255,255,255,0.18);

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 21px;

}

.event-id {

    position: absolute;

    right: 15px;
    top: 15px;

    background:
    rgba(255,255,255,0.15);

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 11px;

}

/* Card body */

.card-body {

    padding: 20px;

}

.card-body h3 {

    font-size: 18px;

    margin-bottom: 15px;

    color: #29223d;

}

.info {

    display: flex;

    align-items: center;

    gap: 10px;

    color: #777;

    font-size: 13px;

    margin: 9px 0;

}

.info i {

    width: 20px;

    color: #8b5cf6;

}

.description {

    color: #888;

    font-size: 13px;

    line-height: 1.5;

    margin-top: 12px;

    min-height: 40px;

}

/* Actions */

.actions {

    display: flex;

    gap: 8px;

    margin-top: 18px;

    padding-top: 15px;

    border-top: 1px solid #eee;

}

.edit-btn,
.delete-btn {

    flex: 1;

    padding: 9px;

    border-radius: 9px;

    text-align: center;

    text-decoration: none;

    font-size: 12px;

    font-weight: 600;

}

.edit-btn {

    background: #f0e9ff;

    color: #7c3aed;

}

.delete-btn {

    background: #fee2e2;

    color: #dc2626;

}

.edit-btn:hover {

    background: #7c3aed;

    color: white;

}

.delete-btn:hover {

    background: #dc2626;

    color: white;

}

/* Empty */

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

    .events-grid {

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

    .stats {

        grid-template-columns: 1fr;

    }

    .form-grid {

        grid-template-columns: 1fr;

    }

    .field.full {

        grid-column: span 1;

    }

    .events-grid {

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
           class="nav-item active">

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

            <h1>Event Management</h1>

            <p>Create and manage all your events.</p>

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


    <!-- ================= STATISTICS ================= -->

    <div class="stats">


        <div class="stat">

            <div class="stat-icon">

                <i class="fa-solid fa-calendar-days"></i>

            </div>

            <div>

                <h2>
                    <?php echo $total_events; ?>
                </h2>

                <p>Total Events</p>

            </div>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="fa-solid fa-clock"></i>

            </div>

            <div>

                <h2>
                    <?php echo $upcoming_events; ?>
                </h2>

                <p>Upcoming Events</p>

            </div>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="fa-solid fa-calendar-xmark"></i>

            </div>

            <div>

                <h2>
                    <?php echo $past_events; ?>
                </h2>

                <p>Completed Events</p>

            </div>

        </div>

    </div>


    <!-- ================= ADD EVENT ================= -->

    <div class="add-box">


        <div class="section-title">

            <div class="section-title-icon">

                <i class="fa-solid fa-plus"></i>

            </div>

            <div>

                <h2>Create New Event</h2>

            </div>

        </div>


        <?php if ($message != "") { ?>

            <div class="message">

                <i class="fa-solid fa-circle-check"></i>

                <?php echo $message; ?>

            </div>

        <?php } ?>


        <form method="POST">


            <div class="form-grid">


                <div class="field">

                    <label>Event Name</label>

                    <input
                    type="text"
                    name="event_name"
                    placeholder="Enter event name"
                    required>

                </div>


                <div class="field">

                    <label>Venue</label>

                    <input
                    type="text"
                    name="venue"
                    placeholder="Enter venue"
                    required>

                </div>


                <div class="field">

                    <label>Event Date</label>

                    <input
                    type="date"
                    name="event_date"
                    required>

                </div>


                <div class="field">

                    <label>Event Time</label>

                    <input
                    type="time"
                    name="event_time"
                    required>

                </div>


                <div class="field full">

                    <label>Description</label>

                    <textarea
                    name="description"
                    rows="3"
                    placeholder="Write a short description about the event..."></textarea>

                </div>


            </div>


            <button
            type="submit"
            name="add_event"
            class="add-btn">

                <i class="fa-solid fa-plus"></i>

                Create Event

            </button>


        </form>

    </div>


    <!-- ================= EVENTS ================= -->

    <div class="events-header">

        <h2>All Events</h2>

        <span class="event-count">

            <?php echo $total_events; ?>

            Events

        </span>

    </div>


    <?php if ($result->num_rows > 0) { ?>

        <div class="events-grid">


        <?php while ($row = $result->fetch_assoc()) { ?>


            <div class="event-card">


                <div class="card-top">

                    <div class="calendar-icon">

                        <i class="fa-solid fa-calendar-star"></i>

                    </div>


                    <div class="event-id">

                        #<?php echo $row["event_id"]; ?>

                    </div>

                </div>


                <div class="card-body">


                    <h3>

                        <?php
                        echo htmlspecialchars(
                            $row["event_name"]
                        );
                        ?>

                    </h3>


                    <div class="info">

                        <i class="fa-solid fa-calendar"></i>

                        <?php
                        echo date(
                            "d M Y",
                            strtotime(
                                $row["event_date"]
                            )
                        );
                        ?>

                    </div>


                    <div class="info">

                        <i class="fa-solid fa-clock"></i>

                        <?php
                        echo date(
                            "h:i A",
                            strtotime(
                                $row["event_time"]
                            )
                        );
                        ?>

                    </div>


                    <div class="info">

                        <i class="fa-solid fa-location-dot"></i>

                        <?php
                        echo htmlspecialchars(
                            $row["venue"]
                        );
                        ?>

                    </div>


                    <div class="description">

                        <?php

                        if (
                            !empty(
                                $row["description"]
                            )
                        ) {

                            echo htmlspecialchars(
                                $row["description"]
                            );

                        } else {

                            echo "No description available.";

                        }

                        ?>

                    </div>


                    <div class="actions">


                        <a
                        class="edit-btn"
                        href="edit_event.php?id=<?php echo $row["event_id"]; ?>">

                            <i class="fa-solid fa-pen"></i>

                            Edit

                        </a>


                        <a
                        class="delete-btn"
                        href="events.php?delete=<?php echo $row["event_id"]; ?>"
                        onclick="return confirm('Are you sure you want to delete this event?');">

                            <i class="fa-solid fa-trash"></i>

                            Delete

                        </a>


                    </div>


                </div>

            </div>


        <?php } ?>


        </div>


    <?php } else { ?>


        <div class="empty">

            <i class="fa-solid fa-calendar-plus"></i>

            <h3>No Events Yet</h3>

            <p>
                Create your first event using the form above.
            </p>

        </div>


    <?php } ?>


</div>

</body>

</html>