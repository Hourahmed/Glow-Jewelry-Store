
window.addEventListener('load', () => {
    document.body.classList.add('loaded');
});

const toggle = document.getElementById("darkModeToggle");

if(localStorage.getItem("mode") === "dark"){
    document.body.classList.add("dark-mode");
}

if(toggle){
    toggle.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");

        if(document.body.classList.contains("dark-mode")){
            localStorage.setItem("mode", "dark");
            toggle.textContent = "☀️";
        } else {
            localStorage.setItem("mode", "light");
            toggle.textContent = "🌙";
        }
    });
}









