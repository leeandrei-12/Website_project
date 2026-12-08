
<?php
// Check if the admin is logged in
require "admin_auth.php";

// Connect to the database
require "db.php";

// Validate the game ID from the URL
if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid game ID.");
}

$id = (int) $_GET["id"];
$error = "";
$success = "";

// Get the existing game information
$stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$game = $result->fetch_assoc();

if (!$game) {
    die("Game not found.");
}

// Process the update form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get the updated text information
    $game_name = trim($_POST["game_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $players = trim($_POST["players"] ?? "");
    $equipment = trim($_POST["equipment"] ?? "");
    $mechanics = trim($_POST["mechanics"] ?? "");
    $instructions = trim($_POST["instructions"] ?? "");

    // Keep the current image unless a new one is uploaded
    $image = $game["image"];

    // Check if the admin selected a new image
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
            $error = "Image upload failed. Please try again.";
        } elseif ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
            $error = "Image must not exceed 5MB.";
        } else {

            // Validate the uploaded image
            $imageInfo = getimagesize($_FILES["image"]["tmp_name"]);

            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png"  => "png",
                "image/gif"  => "gif",
                "image/webp" => "webp"
            ];

            if (!$imageInfo || !isset($allowedTypes[$imageInfo["mime"]])) {
                $error = "Only JPG, PNG, GIF, and WEBP images are allowed.";
            } else {

                // Create the uploads folder if it does not exist
                $uploadDir = __DIR__ . "/uploads/";

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                // Generate a unique filename
                $extension = $allowedTypes[$imageInfo["mime"]];
                $filename = "game_" . bin2hex(random_bytes(8)) . "." . $extension;

                // Save the uploaded image
                if (move_uploaded_file(
                    $_FILES["image"]["tmp_name"],
                    $uploadDir . $filename
                )) {
                    // Store the relative image path in the database
                    $image = "uploads/" . $filename;
                } else {
                    $error = "Could not save the uploaded image.";
                }
            }
        }
    }

    // Update the database if there are no errors
    if ($error === "") {

        $update = $conn->prepare(
            "UPDATE games
             SET game_name = ?, description = ?, players = ?,
                 equipment = ?, mechanics = ?, instructions = ?, image = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "sssssssi",
            $game_name,
            $description,
            $players,
            $equipment,
            $mechanics,
            $instructions,
            $image,
            $id
        );

        if ($update->execute()) {
            $success = "Game updated successfully!";

            // Refresh the game information
            $stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $game = $stmt->get_result()->fetch_assoc();

        } else {
            $error = "Update failed: " . $update->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game | Project LaNL</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="admin-container">

    <h1>Edit Game</h1>
    <p>Update the information of this game.</p>

    <!-- Display success or error messages -->
    <?php if ($success): ?>
        <p style="color: green;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <!-- IMPORTANT: enctype allows the form to upload files -->
    <form action="edit_game.php?id=<?= $id ?>"
          method="POST"
          enctype="multipart/form-data">

        <label>Game Name</label>
        <input type="text" name="game_name"
               value="<?= htmlspecialchars($game["game_name"]) ?>" required>

        <label>Description</label>
        <textarea name="description" required><?= htmlspecialchars($game["description"]) ?></textarea>

        <label>Number of Players</label>
        <input type="text" name="players"
               value="<?= htmlspecialchars($game["players"]) ?>">

        <label>Equipment</label>
        <textarea name="equipment"><?= htmlspecialchars($game["equipment"]) ?></textarea>

        <label>Game Mechanics</label>
        <textarea name="mechanics"><?= htmlspecialchars($game["mechanics"]) ?></textarea>

        <label>Instructions</label>
        <textarea name="instructions"><?= htmlspecialchars($game["instructions"]) ?></textarea>

        <!-- Show the currently saved image -->
        <label>Current Image</label>

        <?php if (!empty($game["image"])): ?>
            <img src="<?= htmlspecialchars($game["image"]) ?>"
                 alt="Current Game Image"
                 style="max-width: 200px; height: auto; display: block; margin: 10px 0;">
        <?php else: ?>
            <p>No image uploaded yet.</p>
        <?php endif; ?>

        <!-- Select a replacement image from your computer -->
        <label>Upload New Image</label>
        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/gif,image/webp">

        <p>Leave this empty if you want to keep the current image.</p>

        <button type="submit">Update Game</button>

    </form>

    <br>
    <a href="manage_games.php">Back to Manage Games</a>

</div>

</body>
</html>
