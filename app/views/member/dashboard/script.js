// const closeContribution = document.querySelector("#closeContribution");
// const contributionModal = document.getElementById("contributionModal");
// const contributionOverlay = document.getElementById("contributionOverlay");
// const contributionBtn = document.getElementById("contributionBtn");
// const cancelContribution = document.getElementById("cancelContribution");

// // cancelContribution.style.backgroundColor = "red";
// // console.log(closeContribution.style.borderColor);


// // contributionBtn.style.backgroundColor = "red";
// // closeContribution.style.backgroundColor = "red";

// // closeContribution.addEventListener("click", () => {
// //     console.log("Element present")
// // })

// contributionBtn.addEventListener("click", () => {
//     contributionModal.classList.add("show");
//     contributionOverlay.classList.add("show");
// });

// closeContribution.addEventListener("click", () => {
//     contributionModal.classList.remove("show");
//     contributionOverlay.classList.remove("show");
// });

// cancelContribution.addEventListener("click", () => {
//     contributionModal.classList.remove("show");
//     contributionOverlay.classList.remove("show");
// });

// // // Click contributionOverlay to close
// // contributionOverlay.addEventListener("click", () => {
// //     contributionModal.classList.remove("show");
// //     contributionOverlay.classList.remove("show");
// // });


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
















// LOAN SCRIPT


// const closeBtn = document.getElementById("closeBtn");
// const loanModal = document.getElementById("loanModal");
// const loanOverlay = document.getElementById("loanOverlay");
// const loanApplicationBtn = document.getElementById("loanApplication");
// const cancelBtn = document.getElementById("cancelBtn");

// const loanBtn = document.querySelector(".loan-btn");
// loanBtn.style.backgroundColor = "red";

// // const closeBtn = loanModal.getElementById("closeBtn");

// loanApplicationBtn.addEventListener("click", () => {
//     loanModal.classList.add("show");
//     loanOverlay.classList.add("show");
// });


// closeBtn.addEventListener("click", () => {
//     loanModal.classList.remove("show");
//     loanOverlay.classList.remove("show");
// });

// cancelBtn.addEventListener("click", () => {
//     loanModal.classList.remove("show");
//     loanOverlay.classList.remove("show");
// });

// //click overlay to close
// loanOverlay.addEventListener("click", () => {
//     loanModal.classList.remove("show");
//     loanOverlay.classList.remove("show");
// });

