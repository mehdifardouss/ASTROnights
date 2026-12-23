
// const menuToggle = document.getElementById("menuToggle");
// const navLinks = document.getElementById("navLinks");

// if (menuToggle && navLinks) {
//     menuToggle.addEventListener("click", () => {
//         const isOpen = navLinks.classList.toggle("open");

//         menuToggle.setAttribute("aria-expanded", isOpen);
//     });

//     navLinks.querySelectorAll("a").forEach(link => {
//         link.addEventListener("click", () => {
//             navLinks.classList.remove("open");
//             menuToggle.setAttribute("aria-expanded", "false");
//         });
//     });
// }

// // Selection automatique d'une seance
// document.querySelectorAll("[data-session]").forEach(button => {
//     button.addEventListener("click", () => {
//         const sessionId = button.dataset.session;
//         const sessionSelect = document.getElementById("id_seance");

//         if (sessionSelect) {
//             sessionSelect.value = sessionId;
//         }
//     });
// });
