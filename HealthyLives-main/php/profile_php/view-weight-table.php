<?php //// Viewing Data of Weight Table

    $sql = "SELECT WID, u_date, w_value FROM  weight WHERE username = '$username'";
   
    $result2 = $conn->query($sql);

    if ($result2->num_rows > 0) {
        //Output table data of each row
        while ($row=$result2->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['u_date']."</td>";
            echo "<td>".$row['w_value']."</td>";
            // Edit Button
            echo "<td><a href='profile_php/edit-weight-record.php?WID=".$row["WID"]."'>Edit</a></td>";
        
            // Delete Button
            echo "<td><a href='profile_php/delete-weight-record.php?WID=".$row["WID"]."'>Delete</a></td>";
                            
            echo "</tr>";
        }
     } 

    else {
        echo "No data ";
    }

?>