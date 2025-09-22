<?php 
session_start();

require_once '../config.php';

// Check if the user is logged in
if (isset($_SESSION['login']) !== true) {
    // Redirect to login page 
    echo "<script>alert('Please Login before viewing this page');</script>";
    echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 0);</script>";


}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Diseases</title>
    <style type="text/css">
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto:wght@300&display=swap');

        *{
            padding: 0;
            margin: 0;
            font-family: "Open Sans", sans-serif;
        }

        .container {
            display: flex;
            justify-content: center;
        }
        table {
            width: 80%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #007bff; /* Blue color for table header */
            color: white;
        }

        

        label {
            display: block;
            margin-bottom: 10px;
        }

        input[type="text"],
        input[type="password"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box; /* Include padding and border in element's total width and height */
        }

        

        /* Style for edit button */
        .edit-button {
             /* Green color for edit button */
            color: white; 
            text-decoration: none;
        }

        .edit-back {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #28a745;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            height: 40px;
            width: 80px;
            margin: 5px 10px 0 10px;
        }

        .delete-button {
            background-color: #C40C0C; /* Green color for edit button */
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px;
            cursor: pointer;
            margin: 5px;
            height: 40px;
            width: 80px;
        }

        .add-button {
            background-color: #007bff; /* Blue color for submit button */
            color: white;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            padding: 10px;
            cursor: pointer;
            margin: 5px;
        }

        .btn-group {
            display: flex;
            flex-direction: row;
        }

    </style>
</head>

<body>
    <?php
    include 'sideBarAd.php'; ?>
    <div class="main-content">
    <h1 style="font-weight: 700; font-size:3em;">Content Management</h1>
    <br><a href="/src_htdocs/index.php"><button style="padding: 8px 20px;">Go back to home</button></a><br>
    <br><a href="../logout.php"><button style="padding: 8px 20px;">Logout</button></a>
    <h5>**This is your admin dashboard. Make sure to save any changes before leaving</h5>
    <h2 style="text-align: center; margin: 25px auto;">Manage Diseases</h2>
    <div class="container">
    <table>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Symptoms</th>
            <th>Actions</th>
        </tr>
        <?php
        // Include database connection
        include_once '../config.php';

        // Fetch all diseases from the database
        $query = "SELECT * FROM diseases";
        $result = mysqli_query($conn, $query);

        // Check if there are any diseases
        if (mysqli_num_rows($result) > 0) {
            // Display each disease with delete and edit buttons
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['description'] . "</td>";
                echo "<td>" . $row['symptoms'] . "</td>";
                echo "<td><div class='btn-group'>";
                echo "<form action='delete_disease.php' method='POST'>";
                echo "<input type='hidden' name='disease_id' value='" . $row['id'] . "'>";
                echo "<input class='delete-button' type='submit' name='delete' value='Delete'>";
                echo "</form>";
                echo "<div class='edit-back'><a class='edit-button' href='edit_disease.php?id=".$row["id"]."'>Edit</a></div>";
                echo "</div></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No diseases found.</td></tr>";
        }

        mysqli_close($conn);
        ?>
    </table>
</div>
</div>
</body>

</html>