function initModuleForm() {
    const btn = document.getElementById("submitModule");
    if (!btn) return;

    btn.addEventListener("click", (e) => {
        e.preventDefault();
        alert("Module ajouté !");
    });
}

function loadModules() {
    const table = document.getElementById("modulesTable");
    if (!table) return;

    const modules = ["Math", "JavaScript"];

    table.innerHTML = "";

    modules.forEach(m => {
        table.innerHTML += `
            <tr>
                <td>${m}</td>
                <td><button class="deleteBtn">Supprimer</button></td>
            </tr>
        `;
    });
}