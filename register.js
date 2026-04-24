const password = document.getElementById("password");
const confirm = document.getElementById("confirm");
const face = document.getElementById("face");

// When password field is focused
password.addEventListener("focus", () => {
    face.textContent = "🙈";
    face.style.transform = "scale(1.1)";
});

// When confirm password is focused
confirm.addEventListener("focus", () => {
    face.textContent = "😄";
    face.style.transform = "scale(1.1)";
});

// When inputs lose focus
password.addEventListener("blur", resetFace);
confirm.addEventListener("blur", resetFace);

function resetFace() {
    face.textContent = "😊";
    face.style.transform = "scale(1)";
}
