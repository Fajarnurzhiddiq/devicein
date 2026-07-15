document.addEventListener("DOMContentLoaded", function () {
    const registerForm = document.getElementById("registerForm");
    const submitBtn = document.querySelector(".btn-submit");

    if (registerForm) {
        registerForm.addEventListener("submit", function () {
            submitBtn.textContent = "Mendaftar...";
            submitBtn.disabled = true;
            submitBtn.style.opacity = "0.7";
        });
    }
});
