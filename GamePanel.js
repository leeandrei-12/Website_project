const games = [

    {
        name: "Patintero",
        image: "PT.png",

        description:
            "Guhit sa kalsada, pawis sa noo, at isang tanong: makakatawid ka ba nang hindi nahuhuli? The guards are in position, the runners are ready, and everyone's eyes are fixed on the finish line. Dodge, weave, and find the perfect opening before the taya catches you! One wrong step and you're tagged, but one clever move could make you the hero of your team. With every dash and close call, Patintero proves that a few chalk lines are all it takes to create endless excitement, teamwork, and memories worth running back to.",
    },

    {
        name: "Tumbang Preso",
        image: "TP.png",

        description:
            "Tsinelas, lata ng sardinas, at isang determinasyong umasinta ng pagbato! Pikit-matang tinatantsya kung saan tatama ang gomang tsinelas. The used can of sardines stands in the middle of the road, with slippers ready to fly. Aim carefully, because one wrong throw and you're out chasing your slipper while the taya guards the lata. Knock it down, run for your slipper, and make it back before getting tagged! From flying tsinelas to unexpected escapes, Tumbang Preso turns an ordinary street into a playground full of laughter, friendly competition, and unforgettable childhood memories.",
    },

    {
        name: "Chinese Garter",
        image: "CG.png",

        description:
            "Hanggang saan mo kaya 'yan? From ankle level to a height that makes everyone question their jumping skills, the garter never stops climbing! Two players hold the elastic band while the rest take turns leaping over it. Stretch, jump, and land without getting tangled! Just when you think you've mastered the level, someone raises the challenge even higher. A simple garter becomes a test of flexibility, balance, and determination. Chinese Garter reminds us that childhood victories don't always come with trophies; sometimes, they're just one successful jump and a whole lot of cheering from your friends.",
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
        image: "LB.png",

        description:
            "Bilisan niyo tumalon! One player bends down, the others line up, and suddenly everyone's preparing for a flying leap. Take a running start, place your hands firmly, and jump over the baka without knocking them down! As the rounds progress, the challenge gets trickier, and the jumps become higher. Better stretch those legs because there's no backing out once it's your turn! Luksong-Baka turns an ordinary game of jumping into a hilarious test of courage and coordination, reminding us of the days when friends, laughter, and a little friendly competition were all we needed for a perfect afternoon.",
    },

    {
        name: "Luksong Tinik",
        image: "LT.png",

        description:
            "Taasan niyong tumalon! Two hands become four, four become six, and before you know it, there's a whole mountain of fingers standing in your way! The players form the tinik, slowly raising the obstacle with every round. Your mission? Leap over the growing pile without touching a single finger! Take your time, gather your courage, and make that jump count. What starts as a simple little hurdle soon becomes a challenge of balance, timing, and agility. Luksong-Tinik shows how Filipino children can turn even their own hands into a playground, creating moments of excitement and laughter that stay long after the game ends.",
    },

    {
        name: "Agawan Base",
        image: "AB.png",

        description:
            "Bantay sa base! Isang maling galaw, huli ka! Two teams stand on opposite sides, each protecting their territory while secretly planning the perfect attack. The mission? Reach the enemy's base and claim victory without getting caught! Watch your opponents, time your moves, and never leave your base unguarded. One player makes a daring escape while another races to defend the team's territory. It's a game of strategy, teamwork, and heart-pounding chases where everyone has a role to play. Agawan-Base brings out the competitive spirit in everyone, proving that the best victories are always worth fighting for!",
    },

    {
        name: "Piko",
        image: "PK.png",
        description:
            "Isang bato at isang paa na bawal umapak sa guhit! The numbered boxes are drawn, the pamato is ready, and the only way forward is through a series of careful hops. Toss your marker into the right square, balance on one foot, and make your way to the finish without losing your footing. Easy enough? Wait until you have to bend down and retrieve your pamato without stepping outside the lines! With every hop and little stumble, Piko transforms a simple pavement into a playground of balance, patience, and childhood fun.",

        description:
            "Isang bato at isang paa na bawal umapak sa guhit! The numbered boxes are drawn, the pamato is ready, and the only way forward is through a series of careful hops. Toss your marker into the right square, balance on one foot, and make your way to the finish without losing your footing. Easy enough? Wait until you have to bend down and retrieve your pamato without stepping outside the lines! With every hop and little stumble, Piko transforms a simple pavement into a playground of balance, patience, and childhood fun.",
    },

    {
        name: "Sungka",
        image: "SK.png",
        
        description:
            "Pitong butas at labing-apat na bahay. Larong hindi lng puro kasayahan at takbuhan kundi isa ring labanan ng talino! The sigay are ready, the wooden board is set, and every move could change the game. Pick up your shells, distribute them one by one, and think ahead before your opponent gets the upper hand. Don't be fooled by its peaceful appearance; behind every little shell is a strategy waiting to unfold! No running or jumping required, just patience, clever moves, and a little competitive spirit. Sungka celebrates the beauty of traditional Filipino games, where a simple wooden board can bring generations together.",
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