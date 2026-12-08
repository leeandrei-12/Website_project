
<?php
// Check if admin is logged in
require "admin_auth.php";

// Connect to database
require "db.php";

// Retrieve all games
$result = $conn->query("SELECT * FROM games ORDER BY id ASC");

if (!$result) {
    die("Database error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Games | Project LaNL</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="manage_games.css">
</head>

<body>

<div class="admin-container">

    <h1>Manage Games</h1>
    <p>Edit or delete existing Laro ng Lahi games.</p>

    <!-- Success message after deletion -->
    <?php if (isset($_GET["deleted"])): ?>
        <p class="success-message">
            Game successfully deleted!
        </p>
    <?php endif; ?>

    <!-- Error message -->
    <?php if (isset($_GET["error"])): ?>
        <p class="error-message">
            Unable to delete the selected game.
        </p>
    <?php endif; ?>

    <!-- Back to Dashboard -->
    <a href="admin_dashboard.php" class="back-button">
        Back to Dashboard
    </a>

    <!-- Games Table -->
    <table class="games-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Game Name</th>
                <th>Players</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($game = $result->fetch_assoc()): ?>

                <tr>

                    <td>
                        <?= (int)$game["id"] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($game["game_name"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($game["players"] ?? "") ?>
                    </td>

                    <td class="action-buttons">

                        <!-- Edit Game -->
                        <a class="edit-button"
                           href="edit_game.php?id=<?= (int)$game["id"] ?>">
                            EDIT
                        </a>

                        <!-- Delete Game -->
                        <a class="delete-button"
                           href="delete_game.php?id=<?= (int)$game["id"] ?>"
                           onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars(addslashes($game["game_name"]), ENT_QUOTES, 'UTF-8') ?>? This action cannot be undone.');">
                            DELETE
                        </a>

                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="4" class="no-games">
                    No games found.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <br>

    <!-- Log Out -->
    <a href="admin_logout.php" class="logout-button">
        Log Out
    </a>

</div>

</body>
</html>
