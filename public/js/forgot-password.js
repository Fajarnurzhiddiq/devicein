document.addEventListener("DOMContentLoaded", function () {
    const forgotForm = document.getElementById("forgotPasswordForm");
    const submitBtn = document.querySelector(".btn-submit");

    if (forgotForm) {
        forgotForm.addEventListener("submit", function () {
            submitBtn.textContent = "Memproses...";
            submitBtn.disabled = true;
            submitBtn.style.opacity = "0.7";
        });
    }
});
