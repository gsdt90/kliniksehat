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

    $("#digital-clock").html(`${hours}:${minutes}:${seconds}`);
}

setInterval(UpdateClock, 1000);

// Sweetalert
$(document).on("click", "[data-confirm-delete]", function (e) {
    e.preventDefault();

    const formDelete = $(this).closest("form");

    Swal.fire({
        title: "Hapus!",
        text: "Kamu yakin ingin menghapus?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#6fa8a3",
        cancelButtonColor: "#4b678f",
        confirmButtonText: "Hapus!",
    }).then((result) => {
        if (result.isConfirmed) {
            formDelete.submit();
        }
    });
});

const flashData = $(".flashData").data("flashdata");

if (flashData) {
    Swal.fire({
        title: "Berhasil!",
        text: flashData,
        icon: "success",
        confirmButtonColor: "#6fa8a3",
    });
}

$(document).on("click", "[data-confirm-logout]", function (e) {
    e.preventDefault();

    const formLogout = $(this).closest("form");

    Swal.fire({
        title: "Log Out!",
        text: "Are you sure you want to logout?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Logout",
    }).then((result) => {
        if (result.isConfirmed) {
            formLogout.submit();
        } else {
            e.preventDefault();
        }
    });
});

function togglePass() {
    const formPass = $(".form-password");
    const eyeOn = $("#eye-on");
    const eyeOff = $("#eye-off");

    if (formPass.attr("type") === "password") {
        formPass.attr("type", "text");
        eyeOff.attr("hidden", true);
        eyeOn.removeAttr("hidden");
    } else {
        formPass.attr("type", "password");
        eyeOff.removeAttr("hidden");
        eyeOn.attr("hidden", true);
    }
}
