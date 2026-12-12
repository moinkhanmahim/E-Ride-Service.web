
<?php
//global variable
$username = "";
$category = "";

$usernameError = "";
$passwordError = "";
$categoryError = "";

$success = "";
//super global
if (isset($_POST['name'])) {

    // Username Validation
    if (empty($_POST["username"])) {

        $usernameError = "Username or Email is required";

    } else {

        $username = trim($_POST["username"]);

        if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $usernameError = "Enter a valid email address";
        }
    }


    // Password Validation
    if (empty($_POST["password"])) {

        $passwordError = "Password is required";

    } else {

        $password = $_POST["password"];

        if (strlen($password) < 6) {
            $passwordError = "Password must be at least 6 characters";
        }
    }


    // Category Validation
    if (empty($_POST["category"])) {

        $categoryError = "Please select a category";

    } else {

        $category = $_POST["category"];
    }


    // global variable
    if ($usernameError == "" &&
        $passwordError == "" &&
        $categoryError == "") {

        $success = "All validation completed successfully!";

    }

}
?>
