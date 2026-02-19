document.addEventListener("click", function (e) {

    // APPROVE
    if (e.target.classList.contains("approve")) {
        handleLoanAction(e.target.dataset.id, "approve");
    }

    // REJECT
    if (e.target.classList.contains("reject")) {
        handleLoanAction(e.target.dataset.id, "reject");
    }

    // DEFAULT
    if (e.target.classList.contains("default-btn")) {
        handleLoanAction(e.target.dataset.id, "default");
    }

});

function handleLoanAction(loanId, action) {

    if (!loanId || !action) return;

    if (!confirm(`Are you sure you want to ${action} this loan?`)) return;

    fetch("/loan/action", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            loan_id: loanId,
            action: action
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload(); // later we’ll replace this with DOM updates
        } else {
            alert(data.message || "Something went wrong");
        }
    })
    .catch(err => {
        console.error(err);
        alert("Server error");
    });
}
