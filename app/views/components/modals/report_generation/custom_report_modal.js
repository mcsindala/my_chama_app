const closeBtn = document.getElementById("closeBtn");
const popupBox = document.querySelector(".popup-box");
const overlay = document.querySelector(".overlay");
const customReportBtn = document.getElementById("customReport");
const cancelBtn = document.getElementById("cancelBtn");

customReportBtn.style.borderColor = "green";

customReportBtn.addEventListener("click", () => {
    popupBox.classList.add("show");
    overlay.classList.add("show");
});

closeBtn.addEventListener("click", () => {
    popupBox.classList.remove("show");
    overlay.classList.remove("show");
});

cancelBtn.addEventListener("click", () => {
    popupBox.classList.remove("show");
    overlay.classList.remove("show");
});

// Optional: click overlay to close
overlay.addEventListener("click", () => {
    popupBox.classList.remove("show");
    overlay.classList.remove("show");
});


// const amountInput = document.querySelector('input[name="amount"]');
// const quickAmountButtons = document.querySelectorAll('.quick-amounts button');

// quickAmountButtons.forEach(button => {
//     button.addEventListener('click', () => {
//         const amount = button.dataset.amount;
//         amountInput.value = amount;

//         // Optional: highlight selected button
//         quickAmountButtons.forEach(btn => btn.classList.remove('active'));
//         button.classList.add('active');
//     });
// });
