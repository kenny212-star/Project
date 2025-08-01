const EASY = 3;    // 3 seconds
const MEDIUM = 5;  // 5 seconds
const HARD = 8;    // 8 seconds

// Constants for the number of images in the game
const TOTAL_IMAGES = 8;   // Adjust for different levels

// Other constants
const MAX_TIME_EASY = 120;    // 120 seconds for 8 photos
const MAX_TIME_MEDIUM = 150;  // 150 seconds for 10 photos
const MAX_TIME_HARD = 180;    // 180 seconds for 12 photos

// Variables to track game state
let images = [];
let revealed = [];
let matched = [];
let timer;
let timeLeft;
let level;

// Function to start a new game
function startGame(difficulty) {
    level = difficulty;
    timeLeft = getMaximumTime(difficulty);
    images = generateRandomImages();
    revealed = [];
    matched = [];
    clearInterval(timer);
    document.getElementById('message').textContent = 'Good luck!';
    document.getElementById('timer').style.visibility = 'visible';
    document.getElementById('gameBoard').innerHTML = '';
    renderGameBoard();
    updateTimerDisplay();
    timer = setInterval(updateTimer, 1000);
}

// Function to generate an array of random images (pairs)
function generateRandomImages() {
    // Create an array with image filenames
    const imageFilenames = [
        "image1.jpg",
        "image2.jpg",
        "image3.jpg",
        "image4.jpg",
        "image5.jpg",
        "image6.jpg",
        "image7.jpg",
        "image8.jpg",
    ];

    // Duplicate the image filenames to create pairs
    const imagePairs = imageFilenames.concat(imageFilenames);

    // Shuffle the image pairs randomly
    shuffleArray(imagePairs);

    return imagePairs;
}

// Function to shuffle an array using Fisher-Yates algorithm
function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
}


// Function to render the game board
function renderGameBoard() {
    const gameBoard = document.getElementById('gameBoard');
    for (let i = 0; i < images.length; i++) {
        const card = document.createElement('div');
        card.className = 'card';
        card.dataset.index = i;
        card.addEventListener('click', handleCardClick);
        gameBoard.appendChild(card);
    }
}

// Function to handle card click
function handleCardClick(event) {
    const card = event.target;
    if (!revealed.includes(card) && revealed.length < 2) {
        card.style.backgroundImage = `url(${images[card.dataset.index]})`;
        revealed.push(card);
        if (revealed.length === 2) {
            setTimeout(checkMatch, 1000);
        }
    }
}

// Function to check if the revealed cards match
function checkMatch() {
    if (images[revealed[0].dataset.index] === images[revealed[1].dataset.index]) {
        matched.push(revealed[0]);
        matched.push(revealed[1]);
        if (matched.length === images.length) {
            clearInterval(timer);
            document.getElementById('message').textContent = 'Congratulations! You won!';
        }
    } else {
        revealed[0].style.backgroundImage = '';
        revealed[1].style.backgroundImage = '';
    }
    revealed = [];
}

// Function to update the timer display
function updateTimerDisplay() {
    const timeDisplay = document.getElementById('timeLeft');
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    timeDisplay.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
}

// Function to update the timer
function updateTimer() {
    timeLeft--;
    if (timeLeft <= 0) {
        clearInterval(timer);
        document.getElementById('message').textContent = 'Time\'s up! Game over.';
    }
    updateTimerDisplay();
}

// Function to get the maximum time for the selected difficulty
function getMaximumTime(difficulty) {
    switch (difficulty) {
        case EASY:
            return MAX_TIME_EASY;
        case MEDIUM:
            return MAX_TIME_MEDIUM;
        case HARD:
            return MAX_TIME_HARD;
        default:
            return MAX_TIME_EASY;
    }
}

// Event listeners for the start button and reset button
document.getElementById('startButton').addEventListener('click', () => startGame(EASY));
document.getElementById('resetButton').addEventListener('click', () => startGame(level));

// Start the game with the default difficulty when the page loads
startGame(EASY);