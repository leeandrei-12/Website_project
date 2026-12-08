
<?php
require_once "db.php";

// POST - Add a comment
if (isset($_POST["submit"])) {
    $username = trim($_POST["username"] ?? "");
    $comment = trim($_POST["comment"] ?? "");

    if ($username !== "" && $comment !== "") {
        $stmt = $conn->prepare(
            "INSERT INTO comments (Username, Comment) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $username, $comment);
        $stmt->execute();
    }

    header("Location: discussion.php");
    exit();
}

// UPDATE - Edit a comment
if (isset($_POST["update"])) {
    $id = (int)($_POST["id"] ?? 0);
    $username = trim($_POST["username"] ?? "");
    $comment = trim($_POST["comment"] ?? "");

    if ($id > 0 && $username !== "" && $comment !== "") {
        $stmt = $conn->prepare(
            "UPDATE comments SET Username = ?, Comment = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $username, $comment, $id);
        $stmt->execute();
    }

    header("Location: discussion.php");
    exit();
}

// DELETE - Delete a comment
if (isset($_POST["delete"])) {
    $id = (int)($_POST["id"] ?? 0);

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: discussion.php");
    exit();
}

// FETCH COMMENT FOR EDITING
$edit_row = null;

if (isset($_GET["updateid"])) {
    $id = (int)$_GET["updateid"];

    $stmt = $conn->prepare("SELECT * FROM comments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit_result = $stmt->get_result();

    if ($edit_result->num_rows > 0) {
        $edit_row = $edit_result->fetch_assoc();
    }
}

// FETCH ALL COMMENTS
$result = $conn->query("SELECT * FROM comments ORDER BY id DESC");

if (!$result) {
    die("Database error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Discussion Board | LARO NG LAHI</title>

    <link rel="stylesheet" href="discussion.css">
</head>

<body class="background">

    <!-- NAVIGATION BAR -->
    <nav class="navbar">
        <a href="Homepage.html" class="brand">LARO NG LAHI</a>

        <ul class="nav-links">
            <li><a href="Homepage.html">Home</a></li>
            <li><a href="About.html">About</a></li>
            <li><a href="GamePanel.php">Games</a></li>
            <li><a href="discussion.php">Discussion Board</a></li>
        </ul>
    </nav>

    <!-- HEADER -->
    <header class="board-header">
        <p class="eyebrow">Share • Connect • Remember</p>

        <h1>Discussion <span>Board</span></h1>
    </header>

    <!-- COMMENT FORM -->
    <section class="comment-form-card">

        <?php if ($edit_row) { ?>

            <h2 class="panel-title">Edit Your Comment</h2>

            <form method="POST" action="discussion.php">

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo (int)$edit_row["id"]; ?>"
                >

                <input
                    type="text"
                    name="username"
                    placeholder="Your username"
                    value="<?php echo htmlspecialchars($edit_row["Username"]); ?>"
                    maxlength="100"
                    required
                >

                <textarea
                    name="comment"
                    placeholder="Write your comment..."
                    rows="4"
                    required
                ><?php echo htmlspecialchars($edit_row["Comment"]); ?></textarea>

                <button type="submit" name="update" class="button-gold">
                    Save Changes
                </button>

                <br><br>

                <a href="discussion.php">Cancel Editing</a>

            </form>

        <?php } else { ?>

            <h2 class="panel-title">Share Your Thoughts</h2>

            <form method="POST" action="discussion.php">

                <input
                    type="text"
                    name="username"
                    placeholder="Enter your username"
                    maxlength="100"
                    required
                >

                <textarea
                    name="comment"
                    placeholder="Share your thoughts about Filipino traditional games..."
                    rows="4"
                    required
                ></textarea>

                <button type="submit" name="submit" class="button-gold">
                    Post Comment
                </button>

            </form>

        <?php } ?>

    </section>

    <!-- BOARD CONTENT -->
    <main class="board-columns">

        <!-- COMMENTS PANEL -->
        <section class="panel-box">

            <h2 class="panel-title">Community Discussions</h2>

            <div style="overflow-y: auto; flex: 1;">

                <?php if ($result->num_rows > 0) { ?>

                    <?php while ($row = $result->fetch_assoc()) { ?>

                        <article style="
                            padding: 14px;
                            margin-bottom: 14px;
                            background: rgba(12, 7, 3, 0.7);
                            border: 1px solid rgba(217, 155, 56, 0.25);
                        ">

                            <h3 style="color: #d99b38; margin-bottom: 8px;">
                                <?php echo htmlspecialchars($row["Username"]); ?>
                            </h3>

                            <p style="
                                color: #e6dcc8;
                                line-height: 1.6;
                                overflow-wrap: anywhere;
                            ">
                                <?php echo nl2br(htmlspecialchars($row["Comment"])); ?>
                            </p>

                            <div style="margin-top: 12px; display: flex; gap: 12px;">

                                <a href="?updateid=<?php echo (int)$row["id"]; ?>">
                                    Edit
                                </a>

                                <form method="POST"
                                    action="databaseforcomm.php"
                                    onsubmit="return confirm('Delete this comment?');"
                                    style="margin: 0;">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo (int)$row["id"]; ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="delete"
                                        style="
                                            background: none;
                                            border: none;
                                            color: #d99b38;
                                            cursor: pointer;
                                            font: inherit;
                                            font-weight: 600;
                                        "
                                    >
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php } ?>

                <?php } else { ?>

                    <p style="color: #9e8f75; text-align: center;">
                        No comments yet. Be the first to share your thoughts!
                    </p>

                <?php } ?>

            </div>

        </section>

        <!-- GUIDELINES PANEL -->
        <aside class="panel-box">

            <h2 class="panel-title">Community Guidelines</h2>

            <ul class="guidelines-list">
                <li>Respect everyone's opinions and experiences.</li>
                <li>Keep discussions friendly and meaningful.</li>
                <li>Share your knowledge about Filipino traditional games.</li>
                <li>Avoid offensive or inappropriate language.</li>
                <li>Help preserve the spirit of Laro ng Lahi!</li>
            </ul>

        </aside>

    </main>

</body>
</html>
