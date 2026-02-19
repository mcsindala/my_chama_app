const closeLoan = document.getElementById("closeLoan");
const loanModal = document.getElementById("loanModal");
const loanOverlay = document.getElementById("loanOverlay");
const loanApplication = document.getElementById("loanApplication");
const cancelLoan = document.getElementById("cancelLoan");

// loanApplication.style.backgroundColor = "red";
// const closeBtn = loanModal.getElementById("closeBtn");

loanApplication.addEventListener("click", () => {
    loanModal.classList.add("show");
    loanOverlay.classList.add("show");
});


closeLoan.addEventListener("click", () => {
    loanModal.classList.remove("show");
    loanOverlay.classList.remove("show");
});

cancelLoan.addEventListener("click", () => {
    loanModal.classList.remove("show");
    loanOverlay.classList.remove("show");
});

//click overlay to close
loanOverlay.addEventListener("click", () => {
    loanModal.classList.remove("show");
    loanOverlay.classList.remove("show");
});






// document.addEventListener("DOMContentLoaded", () => {
//     const modal = document.getElementById("loanModal");
//     const overlay = document.querySelector(".loan-overlay");
//     const openBtn = document.getElementById("loanApplication");
//     const closeBtn = modal?.querySelector(".close-btn");
//     const cancelBtn = modal?.querySelector("#cancelBtn");

//     if (!modal || !overlay || !openBtn) return;

//     const open = () => {
//         modal.classList.add("show");
//         overlay.classList.add("show");
//     };

//     const close = () => {
//         modal.classList.remove("show");
//         overlay.classList.remove("show");
//     };

//     openBtn.addEventListener("click", open);
//     closeBtn?.addEventListener("click", close);
//     cancelBtn?.addEventListener("click", close);
//     overlay.addEventListener("click", close);
// });

