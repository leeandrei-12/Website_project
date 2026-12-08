<?php
// Connect to MySQL database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "discussion";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}



// CREATE - Insert form data if submitted
if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $comment  = mysqli_real_escape_string($conn, $_POST['comment']);

    $sql = "INSERT INTO `comments` (`Username`, `Comment`) VALUES ('$username', '$comment')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: index.html");
        exit();
    } else {
        die(mysqli_error($conn));
    }
}



// UPDATE - Save edited comment if submitted
if (isset($_POST['update'])) {
    $id       = (int) $_POST['id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $comment  = mysqli_real_escape_string($conn, $_POST['comment']);

    $sql = "UPDATE `comments` SET `Username` = '$username', `Comment` = '$comment' WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: databaseforcomm.php");
        exit();
    } else {
        die(mysqli_error($conn));
    }
}




// DELETE - Delete comment if delete link is clicked
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    
    $sql = "DELETE FROM `comments` WHERE id = $delete_id";
    if ($conn->query($sql)) {
        header("Location: databaseforcomm.php");
        exit();
    } else {
        die(mysqli_error($conn));
    }
}




// FETCH ONE RECORD FOR EDITING
$edit_row = null;
if (isset($_GET['updateid'])) {
    $update_id = (int) $_GET['updateid'];
    $edit_res = $conn->query("SELECT * FROM `comments` WHERE id = $update_id");
    if ($edit_res && $edit_res->num_rows > 0) {
        $edit_row = $edit_res->fetch_assoc();
    }
}




// READ - Fetch all comments
$sql_view = "SELECT * FROM `comments`";
$result = $conn->query($sql_view);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Comments</title>
 <style>
  body {
    margin: 0;
    background: transparent;
    color: #f3ead8;
    font-family: 'Segoe UI', Arial, sans-serif;
    font-size: 0.9rem;
  }

  /* Update bar styling: same height, aligned, dark-gold theme */
  form {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 14px;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(217, 155, 56, 0.25);
  }

  form input[type="text"],
  form textarea {
    height: 36px;
    padding: 7px 10px;
    background: rgba(12, 7, 3, 0.9);
    border: 1px solid rgba(217, 155, 56, 0.5);
    color: #f5ebd6;
    font-family: inherit;
    font-size: 0.88rem;
    resize: none;
  }

  form input[type="text"] {
    width: 160px;
  }

  form textarea {
    flex: 1;
  }

  form input[type="text"]:focus,
  form textarea:focus {
    outline: none;
    border-color: #d99b38;
  }

  form button,
  form input[type="submit"] {
    height: 36px;
    padding: 0 14px;
    background-color: #c88728;
    color: #120b05;
    border: 1px solid #c88728;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    white-space: nowrap;
  }

  form button:hover,
  form input[type="submit"]:hover {
    background-color: #df9b36;
  }



  table {
    width: 100%;
    border-collapse: collapse;
  }

  th, td {
    padding: 8px 10px;
    border-right: 1px solid rgba(217, 155, 56, 0.25);
    border-bottom: 1px solid rgba(217, 155, 56, 0.25);
    text-align: left;
    vertical-align: top;
  }

  th {
    color: #d99b38;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 1px;
  }

  a {
    color: #d99b38;
    text-decoration: none;
    font-weight: 600;
    margin-right: 8px;
  }

  a:hover {
    text-decoration: underline;
  }
  .actions-cell {
  white-space: nowrap;
}

.icon-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  margin-right: 6px;
  color: #d99b38;
  border-radius: 4px;
  text-decoration: none;
  transition: color 0.15s ease, background-color 0.15s ease, transform 0.15s ease;
}

.icon-btn svg {
  width: 16px;
  height: 16px;
}

.icon-btn:hover {
  background-color: rgba(217, 155, 56, 0.14);
  transform: translateY(-1px);
  text-decoration: none;
}

.icon-edit:hover {
  color: #f5ebd6;
}

.icon-delete:hover {
  color: #e06c53;
}
</style>

</head>
<body>
    <?php if ($edit_row) { ?>
        <div class="edit-box">
            <form method="post" action="databaseforcomm.php">
                <input type="hidden" name="id" value="<?php echo $edit_row['id']; ?>">
                <input type="text" name="username" value="<?php echo htmlspecialchars($edit_row['Username']); ?>" required>
                <textarea name="comment" rows="2" required><?php echo htmlspecialchars($edit_row['Comment']); ?></textarea>
                <button type="submit" name="update">Save Update</button>
                <a href="databaseforcomm.php">Cancel</a>
            </form>
        </div>
    <?php } ?>

    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Comment</th>
                <th>Actions</th>
            </tr>
        </thead>
      <?php
if ($result && $result->num_rows > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $id = (int) $row['id'];
        $safeUser = htmlspecialchars($row['Username'], ENT_QUOTES, 'UTF-8');
        $safeComment = htmlspecialchars($row['Comment'], ENT_QUOTES, 'UTF-8');

        echo "<tr>
            <td>{$safeUser}</td>
            <td>{$safeComment}</td>
            <td class='actions-cell'>
                <a href='?updateid={$id}' class='icon-btn icon-edit' title='Edit' aria-label='Edit'>
                    <svg viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'>
                        <path d='M12 20h9'></path>
                        <path d='M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z'></path>
                    </svg>
                </a>
                <a href='?delete={$id}' class='icon-btn icon-delete' title='Delete' aria-label='Delete' onclick=\"return confirm('Are you sure you want to delete this comment?');\">
                    <svg viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'>
                        <polyline points='3 6 5 6 21 6'></polyline>
                        <path d='M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6'></path>
                        <path d='M10 11v6'></path>
                        <path d='M14 11v6'></path>
                        <path d='M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2'></path>
                    </svg>
                </a>
            </td>
        </tr>";
    }
}
?>
        </tbody>
    </table>
</body>
</html>