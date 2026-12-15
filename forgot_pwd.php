<?php
include 'connection.php';   /* Including the connection.php file to establish a database connection */ 

/*session_start();   /* Starting a new session or resuming an existing session */

/*$id = $_GET['id'];

$userprofile = $_SESSION['user_name'];  
if($userprofile == true)   /* Checking if the user is logged in by verifying if the session variable is set */
/*    {
        //echo "Welcome ".$userprofile;
    }
else
    {
        header('location:http://localhost/pvms/index.php');   /* Redirecting to the login page if the user is not logged in */
/*    }*/

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css"  href="registration_form_style.css">
    <title>PVMS/Forgot-Password</title>
</head>
<body>
    <div class="container">
        <form action="#" method="POST" onsubmit="return validatePassword();">           <!-- Without form tag the data cannot be submitted -->
        <div class="title">Forgot Password?</div>

        <div class="form">
            <div class="input_field">
                <label>Phone Number</label>
                <input type="text" class="input" name="phone" required>
            </div>
            
            <div class="input_field">
                <label>Date of birth</label>
                <input type="text" placeholder="YYYY-MM-DD" class="input" name="dob" required>
            </div>
        
            <div class="input_field">
                <label>New Password</label>
                <input type="password" class="input" name="newpwd" id="pswd" required>
            </div>

            <div class="input_field">
                <label>Confirm Password</label>
                <input type="password" class="input" name="conpwd" id="confpwd" required>
            </div>

            <div class="input_field">
                <input type="submit" value="Update Password" class="btn" name="update">   <!-- Note: input type should be "submit", don't provide a name as "button" because if named as button it cannot work in database of php in mysql.-->    
            </div>


        </div>
        </form>
    </div>
    
</body>
</html>

<?php
if(isset($_POST['update']))
{
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $new_pwd = $_POST['newpwd'];
    $con_pwd = $_POST['conpwd'];

    if($new_pwd == $con_pwd)
    {
       // $password = password_hash($new_pwd, PASSWORD_DEFAULT); 

        $query = "UPDATE registration_form 
                  SET password='$new_pwd' 
                  WHERE dob='$dob' AND phone='$phone'";

        $data = mysqli_query($conn, $query);

        if($data && mysqli_affected_rows($conn) > 0) //this condition checks if the query was successful and if any rows were affected (i.e., updated) in the database
        {
            echo "<script>alert('Password reset successfully. Please login to continue')</script>";
            ?>

        <meta http-equiv="refresh" content="0; url=http://localhost/pvms/index.php">   <!-- Search "html meta tag to redirect the page" in google -->

        <?php
        }
        else
        {
            echo "<script>alert('Phone number and Date of birth do not match')</script>";
        }
    }
    else
    {
        echo "<script>alert('Passwords do not match')</script>";
    }
}
?>