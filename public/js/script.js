document.querySelectorAll("#mainNav .nav-link[data-target]").forEach((link) => {
    link.addEventListener("click", (e) => {
        e.preventDefault();
        document
            .querySelectorAll("#mainNav .nav-link")
            .forEach((l) => l.classList.remove("active"));
        link.classList.add("active");
        const target = link.getAttribute("data-target");
        document
            .querySelectorAll(".page-section")
            .forEach((sec) =>
                sec.classList.toggle("active", sec.id === target),
            );
        const offcanvasEl = document.getElementById("sidebarOffcanvas");
        const oc = bootstrap.Offcanvas.getInstance(offcanvasEl);
        if (oc) oc.hide();
    });
});

// Digital-Clock
function UpdateClock() {
    let date = new Date();
    let hours = date.getHours();
    let minutes = date.getMinutes();
    let seconds = date.getSeconds();

    hours = hours < 10 ? "0" + hours : hours;
    minutes = minutes < 10 ? "0" + minutes : minutes;
    seconds = seconds < 10 ? "0" + seconds : seconds;

    document.getElementById("digital-clock").innerHTML =
        `${hours}:${minutes}:${seconds}`;
}

setInterval(UpdateClock, 1000);

// Sweetalert
const flashData = $(".flashData").data("flashdata");

if (flashData) {
    Swal.fire({
        title: flashData,
        icon: "success",
    });
}
