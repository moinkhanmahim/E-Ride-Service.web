
<?php


$nameError = $emailError = $mobileError = "";
$vehicleError = $pickupError = $purposeError = "";
$emergencyError = $passwordError = $confirmError = "";
$termsError = "";

$success = "";

if (isset($_POST['name'])) {

    
    if (empty($_POST["name"])) {
        $nameError = "Name is required";
    } else {
        $name = trim($_POST["name"]);

        if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $nameError = "Only letters are allowed";
        }
    }

    
    if (empty($_POST["email"])) {
        $emailError = "Email is required";
    } else {
        $email = trim($_POST["email"]);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = "Invalid email address";
        }
    }

    
    if (empty($_POST["mobile"])) {
        $mobileError = "Mobile number is required";
    } else {
        $mobile = $_POST["mobile"];

        if (!preg_match("/^01[0-9]{9}$/", $mobile)) {
            $mobileError = "Mobile must be 11 digits and start with 01";
        }
    }

    
    if (empty($_POST["vehicle"])) {
        $vehicleError = "Please select a vehicle";
    } elseif (!in_array($_POST["vehicle"], ["Bike", "Scooter"])) {
        $vehicleError = "Invalid vehicle selection";
    }

    
    if (empty($_POST["pickup"])) {
        $pickupError = "Pickup area is required";
    }

    
    if (empty($_POST["purpose"])) {
        $purposeError = "Please select travel purpose";
    } elseif (!in_array($_POST["purpose"], ["University", "Office", "Personal"])) {
        $purposeError = "Invalid travel purpose";
    }

    
    if (empty($_POST["emergency"])) {
        $emergencyError = "Emergency contact is required";
    } else {
        $emergency = $_POST["emergency"];

        if (!preg_match("/^01[0-9]{9}$/", $emergency)) {
            $emergencyError = "Emergency number must be 11 digits";
        }
    }

    
    if (empty($_POST["password"])) {
        $passwordError = "Password is required";
    } else {
        $password = $_POST["password"];

        if (strlen($password) < 6) {
            $passwordError = "Password must be at least 6 characters";
        }
    }

    // 9. Confirm Password Validation
    if (empty($_POST["confirm"])) {
        $confirmError = "Confirm password is required";
    } elseif (isset($_POST["password"]) &&
              $_POST["password"] != $_POST["confirm"]) {
        $confirmError = "Passwords do not match";
    }

    // 10. Terms Validation
    if (!isset($_POST["terms"])) {
        $termsError = "Please accept Terms and Conditions";
    }

    // Final Validation
    if (
        empty($nameError) &&
        empty($emailError) &&
        empty($mobileError) &&
        empty($vehicleError) &&
        empty($pickupError) &&
        empty($purposeError) &&
        empty($emergencyError) &&
        empty($passwordError) &&
        empty($confirmError) &&
        empty($termsError)
    ) {
        $success = "Registration Successful!";
    }

}

?>
