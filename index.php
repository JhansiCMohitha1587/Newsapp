
<?php
require "db.php";

$result = $conn->query(
    "SELECT * FROM articles ORDER BY created_at DESC"
);
$articles = $result->fetch_all(MYSQLI_ASSOC);
?>

<html>
<head>
    <title>Home - DAILYNEWS</title>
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

<table width="100%" bgcolor="white" cellpadding="25">
    <tr>
        <td>
            <?php if (!empty($articles)): ?>
                <h1><?= htmlspecialchars($articles[0]['title']) ?></h1>

                <p>
                    <?= htmlspecialchars(
                        substr($articles[0]['content'], 0, 180)
                    ) ?>...
                </p>

                <p>
                    <?= htmlspecialchars($articles[0]['created_at']) ?>
                    |
                    <?= htmlspecialchars($articles[0]['category']) ?>
                </p>

                <a href="article.php?id=<?= (int)$articles[0]['id'] ?>">
                    Read More
                </a>
            <?php else: ?>
                <h1>The Future of AI: What You Need to Know</h1>
                <p>Artificial intelligence is changing the way we live, work and learn. Here's what's next.</p>
                <p>16 Oct 2026 | Technology</p>
                <a href="article.php">Read More</a>
            <?php endif; ?>
        </td>
    </tr>
</table>

<br>

<h2>Latest News</h2>
<a href="articles.php">View All Articles</a>

<br><br>

<table width="100%" border="1" cellpadding="10" cellspacing="0">
    <tr>
        <?php if (!empty($articles)): ?>
            <?php foreach (array_slice($articles, 0, 4) as $article): ?>
                <td width="25%" valign="top">
                    <center>
                        <?php if (!empty($article['image'])): ?>
                            <img
                                src="<?= htmlspecialchars($article['image']) ?>"
                                alt="News image"
                                width="100%"
                            >
                        <?php else: ?>
                            <h4>Image</h4>
                        <?php endif; ?>

                        <h3><?= htmlspecialchars($article['category']) ?></h3>
                    </center>

                    <h4><?= htmlspecialchars($article['title']) ?></h4>

                    <p>
                        <?= htmlspecialchars(
                            substr($article['content'], 0, 120)
                        ) ?>...
                    </p>

                    <small><?= htmlspecialchars($article['created_at']) ?></small>

                    <p>
                        <a href="article.php?id=<?= (int)$article['id'] ?>">
                            Read More
                        </a>
                    </p>
                </td>
            <?php endforeach; ?>
        <?php else: ?>
            <td colspan="4">No news articles yet.</td>
        <?php endif; ?>
    </tr>
</table>

<br><br>

<table width="100%" bgcolor="lightgray" cellpadding="10">
    <tr>
        <td><h3>DAILYNEWS</h3></td>
        <td align="right">2026 DAILYNEWS</td>
    </tr>
</table>

</body>
</html>
