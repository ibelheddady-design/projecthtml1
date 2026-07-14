function initGrades() {
    const btn = document.getElementById("calculateBtn");
    if (!btn) return;

    btn.addEventListener("click", () => {
        const n1 = parseFloat(document.getElementById("note1").value) || 0;
        const n2 = parseFloat(document.getElementById("note2").value) || 0;

        const avg = (n1 + n2) / 2;

        document.getElementById("result").textContent = "Moyenne: " + avg;
    });
}