const menu_bar = document.getElementById("menu-bar");
const menu = document.getElementById("menu");
const close_menu = document.getElementById("close-menu");


menu_bar.addEventListener("click", showMenu);

close_menu.addEventListener("click", hideMenu);

function showMenu() {
    if (menu.style.visibility = "hidden") {
        menu.style.visibility = "visible";
        menu.style.left = 0;
    }
}

function hideMenu() {
    if (menu.style.visibility = "visible") {
        menu.style.visibility = "hidden";
        menu.style.left = "100%";
    }    
}



