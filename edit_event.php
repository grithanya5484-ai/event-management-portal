<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";

/* ADD EVENT */
if (isset($_POST["add_event"])) {

    $event_name = $_POST["event_name"];
    $event_date = $_POST["event_date"];
    $event_time = $_POST["event_time"];
    $venue = $_POST["venue"];
    $description = $_POST["description"];

    $stmt = $conn->prepare(
        "INSERT INTO events (event_name, event_date, event_time, venue, description)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $event_name,
        $event_date,
        $event_time,
        $venue,
        $description
    );

    $stmt->execute();

    header("Location: events.php");
    exit();
}


/* DELETE EVENT */
if (isset($_GET["delete"])) {

    $event_id = $_GET["delete"];

    $stmt = $conn->prepare(
        "DELETE FROM events WHERE event_id = ?"
    );

    $stmt->bind_param("i", $event_id);
    $stmt->execute();

    header("Location: events.php");
    exit();
}


/* GET ALL EVENTS */
$result = $conn->query(
    "SELECT * FROM events ORDER BY event_date ASC, event_time ASC"
);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Event Management</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        h2 {
            color: #333;
        }

        .form-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .edit {
            background: #ffc107;
            color: black;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
        }

        .delete {
            background: #dc3545;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 4px;
        }

        .dashboard {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .dashboard:hover {
            background: #218838;
        }

    </style>

</head>

<body>

<div class="container">

    <a class="dashboard" href="dashboard.php">
        ← Back to Dashboard
    </a>

    <h1>Event Management</h1>


    <!-- ADD EVENT FORM -->

    <div class="form-box">

        <h2>Add New Event</h2>

        <form method="POST">

            <label>Event Name</label>

            <input
                type="text"
                name="event_name"
                placeholder="Enter event name"
                required
            >


            <label>Event Date</label>

            <input
                type="date"
                name="event_date"
                required
            >


            <label>Event Time</label>

            <input
                type="time"
                name="event_time"
                required
            >


            <label>Venue</label>

            <input
                type="text"
                name="venue"
                placeholder="Enter venue"
                required
            >


            <label>Description</label>

            <textarea
                name="description"
                placeholder="Enter event description"
            ></textarea>


            <button type="submit" name="add_event">
                Add Event
            </button>

        </form>

    </div>


    <!-- EVENT LIST -->

    <h2>All Events</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Event Name</th>
            <th>Date</th>
            <th>Time</th>
            <th>Venue</th>
            <th>Description</th>
            <th>Action</th>

        </tr>


        <?php

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

        ?>

        <tr>

            <td>
                <?php echo $row["event_id"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["event_name"]); ?>
            </td>

            <td>
                <?php echo $row["event_date"]; ?>
            </td>

            <td>
                <?php echo $row["event_time"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["venue"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["description"]); ?>
            </td>

            <td>

                <a
                    class="edit"
                    href="edit_event.php?id=<?php echo $row["event_id"]; ?>"
                >
                    Edit
                </a>

                <a
                    class="delete"
                    href="events.php?delete=<?php echo $row["event_id"]; ?>"
                    onclick="return confirm('Are you sure you want to delete this event?');"
                >
                    Delete
                </a>

            </td>

        </tr>

        <?php

            }

        } else {

        ?>

        <tr>

            <td colspan="7">
                No events found.
            </td>

        </tr>

        <?php

        }

        ?>

    </table>

</div>

</body>

</html>