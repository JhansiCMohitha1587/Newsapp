
<?php
require "db.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid article ID. Please return to the homepage.");
}

$stmt = $conn->prepare(
    "SELECT id, title, category, image, content, created_at
     FROM articles WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$article = $stmt->get_result()->fetch_assoc();

if (!$article) {
    die("Article not found.");
}

$relatedStmt = $conn->prepare(
    "SELECT id, title, category, content, created_at
     FROM articles
     WHERE category = ? AND id != ?
     ORDER BY created_at DESC
     LIMIT 3"
);
$relatedStmt->bind_param("si", $article["category"], $id);
$relatedStmt->execute();
$related = $relatedStmt->get_result();

$date = date("d M Y", strtotime($article["created_at"]));
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo e($article["title"]); ?> - DAILYNEWS</title>
</head>

<body style="background-color:white; font-family:Arial;">

<table width="100%" bgcolor="lightgray" cellpadding="10">
    <tr>
        <td><h2>DAILYNEWS</h2></td>
        <td align="right">
            <a href="index.php">Home</a>
            <a href="category.php?name=<?php echo urlencode($article["category"]); ?>">Categories</a>
            <a href="search.php">Search</a>
            <a href="login.php">Login</a>
        </td>
    </tr>
</table>

<p>
    <a href="index.php">Home</a> &gt;
    <a href="category.php?name=<?php echo urlencode($article["category"]); ?>">
        <?php echo e($article["category"]); ?>
    </a> &gt;
    <?php echo e($article["title"]); ?>
</p>

<p><?php echo e($article["category"]); ?></p>

<h1><?php echo e($article["title"]); ?></h1>

<p><?php echo e($date); ?> | By Admin</p>

<table width="100%" bgcolor="lightgray" cellpadding="40">
    <tr>
        <td align="center">
            <?php if (!empty($article["image"])): ?>
                <img src="<?php echo e($article["image"]); ?>"
                     alt="<?php echo e($article["title"]); ?>"
                     style="max-width:100%; max-height:350px;">
            <?php else: ?>
                <h2>Article Image</h2>
            <?php endif; ?>
        </td>
    </tr>
</table>

<br>

<table width="75%" cellpadding="5">
    <tr>
        <td>
            <p><?php echo nl2br(e($article["content"])); ?></p>
        </td>
    </tr>
</table>

<hr>

<h2>Related Articles</h2>

<table width="100%" border="1" cellpadding="10" cellspacing="0">
    <tr>
        <?php if ($related->num_rows > 0): ?>
            <?php while ($item = $related->fetch_assoc()): ?>
                <td width="33%" valign="top">
                    <center><h3>Image</h3></center>
                    <p><?php echo e($item["category"]); ?></p>
                    <h3><?php echo e($item["title"]); ?></h3>
                    <p><?php echo e(substr($item["content"], 0, 100)); ?>...</p>
                    <small>
                        <?php echo date("d M Y", strtotime($item["created_at"])); ?>
                    </small>
                    <br>
                    <a href="article.php?id=<?php echo (int)$item["id"]; ?>">
                        Read More
                    </a>
                </td>
            <?php endwhile; ?>
        <?php else: ?>
            <td>No related articles available.</td>
        <?php endif; ?>
    </tr>
</table>

<br><br>

<table width="100%" bgcolor="white" cellpadding="10">
    <tr>
        <td><h3>DAILYNEWS</h3></td>
        <td align="right">2026 DAILYNEWS</td>
    </tr>
</table>

</body>
</html>
