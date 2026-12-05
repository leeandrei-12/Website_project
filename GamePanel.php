
<?php

require "db.php";

/* =====================================
   RETRIEVE GAMES FROM DATABASE
===================================== */

$sql = "SELECT * FROM games ORDER BY id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

$games = [];

while ($row = $result->fetch_assoc()) {
    $games[] = $row;
}


/* =====================================
   CONVERT DATABASE DATA TO JAVASCRIPT
===================================== */

$gamesJSON = json_encode(
    $games,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP |
    JSON_INVALID_UTF8_SUBSTITUTE
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Project LaNL | Laro ng Lahi</title>

    <link rel="stylesheet" href="GamePanel.css">

</head>

<body>


    <!-- =====================================
         NAVIGATION BAR
    ====================================== -->

    <nav class="navbar">

        <a href="#" class="brand">
            LARO NG LAHI
        </a>

        <ul class="nav-links">

            <li>
                <a href="#">HOME</a>
            </li>

            <li>
                <a href="#">ABOUT</a>
            </li>

            <li>
                <a href="#games">GAMES</a>
            </li>

            <li>
                <a href="admin.php">LOG IN</a>
            </li>

        </ul>

    </nav>


    <!-- =====================================
         MAIN CONTAINER
    ====================================== -->

    <main class="container">


        <!-- =====================================
             GAME CAROUSEL
        ====================================== -->

        <section class="carousel">

            <h1 id="game-title">
                Explore Filipino Traditional Games
            </h1>


            <!-- GAME IMAGE -->

            <div class="carousel-image-container">

                <img
                    id="game-image"
                    src=""
                    alt="Selected traditional game"
                >

                <!-- LEFT ARROW -->

                <button
                    type="button"
                    class="arrow left"
                    onclick="previousSlide()"
                    aria-label="Previous game"
                >
                    &lt;
                </button>


                <!-- RIGHT ARROW -->

                <button
                    type="button"
                    class="arrow right"
                    onclick="nextSlide()"
                    aria-label="Next game"
                >
                    &gt;
                </button>

            </div>


            <!-- SLIDE INDICATORS -->

            <div
                class="indicators"
                id="indicators">
            </div>

        </section>



        <!-- =====================================
             GAME INFORMATION
        ====================================== -->

        <section class="game-information">

            <h2>
                Game Information
            </h2>


            <div class="game-details">


                <!-- GAME NAME -->

                <h3>
                    Game Name
                </h3>

                <p id="game-name">
                    Select a game.
                </p>


                <!-- DESCRIPTION -->

                <h3>
                    Description
                </h3>

                <p id="game-description"></p>


                <!-- NUMBER OF PLAYERS -->

                <h3>
                    Number of Players
                </h3>

                <p id="game-players"></p>


                <!-- MATERIALS -->

                <h3>
                    Materials Needed
                </h3>

                <p id="game-materials"></p>


                <!-- GAME MECHANICS -->

                <h3>
                    Game Mechanics
                </h3>

                <p id="game-mechanics"></p>


                <!-- INSTRUCTIONS -->

                <h3>
                    How to Play
                </h3>

                <ol id="game-instructions"></ol>


            </div>

        </section>

    </main>



    <!-- =====================================
         GAME COLLECTION
    ====================================== -->

    <section class="games-section" id="games">


        <h2>
            EXPLORE LARO NG LAHI
        </h2>


        <p class="section-description">
            Discover and experience traditional Filipino games.
        </p>


        <div class="games-container" id="games-container">


            <?php if (count($games) > 0) { ?>


                <?php foreach ($games as $index => $game) { ?>


                    <!-- INDIVIDUAL GAME CARD -->

                    <div
                        class="game-card"
                        data-index="<?php echo $index; ?>"
                        tabindex="0"
                        role="button"
                        onclick="selectGame(<?php echo $index; ?>)"
                    >


                        <!-- GAME IMAGE -->

                        <img
                            src="<?php echo htmlspecialchars(
                                $game['image'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>"
                            alt="<?php echo htmlspecialchars(
                                $game['game_name'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>"
                        >


                        <div class="game-card-content">


                            <!-- GAME NAME -->

                            <h3>
                                <?php echo htmlspecialchars(
                                    $game['game_name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>
                            </h3>


                            <!-- DESCRIPTION -->

                            <p>
                                <?php echo htmlspecialchars(
                                    $game['description'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>
                            </p>


                            <!-- PLAYERS -->

                            <span>

                                Players:

                                <?php echo htmlspecialchars(
                                    $game['players'] ?? 'Not specified',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>

                            </span>


                        </div>

                    </div>


                <?php } ?>


            <?php } else { ?>


                <p class="empty-message">
                    No games have been added yet.
                </p>


            <?php } ?>


        </div>

    </section>



    <!-- =====================================
         DATABASE DATA FOR JAVASCRIPT
    ====================================== -->

    <script>

        const games = <?php echo $gamesJSON ?: "[]"; ?>;

    </script>


    <!-- EXTERNAL JAVASCRIPT -->

    <script src="GamePanel.js"></script>


</body>

</html>
