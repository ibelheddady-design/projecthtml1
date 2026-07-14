document.addEventListener("DOMContentLoaded", () => {
    console.log("Application démarrée");

    // Initialisation globale
    if (typeof initLogin === "function") initLogin();
    if (typeof initRegister === "function") initRegister();

    if (typeof initStudentForm === "function") initStudentForm();
    if (typeof loadStudents === "function") loadStudents();

    if (typeof initTeacherForm === "function") initTeacherForm();
    if (typeof loadTeachers === "function") loadTeachers();

    if (typeof initModuleForm === "function") initModuleForm();
    if (typeof loadModules === "function") loadModules();

    if (typeof initGrades === "function") initGrades();

    if (typeof initUI === "function") initUI();
});
document.addEventListener("DOMContentLoaded", () => {

    // LOGIN / REGISTER
    if (typeof initLogin === "function") initLogin();
    if (typeof initRegister === "function") initRegister();
    if (typeof initLogout === "function") initLogout();

    // PROTECTION SEULEMENT SUR CERTAINES PAGES
    const protectedPages = ["profile.html"];

    const currentPage = window.location.pathname.split("/").pop();

    if (protectedPages.includes(currentPage)) {
        if (typeof protectPage === "function") protectPage();
        if (typeof loadProfile === "function") loadProfile();
    }

});
if (typeof initStudentSearch === "function") initStudentSearch();
if (typeof loadDarkMode === "function") loadDarkMode();