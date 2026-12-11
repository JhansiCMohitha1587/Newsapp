
<?php
require "db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$category = trim($_GET["name"] ?? "");

// Get all categories from database
$categories = $conn->query(
    "SELECT name FROM categories ORDER BY name"
);

// Get articles belonging to selected category
if ($category !== "") {
    $stmt = $conn->prepare(
        "SELECT id, title, category, content, created_at
         FROM articles
         WHERE category = ?
         ORDER BY created_at DESC"
    );

    $stmt->bind_param("s", $category);
    $stmt->execute();
    $articles = $stmt->get_result();

} else {
    $articles = $conn->query(
        "SELECT id, title, category, content, created_at
         FROM articles
         ORDER BY created_at DESC"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories - DAILYNEWS</title>
</head>

<body style="background-color:white; font-family:Arial;">

<table width="100%" bgcolor="lightgray" cellpadding="10">
    <tr>
        <td><h2>DAILYNEWS</h2></td>
        <td align="right">
            <a href="index.php">Home</a>
            <a href="category.php">Categories</a>
            <a href="search.php">Search</a>
            <a href="login.php">Login</a>
        </td>
    </tr>
</table>

<br>

<h1>News Categories</h1>

<table cellpadding="10">
    <tr>
        <?php while ($cat = $categories->fetch_assoc()): ?>
            <td>
                <a href="category.php?name=<?php echo urlencode($cat["name"]); ?>">
                    <?php echo e($cat["name"]); ?>
                </a>
            </td>
        <?php endwhile; ?>
    </tr>
</table>

<hr>

<h2>
    <?php
    echo $category !== ""
        ? e($category) . " News"
        : "Latest News";
    ?>
</h2>

<?php if ($articles->num_rows > 0): ?>

<table width="100%" border="1" cellpadding="10" cellspacing="0">

    <?php while ($article = $articles->fetch_assoc()): ?>

    <tr>
        <td width="25%" align="center">
            <h3>Image</h3>
        </td>

        <td>
            <p><?php echo e($article["category"]); ?></p>

            <h3><?php echo e($article["title"]); ?></h3>

            <p>
                <?php echo e(substr($article["content"], 0, 150)); ?>...
            </p>

            <small>
                <?php echo date("d M Y", strtotime($article["created_at"])); ?>
            </small>

            <br><br>

            <a href="article.php?id=<?php echo (int)$article["id"]; ?>">
                Read More
            </a>
        </td>
    </tr>

    <?php endwhile; ?>

</table>

<?php else: ?>

<p>No articles found in this category.</p>

<?php endif; ?>

<br><br>

<table width="100%" bgcolor="white" cellpadding="10">
    <tr>
        <td><h3>DAILYNEWS</h3></td>
        <td align="right">2026 DAILYNEWS</td>
    </tr>
</table>

</body>
</html>
