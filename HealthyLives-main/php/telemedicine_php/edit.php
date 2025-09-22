<!DOCTYPE html>
<html>
<head>
    <title>Edit Consultation</title>
    <link rel="stylesheet" type="text/css" href="edit.css">
</head>
<body>
    <h2>Edit Consultation</h2>
    <p>
        <a href="../temedicine.php">Back to Telemedicine</a>
    </p>

    <?php
    // Include the database connection file
    require_once("../config.php");

    // Get id from URL parameter
    $id = $_GET['id'];

    // Select data associated with this particular id
    $sql = "SELECT * FROM consultation WHERE id = $id";

    $result = $conn->query($sql);

   

    if ($result->num_rows > 0) {

        while ($row=$result->fetch_assoc()) {
            $name = $row['name'];
            $email = $row['email'];
            $mobile = $row['mobile'];
            $description = $row['description'];
            $consultation_date = $row['consultation_date'];
            $consultation_time = $row['consultation_time'];

        }
    }
    
    ?>

    <form name="edit" method="post" action="editAction.php">
        <table>
            <tr> 
                <td>Name</td>
                <td><input type="text" name="name" value="<?php echo $name; ?>"></td>
            </tr>
            <tr> 
                <td>Email</td>
                <td><input type="text" name="email" value="<?php echo $email; ?>"></td>
            </tr>
            <tr> 
                <td>Mobile</td>
                <td><input type="text" name="mobile" value="<?php echo $mobile; ?>"></td>
            </tr>
            <tr> 
                <td>Description</td>
                <td><textarea name="description"><?php echo $description; ?></textarea></td>
            </tr>
            <tr> 
                <td>Consultation Date</td>
                <td><input type="date" name="consultation_date" value="<?php echo $consultation_date; ?>"></td>
            </tr>
            <tr> 
                <td>Consultation Time</td>
                <td>
                    <select name="consultation_time">
                        <option value="9am" <?php if($consultation_time == '9am') echo 'selected'; ?>>9:00 AM</option>
                        <option value="12pm" <?php if($consultation_time == '12pm') echo 'selected'; ?>>12:00 PM</option>
                        <option value="3pm" <?php if($consultation_time == '3pm') echo 'selected'; ?>>3:00 PM</option>
                        <option value="6pm" <?php if($consultation_time == '6pm') echo 'selected'; ?>>6:00 PM</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><input type="hidden" name="id" value="<?php echo $id; ?>"></td>
                <td><input type="submit" name="update" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>
