<?php
    include("connection.php");   /* Including the connection.php file to establish a database connection */
    $id = $_GET['id'];
    $query = "DELETE FROM form WHERE id = '$id'";
    $data = mysqli_query($conn, $query);
    if($data)
        {
            echo "<script>alert('Record Deleted Successfully')</script>";
            ?>
            <meta http-equiv="refresh" content="0; url=http://localhost/pvms/display.php">   <!-- Search "html meta tag to redirect the page" in google -->
            <?php
        }
        else
            {
                echo "<script>alert('Failed to Delete Record')</script>";
            }
        
?>