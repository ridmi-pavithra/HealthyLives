<!DOCTYPE html>
<html>
<head>
    <title>Add Consultation</title>
    <link rel="stylesheet" type="text/css" href="add.css">
</head>
<body>
    <h2>Add Consultation</h2>
    <p>
        <a href="index.php">Home</a>
    </p>

    <form action="addAction.php" method="post" name="add">
        <table>
            <tr> 
                <td>Name</td>
                <td><input type="text" name="name"></td>
            </tr>
            <tr> 
                <td>Email</td>
                <td><input type="text" name="email"></td>
            </tr>
            <tr> 
                <td>Mobile</td>
                <td><input type="text" name="mobile"></td>
            </tr>
            <tr> 
                <td>Description</td>
                <td><textarea name="description"></textarea></td>
            </tr>
            <tr> 
                <td>Consultation Date</td>
                <td><input type="date" name="consultation_date"></td>
            </tr>
            <tr> 
                <td>Consultation Time</td>
                <td>
                    <select name="consultation_time">
                        <option value="9am">9:00 AM</option>
                        <option value="12pm">12:00 PM</option>
                        <option value="3pm">3:00 PM</option>
                        <option value="6pm">6:00 PM</option>
                    </select>
                </td>
            </tr>
            <tr> 
                <td></td>
                <td><input type="submit" name="submit" value="Add"></td>
            </tr>
        </table>
    </form>
</body>
</html>
