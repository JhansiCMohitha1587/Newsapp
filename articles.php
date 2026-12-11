
<?php
session_start();
require "db.php";

// Fetch all articles from the database
$sql = "SELECT * FROM articles ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Articles - DAILYNEWS</title>
</head>

<body style="background-color:white; font-family:Arial;">

    <table width="100%" bgcolor="white" cellpadding="10">
        <tr>
            <td><h2>DAILYNEWS</h2></td>
            <td align="right">
                <a href="index.php">Home</a>
                <a href="category.php">Categories</a>
                <a href="search.php">Search</a>

                <?php if (isset($_SESSION["user_id"])): ?>
                    Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <br>

    <h1>All News Articles</h1>
    <p>Explore the latest news and updates from DAILYNEWS.</p>

    <hr>

    <?php if ($result && $result->num_rows > 0): ?>

        <table width="100%" border="1" cellpadding="12" cellspacing="0">

            <?php while ($article = $result->fetch_assoc()): ?>

                <tr>
                    <td width="25%" align="center" valign="middle">
                        <?php if (!empty($article["image"])): ?>
                            <img
                                src="<?php echo htmlspecialchars($article["image"]); ?>"
                                alt="Article Image"
                                width="180"
                                height="120"
                                style="object-fit:cover;">
                        <?php else: ?>
                            <p>Image unavailable</p>
                        <?php endif; ?>
                    </td>

                    <td valign="top">
                        <p>
                            <b><?php echo htmlspecialchars($article["category"]); ?></b>
                        </p>

                        <h2>
                            <?php echo htmlspecialchars($article["title"]); ?>
                        </h2>

                        <p>
                            <?php
                            $preview = substr(strip_tags($article["content"]), 0, 180);
                            echo htmlspecialchars($preview);
                            ?>...
                        </p>

                        <small>
                            <?php echo htmlspecialchars($article["created_at"]); ?>
                        </small>

                        <p>
                            <a href="article.php?id=<?php echo (int)$article["id"]; ?>">
                                Read More
                            </a>
                        </p>
                    </td>
                </tr>

            <?php endwhile; ?>

        </table>

    <?php else: ?>

        <p>No articles available at the moment.</p>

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
