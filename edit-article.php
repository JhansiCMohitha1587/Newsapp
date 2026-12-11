
<?php
session_start();
require "db.php";

// Allow only logged-in admins
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: login.php");
    exit();
}

// Get article ID
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id <= 0) {
    die("Invalid article ID.");
}

$message = "";

// Fetch existing article
$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

if (!$article) {
    die("Article not found.");
}

// Update article when form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $image = trim($_POST["image"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "" || $category === "" || $content === "") {
        $message = "Please fill in all required fields.";
        
        $article["title"] = $title;
        $article["category"] = $category;
        $article["image"] = $image;
        $article["content"] = $content;
    } else {
        $update = $conn->prepare(
            "UPDATE articles SET title=?, category=?, image=?, content=? WHERE id=?"
        );

        $update->bind_param(
            "ssssi",
            $title,
            $category,
            $image,
            $content,
            $id
        );

        if ($update->execute()) {
            header("Location: admin-articles.php?updated=1");
            exit();
        } else {
            $message = "Unable to update article.";
        }
    }
}

$categories = [
    "World",
    "Politics",
    "Technology",
    "Business",
    "Sports",
    "Entertainment",
    "Health",
    "Education",
    "Innovation"
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Article - DAILYNEWS</title>
</head>

<body style="background-color:white; font-family:Arial;">

<table width="100%" bgcolor="white" cellpadding="10">
    <tr>
        <td><h2>DAILYNEWS</h2></td>
        <td align="right">
            <a href="index.php">Home</a>
            <a href="category.php">Categories</a>
            <a href="search.php">Search</a>
            <a href="logout.php">Logout</a>
        </td>
    </tr>
</table>

<br>

<h1>Edit Article</h1>
<p>Update the details of your news article.</p>

<p style="color:red;">
    <?php echo htmlspecialchars($message); ?>
</p>

<form method="POST" action="edit-article.php?id=<?php echo $id; ?>">

    <table cellpadding="8">

        <tr>
            <td>Title *</td>
            <td>
                <input
                    type="text"
                    name="title"
                    value="<?php echo htmlspecialchars($article["title"]); ?>"
                    placeholder="Enter article title"
                    required
                    style="width:350px;">
            </td>
        </tr>

        <tr>
            <td>Category *</td>
            <td>
                <select name="category" required>
                    <option value="">Select category</option>

                    <?php foreach ($categories as $cat): ?>
                        <option
                            value="<?php echo htmlspecialchars($cat); ?>"
                            <?php echo ($article["category"] === $cat) ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>

                    <?php if (!in_array($article["category"], $categories)): ?>
                        <option
                            value="<?php echo htmlspecialchars($article["category"]); ?>"
                            selected>
                            <?php echo htmlspecialchars($article["category"]); ?>
                        </option>
                    <?php endif; ?>

                </select>
            </td>
        </tr>

        <tr>
            <td>Image URL or path</td>
            <td>
                <input
                    type="text"
                    name="image"
                    value="<?php echo htmlspecialchars($article["image"] ?? ""); ?>"
                    placeholder="images/news.jpg"
                    style="width:350px;">
            </td>
        </tr>

        <tr>
            <td valign="top">Content *</td>
            <td>
                <textarea
                    name="content"
                    rows="8"
                    cols="55"
                    placeholder="Write article content..."
                    required><?php echo htmlspecialchars($article["content"]); ?></textarea>
            </td>
        </tr>

        <tr>
            <td></td>
            <td>
                <input type="submit" value="Update Article">
                <a href="admin-articles.php">
                    <button type="button">Cancel</button>
                </a>
            </td>
        </tr>

    </table>

</form>

<br><br>

<table width="100%" bgcolor="white" cellpadding="10">
    <tr>
        <td><h3>DAILYNEWS</h3></td>
        <td align="right">2026 DAILYNEWS</td>
    </tr>
</table>

</body>
</html>
