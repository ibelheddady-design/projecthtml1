function validateRequired(input) {
    return input.value.trim() !== "";
}

function validateEmail(email) {
    return email.includes("@") && email.includes(".");
}

function showError(input, message) {
    let error = input.nextElementSibling;
    if (error) {
        error.textContent = message;
        error.style.color = "red";
    }
}

function clearError(input) {
    let error = input.nextElementSibling;
    if (error) {
        error.textContent = "";
    }
}