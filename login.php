
<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = trim($_POST["login"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id, name, email, password, role
         FROM users
         WHERE email = ? OR name = ?
         LIMIT 1"
    );

    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];
            $_SESSION["user_role"] = $user["role"];

            if ($user["role"] === "admin") {
                header("Location: admin-articles.php");
            } else {
                header("Location: index.php");
            }

            exit();

        } else {
            $error = "Incorrect password. Please try again.";
        }

    } else {
        $error = "Account not found. Check your email or username.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - DAILYNEWS</title>
</head>

<body style="background-color:white; font-family:Arial;">

<table width="100%" bgcolor="white">
    <tr>
        <td><h2>DAILYNEWS</h2></td>
        <td align="right">
            <a href="index.php">Home</a> |
            <a href="category.php">Categories</a> |
            <a href="search.php">Search</a> |
            <a href="login.php">Login</a>
        </td>
    </tr>
</table>

<br><br><br>

<center>
    <table border="1" cellpadding="20" cellspacing="0">
        <tr>
            <td>
                <center>
                    <h2>Welcome Back</h2>
                    Log in to your account to manage articles
                    <br>and access admin features.
                </center>

                <br>

                <?php if ($error !== ""): ?>
                    <p style="color:red;">
                        <?php echo htmlspecialchars($error); ?>
                    </p>
                <?php endif; ?>

                <form action="login.php" method="POST">

                    Email or Username
                    <br>
                    <input
                        type="text"
                        name="login"
                        placeholder="Email or Username"
                        required
                    >

                    <br><br>

                    Password
                    <br>
                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                    >

                    <br><br>

                    <center>
                        <input type="submit" value="Login">
                    </center>

                </form>

                <center>
                    <p>Don't have an account?
                    <a href="register.php">Sign Up</a><p>
                </center>

            </td>
        </tr>
    </table>
</center>

<br><br><br>

<table width="100%" bgcolor="white" cellpadding="10">
    <tr>
        <td><h3>DAILYNEWS</h3></td>
        <td align="right">2026 DAILYNEWS</td>
    </tr>
</table>

</body>
</html>
