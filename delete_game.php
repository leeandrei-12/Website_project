
<?php
// Check admin authentication
require "admin_auth.php";

// Connect to database
require "db.php";

// Make sure a valid game ID was provided
if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid game ID.");
}

$id = (int) $_GET["id"];

// Retrieve the game's image before deleting the record
$stmt = $conn->prepare("SELECT image FROM games WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$game = $result->fetch_assoc();

if (!$game) {
    die("Game not found.");
}

// Delete the game from the database
$delete = $conn->prepare("DELETE FROM games WHERE id = ?");
$delete->bind_param("i", $id);

if ($delete->execute()) {

    // Delete the uploaded image if it belongs to the uploads folder
    $image = $game["image"] ?? "";

    if (strpos($image, "uploads/") === 0) {

        $filename = basename($image);
        $imagePath = __DIR__ . "/uploads/" . $filename;

        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }

    // Return to the Manage Games page
    header("Location: manage_games.php?deleted=1");
    exit();

} else {
    die("Unable to delete game: " . $delete->error);
}
?>
