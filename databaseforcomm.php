
<?php
require_once "db.php";

/* =====================================
   ADD COMMENT
===================================== */

if (isset($_POST['submit'])) {

    $username = trim($_POST['username']);
    $comment = trim($_POST['comment']);

    if ($username !== "" && $comment !== "") {

        $stmt = $conn->prepare(
            "INSERT INTO comments (Username, Comment) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $username, $comment);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: discussion.html");
    exit;
}

/* =====================================
   UPDATE COMMENT
===================================== */

if (isset($_POST['update'])) {

    $id = (int)$_POST['id'];
    $username = trim($_POST['username']);
    $comment = trim($_POST['comment']);

    if ($id > 0 && $username !== "" && $comment !== "") {

        $stmt = $conn->prepare(
            "UPDATE comments SET Username = ?, Comment = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $username, $comment, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: databaseforcomm.php");
    exit;
}

/* =====================================
   DELETE COMMENT
===================================== */

if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    if ($id > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM comments WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: databaseforcomm.php");
    exit;
}

/* =====================================
   GET COMMENT FOR EDITING
===================================== */

$edit_row = null;

if (isset($_GET['updateid'])) {

    $id = (int)$_GET['updateid'];

    $stmt = $conn->prepare(
        "SELECT * FROM comments WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit_row = $stmt->get_result()->fetch_assoc();

    $stmt->close();
}

/* =====================================
   RETRIEVE ALL COMMENTS
===================================== */

$sql_view = "SELECT * FROM comments ORDER BY id DESC";
$result = $conn->query($sql_view);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Community Comments</title>

    <link rel="stylesheet" href="style.css?v=3">

    <style>
        body {
            margin: 0;
            padding: 5px;

            background: transparent;
            color: var(--cream);

            font-family: 'Poppins', Arial, sans-serif;
            font-size: 0.85rem;
        }

        /* EDIT FORM */

        .edit-box {
            margin-bottom: 15px;
            padding: 12px;

            background: rgba(50, 21, 8, 0.95);
            border: 1px solid var(--antique-gold);
            border-radius: 6px;
        }

        .edit-box form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .edit-box input,
        .edit-box textarea {
            min-width: 0;
            width: 100%;
            height: 36px;
            padding: 7px 10px;

            background: rgba(18, 11, 5, 0.95);
            border: 1px solid var(--antique-gold);
            border-radius: 4px;

            color: var(--cream);
            font-family: inherit;
            resize: vertical;
        }

        .edit-box button {
            padding: 9px 12px;

            background: var(--fiesta-red);
            border: 1px solid var(--sunshine);
            color: var(--cream);

            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .edit-box a {
            color: var(--sunshine);
            text-decoration: none;
            white-space: nowrap;
        }

        /* COMMENTS TABLE */

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th, td {
            padding: 10px;
            border-right: 1px solid rgba(217, 155, 56, 0.25);
            border-bottom: 1px solid rgba(217, 155, 56, 0.25);

            text-align: left;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        th {
            color: var(--sunshine);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        th:first-child,
        td:first-child {
            width: 22%;
        }

        th:last-child,
        td:last-child {
            width: 75px;
        }

        /* ACTION ICONS */

        .actions-cell {
            white-space: nowrap;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 28px;
            height: 28px;
            margin-right: 4px;

            color: var(--antique-gold);
            border-radius: 4px;
            text-decoration: none;

            transition: 0.15s ease;
        }

        .icon-btn svg {
            width: 16px;
            height: 16px;
        }

        .icon-btn:hover {
            background: rgba(217, 155, 56, 0.14);
            transform: translateY(-1px);
        }

        .icon-edit:hover {
            color: var(--cream);
        }

        .icon-delete:hover {
            color: var(--fiesta-red);
        }

        @media (max-width: 500px) {
            .edit-box form {
                flex-wrap: wrap;
            }
        }
    </style>

</head>

<body>

    <!-- =====================================
         EDIT COMMENT FORM
    ====================================== -->

    <?php if (!empty($edit_row)) { ?>

        <div class="edit-box">

            <form method="POST" action="databaseforcomm.php">

                <input type="hidden" name="id"
                    value="<?php echo (int)$edit_row['id']; ?>">

                <input type="text" name="username"
                    value="<?php echo htmlspecialchars($edit_row['Username']); ?>"
                    required>

                <textarea name="comment" rows="2" required><?php
                    echo htmlspecialchars($edit_row['Comment']);
                ?></textarea>

                <button type="submit" name="update">
                    Save
                </button>

                <a href="databaseforcomm.php">
                    Cancel
                </a>

            </form>

        </div>

    <?php } ?>


    <!-- =====================================
         COMMENTS TABLE
    ====================================== -->

    <table>

        <thead>
            <tr>
                <th>Username</th>
                <th>Comment</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) {

                    $id = (int)$row['id'];

                    $safeUser = htmlspecialchars($row['Username']);
                    $safeComment = htmlspecialchars($row['Comment']);

                ?>

                    <tr>

                        <td><?php echo $safeUser; ?></td>

                        <td><?php echo $safeComment; ?></td>

                        <td class="actions-cell">

                            <!-- EDIT ICON -->

                            <a href="?updateid=<?php echo $id; ?>"
                               class="icon-btn icon-edit"
                               title="Edit"
                               aria-label="Edit">

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>

                                </svg>

                            </a>


                            <!-- DELETE ICON -->

                            <a href="?delete=<?php echo $id; ?>"
                               class="icon-btn icon-delete"
                               title="Delete"
                               aria-label="Delete"
                               onclick="return confirm('Are you sure you want to delete this comment?');">

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                    <path d="M10 11v6"></path>
                                    <path d="M14 11v6"></path>
                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>

                                </svg>

                            </a>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="3" style="text-align:center;">
                        No comments available.
                    </td>
                </tr>

            <?php } ?>

        </tbody>

    </table>

</body>
</html>
