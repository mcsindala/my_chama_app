const closeContribution = document.querySelector("#closeContribution");
const contributionModal = document.getElementById("contributionModal");
const contributionOverlay = document.getElementById("contributionOverlay");
const contributionBtn = document.getElementById("contributionBtn");
const cancelContribution = document.getElementById("cancelContribution");

contributionBtn.addEventListener("click", () => {
    contributionModal.classList.add("show");
    contributionOverlay.classList.add("show");
});

closeContribution.addEventListener("click", () => {
    contributionModal.classList.remove("show");
    contributionOverlay.classList.remove("show");
});

cancelContribution.addEventListener("click", () => {
    contributionModal.classList.remove("show");
    contributionOverlay.classList.remove("show");
});

// // Click contributionOverlay to close
// contributionOverlay.addEventListener("click", () => {
//     contributionModal.classList.remove("show");
//     contributionOverlay.classList.remove("show");
// });


const amountInput = document.querySelector('input[name="amount"]');
const quickAmountButtons = document.querySelectorAll('.quick-amounts button');

quickAmountButtons.forEach(button => {
    button.addEventListener('click', () => {
        const amount = button.dataset.amount;
        amountInput.value = amount;

        // highlight selected button
        quickAmountButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
    });
});





// const errorBox = document.getElementById("errorBox");
// const errorMsg = document.getElementById("errorMsg");

// contributionModal.addEventListener("submit", validateForm);

// function validateForm(e, type, amount, phone) {

//     e.preventDefault();

//     type = document.querySelector("[name='contribution_type']").value.trim;
//     amount = document.querySelector("[name='amount']").value.trim;
//     phone = document.querySelector("[name='phone']").value.trim;

//     errorBox.style.display = "none";
//     errorMsg.innerText = "";

//     if (!type || !amount || !phone) {
//         e.preventDefault();
//         errorBox.style.display = "block";
//         errorMsg.innerText = "All fields are required";
//         return;
//     }

//     if (amount <= 0) {
//         e.preventDefault();
//         errorMsg.innerText = "Amount must be greater than 0";
//         errorBox.style.display = "block";
//         return;
//     }

//     contributionModal.submit();
// }



contributionModal.addEventListener("submit", function (e) {

    e.preventDefault();

    const type = document.querySelector("[name='contribution_type']").value.trim();
    const amount = document.querySelector("[name='amount']").value.trim();
    const phone = document.querySelector("[name='phone']").value.trim();

    errorBox.style.display = "none";
    errorMsg.innerText = "";

    if (!type || !amount || !phone) {
        errorBox.style.display = "block";
        errorMsg.innerText = "All fields are required";
        return;
    }

    if (amount <= 0) {
        errorBox.style.display = "block";
        errorMsg.innerText = "Amount must be greater than 0";
        return;
    }

    contributionModal.submit();
});
