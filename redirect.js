// Add an HTML element to display the countdown
const countdownElement = document.createElement('div');
countdownElement.id = 'countdown';
document.body.appendChild(countdownElement);

// Set the starting countdown value in seconds
let countdownValue = 3;

// Function to update the countdown display
function updateCountdown() {
    countdownElement.textContent = `Redirecting in ${countdownValue} second${countdownValue !== 1 ? 's' : ''}...`;
}

// Initialize the display
updateCountdown();

// Start the countdown interval
const countdownInterval = setInterval(() => {
    countdownValue--;
    updateCountdown();

    if (countdownValue <= 0) {
        clearInterval(countdownInterval); // Stop the countdown
        window.location.href = 'index.php'; // Redirect to the desired page
    }
}, 1000);