
<?php
session_start();
require "db.php";

// Only admin can add articles
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $image = trim($_POST["image"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "" || $category === "" || $content === "") {

        $message = "Please fill in the title, category, and content.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO articles (title, category, image, content)
             VALUES (?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("ssss", $title, $category, $image, $content);

            if ($stmt->execute()) {
                $stmt->close();

                header("Location: admin-articles.php?added=1");
                exit();

            } else {
                $message = "Unable to save article. Please try again.";
            }

            $stmt->close();

        } else {
            $message = "Database error: Unable to prepare the query.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Article | DAILYNEWS</title>

<style>
body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;color:#222}
header{background:#172b4d;color:white;padding:22px 6%}
main{max-width:720px;margin:35px auto;padding:28px;background:white;border-radius:10px}
label{display:block;margin-top:18px;font-weight:bold}
input,select,textarea{box-sizing:border-box;width:100%;padding:12px;margin-top:8px;border:1px solid #ccc;border-radius:5px;font:inherit}
textarea{min-height:180px;resize:vertical}
button{margin-top:22px;padding:12px 20px;background:#e63946;color:white;border:0;border-radius:5px;cursor:pointer;font-size:16px}
.back{color:#165dba;text-decoration:none}
.error{color:#b42318}
</style>

</head>

<body>

<header>
    <h1>DAILYNEWS — Admin Panel</h1>
</header>

<main>

<a class="back" href="admin-articles.php">← Back to Articles</a>

<h2>Add a News Article</h2>

<?php if ($message !== ""): ?>
<p class="error">
    <?php echo htmlspecialchars($message); ?>
</p>
<?php endif; ?>

<form method="POST" action="add-article.php">

    <label for="title">Article Title *</label>
    <input id="title" name="title" required maxlength="255">

    <label for="category">Category *</label>

    <select id="category" name="category" required>
        <option value="">Select a category</option>
        <option>World</option>
        <option>Politics</option>
        <option>Technology</option>
        <option>Business</option>
        <option>Sports</option>
        <option>Entertainment</option>
        <option>Health</option>
        <option>Education</option>
    </select>

    <label for="image">Image URL or image path</label>
    <input id="image" name="image" placeholder="images/news.jpg">

    <label for="content">Article Content *</label>
    <textarea id="content" name="content" required></textarea>

    <button type="submit">Save Article</button>

</form>

</main>

</body>
</html>
