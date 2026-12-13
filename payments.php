```php
<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";


/* ================= ADD PAYMENT ================= */

if (isset($_POST["add_payment"])) {

    $registration_id = $_POST["registration_id"];
    $amount = $_POST["amount"];
    $payment_status = $_POST["payment_status"];
    $payment_date = $_POST["payment_date"];

    $stmt = $conn->prepare(
        "INSERT INTO payments
        (registration_id, amount, payment_status, payment_date)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "idss",
        $registration_id,
        $amount,
        $payment_status,
        $payment_date
    );

    $stmt->execute();

    header("Location: payments.php");
    exit();
}


/* ================= DELETE PAYMENT ================= */

if (isset($_GET["delete"])) {

    $payment_id = $_GET["delete"];

    $stmt = $conn->prepare(
        "DELETE FROM payments
         WHERE payment_id = ?"
    );

    $stmt->bind_param(
        "i",
        $payment_id
    );

    $stmt->execute();

    header("Location: payments.php");
    exit();
}


/* ================= GET REGISTRATIONS ================= */

$registrations = $conn->query(
    "SELECT
        registrations.registration_id,
        events.event_name,
        participants.name

     FROM registrations

     INNER JOIN events
     ON registrations.event_id = events.event_id

     INNER JOIN participants
     ON registrations.participant_id = participants.participant_id

     ORDER BY registrations.registration_id DESC"
);


/* ================= GET PAYMENTS ================= */

$payments = $conn->query(
    "SELECT
        payments.payment_id,
        payments.amount,
        payments.payment_status,
        payments.payment_date,
        events.event_name,
        participants.name

     FROM payments

     INNER JOIN registrations
     ON payments.registration_id = registrations.registration_id

     INNER JOIN events
     ON registrations.event_id = events.event_id

     INNER JOIN participants
     ON registrations.participant_id = participants.participant_id

     ORDER BY payments.payment_id DESC"
);


/* ================= STATISTICS ================= */

$total_payments = $conn->query(
    "SELECT COUNT(*) AS total
     FROM payments"
)->fetch_assoc()["total"];


$total_paid = $conn->query(
    "SELECT COALESCE(SUM(amount),0) AS total
     FROM payments
     WHERE payment_status = 'Paid'"
)->fetch_assoc()["total"];


$total_pending = $conn->query(
    "SELECT COALESCE(SUM(amount),0) AS total
     FROM payments
     WHERE payment_status = 'Pending'"
)->fetch_assoc()["total"];

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Payments | EventFlow</title>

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

.stats {

    display: grid;

    grid-template-columns:
    repeat(3, 1fr);

    gap: 20px;

    margin-bottom: 30px;

}


.stat-card {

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


.stat-card:hover {

    transform:
    translateY(-4px);

}


.stat-icon {

    width: 52px;
    height: 52px;

    border-radius: 16px;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 20px;

}


.stat-icon.total {

    background: #f0e9ff;

    color: #7c3aed;

}


.stat-icon.paid {

    background: #dcfce7;

    color: #16a34a;

}


.stat-icon.pending {

    background: #fef3c7;

    color: #d97706;

}


.stat-card h2 {

    font-size: 23px;

}


.stat-card p {

    color: #888;

    font-size: 12px;

    margin-top: 3px;

}


/* ================= ADD PAYMENT ================= */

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
    repeat(4,1fr);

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


/* ================= PAYMENT HEADER ================= */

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


/* ================= PAYMENT CARDS ================= */

.payment-list {

    display: grid;

    grid-template-columns:
    repeat(2,1fr);

    gap: 20px;

}


.payment-card {

    background: white;

    border-radius: 20px;

    padding: 23px;

    box-shadow:
    0 8px 25px
    rgba(0,0,0,0.06);

    border:
    1px solid #eee;

    transition: 0.3s;

}


.payment-card:hover {

    transform:
    translateY(-5px);

    box-shadow:
    0 15px 35px
    rgba(0,0,0,0.10);

}


/* CARD TOP */

.payment-top {

    display: flex;

    justify-content:
    space-between;

    align-items: center;

    margin-bottom: 18px;

}


.payment-icon {

    width: 48px;
    height: 48px;

    border-radius: 15px;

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

    font-size: 19px;

}


.payment-id {

    color: #999;

    font-size: 11px;

}


/* AMOUNT */

.amount {

    font-size: 27px;

    font-weight: 700;

    color: #291448;

    margin-bottom: 4px;

}


.amount-label {

    color: #999;

    font-size: 11px;

}


/* EVENT */

.event-name {

    margin-top: 18px;

    padding-top: 16px;

    border-top:
    1px solid #eee;

}


.event-label {

    color: #999;

    font-size: 10px;

    text-transform: uppercase;

    letter-spacing: 1px;

}


.event-name h3 {

    font-size: 16px;

    color: #30243f;

    margin-top: 5px;

}


/* PARTICIPANT */

.participant {

    display: flex;

    align-items: center;

    gap: 10px;

    margin-top: 15px;

}


.participant-avatar {

    width: 37px;
    height: 37px;

    border-radius: 12px;

    background: #f0e9ff;

    color: #7c3aed;

    display: flex;

    align-items: center;
    justify-content: center;

    font-weight: bold;

}


.participant strong {

    display: block;

    font-size: 13px;

}


.participant span {

    color: #999;

    font-size: 11px;

}


/* BOTTOM */

.payment-bottom {

    display: flex;

    justify-content:
    space-between;

    align-items: center;

    margin-top: 20px;

    padding-top: 15px;

    border-top:
    1px solid #eee;

}


.status {

    padding: 7px 13px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 600;

}


.status.paid {

    background: #dcfce7;

    color: #15803d;

}


.status.pending {

    background: #fef3c7;

    color: #b45309;

}


.date {

    color: #888;

    font-size: 11px;

}


.delete {

    display: inline-block;

    margin-top: 15px;

    background: #fee2e2;

    color: #dc2626;

    padding: 9px 14px;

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

@media(max-width:1100px) {

    .form-grid {

        grid-template-columns:
        repeat(2,1fr);

    }

    .payment-list {

        grid-template-columns: 1fr;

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
           class="nav-item">

            <i class="fa-solid fa-ticket"></i>

            Registrations

            <i class="fa-solid fa-chevron-right arrow"></i>

        </a>


        <a href="payments.php"
           class="nav-item active">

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

            <h1>Payments</h1>

            <p>
                Track event payments and payment status.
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


    <!-- ================= STATISTICS ================= -->

    <div class="stats">


        <div class="stat-card">


            <div class="stat-icon total">

                <i class="fa-solid fa-credit-card"></i>

            </div>


            <div>

                <h2>

                    <?php
                    echo $total_payments;
                    ?>

                </h2>

                <p>
                    Total Payments
                </p>

            </div>


        </div>


        <div class="stat-card">


            <div class="stat-icon paid">

                <i class="fa-solid fa-circle-check"></i>

            </div>


            <div>

                <h2>

                    ₹<?php

                    echo number_format(
                        $total_paid,
                        2
                    );

                    ?>

                </h2>

                <p>
                    Total Paid
                </p>

            </div>


        </div>


        <div class="stat-card">


            <div class="stat-icon pending">

                <i class="fa-solid fa-clock"></i>

            </div>


            <div>

                <h2>

                    ₹<?php

                    echo number_format(
                        $total_pending,
                        2
                    );

                    ?>

                </h2>

                <p>
                    Pending Amount
                </p>

            </div>


        </div>


    </div>


    <!-- ================= ADD PAYMENT ================= -->

    <div class="add-box">


        <div class="section-title">


            <div class="section-icon">

                <i class="fa-solid fa-money-check-dollar"></i>

            </div>


            <h2>
                Add New Payment
            </h2>


        </div>


        <form method="POST">


            <div class="form-grid">


                <div class="field">

                    <label>
                        Select Registration
                    </label>

                    <select
                        name="registration_id"
                        required
                    >

                        <option value="">
                            -- Select Registration --
                        </option>


                        <?php

                        if (
                            $registrations->num_rows > 0
                        ) {

                            while (
                                $registration =
                                $registrations->fetch_assoc()
                            ) {

                        ?>

                        <option
                            value="<?php
                            echo $registration["registration_id"];
                            ?>"
                        >

                            <?php

                            echo htmlspecialchars(
                                $registration["event_name"]
                            );

                            ?>

                            -

                            <?php

                            echo htmlspecialchars(
                                $registration["name"]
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
                        Amount
                    </label>

                    <input
                        type="number"
                        name="amount"
                        step="0.01"
                        min="0"
                        placeholder="₹ Enter amount"
                        required
                    >

                </div>


                <div class="field">

                    <label>
                        Payment Status
                    </label>

                    <select
                        name="payment_status"
                        required
                    >

                        <option value="Pending">
                            Pending
                        </option>

                        <option value="Paid">
                            Paid
                        </option>

                    </select>

                </div>


                <div class="field">

                    <label>
                        Payment Date
                    </label>

                    <input
                        type="date"
                        name="payment_date"
                        value="<?php
                        echo date("Y-m-d");
                        ?>"
                        required
                    >

                </div>


            </div>


            <button
                type="submit"
                name="add_payment"
                class="add-btn"
            >

                <i class="fa-solid fa-plus"></i>

                Add Payment

            </button>


        </form>


    </div>


    <!-- ================= PAYMENT LIST ================= -->

    <div class="list-header">


        <h2>
            Payment Records
        </h2>


        <span class="count">

            <?php
            echo $total_payments;
            ?>

            Payments

        </span>


    </div>


    <?php

    if ($payments->num_rows > 0) {

    ?>


    <div class="payment-list">


        <?php

        while (
            $row =
            $payments->fetch_assoc()
        ) {

            $initial =
            strtoupper(
                substr(
                    $row["name"],
                    0,
                    1
                )
            );

            $status_class =
            strtolower(
                $row["payment_status"]
            );

        ?>


        <div class="payment-card">


            <!-- TOP -->

            <div class="payment-top">


                <div class="payment-icon">

                    <i class="fa-solid fa-wallet"></i>

                </div>


                <span class="payment-id">

                    PAYMENT #

                    <?php
                    echo $row["payment_id"];
                    ?>

                </span>


            </div>


            <!-- AMOUNT -->

            <div class="amount">

                ₹<?php

                echo number_format(
                    $row["amount"],
                    2
                );

                ?>

            </div>


            <div class="amount-label">
                Payment Amount
            </div>


            <!-- EVENT -->

            <div class="event-name">


                <div class="event-label">
                    Event
                </div>


                <h3>

                    <?php

                    echo htmlspecialchars(
                        $row["event_name"]
                    );

                    ?>

                </h3>


            </div>


            <!-- PARTICIPANT -->

            <div class="participant">


                <div class="participant-avatar">

                    <?php
                    echo $initial;
                    ?>

                </div>


                <div>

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


            <!-- BOTTOM -->

            <div class="payment-bottom">


                <span
                    class="status <?php
                    echo $status_class;
                    ?>"
                >

                    <?php

                    if (
                        $row["payment_status"]
                        == "Paid"
                    ) {

                    ?>

                        <i class="fa-solid fa-circle-check"></i>

                    <?php

                    } else {

                    ?>

                        <i class="fa-solid fa-clock"></i>

                    <?php

                    }

                    ?>

                    <?php

                    echo htmlspecialchars(
                        $row["payment_status"]
                    );

                    ?>

                </span>


                <span class="date">

                    <i class="fa-solid fa-calendar"></i>

                    <?php

                    echo date(
                        "d M Y",
                        strtotime(
                            $row["payment_date"]
                        )
                    );

                    ?>

                </span>


            </div>


            <!-- DELETE -->

            <a
                class="delete"
                href="payments.php?delete=<?php
                echo $row["payment_id"];
                ?>"
                onclick="return confirm(
                    'Are you sure you want to delete this payment?'
                );"
            >

                <i class="fa-solid fa-trash"></i>

                Delete Payment

            </a>


        </div>


        <?php

        }

        ?>


    </div>


    <?php

    } else {

    ?>


    <div class="empty">


        <i class="fa-solid fa-credit-card"></i>


        <h3>
            No Payments Yet
        </h3>


        <p>
            Add your first payment using the form above.
        </p>


    </div>


    <?php

    }

    ?>


</div>


</body>

</html>
```