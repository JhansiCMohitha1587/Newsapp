
<?php
session_start();
require "db.php";

// Allow only logged-in admin users
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: login.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Fetch all articles
$result = $conn->query(
    "SELECT * FROM articles ORDER BY created_at DESC"
);

if (!$result) {
    die("Unable to fetch articles: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manage Articles | DAILYNEWS</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #f4f6f9;
    color: #222;
}

header {
    background: #172b4d;
    color: white;
    padding: 22px 6%;
}

main {
    max-width: 1100px;
    margin: 35px auto;
    padding: 0 20px;
}

.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

a.btn {
    background: #0f006d;
    color: white;
    padding: 11px 16px;
    text-decoration: none;
    border-radius: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    margin-top: 22px;
}

th, td {
    text-align: left;
    padding: 13px;
    border-bottom: 1px solid #ddd;
}

th {
    background: #e9edf3;
}

.actions a {
    margin-right: 10px;
    color: #ffffff;
}

.delete-btn {
    background: #0d0062;
    color: white;
    border: none;
    padding: 7px 12px;
    border-radius: 4px;
    cursor: pointer;
}

.empty {
    background: white;
    padding: 25px;
    margin-top: 20px;
}
</style>

</head>

<body>

<header>
    <h1>DAILYNEWS — Admin Panel</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
        |
        <a href="login.php" style="color:white;">Logout</a>
    </p>
</header>

<main>

<div class="top">

    <div>
        <h2>Manage Articles</h2>
        <p>View and manage your news articles.</p>
    </div>

    <a class="btn" href="add-article.php">+ Add Article</a>

</div>

<?php if (isset($_GET["deleted"])): ?>
    <p style="color:green;">Article deleted successfully!</p>
<?php endif; ?>

<?php if (isset($_GET["updated"])): ?>
    <p style="color:green;">Article updated successfully!</p>
<?php endif; ?>

<?php if (isset($_GET["added"])): ?>
    <p style="color:green;">Article added successfully!</p>
<?php endif; ?>


<?php if ($result->num_rows > 0): ?>

<table>

<thead>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Category</th>
    <th>Date</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php while ($article = $result->fetch_assoc()): ?>

<tr>

    <td>
        <?php echo (int)$article["id"]; ?>
    </td>

    <td>
        <?php echo htmlspecialchars($article["title"]); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($article["category"]); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($article["created_at"]); ?>
    </td>

    <td class="actions">

        <a href="edit-article.php?id=<?php echo (int)$article["id"]; ?>">
            Edit
        </a>

        <a href="article.php?id=<?php echo (int)$article["id"]; ?>">
            View
        </a>

        <form method="POST"
              action="delete-article.php"
              style="display:inline;"
              onsubmit="return confirm('Are you sure you want to delete this article?');">

            <input
                type="hidden"
                name="id"
                value="<?php echo (int)$article["id"]; ?>">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <button type="submit" class="delete-btn">
                Delete
            </button>

        </form>

    </td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

<?php else: ?>

<div class="empty">
    No articles yet. Click <b>Add Article</b> to publish your first story.
</div>

<?php endif; ?>

</main>

</body>
</html>
