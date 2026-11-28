
<?php

include "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    // Check empty fields
    if ($name == "" || $email == "" || $password == "") {

        $message = "All fields are required!";

    }
    // Name validation
    elseif (strlen($name) < 2) {

        $message = "Name must be at least 2 characters!";

    }
    // Password validation
    elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters!";

    }
    // Role validation
    elseif (!in_array($role, ["seeker", "employer"], true)) {

        $message = "Invalid user role!";

    }
    // Email validation
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address!";

    }
    else {

        // Check duplicate email
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "Email already registered!";

        } else {

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert user
            $stmt = $conn->prepare(
                "INSERT INTO users
                (name, email, password, role)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $name,
                $email,
                $hashed_password,
                $role
            );

            if ($stmt->execute()) {

                $message = "Registration successful! You can now login.";

            } else {

                $message = "Registration failed!";

            }

            $stmt->close();

        }

        $check->close();

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Job Portal - Registration</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="nav">

    <a href="index.php">Home</a>
    <a href="jobs.php">Jobs</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>

</div>

<div class="form-container">

    <h2>Job Portal Registration</h2>

    <?php if ($message != "") { ?>

        <p>
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>

    <form method="POST">

        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required minlength="6">

        <label>Register As:</label>

        <select name="role" required>
            <option value="seeker">Job Seeker</option>
            <option value="employer">Employer</option>
        </select>

        <button type="submit">
            Register
        </button>

    </form>

    <br>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>

</html>
