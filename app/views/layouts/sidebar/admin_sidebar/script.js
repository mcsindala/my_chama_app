
const sidebar = document.getElementById("sidebar");
const close_btn = document.getElementById("close-btn");
// sidebar.style.display = "none";
// close_btn.style.backgroundColor = "yellow";
close_btn.addEventListener("click", e => {
    if (sidebar.style.display === "block") {
        sidebar.style.display = "none";
    } else {
        sidebar.style.display = "block"
    }
})