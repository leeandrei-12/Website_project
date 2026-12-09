
<?php
require_once "db.php";
require "admin_config.php";

/* =====================================
   RETRIEVE GAMES FROM DATABASE
===================================== */

$result = $conn->query("SELECT * FROM games ORDER BY id ASC");

if (!$result) {
    die("Unable to retrieve games: " . $conn->error);
}

$games = [];

while ($row = $result->fetch_assoc()) {
    $games[] = $row;
}

$gamesJSON = json_encode(
    $games,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
);

if ($gamesJSON === false) {
    die("Unable to load game data.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project LaNL | Game Panel</title>

    <link rel="stylesheet" href="GamePanel.css">
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="footer.css">
</head>

<body>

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

    <!-- MAIN CONTAINER -->
    <div class="container">

        <!-- GAME CAROUSEL -->
        <div class="carousel">

            <h1 id="game-title">Loading...</h1>

            <img id="game-image" src="" alt="Game Image">

            <!-- LEFT ARROW -->
            <button class="arrow left" onclick="previousSlide()">
                &lt;
            </button>

            <!-- RIGHT ARROW -->
            <button class="arrow right" onclick="nextSlide()">
                &gt;
            </button>

            <!-- SLIDE INDICATORS -->
            <div class="indicators" id="indicators"></div>

        </div>

        <!-- GAME DESCRIPTION PANEL -->
        <div class="game-information">

            <h2>Game Description</h2>

            <div class="game-description">
                <p id="game-description"></p>
            </div>

            <!-- NEXT PAGE BUTTON -->
            <div class="arrow-down-container">

                <button
                    type="button"
                    class="arrow down"
                    onclick="goToMechanics()">

                    Next Page &rarr;

                </button>

            </div>

        </div>

    </div>
    <!-- END MAIN CONTAINER -->

    <!-- FOOTER -->
    <footer class="footer">
        <p>© 2026 PROJECT LaNL | Laro Ng Lahi, Reviving the Nostalgia</p>
    </footer>

    <!-- PASS DATABASE DATA TO JAVASCRIPT -->
    <script>
        const games = <?= $gamesJSON ?>;
    </script>

    <!-- JAVASCRIPT -->
    <script src="GamePanel.js"></script>

</body>
</html>
