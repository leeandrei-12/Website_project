
<?php
require_once "db.php";

/* =====================================
   ADD COMMENT
===================================== */

if (isset($_POST["submit"])) {
    $username = trim($_POST["username"] ?? "");
    $comment = trim($_POST["comment"] ?? "");

    if ($username !== "" && $comment !== "") {
        $stmt = $conn->prepare(
            "INSERT INTO comments (Username, Comment) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $username, $comment);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: discussion.php");
    exit();
}

/* =====================================
   UPDATE COMMENT
===================================== */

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
        $stmt->close();
    }

    header("Location: discussion.php");
    exit();
}

/* =====================================
   DELETE COMMENT
===================================== */

if (isset($_POST["delete"])) {
    $id = (int)($_POST["id"] ?? 0);

    if ($id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM comments WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: discussion.php");
    exit();
}

/* =====================================
   FETCH COMMENT FOR EDITING
===================================== */

$edit_row = null;

if (isset($_GET["updateid"])) {
    $id = (int)$_GET["updateid"];

    if ($id > 0) {
        $stmt = $conn->prepare(
            "SELECT * FROM comments WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $edit_result = $stmt->get_result();

        if ($edit_result->num_rows > 0) {
            $edit_row = $edit_result->fetch_assoc();
        }

        $stmt->close();
    }
}

/* =====================================
   FETCH ALL COMMENTS
===================================== */

$result = $conn->query(
    "SELECT * FROM comments ORDER BY id DESC"
);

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
    <link rel="stylesheet" href="navbar.css">
</head>

<body class="background">

    <!-- NAVIGATION BAR -->
            <nav class="navbar">

            <div class="logo">
                ᜎᜇᜓ ᜅ᜔ ᜎᜑᜒ
            </div>

            <ul class="nav-links">
                <li><a href="Homepage.html">HOME</a></li>
                <li><a href="about.html">ABOUT</a></li>
                <li><a href="menu.html">MAIN MENU</a></li>
                <li><a href="admin_login.php">ADMIN</a></li>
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

                <button
                    type="submit"
                    name="update"
                    class="button-gold"
                >
                    Save Changes
                </button>

                <a href="discussion.php" class="cancel-edit">
                    Cancel Editing
                </a>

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

                <button
                    type="submit"
                    name="submit"
                    class="button-gold"
                >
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

            <div class="comments-container">

                <?php if ($result->num_rows > 0) { ?>

                    <?php while ($row = $result->fetch_assoc()) { ?>

                        <article class="comment-card">

                            <h3 class="comment-username">
                                <?php echo htmlspecialchars($row["Username"]); ?>
                            </h3>

                            <p class="comment-text">
                                <?php echo nl2br(htmlspecialchars($row["Comment"])); ?>
                            </p>

                            <!-- ACTION ICONS -->
                            <div class="comment-actions">

                                <!-- EDIT ICON -->
                                <a
                                    href="discussion.php?updateid=<?php echo (int)$row["id"]; ?>"
                                    class="icon-btn icon-edit"
                                    title="Edit comment"
                                    aria-label="Edit comment"
                                >
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                    </svg>
                                </a>

                                <!-- DELETE ICON -->
                                <form
                                    method="POST"
                                    action="discussion.php"
                                    onsubmit="return confirm('Delete this comment?');"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo (int)$row["id"]; ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="delete"
                                        class="icon-btn icon-delete"
                                        title="Delete comment"
                                        aria-label="Delete comment"
                                    >
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M3 6h18"></path>
                                            <path d="M8 6V4h8v2"></path>
                                            <path d="m19 6-1 14H6L5 6"></path>
                                            <path d="M10 11v5M14 11v5"></path>
                                        </svg>
                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php } ?>

                <?php } else { ?>

                    <p class="no-comments">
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
