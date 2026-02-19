const show_pwd = document.getElementById("showPwd");
const pwd = document.getElementById("password");

show_pwd.addEventListener("click", () => {
    if (pwd.type === "password") {
        pwd.type = "text";
        show_pwd.src = BASE_URL + "/storage/site_images/index_images/icons/show.png";
        show_pwd.title = "hide";
    } else {
        pwd.type = "password";
        show_pwd.src = BASE_URL + "/storage/site_images/index_images/icons/hide.png";
        show_pwd.title = "show";
    }
});


const userRole = document.getElementById("userRole");
const users = document.querySelectorAll(".user");

users.forEach(user => {
    user.addEventListener("click", () => {
        users.forEach(u => u.classList.remove("active"));
        user.classList.add("active");

        userRole.value = user.dataset.role;


        // console.log('Selected role:', user.dataset.role);
        console.log('Selected role:', userRole);
    })
});



