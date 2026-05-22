const toggleBtn = document.getElementById("toggleBtn");

const sidebar = document.getElementById("sidebar");

const main = document.getElementById("main");

toggleBtn.addEventListener("click", () => {

    sidebar.classList.toggle("collapsed");

    main.classList.toggle("expanded");

});

/* AUTO ACTIVE LINK */

const currentPage =
window.location.pathname.split("/").pop();

const links =
document.querySelectorAll(".sidebar-link, .sidebar-sublink");

links.forEach(link => {

    const linkPage =
    link.getAttribute("href");

    if(linkPage === currentPage){

        link.classList.add("active");

    }

});