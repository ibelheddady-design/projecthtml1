function initTeacherForm() {
    const btn = document.getElementById("submitTeacher");
    if (!btn) return;

    btn.addEventListener("click", (e) => {
        e.preventDefault();
        alert("Enseignant ajouté !");
    });
}

function loadTeachers() {
    const table = document.getElementById("teachersTable");
    if (!table) return;

    const teachers = ["Prof A", "Prof B"];

    table.innerHTML = "";

    teachers.forEach(t => {
        table.innerHTML += `
            <tr>
                <td>${t}</td>
                <td><button class="deleteBtn">Supprimer</button></td>
            </tr>
        `;
    });
}