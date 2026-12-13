<?php
session_start();
?>



<html>
    <head>
        <title>Display</title>
        <style>
            body{
                background: #D071f9;
            }
            table{
                background: white;
            }
            .update, .delete{
                background-color: green;
                color: white;
                border: 0;
                outline: none;
                border-radius: 5px;
                height: 23px;
                width: 80px;
                font-weight: bold;
                cursor: pointer;
            }
            .delete{
                background-color: red;

            }
        </style>
    </head>
</html>


<?php
include 'connection.php';   /* Including the connection.php file to establish a connection to the database */
error_reporting(0);   /* Disabling error reporting */



$userprofile = $_SESSION['user_name'];  
if($userprofile == true)   /* Checking if the user is logged in by verifying if the session variable is set */
    {
       // echo "Welcome ".$userprofile;
    }
else
    {
        header('location:http://localhost/pvms/logout.php');   /* Redirecting to the login page if the user is not logged in */
    }



    $query = "SELECT * FROM form";
$data = mysqli_query($conn, $query);

$total = mysqli_num_rows($data);


//echo $total;

if($total != 0)
    {
    ?>

        <h2 align="center"><mark>Displaying All Records</mark></h2>         <!--<mark> tag is used to highlight the text with yellow background.-->
        <center>                                                        <!-- <center> tag is used to make the page contents in the center. Here table is bade center.-->
        <table border="1" cellspacing="7" width="100%">
            <tr>
                <th width="3%">ID</th>
                <th width="15%">Visitor Name</th>
                <th width="15%">Visitor Address</th>
                <th width="15%">Prisoner Name</th>
                <th width="10%">Case</th>
                <th width="8%">Block</th>
                <th width="10%">Relation</th>
                <th width="10%">ID Type</th>
                <th width="14%">Operations</th>
            </tr>
    <?php
        While($result = mysqli_fetch_assoc($data))
        {
            echo "<tr>
                    <td>".$result['id']."</td>
                    <td>".$result['visitor_name']."</td>
                    <td>".$result['visitor_address']."</td>
                    <td>".$result['prisoner_name']."</td>
                    <td>".$result['prisoner_case']."</td>
                    <td>".$result['prisoner_block']."</td>
                    <td>".$result['relation']."</td>
                    <td>".$result['id_type']."</td>
                    <td><a href='update_design.php?id=$result[id]'><input type='submit' value='Update' class='update'></a>
                        <a href='delete.php?id=$result[id]'><input type='submit' value='Delete' class='delete' onclick = 'return checkdelete()' ></a></td>
                </tr>";
        }  
    }
    else
        {
            echo "No records found in the table";
        }
        
?>
        </table>
        </center>

       <a href=form.php><input type="submit" name="" value="New Entry" style="background: Green; color: white; height: 35px; width: 100px; margin-top: 20px; font-size: 18px; border: 0; border-radius: 5px; cursor: pointer;"></a> 
        <a href=login.php><input type="submit" name="" value="Logout" style="background: blue; align: right; color: white; height: 35px; width: 100px; margin-top: 20px; font-size: 18px; border: 0; border-radius: 5px; cursor: pointer;"></a>                     <!-- Logout button to logout the user and redirect to login page. -->





        <script>
            function checkdelete()
            {
                return confirm('Are you sure you want to delete this record?');   /* This function is used to show a confirmation dialog box when the user clicks on the delete button. */
            }
        </script>