const menu = document.getElementById("actionMenu");
// menu.style.display = "block";
const buttons = document.querySelectorAll(".action-btn");

buttons.forEach(button => {
    button.addEventListener("click", (e) => {
        e.stopPropagation();

        const rect = button.getBoundingClientRect();
        menu.style.top = rect.bottom + window.scrollY + 'px';
        menu.style.left = rect.left + 'px';
        menu.style.display = "block";
        menu.dataset.memberId = button.dataset.memberId;
    })
});

document.addEventListener("click", (e) => {
    if (!menu) return;
    const clickedInsideMenu = menu.contains(e.target);
    const clickedActionButton = e.target.closest(".action-btn");

    if (!clickedInsideMenu && !clickedActionButton) {
        menu.style.display = "none";
    }

});

