$(function(){
    // Grille de jeu : 20x20 cases de 20px, soit le canvas 400x400 du HTML
    var cellSize = 20;
    var gridWidth = 20;
    var gridHeight = 20;

    var canvas = document.getElementById("game");
    var ctx = canvas.getContext("2d");

    var snake, direction, nextDirection, food, score, speed, timer, isGameOver;

    // (Re)initialise une nouvelle partie : position de départ, score, vitesse, nourriture
    function resetGame(){
        snake = [{x:10,y:10},{x:9,y:10},{x:8,y:10}];
        direction = "right";
        nextDirection = "right";
        score = 0;
        speed = 120; // ms entre deux déplacements : plus petit = plus rapide
        isGameOver = false;

        placeFood();
        updateScore();
        $("#game-over").addClass("hidden");

        clearInterval(timer);
        timer = setInterval(tick, speed);

        draw();
    }

    // Choisit une case libre au hasard (jamais sur le serpent) pour la nourriture
    function placeFood(){
        var position;
        do {
            position = {
                x: Math.floor(Math.random() * gridWidth),
                y: Math.floor(Math.random() * gridHeight)
            };
        } while (snake.some(function(segment){ return segment.x === position.x && segment.y === position.y; }));
        food = position;
    }

    function updateScore(){
        $("#score").text(score);
    }

    // Redémarre la boucle de jeu avec le délai courant (appelé quand la vitesse change)
    function restartTimer(){
        clearInterval(timer);
        timer = setInterval(tick, speed);
    }

    // Une "étape" de jeu : avance le serpent d'une case, vérifie les collisions, gère la nourriture
    function tick(){
        direction = nextDirection;
        var head = {x: snake[0].x, y: snake[0].y};

        if (direction === "right") head.x++;
        else if (direction === "left") head.x--;
        else if (direction === "up") head.y--;
        else if (direction === "down") head.y++;

        // Collision avec un mur
        if (head.x < 0 || head.x >= gridWidth || head.y < 0 || head.y >= gridHeight) {
            gameOver();
            return;
        }
        // Collision avec soi-même
        if (snake.some(function(segment){ return segment.x === head.x && segment.y === head.y; })) {
            gameOver();
            return;
        }

        snake.unshift(head);

        if (head.x === food.x && head.y === food.y) {
            score++;
            updateScore();
            placeFood();
            // Le serpent accélère légèrement à chaque pomme mangée, jusqu'à une vitesse minimale
            speed = Math.max(60, speed - 4);
            restartTimer();
        } else {
            // Pas de nourriture mangée : la queue avance donc le serpent garde la même longueur
            snake.pop();
        }

        draw();
    }

    function draw(){
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        ctx.fillStyle = "#d82c2e";
        ctx.fillRect(food.x * cellSize, food.y * cellSize, cellSize, cellSize);

        ctx.fillStyle = "#4caf50";
        snake.forEach(function(segment){
            ctx.fillRect(segment.x * cellSize, segment.y * cellSize, cellSize - 1, cellSize - 1);
        });
    }

    function gameOver(){
        clearInterval(timer);
        isGameOver = true;
        $("#final-score").text(score);
        $("#game-over").removeClass("hidden");
    }

    // Change la direction au clavier ; on ignore les touches qui feraient faire
    // un demi-tour immédiat au serpent (il se mordrait lui-même)
    var arrowKeys = ["ArrowRight","ArrowLeft","ArrowUp","ArrowDown"," "];
    $(document).on("keydown", function(e){
        // Empêche la page de défiler avec les flèches pendant la partie
        if (arrowKeys.indexOf(e.key) !== -1) e.preventDefault();
        if (isGameOver) return;

        var key = e.key;
        if ((key === "ArrowRight" || key === "d") && direction !== "left") nextDirection = "right";
        else if ((key === "ArrowLeft" || key === "q" || key === "a") && direction !== "right") nextDirection = "left";
        else if ((key === "ArrowUp" || key === "z" || key === "w") && direction !== "down") nextDirection = "up";
        else if ((key === "ArrowDown" || key === "s") && direction !== "up") nextDirection = "down";
    });

    $("#restart").on("click", resetGame);

    resetGame();
});
