
<?php
require "admin_auth.php";
require "db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $game_name = trim($_POST["game_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $players = trim($_POST["players"] ?? "");
    $equipment = trim($_POST["equipment"] ?? "");
    $mechanics = trim($_POST["mechanics"] ?? "");
    $instructions = trim($_POST["instructions"] ?? "");

    // Image is optional.
    $image = "";

    if ($game_name === "" || $description === "") {
        $error = "Game name and description are required.";
    } else {

        // Upload image if one was selected.
        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
                $error = "Image upload failed.";

            } elseif ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
                $error = "Image must not exceed 5MB.";

            } else {

                $imageInfo = getimagesize($_FILES["image"]["tmp_name"]);

                $allowedTypes = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/gif" => "gif",
                    "image/webp" => "webp"
                ];

                $mime = $imageInfo["mime"] ?? "";

                if (!$imageInfo || !isset($allowedTypes[$mime])) {
                    $error = "Please upload a valid JPG, PNG, GIF, or WEBP image.";

                } else {

                    $uploadDirectory = __DIR__ . "/uploads/";

                    if (!is_dir($uploadDirectory)) {
                        mkdir($uploadDirectory, 0755, true);
                    }

                    $extension = $allowedTypes[$mime];

                    $filename = "game_" .
                        bin2hex(random_bytes(8)) . "." . $extension;

                    $destination = $uploadDirectory . $filename;

                    if (move_uploaded_file(
                        $_FILES["image"]["tmp_name"],
                        $destination
                    )) {
                        $image = "uploads/" . $filename;
                    } else {
                        $error = "Unable to save the uploaded image.";
                    }
                }
            }
        }

        // Save game information if there are no errors.
        if ($error === "") {

            $stmt = $conn->prepare(
                "INSERT INTO games
                (game_name, description, players, equipment,
                 mechanics, instructions, image)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                $error = "Database error: " . $conn->error;
            } else {

                $stmt->bind_param(
                    "sssssss",
                    $game_name,
                    $description,
                    $players,
                    $equipment,
                    $mechanics,
                    $instructions,
                    $image
                );

                if ($stmt->execute()) {
                    $success = "Game added successfully!";
                } else {
                    $error = "Unable to add game: " . $stmt->error;
                }

                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project LaNL | Admin Dashboard</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <div class="admin-container">

        <h1>Admin Dashboard</h1>
        <p>Manage Laro ng Lahi Games</p>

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

        <form action="admin_dashboard.php"
              method="POST"
              enctype="multipart/form-data">

            <label>Game Name</label>
            <input type="text" name="game_name" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Number of Players</label>
            <input type="text" name="players">

            <label>Equipment</label>
            <textarea name="equipment"></textarea>

            <label>Game Mechanics</label>
            <textarea name="mechanics"></textarea>

            <label>Instructions</label>
            <textarea name="instructions"></textarea>

            <label>Upload Game Image</label>
            <input
                type="file"
                name="image"
                accept="image/jpeg,image/png,image/gif,image/webp"
            >

            <p style="font-size: 13px;">
                Accepted formats: JPG, PNG, GIF, WEBP.
                Maximum size: 5MB.
            </p>

            <button type="submit">Add Game</button>

        </form>

        <br>

        <a href="manage_games.php">EDIT / UPDATE EXISTING GAMES</a>

        <br>

        <a href="admin_logout.php">LOG OUT</a>

        <br>

        <a href="GamePanel.php">BACK TO GAME PANEL</a>

        <br>

    </div>

</body>
</html>
