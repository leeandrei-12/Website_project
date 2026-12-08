
<?php
// Connect to the database
require "db.php";

// Validate the game ID
if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid game ID.");
}

$id = (int) $_GET["id"];

// Retrieve the selected game
$stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$game = $result->fetch_assoc();

// Check if the game exists
if (!$game) {
    die("Game not found.");
}

// Safely display text from the database
function safeDisplay($value) {
    return nl2br(htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8"));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($game["game_name"]) ?> | Game Mechanics</title>

    <link rel="stylesheet" href="GameMechanics.css">

</head>

<body>

    <div class="mechanics-container">

        <!-- Selected Game Name -->
        <h1 class="game-title">
            <?= htmlspecialchars($game["game_name"]) ?>
        </h1>

        <!-- Page Heading -->
        <h2 class="page-heading">GAME MECHANICS</h2>


        <!-- THREE INFORMATION PANELS -->
        <div class="information-panels">

            <!-- NUMBER OF PLAYERS -->
            <section class="information-card">

                <h3>Number of Players</h3>

                <div class="card-content">

                    <p>
                        <?= safeDisplay($game["players"]) ?>
                    </p>

                </div>

            </section>


            <!-- MATERIALS -->
            <section class="information-card">

                <h3>Materials</h3>

                <div class="card-content">

                    <p>
                        <?= safeDisplay($game["equipment"]) ?>
                    </p>

                </div>

            </section>


            <!-- HOW TO PLAY -->
            <section class="information-card how-to-play">

                <h3>How to Play</h3>

                <div class="card-content">

                    <h4>Game Mechanics</h4>

                    <p>
                        <?= safeDisplay($game["mechanics"]) ?>
                    </p>

                    <h4>Instructions</h4>

                    <ol>
                        <?php
                        $steps = preg_split(
                            '/\r\n|\r|\n/',
                            $game["instructions"] ?? ""
                        );

                        foreach ($steps as $step):

                            if (trim($step) !== ""):
                        ?>

                            <li>
                                <?= htmlspecialchars(trim($step), ENT_QUOTES, "UTF-8") ?>
                            </li>

                        <?php
                            endif;
                        endforeach;
                        ?>
                    </ol>

                </div>

            </section>

        </div>


        <!-- BACK BUTTON -->
        <a href="GamePanel.php" class="back-button">
            ← BACK TO GAME PANEL
        </a>

    </div>

</body>
</html>
