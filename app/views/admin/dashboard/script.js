const transactionStatus = document.getElementById("status");
// transactionStatus.style.backgroundColor = "green";

transactionStatus.forEach(tx => {
    if (transactionStatus.innerText === "Completed") {
        transactionStatus.classList.add("completed");
    }    
})

