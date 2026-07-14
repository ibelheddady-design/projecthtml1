// LOGIN
function initLogin() {
    const btn = document.getElementById("loginBtn");
    if (!btn) return;

    btn.addEventListener("click", (e) => {

        const identifiant = document.getElementById("identifiant").value;
        const password = document.getElementById("password").value;

        if (identifiant === "" || password === "") {
            alert("Veuillez remplir tous les champs");
            return;
        }

        // Simulation utilisateurs
        let role = "";

        if (identifiant === "admin" && password === "123") {
            role = "admin";
        } else if (identifiant === "teacher" && password === "123") {
            role = "teacher";
        } else {
            role = "student";
        }

        // Sauvegarde dans le navigateur
        localStorage.setItem("userRole", role);
        localStorage.setItem("userName", identifiant);

        // Redirection
        window.location.href = "profile.html";
    });
}

////////////////////////////////////////////////////////

// REGISTER
function initRegister() {
    const form = document.querySelector("form");
    if (!form) return;

    form.addEventListener("submit", (e) => {
        e.preventDefault();

        const nom = document.getElementById("nom").value;
        const email = document.getElementById("email").value;

        if (!nom || !email) {
            alert("Remplissez tous les champs");
            return;
        }

        alert("Compte créé !");
        window.location.href = "login.html";
    });
}

////////////////////////////////////////////////////////

// PROTECTION PAGE (profile)
function protectPage() {
    const role = localStorage.getItem("userRole");

    if (!role) {
        alert("Accès refusé !");
        window.location.href = "login.html";
    }
}

////////////////////////////////////////////////////////

// AFFICHER PROFIL
function loadProfile() {
    const name = localStorage.getItem("userName");
    const role = localStorage.getItem("userRole");

    if (!name) return;

    // Nom
    const nameField = document.querySelector(".info-row strong");
    if (nameField) nameField.textContent = name;

    // Rôle
    const roleField = document.querySelector(".badge");
    if (roleField) roleField.textContent = role;
}