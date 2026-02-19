const closeRecord = document.getElementById("closeRecord");
const recordModal = document.getElementById("recordModal");
const recordOverlay = document.getElementById("recordOverlay");
const recordPayment = document.getElementById("recordPayment");
const cancelRecord = document.getElementById("cancelRecord");

recordPayment.addEventListener("click", () => {
    recordModal.classList.add("show");
    recordOverlay.classList.add("show");
});


closeRecord.addEventListener("click", () => {
    recordModal.classList.remove("show");
    recordOverlay.classList.remove("show");
});

cancelRecord.addEventListener("click", () => {
    recordModal.classList.remove("show");
    recordOverlay.classList.remove("show");
});

//click overlay to close
recordOverlay.addEventListener("click", () => {
    recordModal.classList.remove("show");
    recordOverlay.classList.remove("show");
});