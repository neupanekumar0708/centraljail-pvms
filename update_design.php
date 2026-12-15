<?php
include 'connection.php';   /* Including the connection.php file to establish a database connection */ 

session_start();   /* Starting a new session or resuming an existing session */

$id = $_GET['id'];

$userprofile = $_SESSION['user_name'];  
if($userprofile == true)   /* Checking if the user is logged in by verifying if the session variable is set */
    {
        //echo "Welcome ".$userprofile;
    }
else
    {
        header('location:http://localhost/pvms/index.php');   /* Redirecting to the login page if the user is not logged in */
    }


$query = "SELECT * FROM form where id = '$id'";
$data = mysqli_query($conn, $query);
($result = mysqli_fetch_assoc($data));
?>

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
            <input type="text" name="search" class="textfield" placeholder="Search ID" value="<?php echo $result['id']; ?>">
            <input type="text" name="vname" class="textfield" placeholder="Name of Visitor" value="<?php echo $result['visitor_name']; ?>">
            <textarea placeholder="Address" name="address"><?php echo $result['visitor_address']; ?></textarea>
            <input type="text" name="pname" class="textfield" placeholder="Name of Prisoner" value="<?php echo $result['prisoner_name']; ?>">
             <input type="text" name="case" class="textfield" placeholder="Case" value="<?php echo $result['prisoner_case']; ?>">           
            <select class="textfield" name="block">
                <option value="Not Selected">Select Blocks</option>
                <option value="Central"<?php if($result['prisoner_block']=='Central'){echo "selected";}?>>Central</option>
                <option value="Bhadra" <?php if($result['prisoner_block']=='Bhadra'){echo "selected";}?>>Bhadra</option>
                <option value="Mahila" <?php if($result['prisoner_block']=='Mahila'){echo "selected";}?>>Mahila</option>
            </select>
            <input type="text" name="relation" class="textfield" placeholder="Relation" value="<?php echo $result['relation']; ?>">
            <input type="text" name="id_type" class="textfield" placeholder="Type of Identity" value="<?php echo $result['id_type']; ?>">
            <input type="submit" value="Update" name="update" class="btn" style="background-color: #01383B;">
            <a href=display.php><input type="button" value="Display" name="" class="btn" style="background-color: purple;"></a>
            <a href=form.php><input type="button" value="Return to the form" name="" class="btn" style="background-color: Blue; width: 30%"></a>
        </div>
        </div>
        </form>
    </div>
    
</body>
</html>

<?php
if($_POST['update'])
    {
        $search_id  = $_POST['search'];
        $v_name  = $_POST['vname'];
        $add    = $_POST['address'];
        $p_name   = $_POST['pname'];
        $case = $_POST['case'];
        $block  = $_POST['block'];
        $rel  = $_POST['relation'];
        $idtype = $_POST['id_type'];

        $query = "UPDATE form SET id='$search_id', visitor_name='$v_name', visitor_address='$add', prisoner_name='$p_name', prisoner_case='$case', prisoner_block='$block', relation='$rel', id_type='$idtype' WHERE id='$search_id'";             /* Updates the data into the database */
        $data = mysqli_query($conn, $query);   /* Executing the query to insert the data into the database */
        if($data)
        {
            echo "<script>alert('Record Updated')</script>";
        
        ?>

        <meta http-equiv="refresh" content="0; url=http://localhost/pvms/display.php">   <!-- Search "html meta tag to redirect the page" in google -->

        <?php
        }
        else
        {
            echo "Failed to update data";
        }
        
      }
?>