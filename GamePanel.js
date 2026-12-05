
/* =====================================
   DATABASE GAMES
===================================== */

// Games are retrieved from MySQL through PHP
// The variable "games" is declared in GamePanel.php


/* =====================================
   CURRENT SLIDE
===================================== */

let currentSlide = 0;


/* =====================================
   DISPLAY GAME INFORMATION
===================================== */

function showSlide(index) {

    if (!games || games.length === 0) {
        document.getElementById("game-title").textContent =
            "No Games Available";

        document.getElementById("game-name").textContent =
            "No games have been added yet.";

        document.getElementById("game-image").style.display = "none";

        return;
    }

    // Loop carousel
    currentSlide = (index + games.length) % games.length;

    const game = games[currentSlide];

    // Update game title
    document.getElementById("game-title").textContent =
        game.game_name;

    // Update game image
    const gameImage = document.getElementById("game-image");

    gameImage.style.display = "block";
    gameImage.src = game.image;
    gameImage.alt = game.game_name;

    // Update game information
    document.getElementById("game-name").textContent =
        game.game_name;

    document.getElementById("game-description").textContent =
        game.description || "No description available.";

    document.getElementById("game-players").textContent =
        game.players || "Not specified.";

    document.getElementById("game-materials").textContent =
        game.equipment || "Not specified.";

    document.getElementById("game-mechanics").textContent =
        game.mechanics || "Not specified.";


    // DISPLAY INSTRUCTIONS
    const instructionList =
        document.getElementById("game-instructions");

    instructionList.innerHTML = "";

    if (game.instructions) {

        // Separate instructions by line
        const steps = game.instructions
            .split(/\r?\n/)
            .filter(step => step.trim() !== "");

        steps.forEach(step => {

            const li = document.createElement("li");

            li.textContent = step.trim();

            instructionList.appendChild(li);

        });

    }


    // Update indicators
    updateIndicators();

}


/* =====================================
   NEXT SLIDE
===================================== */

function nextSlide() {

    if (games.length === 0) return;

    currentSlide++;

    if (currentSlide >= games.length) {
        currentSlide = 0;
    }

    showSlide(currentSlide);

}


/* =====================================
   PREVIOUS SLIDE
===================================== */

function previousSlide() {

    if (games.length === 0) return;

    currentSlide--;

    if (currentSlide < 0) {
        currentSlide = games.length - 1;
    }

    showSlide(currentSlide);

}


/* =====================================
   CREATE SLIDE INDICATORS
===================================== */

function createIndicators() {

    const indicatorContainer =
        document.getElementById("indicators");

    indicatorContainer.innerHTML = "";

    games.forEach((game, index) => {

        const button = document.createElement("button");

        button.type = "button";

        button.setAttribute(
            "aria-label",
            "Go to " + game.game_name
        );

        button.addEventListener("click", function() {

            showSlide(index);

        });

        indicatorContainer.appendChild(button);

    });

    updateIndicators();

}


/* =====================================
   UPDATE ACTIVE INDICATOR
===================================== */

function updateIndicators() {

    const indicators =
        document.querySelectorAll(".indicators button");

    indicators.forEach((indicator, index) => {

        if (index === currentSlide) {

            indicator.classList.add("active");

        } else {

            indicator.classList.remove("active");

        }

    });

}


/* =====================================
   INITIALIZE CAROUSEL
===================================== */

if (games && games.length > 0) {

    createIndicators();

    showSlide(0);

} else {

    document.getElementById("game-title").textContent =
        "Explore Filipino Traditional Games";

    document.getElementById("game-name").textContent =
        "No games available yet.";

}
