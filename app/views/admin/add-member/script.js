const fileInput = document.getElementById('profileUpload');
const previewImg = document.getElementById('profilePreview');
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


fileInput.addEventListener('change', function() {

    // Step 1: get selected file
    const file = this.files[0];

    // Step 2: if no file, stop
    if (!file) return;

    // Step 3: ensure it's an image
    if (!file.type.startsWith('image/')) {
        alert('Please select an image file');
        this.value = '';
        return;
    }

    // Step 4: read image and preview
    const reader = new FileReader();

    reader.onload = function() {
        previewImg.src = reader.result;
    };

    reader.readAsDataURL(file);
});
