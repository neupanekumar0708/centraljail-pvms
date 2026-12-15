<?php
session_start();
?>

<?php
include("connection.php");
?>

<!--Code for Search Button Started-->
<?php
if(isset($_POST['searchdata']))
    {
        $search = $_POST['search'];

        $query = "SELECT * from form where id = '$search' ";
        $data = mysqli_query($conn, $query);     //This executes the query.
        
        $result = mysqli_fetch_assoc($data);

        //$name = $result['emp_name'];
        //echo $name;
    }
?>
<!--Code for Search Button Ended-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PVMS</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="center">
        <form action="#" method="POST">  <!-- GET Method is not secured, so POST mMethod has been applied as it is secured-->
        <div class="heading">
            <div><h1>Prisoner Visiting Management System</h1></div>
            <div><h2>Office of the Central Jail, Jagannathdewal, Kathmandu</h2></div>
        </div>
        
        <div class="form">
            <input type="text" name="search" class="textfield" placeholder="Search ID" value="<?php if(isset($_POST['searchdata'])){echo $result['id'];} ?>">
            <input type="text" name="vname" class="textfield" placeholder="Name of Visitor" value="<?php if(isset($_POST['searchdata'])){echo $result['visitor_name'];} ?>">
            <textarea placeholder="Address" name="address"><?php if(isset($_POST['searchdata'])){echo $result['visitor_address'];} ?></textarea>
            <input type="text" name="pname" class="textfield" placeholder="Name of Prisoner" value="<?php if(isset($_POST['searchdata'])){echo $result['prisoner_name'];} ?>">
             <input type="text" name="case" class="textfield" placeholder="Case" value="<?php if(isset($_POST['searchdata'])){echo $result['prisoner_case'];} ?>">           
            <select class="textfield" name="block">
                <option value="Not Selected">Select Blocks</option>
                <option value="Central"<?php if($result['prisoner_block']=='Central'){echo "selected";}?>>Central</option>
                <option value="Bhadra" <?php if($result['prisoner_block']=='Bhadra'){echo "selected";}?>>Bhadra</option>
                <option value="Mahila" <?php if($result['prisoner_block']=='Mahila'){echo "selected";}?>>Mahila</option>
            </select>
            <input type="text" name="relation" class="textfield" placeholder="Relation" value="<?php if(isset($_POST['searchdata'])){echo $result['relation'];} ?>">
            <input type="text" name="id_type" class="textfield" placeholder="Type of Identity" value="<?php if(isset($_POST['searchdata'])){echo $result['id_type'];} ?>">
            <input type="submit" value="Search" name="searchdata" class="btn" style="background-color: #541D03;"> 
            <input type="submit" value="Save" name="save" class="btn" style="background-color: green;">
            <input type="submit" value="Update" name="update" class="btn" style="background-color: #01383B;">
            <input type="submit" value="Delete" name="delete" class="btn" style="background-color: red;" onclick="return checkdelete()">
            <input type="reset" value="Clear" name="" class="btn" style="background-color: blue;">      <!-- To clear nothing to be coded on clear button, just set the value of type as 'reset', i.e, type="reset" -->
            <a href=display.php><input type="button" value="Display" name="" class="btn" style="background-color: purple;"></a>
            <a href=logout.php><input type="button" value="Logout" name="" class="btn" style="background-color: #030738;"></a>
        </div>
        </form>
    </div>
    
</body>
</html>



<?php                        // This code heplps unless the user is logged in, he/she cannot access the form.php page. If the user is not logged in, he/she will be redirected to the index.php page. And sesson_start() is most to start the session whose code is written at the top of the page.
include 'connection.php';   /* Including the connection.php file to establish a connection to the database */
error_reporting(0);   /* Disabling error reporting */



$userprofile = $_SESSION['user_name'];  
if($userprofile == true)   /* Checking if the user is logged in by verifying if the session variable is set */
{
    $query = "SELECT fname, lname, phone FROM registration_form WHERE phone='$userprofile'";
    $data = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($data);

    $logged_in_by = $user['fname'];
    $user_phone = $user['phone'];

    echo "<div style='text-align:right;'>
<span style='display:inline-block; text-align:center; border-radius:0 0 0 15px; background-color:#2B0A02; color:white; padding:15px 50px 20px 50px; font-size:22px; width:15%;'>
Welcome !<br>" . $user['fname'] . " " . $user['lname'] . "
</span>
</div>";
}
   
else
    {
        header('location:http://localhost/pvms/logout.php');   /* Redirecting to the login page if the user is not logged in */
    }
?>



<!-- Conconfirmation of Delete Buttoon code started-->
<script>
    function checkdelete()
    {
        return confirm('Are you sure you want to delete this record ?');
    }
</script>
<!-- Conconfirmation of Delete Buttoon code ended-->
 

<!--Code for Save Button Started-->
<?php
if(isset($_POST['save']))
    {
        $v_name      = $_POST['vname'];
        $v_address   = $_POST['address'];
        $p_name      = $_POST['pname'];
        $p_case      = $_POST['case'];
        $p_block     = $_POST['block'];
        $relation    = $_POST['relation'];
        $id_type     = $_POST['id_type'];

        $query = "INSERT INTO form (visitor_name, visitor_address, prisoner_name, prisoner_case, prisoner_block, relation, id_type, logged_in_by, user_phone) VALUES ('$v_name', '$v_address','$p_name','$p_case','$p_block','$relation','$id_type', '$logged_in_by','$user_phone')";        //"form" is the name of table we have created.

        $data = mysqli_query($conn,$query);        //execution of query,  Here $data is variable. Does not matter if we do not specify.

        if($data)
            {
                echo "<script> alert ('Data Saved into Database') </script>";
            }
            else
                {
                    echo "<script> alert ('Failed to save data') </script>";
                }
    }
?>
<!--Code for Save Button Ended-->


<!--Code for Delete Button Started-->
<?php
    If(isset($_POST['delete']))
        {
            $id = $_POST['search'];
            
            $query = "DELETE FROM form WHERE id = '$id' ";
            $data = mysqli_query($conn, $query);                //execution of query,  Here $data is variable. Does not matter if we do not specify.

            if($data)                                      //It means: if execution is success.
                {
                    echo "<script> alert ('Record deleted successfully') </script>";
                }
                else
                    {
                        echo "<script> alert ('Failed to delete')</script>";
                    }
        }
?>
<!--Code for Delete Button Ended-->


<!--Code for Update Button started-->
<?php
    if(isset($_POST['update']))
        {
        $id           = $_POST['search'];
        $v_name        = $_POST['vname'];
        $v_address     = $_POST['address'];
        $p_name      = $_POST['pname'];
        $p_case = $_POST['case'];
        $p_block    = $_POST['block'];
        $relation    = $_POST['relation'];
        $id_type    = $_POST['id_type'];

            $query = "UPDATE form SET visitor_name = '$v_name', visitor_address = '$v_address', prisoner_name = '$p_name', prisoner_case = '$p_case', prisoner_block = '$p_block', relation = '$relation', id_type = '$id_type' WHERE id = '$id' ";

            $data = mysqli_query($conn, $query);                //execution of query,  Here $data is variable. Does not matter if we do not specify.

            if($data)                                      //It means: if execution is success.
                {
                    echo "<script> alert ('Record updated successfully') </script>";
                }
                else
                    {
                        echo "<script> alert ('Failed to update')</script>";
                    }
        }
?>
<!--Code for Update Button Ended-->





