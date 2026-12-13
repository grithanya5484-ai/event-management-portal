<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

include "db.php";


/* GET PARTICIPANT ID */

if (!isset($_GET["id"])) {
    header("Location: participants.php");
    exit();
}

$participant_id = $_GET["id"];


/* UPDATE PARTICIPANT */

if (isset($_POST["update_participant"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];

    $stmt = $conn->prepare(
        "UPDATE participants
         SET name = ?, email = ?, phone = ?
         WHERE participant_id = ?"
    );

    $stmt->bind_param(
        "sssi",
        $name,
        $email,
        $phone,
        $participant_id
    );

    $stmt->execute();

    header("Location: participants.php");
    exit();
}


/* GET PARTICIPANT DETAILS */

$stmt = $conn->prepare(
    "SELECT * FROM participants
     WHERE participant_id = ?"
);

$stmt->bind_param(
    "i",
    $participant_id
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: participants.php");
    exit();
}

$participant = $result->fetch_assoc();

?>

<!DOCTYPE html>

<html>

<head>

    <title>Edit Participant</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 600px;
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

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            background: #007bff;
            color: white;
            border: none;
            padding: 12px;
            margin-top: 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #0056b3;
        }

        .back {
            display: inline-block;
            background: #6c757d;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .back:hover {
            background: #5a6268;
        }

    </style>

</head>

<body>


<div class="container">


    <a
        class="back"
        href="participants.php"
    >
        ← Back to Participants
    </a>


    <h1>Edit Participant</h1>


    <form method="POST">


        <label>
            Participant Name
        </label>

        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($participant["name"]); ?>"
            required
        >


        <label>
            Email
        </label>

        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($participant["email"]); ?>"
            required
        >


        <label>
            Phone
        </label>

        <input
            type="text"
            name="phone"
            value="<?php echo htmlspecialchars($participant["phone"]); ?>"
            required
        >


        <button
            type="submit"
            name="update_participant"
        >
            Update Participant
        </button>


    </form>


</div>


</body>

</html>