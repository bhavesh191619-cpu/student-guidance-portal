const passwordInput = document.getElementById("password");
const face = document.getElementById("face");

// When password field is focused
passwordInput.addEventListener("focus", () => {
    face.textContent = "🙈";   // hide eyes
    face.style.transform = "scale(1.1)";
});

// When password field loses focus
passwordInput.addEventListener("blur", () => {
    face.textContent = "🙂";   // normal face
    face.style.transform = "scale(1)";
});
