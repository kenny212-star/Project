// Get elements from the DOM
const guessInput = document.getElementById('guessInput');
const guessButton = document.getElementById('guessButton');
const message = document.getElementById('message');
const guessesLeft = document.getElementById('guessesLeft');
const correctSound = document.getElementById('correctSound');
const incorrectSound = document.getElementById('incorrectSound');

// Initialize game variables
let secretNumber;
let remainingGuesses;

// Function to start a new game
function newGame() {
    // Generate a random secret number between 1 and 100
    secretNumber = Math.floor(Math.random() * 100) + 1;
    remainingGuesses = 10; // You can adjust the number of guesses as needed
    message.textContent = 'Guess a number between 1 and 100.';
    guessesLeft.textContent = remainingGuesses;
}

// Function to handle a player's guess
function checkGuess() {
    const playerGuess = parseInt(guessInput.value);
    
    // Check if the guess is correct
    if (playerGuess === secretNumber) {
        alert('Congratulations! You guessed the correct number.');
        correctSound.play();
        newGame();
    } else {
        // Check if the guess is too high or too low
        if (playerGuess < secretNumber) {
            message.textContent = 'Too low! Try again.';
        } else {
            message.textContent = 'Too high! Try again.';
        }
        incorrectSound.play();
        remainingGuesses--;
        guessesLeft.textContent = remainingGuesses;
        
        // Check if the player has run out of guesses
        if (remainingGuesses === 0) {
            message.textContent = 'You ran out of guesses. The secret number was ' + secretNumber + '.';
            newGame();
        }
    }
    
    // Clear the input field
    guessInput.value = '';
}

// Event listener for the Guess button
guessButton.addEventListener('click', checkGuess);

// Start a new game when the page loads
window.addEventListener('load', newGame);
