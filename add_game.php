
<?php
require "db.php";
require "admin_auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $game_name = trim($_POST["game_name"]);
    $description = trim($_POST["description"]);
    $players = trim($_POST["players"]);
    $equipment = trim($_POST["equipment"]);
    $mechanics = trim($_POST["mechanics"]);
    $instructions = trim($_POST["instructions"]);

    // Check required fields
    if (
        $game_name === "" ||
        $description === "" ||
        $instructions === "" ||
        !isset($_FILES["image"]) ||
        $_FILES["image"]["error"] !== UPLOAD_ERR_OK
    ) {
        $message = "Please complete the required fields and upload an image.";
    } else {

        $file = $_FILES["image"];

        // Check image size (maximum 5 MB)
        if ($file["size"] > 5 * 1024 * 1024) {
            $message = "Image must not exceed 5 MB.";
        } else {

            // Validate actual image type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file["tmp_name"]);

            $allowed = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            if (!isset($allowed[$mime]) || getimagesize($file["tmp_name"]) === false) {
                $message = "Only JPG, PNG, and WEBP images are allowed.";
            } else {

                $uploadDir = __DIR__ . "/uploads/";

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $filename = bin2hex(random_bytes(16)) . "." . $allowed[$mime];

                $destination = $uploadDir . $filename;
                $imagePath = "uploads/" . $filename;

                if (move_uploaded_file($file["tmp_name"], $destination)) {

                    $stmt = $conn->prepare(
                        "INSERT INTO games
                        (game_name, description, players, equipment,
                        mechanics, instructions, image)
                        VALUES (?, ?, ?, ?, ?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "sssssss",
                        $game_name,
                        $description,
                        $players,
                        $equipment,
                        $mechanics,
                        $instructions,
                        $imagePath
                    );

                    if ($stmt->execute()) {
                        $stmt->close();
                        header("Location: GamePanel.php");
                        exit;
                    } else {
                        unlink($destination);
                        $message = "Failed to save game information.";
                    }

                    $stmt->close();

                } else {
                    $message = "Failed to upload image.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Game | Project LaNL</title>
</head>

<body>

    <h1>ADD A NEW GAME</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form action="add_game.php" method="POST"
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
        <textarea name="instructions" required></textarea>

        <label>Game Picture</label>
        <input type="file" name="image"
               accept=".jpg,.jpeg,.png,.webp" required>

        <button type="submit">ADD GAME</button>

    </form>

</body>
</html>
