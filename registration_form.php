<?php
include 'connection.php';   /* Including the connection.php file to establish a database connection */ 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css"  href="registration_form_style.css">
    <title>PVMS-Registration</title>
</head>
<body>
    <div class="container">
        <form action="" method="POST" onsubmit="return validatePassword();">           <!-- Without form tag the data cannot be submitted -->
        <div class="title">Registration Form</div>

        <div class="form">
            <div class="input_field">
                <label>First Name</label>
                <input type="text" class="input" name="fname" required>
            </div>

            <div class="input_field">
                <label>Last Name</label>
                <input type="text" class="input" name="lname" required>
            </div>

            <div class="input_field">
                <label>Password</label>
                <input type="password" class="input" name="password" id="pswd" required>
            </div>

            <div class="input_field">
                <label>Confirm Password</label>
                <input type="password" class="input" name="conpassword" id="confpwd" required>
            </div>

            <div class="input_field">
                <label>Gender</label>
                    <div class="custom_select">
                        <select name="gender" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
            </div>

            <div class="input_field">
                <label>Date of birth</label>
                <input type="text" placeholder="YYYY-MM-DD" class="input" name="dob" required>
            </div>

            <div class="input_field">
                <label>Phone Number</label>
                <input type="text" class="input" name="phone" required>
            </div>

            <div class="input_field">
                <label>Address</label>
                <textarea class="textarea" name="address" required></textarea>
            </div>

            <div class="input_field terms">
                <label class="check">
                    <input type="checkbox" required>
                    <span class="checkmark"></span>
                </label>
                <p>I agree to the terms and conditions</p>
            </div>

            <div class="input_field">
                <input type="submit" value="Register" class="btn" name="register">   <!-- Note: input type should be "submit", don't provide a name as "button" because if named as button it cannot work in database of php in mysql.-->    
            </div>

            <div class="login_btn">
                Already a member? <a href=index.php>Login here</a>
            </div>

        </div>
        </form>
    </div>
    
</body>
</html>


<?php
if(isset($_POST['register']))
{
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $pwd = $_POST['password'];
    $cpwd = $_POST['conpassword'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $check = "SELECT * FROM registration_form WHERE phone='$phone'";
    $check_data = mysqli_query($conn, $check);

    if(mysqli_num_rows($check_data) > 0)
    {
        echo "<script>alert('Username already exists!')</script>";
    }
    else
    {
        $query = "INSERT INTO registration_form
        (fname, lname, password, cpassword, gender, dob, phone, address)
        VALUES('$fname', '$lname', '$pwd', '$cpwd', '$gender', '$dob', '$phone', '$address')";

        $data = mysqli_query($conn, $query);

        if($data)
        {
            echo "<script>alert('Registered successfully. Please login with your credentials')</script>";
            ?>
            <meta http-equiv="refresh" content="0; url=index.php">
            <?php
        }
        else
        {
            echo "<script>alert('Failed to insert data into the database')</script>";
        }
    }
}
?>

<script>
    function validatePassword() {
        var password = document.getElementById("pswd").value;
        var confirmPassword = document.getElementById("confpwd").value;

        if (password !== confirmPassword) {
            alert("Passwords do not match!");
            return false; // Prevent form submission
        }
        return true; // Allow form submission
    }
</script>