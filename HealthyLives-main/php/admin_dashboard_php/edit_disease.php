<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Disease</title>
    <style type="text/css">
        
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto:wght@300&display=swap');

        *{
            padding: 0;
            margin: 0;
            font-family: "Open Sans", sans-serif;
        }

        .form-container {
            display: flex;
            justify-content: center;
            height: auto;
        }

        .form-outliner {
            background-color: #CDF5FD;
            padding: 30px;
            width: 60%;
            border: none;
            border-radius: 10px;
        }

        .main-form {
            display: flex;
            justify-content: space-around;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            margin-bottom: 20px;
        }
        .form-group label {
            margin-bottom: 10px;
        }

        .form-group input {
            width: 100%;
            height: 30px;
            border: none;
            border-radius: 10px;
        }

        .form-group textarea {
            width: 100%;
            border: none;
            border-radius: 10px;
        }

        .section1 {
            width: 100%;
            margin: 0 15px;
        }

        .section2 {
            width: 100%;
            margin: 0 15px;
        }

        .update-group {
            display: flex;
            justify-content: center;
        }

        .update-btn {
            width: 50%;
            border: none;
            background-color: #007bff;
            border-radius: 10px;
            height: 35px;
        }


    </style>
</head>

<body>
    <?php
    include 'sideBarAd.php'; ?>
    <div class="main-content" >
        
    <h2 style="text-align: center; margin: 25px auto;">Edit Diseases</h2>
    

    <?php
    // Include database connection
    include_once '../config.php';

    // Check if ID is set int he URL
    if(isset($_GET['id'])) {
        $id = $_GET['id'];

        // Fetch the disease record from the database
        $query = "SELECT * FROM diseases WHERE id = '$id'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            ?>

            <!-- Display the edit form -->
            <div class="form-container">
            <div class="form-outliner">
            <form action="update_disease.php" method="POST">
                <input type="hidden" name="disease_id" value="<?php echo $row['id']; ?>">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo $row['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label><br>
                    <textarea id="description" name="description" rows="4" cols="50"
                        required><?php echo $row['description']; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="symptoms">Symptoms:</label><br>
                    <textarea id="symptoms" name="symptoms" rows="4" cols="50"
                        required><?php echo $row['symptoms']; ?></textarea>
                </div>
                <div class="update-group">
                    <input class="update-btn" type="submit" name="update" value="Update">
                </div>
            </form>
            </div>
            </div>

            <?php
        } else {
            echo "Disease not found.";
        }
   } else {
    echo "ID not provided in the URL";
} 

    mysqli_close($conn);
    ?>

</div>
</body>

</html>