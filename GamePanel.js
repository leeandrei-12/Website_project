
let currentSlide = 0;

// DISPLAY SELECTED GAME
function showSlide(index) {

    const title = document.getElementById("game-title");
    const description = document.getElementById("game-description");
    const image = document.getElementById("game-image");
    const indicators = document.getElementById("indicators");

    if (!Array.isArray(games) || games.length === 0) {
        title.textContent = "No Games Available";
        description.textContent = "No games have been added yet.";
        image.style.display = "none";
        indicators.innerHTML = "";
        return;
    }

    currentSlide = (index + games.length) % games.length;

    const game = games[currentSlide];

    // DATABASE VALUES
    title.textContent = game.game_name || "Untitled Game";
    description.textContent = game.description || "No description available.";

    // DATABASE IMAGE PATH
    if (game.image && game.image.trim() !== "") {
        image.src = game.image;
        image.alt = game.game_name || "Game Image";
        image.style.display = "block";
    } else {
        image.style.display = "none";
        console.error("Missing image path:", game);
    }

    image.onerror = function () {
        console.error("Image could not be loaded:", game.image);
    };

    updateIndicators();
}

// NEXT GAME
function nextSlide() {
    showSlide(currentSlide + 1);
}

// PREVIOUS GAME
function previousSlide() {
    showSlide(currentSlide - 1);
}

// CREATE INDICATORS
function createIndicators() {

    const indicators = document.getElementById("indicators");
    indicators.innerHTML = "";

    games.forEach((game, index) => {

        const dot = document.createElement("button");
        dot.type = "button";

        dot.addEventListener("click", function () {
            showSlide(index);
        });

        indicators.appendChild(dot);
    });
}

// UPDATE INDICATORS
function updateIndicators() {

    const dots = document.querySelectorAll("#indicators button");

    dots.forEach((dot, index) => {
        dot.classList.toggle("active", index === currentSlide);
    });
}

// OPEN GAME MECHANICS
function goToMechanics() {

    const selectedGame = games[currentSlide];

    if (!selectedGame || !selectedGame.id) {
        alert("Unable to find the selected game.");
        return;
    }

    window.location.href =
        "GameMechanics.php?id=" +
        encodeURIComponent(selectedGame.id);
}

// INITIALIZE CAROUSEL
createIndicators();
showSlide(0);
