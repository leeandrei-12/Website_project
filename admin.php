
<?php
require "admin_auth.php";
require "db.php";

/* =====================================
   HELPER FUNCTIONS
===================================== */

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Upload game image
function uploadGameImage(&$error) {

    if (
        !isset($_FILES["image"]) ||
        $_FILES["image"]["error"] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        $error = "Image upload failed.";
        return null;
    }

    if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
        $error = "Image must not exceed 5MB.";
        return null;
    }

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
        return null;
    }

    $uploadDirectory = __DIR__ . "/uploads/";

    if (!is_dir($uploadDirectory)) {
        if (!mkdir($uploadDirectory, 0755, true)) {
            $error = "Unable to create the uploads folder.";
            return null;
        }
    }

    $filename = "game_" .
        bin2hex(random_bytes(8)) . "." . $allowedTypes[$mime];

    $destination = $uploadDirectory . $filename;

    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $destination)) {
        $error = "Unable to save the uploaded image.";
        return null;
    }

    return "uploads/" . $filename;
}

// Safely remove an uploaded image
function removeGameImage($image) {

    if (
        empty($image) ||
        strpos($image, "uploads/") !== 0 ||
        basename($image) !== substr($image, strlen("uploads/"))
    ) {
        return;
    }

    $path = __DIR__ . "/" . $image;

    if (is_file($path)) {
        unlink($path);
    }
}

/* =====================================
   INITIALIZE MESSAGES
===================================== */

$success = "";
$error = "";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["admin_success"])) {
    $success = $_SESSION["admin_success"];
    unset($_SESSION["admin_success"]);
}

/* =====================================
   HANDLE FORM SUBMISSIONS
===================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    // =================================
    // ADD NEW GAME
    // =================================

    if ($action === "add_game") {

        $game_name = trim($_POST["game_name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $players = trim($_POST["players"] ?? "");
        $equipment = trim($_POST["equipment"] ?? "");
        $mechanics = trim($_POST["mechanics"] ?? "");
        $instructions = trim($_POST["instructions"] ?? "");

        if ($game_name === "" || $description === "") {

            $error = "Game name and description are required.";

        } else {

            $image = uploadGameImage($error);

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

                        $_SESSION["admin_success"] =
                            "Game added successfully!";

                        $stmt->close();

                        header("Location: admin.php");
                        exit;

                    } else {

                        $error = "Unable to add game: " . $stmt->error;

                    }

                    $stmt->close();
                }

                // Remove uploaded image if database insertion fails
                if ($error !== "" && $image !== null) {
                    removeGameImage($image);
                }
            }
        }
    }

    // =================================
    // UPDATE EXISTING GAME
    // =================================

    elseif ($action === "update_game") {

        $id = filter_var(
            $_POST["game_id"] ?? "",
            FILTER_VALIDATE_INT
        );

        $game_name = trim($_POST["game_name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $players = trim($_POST["players"] ?? "");
        $equipment = trim($_POST["equipment"] ?? "");
        $mechanics = trim($_POST["mechanics"] ?? "");
        $instructions = trim($_POST["instructions"] ?? "");

        if (!$id || $game_name === "" || $description === "") {

            $error = "Please provide valid game information.";

        } else {

            // Get existing game
            $find = $conn->prepare(
                "SELECT image FROM games WHERE id = ?"
            );

            $find->bind_param("i", $id);
            $find->execute();

            $existingGame = $find->get_result()->fetch_assoc();
            $find->close();

            if (!$existingGame) {

                $error = "Game not found.";

            } else {

                $oldImage = $existingGame["image"];
                $newImage = uploadGameImage($error);

                // Keep the previous image if no new image is uploaded
                $image = $newImage ?? $oldImage;

                if ($error === "") {

                    $stmt = $conn->prepare(
                        "UPDATE games SET
                            game_name = ?,
                            description = ?,
                            players = ?,
                            equipment = ?,
                            mechanics = ?,
                            instructions = ?,
                            image = ?
                        WHERE id = ?"
                    );

                    if (!$stmt) {

                        $error = "Database error: " . $conn->error;

                    } else {

                        $stmt->bind_param(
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

                        if ($stmt->execute()) {

                            $stmt->close();

                            // Delete old image only after successful update
                            if (
                                $newImage !== null &&
                                $oldImage !== $newImage
                            ) {
                                removeGameImage($oldImage);
                            }

                            $_SESSION["admin_success"] =
                                "Game updated successfully!";

                            header("Location: admin.php");
                            exit;

                        } else {

                            $error = "Unable to update game: " .
                                $stmt->error;

                        }

                        $stmt->close();
                    }

                    if ($error !== "" && $newImage !== null) {
                        removeGameImage($newImage);
                    }
                }
            }
        }
    }

    // =================================
    // DELETE GAME
    // =================================

    elseif ($action === "delete_game") {

        $id = filter_var(
            $_POST["game_id"] ?? "",
            FILTER_VALIDATE_INT
        );

        if (!$id) {

            $error = "Invalid game ID.";

        } else {

            // Retrieve image before deleting database record
            $find = $conn->prepare(
                "SELECT image FROM games WHERE id = ?"
            );

            $find->bind_param("i", $id);
            $find->execute();

            $game = $find->get_result()->fetch_assoc();
            $find->close();

            if (!$game) {

                $error = "Game not found.";

            } else {

                $stmt = $conn->prepare(
                    "DELETE FROM games WHERE id = ?"
                );

                $stmt->bind_param("i", $id);

                if ($stmt->execute()) {

                    removeGameImage($game["image"]);

                    $_SESSION["admin_success"] =
                        "Game deleted successfully!";

                    $stmt->close();

                    header("Location: admin.php");
                    exit;

                } else {

                    $error = "Unable to delete game: " . $stmt->error;

                }

                $stmt->close();
            }
        }
    }
}

/* =====================================
   GET GAME FOR EDITING
===================================== */

$editGame = null;

if (isset($_GET["edit"])) {

    $editID = filter_var(
        $_GET["edit"],
        FILTER_VALIDATE_INT
    );

    if ($editID) {

        $stmt = $conn->prepare(
            "SELECT * FROM games WHERE id = ?"
        );

        $stmt->bind_param("i", $editID);
        $stmt->execute();

        $editGame = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if (!$editGame) {
            $error = "The selected game could not be found.";
        }
    }
}

/* =====================================
   RETRIEVE ALL GAMES
===================================== */

$result = $conn->query(
    "SELECT * FROM games ORDER BY id ASC"
);

if (!$result) {
    die("Unable to retrieve games: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project LaNL | Admin Management</title>

    <!-- CONNECT TO ADMIN CSS -->
    <link rel="stylesheet" href="admin.css?v=4">

</head>

<body>

<div class="admin-container">

    <!-- =====================================
         HEADER
    ====================================== -->

    <div class="dashboard-heading">

        <span class="eyebrow">
            PROJECT LANL | LARO NG LAHI
        </span>

        <h1>Admin Management</h1>

        <p>Manage and organize traditional Filipino games.</p>

    </div>


    <!-- =====================================
         SUCCESS MESSAGE
    ====================================== -->

    <?php if ($success !== ""): ?>

        <div class="success-message">
            <?= e($success) ?>
        </div>

    <?php endif; ?>


    <!-- =====================================
         ERROR MESSAGE
    ====================================== -->

    <?php if ($error !== ""): ?>

        <div class="error-message">
            <?= e($error) ?>
        </div>

    <?php endif; ?>


    <!-- =====================================
         ADD / EDIT GAME FORM
    ====================================== -->

    <section class="form-section">

        <h2>
            <?= $editGame ? "Edit Existing Game" : "Add New Game" ?>
        </h2>

        <form
            action="admin.php"
            method="POST"
            enctype="multipart/form-data"
        >

            <input
                type="hidden"
                name="action"
                value="<?= $editGame ? "update_game" : "add_game" ?>"
            >

            <?php if ($editGame): ?>

                <input
                    type="hidden"
                    name="game_id"
                    value="<?= e($editGame["id"]) ?>"
                >

            <?php endif; ?>


            <label for="game_name">Game Name</label>

            <input
                type="text"
                id="game_name"
                name="game_name"
                placeholder="Enter game name"
                value="<?= e($editGame["game_name"] ?? "") ?>"
                required
            >


            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                placeholder="Enter game description"
                required
            ><?= e($editGame["description"] ?? "") ?></textarea>




            <label for="equipment">Equipment</label>

            <textarea
                id="equipment"
                name="equipment"
                placeholder="Enter required equipment"
            ><?= e($editGame["equipment"] ?? "") ?></textarea>


            <label for="mechanics">Game Mechanics</label>

            <textarea
                id="mechanics"
                name="mechanics"
                placeholder="Enter game mechanics"
            ><?= e($editGame["mechanics"] ?? "") ?></textarea>


            <label for="instructions">Instructions</label>

            <textarea
                id="instructions"
                name="instructions"
                placeholder="Enter game instructions"
            ><?= e($editGame["instructions"] ?? "") ?></textarea>


            <?php if ($editGame && !empty($editGame["image"])): ?>

                <label>Current Game Image</label>

                <img
                    src="<?= e($editGame["image"]) ?>"
                    alt="Current game image"
                    class="game-image"
                >

            <?php endif; ?>


            <label for="image">
                <?= $editGame ? "Replace Game Image (Optional)" : "Upload Game Image" ?>
            </label>

            <input
                type="file"
                id="image"
                name="image"
                accept="image/jpeg,image/png,image/gif,image/webp"
            >

            <p class="upload-note">
                Accepted formats: JPG, PNG, GIF, WEBP.
                Maximum size: 5MB.
                <?= $editGame ? "Leave empty to keep the current image." : "" ?>
            </p>


            <div class="form-buttons">

                <button type="submit">
                    <?= $editGame ? "UPDATE GAME" : "ADD GAME" ?>
                </button>

                <?php if ($editGame): ?>

                    <a href="admin.php" class="cancel-button">
                        CANCEL
                    </a>

                <?php endif; ?>

            </div>

        </form>

    </section>


    <!-- =====================================
         EXISTING GAMES
    ====================================== -->

    <section class="games-section">

        <h2>Existing Games</h2>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>Image</th>
                        <th>Game Name</th>
                        <th>Description</th>
                        <th>Players</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0): ?>

                        <?php while ($game = $result->fetch_assoc()): ?>

                            <tr>

                                <!-- IMAGE -->

                                <td>

                                    <?php if (!empty($game["image"])): ?>

                                        <img
                                            src="<?= e($game["image"]) ?>"
                                            alt="<?= e($game["game_name"]) ?>"
                                            class="game-image"
                                        >

                                    <?php else: ?>

                                        <span>No Image</span>

                                    <?php endif; ?>

                                </td>


                                <!-- GAME NAME -->

                                <td>
                                    <?= e($game["game_name"]) ?>
                                </td>


                                <!-- DESCRIPTION -->

                                <td>
                                    <?= e($game["description"]) ?>
                                </td>


                                <!-- PLAYERS -->

                                <td>
                                    <?= e($game["players"]) ?>
                                </td>


                                <!-- ACTIONS -->

                                <td>

                                    <div class="actions">

                                        <a
                                            href="admin.php?edit=<?= (int)$game["id"] ?>"
                                            class="edit-button"
                                        >
                                            EDIT
                                        </a>

                                        <form
                                            action="admin.php"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this game?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="delete_game"
                                            >

                                            <input
                                                type="hidden"
                                                name="game_id"
                                                value="<?= (int)$game["id"] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="delete-button"
                                            >
                                                DELETE
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">
                                No games available.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- =====================================
         ADMIN NAVIGATION
    ====================================== -->

    <div class="admin-navigation">

        <a
            href="Homepage.html"
            class="admin-link website-link"
        >
            GO BACK TO WEBSITE
        </a>

        <a
            href="admin_logout.php"
            class="admin-link logout-link"
        >
            LOG OUT
        </a>

    </div>

</div>

</body>
</html>
