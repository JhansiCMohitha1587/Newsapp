
<?php
require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $message = "Registration failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<center>
    <h1>Sign Up</h1>

    <form method="POST" action="">

        <p>
            <input type="text" name="username"
                   placeholder="Username" required>
        </p>

        <p>
            <input type="email" name="email"
                   placeholder="Email" required>
        </p>

        <p>
            <input type="password" name="password"
                   placeholder="Password" required>
        </p>

        <input type="submit" value="Register">

    </form>

    <p><?php echo $message; ?></p>

    <p>Already registered? <a href="login.php">Login</a></p>
</center>

</body>
</html>
