
const sidebar = document.getElementById("sidebar");
const close_btn = document.getElementById("close-btn");
const toggleIcon = document.getElementById("toggle-icon");


toggleIcon.addEventListener("click", () => {
    sidebar.classList.toggle("collapsed");

    if (sidebar.classList.contains("collapsed")) {
        toggleIcon.src = toggleIcon.dataset.expandIcon;
    } else {
        toggleIcon.src = toggleIcon.dataset.collapseIcon;
    }
});



