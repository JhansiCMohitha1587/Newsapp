
<?php
require "db.php";

$keyword = trim($_GET['q'] ?? '');
$articles = [];

if ($keyword !== '') {
    $search = "%" . $keyword . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM articles
         WHERE title LIKE ?
         OR content LIKE ?
         OR category LIKE ?
         ORDER BY created_at DESC"
    );

    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }

    $stmt->close();
}

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search News - DAILYNEWS</title>
</head>

<body style="background-color:white; font-family:Arial;">

    <!-- HEADER -->
    <table width="100%" bgcolor="white" cellpadding="10">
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

    <!-- SEARCH FORM -->
    <center>
        <table width="100%" bgcolor="white" cellpadding="20">
            <tr>
                <td align="left">
                    <h1>Search News</h1>
                    <p>Find the latest news, articles and updates.</p>

                    <form action="search.php" method="GET">
                        <input
                            type="text"
                            name="q"
                            placeholder="Enter keywords..."
                            value="<?php echo clean($keyword); ?>"
                            required
                        >

                        <input type="submit" value="Search">
                    </form>
                </td>
            </tr>
        </table>
    </center>

    <br>

    <!-- SEARCH RESULTS -->

         <h2>Search Results</h2>

    <?php if ($keyword !== ''): ?>

        <p>
            Found <?php echo count($articles); ?>
            results for "<?php echo clean($keyword); ?>".
        </p>

        <?php if (count($articles) > 0): ?>

            <?php foreach ($articles as $article): ?>

                <table width="100%" border="1"
                       cellpadding="10" cellspacing="0">

                    <tr>
                        <td width="20%" align="center">
                            <?php if (!empty($article['image'])): ?>
                                <img
                                    src="<?php echo clean($article['image']); ?>"
                                    width="120"
                                    alt="Article image"
                                >
                            <?php else: ?>
                                <h3>Image</h3>
                            <?php endif; ?>
                        </td>

                        <td>
                            <p><?php echo clean($article['category']); ?></p>

                            <h3><?php echo clean($article['title']); ?></h3>

                            <p>
                                <?php echo clean(substr($article['content'], 0, 150)); ?>...
                            </p>

                            <small>
                                <?php echo date(
                                    "d M Y",
                                    strtotime($article['created_at'])
                                ); ?>
                            </small>

                            <br>

                            <a href="article.php?id=<?php echo (int)$article['id']; ?>">
                                Read More
                            </a>
                        </td>
                    </tr>

                </table>

                <br>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No matching articles found.</p>

        <?php endif; ?>

    <?php else: ?>

        <p>Enter a keyword above to search for articles.</p>

    <?php endif; ?>

    <br><br>

    <!-- FOOTER -->
    <table width="100%" bgcolor="white" cellpadding="10">
        <tr>
            <td><h3>DAILYNEWS</h3></td>
            <td align="right">2026 DAILYNEWS</td>
        </tr>
    </table>

</body>
</html>
