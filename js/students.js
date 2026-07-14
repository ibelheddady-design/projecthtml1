function initStudentForm() {
    const btn = document.getElementById("submitStudent");
    if (!btn) return;

    btn.addEventListener("click", (e) => {
        e.preventDefault();

        const name = document.getElementById("name");
        const email = document.getElementById("email");

        let valid = true;

        if (!validateRequired(name)) {
            showError(name, "Nom obligatoire");
            valid = false;
        } else clearError(name);

        if (!validateEmail(email.value)) {
            showError(email, "Email invalide");
            valid = false;
        } else clearError(email);

        if (valid) {
            alert("Étudiant ajouté !");
        }
    });
}

function loadStudents() {
    const table = document.getElementById("studentsTable");
    if (!table) return;

    let students = JSON.parse(localStorage.getItem("students")) || [];

    table.innerHTML = "";

    students.forEach((s, index) => {
        table.innerHTML += `
            <tr>
                <td>${s.name}</td>
                <td>${s.email}</td>
                <td><button onclick="deleteStudent(${index})">Supprimer</button></td>
            </tr>
        `;
    });
}
function initStudentSearch() {
    const input = document.getElementById("searchStudent");
    if (!input) return;

    input.addEventListener("keyup", () => {
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll("#studentsTable tr");

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? "" : "none";
        });
    });
}
function saveStudent(name, email) {
    let students = JSON.parse(localStorage.getItem("students")) || [];

    students.push({ name, email });

    localStorage.setItem("students", JSON.stringify(students));
}
function deleteStudent(index) {
    let students = JSON.parse(localStorage.getItem("students"));

    students.splice(index, 1);

    localStorage.setItem("students", JSON.stringify(students));
    loadStudents();
}
function sortStudents() {
    let students = JSON.parse(localStorage.getItem("students")) || [];

    students.sort((a, b) => a.name.localeCompare(b.name));

    localStorage.setItem("students", JSON.stringify(students));
    loadStudents();
}