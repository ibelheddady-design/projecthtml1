function initUI() {
    document.addEventListener("click", (e) => {

        if (e.target.classList.contains("deleteBtn")) {
            e.target.closest("tr").remove();
        }

        if (e.target.id === "toggleMenuBtn") {
            const menu = document.getElementById("menu");
            if (menu) menu.classList.toggle("hidden");
        }

    });
}
function toggleDarkMode() {
    document.body.classList.toggle("dark");

    localStorage.setItem("darkMode", document.body.classList.contains("dark"));
}

function loadDarkMode() {
    const dark = localStorage.getItem("darkMode") === "true";
    if (dark) document.body.classList.add("dark");
}