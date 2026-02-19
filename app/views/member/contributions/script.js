// const closeBtn = document.getElementById("closeBtn");
// const contributionModal = document.getElementById("contributionModal");
// const contributionOverlay = document.getElementById("contributionOverlay");
// const contributionBtn = document.getElementById("contributionBtn");

// const btn = document.querySelector(".btn");
// btn.style.backgroundColor = "red";

// contributionBtn.addEventListener("click", () => {
//     contributionModal.classList.add("show");
//     contributionOverlay.classList.add("show");
// });

// closeBtn.addEventListener("click", () => {
//     contributionModal.classList.remove("show");
//     contributionOverlay.classList.remove("show");
// });

// // Click contributionOverlay to close
// contributionOverlay.addEventListener("click", () => {
//     contributionModal.classList.remove("show");
//     contributionOverlay.classList.remove("show");
// });


// const amountInput = document.querySelector('input[name="amount"]');
// const quickAmountButtons = document.querySelectorAll('.quick-amounts button');

// quickAmountButtons.forEach(button => {
//     button.addEventListener('click', () => {
//         const amount = button.dataset.amount;
//         amountInput.value = amount;

//         // highlight selected button
//         quickAmountButtons.forEach(btn => btn.classList.remove('active'));
//         button.classList.add('active');
//     });
// });
















const closeBtn = document.getElementById("closeBtn");
const contributionModal = document.getElementById("contributionModal");
const contributionOverlay = document.getElementById("contributionOverlay");
const contributionBtn = document.getElementById("contributionBtn");

// Safety check (VERY IMPORTANT habit)
if (contributionBtn && contributionModal && contributionOverlay) {

    contributionBtn.addEventListener("click", () => {
        contributionModal.classList.add("show");
        contributionOverlay.classList.add("show");
    });

    closeBtn.addEventListener("click", () => {
        contributionModal.classList.remove("show");
        contributionOverlay.classList.remove("show");
    });

    contributionOverlay.addEventListener("click", () => {
        contributionModal.classList.remove("show");
        contributionOverlay.classList.remove("show");
    });
}

// Quick amounts
const amountInput = document.querySelector('input[name="amount"]');
const quickAmountButtons = document.querySelectorAll('.quick-amounts button');

quickAmountButtons.forEach(button => {
    button.addEventListener('click', () => {
        amountInput.value = button.dataset.amount;
        quickAmountButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
    });
});

























// document.addEventListener("DOMContentLoaded", () => {

//     const contributionModal = document.getElementById("contributionModal");
//     const contributionOverlay = document.getElementById("contributionOverlay");
//     const contributionBtn = document.getElementById("contributionBtn");
    


//     // Guard clause — prevents crashes
//     if (!contributionModal || !contributionOverlay || !contributionBtn) {
//         console.warn("Contribution modal elements not found");
//         return;
//     }

//     // Test styles — THESE WILL NOW WORK
//     // contributionBtn.style.backgroundColor = "red";
//     // btn && (btn.style.backgroundColor = "red");

//     const closeBtn = contributionModal.querySelector(".icon-x");
//     const cancelBtn = document.querySelector("button[name='cancel']");
//     // const closeBtn = contributionModal.querySelector(".close-btn");
//     // closeBtn.style.backgroundColor = "red";

//     // const cancelBtn = contributionModal.querySelector("button[name='cancelBtn']");
//     cancelBtn.computedStyleMap.backgroundColor = "red";
    
//     // cancelBtn.computedStyleMap.backgroundColor = "red";

//     contributionBtn.addEventListener("click", () => {
//         contributionModal.classList.add("show");
//         contributionOverlay.classList.add("show");
//     });

//     closeBtn.addEventListener("click", () => {
//         contributionModal.classList.remove("show");
//         contributionOverlay.classList.remove("show");
//     });

//     contributionOverlay.addEventListener("click", () => {
//         contributionModal.classList.remove("show");
//         contributionOverlay.classList.remove("show");
//     });

//     // Quick amounts
//     const amountInput = contributionModal.querySelector('input[name="amount"]');
//     const quickAmountButtons = contributionModal.querySelectorAll('.quick-amounts button');

//     quickAmountButtons.forEach(button => {
//         button.addEventListener('click', () => {
//             amountInput.value = button.dataset.amount;
//             quickAmountButtons.forEach(btn => btn.classList.remove('active'));
//             button.classList.add('active');
//         });
//     });

// });
