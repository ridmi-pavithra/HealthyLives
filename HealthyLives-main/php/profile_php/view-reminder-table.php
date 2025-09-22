<?php // Viewing Data of Reminder Table
                
    $sql = "SELECT RemID, rem_title, rem_date, rem_time FROM  reminder WHERE username = '$username'";
    
    $result3 = $conn->query($sql);
    
    if ($result3->num_rows > 0) {
        //Output table data of each row
        while ($row=$result3->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['rem_title']."</td>";
            echo "<td>".$row['rem_date']."</td>";
            echo "<td>".$row['rem_time']."</td>";
            // Edit Button
            echo "<td><a href='profile_php/edit-reminder-record.php?RemID=".$row["RemID"]."'>Edit</a></td>";
        
            // Delete Button
            echo "<td><a href='profile_php/delete-reminder-record.php?RemID=".$row["RemID"]."'>Delete</a></td>";
                            
            echo "</tr>";
        }
    } 

    else {
        echo "No data ";
    }

?>