const games = [

    {
        name: "Patintero",
        image: "PT.png",

        description:
            "Patintero is a traditional Filipino outdoor game where two teams compete against each other. One team guards the marked lines while the opposing team attempts to cross without getting tagged.",
    },

    {
        name: "Tumbang Preso",
        image: "TP.png"
    },

    {
        name: "Chinese Garter",
        image: "CG.png"
    },

    {
        name: "Langit-Lupa",
        image: "LL.png",
        
        description:
            "Langit, lupa, impyerno... saksak puso, tulo and dugo... The chants begins, fingers point, and everyone waits for their fate. With every syllable, the suspense builds until one unlucky player becomes the taya. Nowhere to hide, nowhere to run! Find your langit before you're caught on the lupa. But beyond the thrilling cchase and playful screams, Langit-Lupa brings back the simple joys of childhood: playing with friends, laughing until sunset, and making memories that never grow old. A little thrill, a little nostalgia, and a whole lot of Filipino fun.",
    },

    {
        name: "Tagu-Taguan",
        image: "TT.png",

        description:
            "Tagu-taguan, maliwanag ang buwan, Wala sa likod, wala sa harap, Pagbilang kong sampu, nakatago na kayo: the countdown starts, “Isa, dalawa, tatlo…”, eyes close shut, and chaos quietly erupts as everyone scrambles to become invisible. Stay frozen until the coast is clear, sprint back to base before you're spotted, and whisper “Save!”. Tagu-taguan captures the pure suspense of Filipino childhood. No gadgets, no map, just moonlight, sneaky footsteps, and friends holding their breath until someone finally gives away their hiding spot.",
    },

    {
        name: "Luksong Baka",
        image: "LB.png"
    },

    {
        name: "Luksong Tinik",
        image: "LT.png"
    },

    {
        name: "Agawan Base",
        image: "AB.png"
    },

    {
        name: "Piko",
        image: "PK.png"
    },

    {
        name: "Sungka",
        image: "SK.png"
    }

];


/* =====================================
   CURRENT SLIDE
===================================== */

let currentSlide = 0;


/* =====================================
   DISPLAY GAME INFORMATION
===================================== */

function showSlide(index) {

    currentSlide = index;

    const game = games[currentSlide];

    // Update game title
    document.getElementById("game-title").textContent =
        game.name;

    // Update game image
    document.getElementById("game-image").src =
        game.image;

    document.getElementById("game-image").alt =
        game.name;

    // Update game information
    document.getElementById("game-name").textContent =
        game.name;

    document.getElementById("game-description").textContent =
        game.description || "";

    document.getElementById("game-players").textContent =
        game.players || "";

    document.getElementById("game-materials").textContent =
        game.materials || "";

    // Update active indicator
    updateIndicators();

}


/* =====================================
   NEXT SLIDE
===================================== */

function nextSlide() {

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
            "Go to " + game.name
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

// Generate indicators
createIndicators();

// Display the first game
showSlide(0);