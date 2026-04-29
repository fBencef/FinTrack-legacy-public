//Date Set Buttons

function setDateToday(){
    event.preventDefault();
    console.log("Set today");

    document.getElementById("input-date").value = new Date().toISOString().split('T')[0];
}

function setDateYesterday(){
    event.preventDefault();
    console.log("Set yesterday");

    const yesterday = new Date();
    yesterday.setDate(yesterday.getDate() - 1); // Subtract one day
    const formattedYesterday = yesterday.toISOString().split('T')[0];

    document.getElementById("input-date").value = formattedYesterday;
}




//Format input

/*function formatAmount(amount) {
    // Parse the input as an integer (ignoring non-numeric characters)
    const number = parseInt(amount, 10);

    // If the parsed value is not a number, return the input as is
    if (isNaN(number)) {
        return amount;
    }

    // Format the absolute value of the number with spaces after every 3 digits
    const formattedNumber = Math.abs(number)
        .toString()
        .replace(/\B(?=(\d{3})+(?!\d))/g, ' ');

    // Add the negative sign back if the number was negative
    return number < 0 ? '-' + formattedNumber : formattedNumber;
}

const inputAmount = document.getElementById('inputAmount');

inputAmount.addEventListener('input', (event) => {
    const inputElement = event.target;

    // Get the current cursor position before formatting
    let cursorPosition = inputElement.selectionStart;

    // Remove all spaces to determine the original position relative to clean input
    const originalValue = inputElement.value;
    const cleanValue = originalValue.replace(/\s+/g, '');

    // Format the input value
    const formattedValue = formatAmount(originalValue);

    // Update the input's value with the formatted result
    inputElement.value = formattedValue;

    // Calculate the new cursor position
    let spaceCountBefore = (originalValue.slice(0, cursorPosition).match(/\s/g) || []).length;
    let spaceCountAfter = (formattedValue.slice(0, cursorPosition).match(/\s/g) || []).length;

    cursorPosition += spaceCountAfter - spaceCountBefore;

    // Safely restore the cursor position
    inputElement.setSelectionRange(cursorPosition, cursorPosition);
});*/