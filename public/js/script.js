$("#mainNav .nav-link[data-target]").on("click", function (e) {
    e.preventDefault();

    $("#mainNav .nav-link").removeClass("active");
    $(this).addClass("active");

    const target = $(this).data("target");
    $(".page-section").$.each(function () {
        $(this).toggleClass("active", this.id === target);
    });

    const offcanvasEl = $document.getElementById("sidebarOffcanvas");
    const oc = bootstrap.Offcanvas.getInstance(offcanvasEl);
    if (oc) oc.hide();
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
        text: "Kamu yakin mau Logout?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#6fa8a3",
        cancelButtonColor: "#4b678f",
        confirmButtonText: "Logout",
    }).then((result) => {
        if (result.isConfirmed) {
            formLogout.submit();
        } else {
            e.preventDefault();
        }
    });
});

$("#togglePassword").on("click", function () {
    const $input = $("#InputPassword");
    const isHidden = $input.attr("type") == "password";

    $input.attr("type", isHidden ? "text" : "password");
    $(this).toggleClass("bi-eye bi-eye-slash");
});

$(document).ready(function () {
    $("#fUser").on("change", function () {
        const $opt = $(this).find("option:selected");
        const name = $opt.data("name");
        const email = $opt.data("email");

        $("#userPreviewName").text(name);
        $("#userPreviewEmail").text(email);
        $("#userPreviewAvatar").text(
            name
                .replace("dr. ", "")
                .split(" ")
                .map((w) => w[0])
                .slice(0, 2)
                .join("")
                .toUpperCase(),
        );

        $("#userPreview").removeClass("d-none");
    });
});

// Jadwal dokter
const jadwalList = document.getElementById("jadwalList");
const template = document.getElementById("jadwalRowTemplate");
let rowIndex = 0; // TAMBAHAN: counter index, terus naik, tidak boleh reset

function addJadwalRow(day, start, end) {
    const clone = template.content.cloneNode(true);
    const index = rowIndex++;

    // Ubah __INDEX__ jadi angka asli di semua elemen ber-name
    clone.querySelectorAll("[name]").forEach((el) => {
        el.name = el.name.replace("__INDEX__", index);
    });

    if (day) clone.querySelector(".field-day_of_week").value = day;
    if (start) clone.querySelector(".field-start_time").value = start;
    if (end) clone.querySelector(".field-end_time").value = end;

    clone.querySelector(".remove-jadwal-btn").addEventListener("click", (e) => {
        e.target.closest(".jadwal-row").remove();
    });
    jadwalList.appendChild(clone);
}
document
    .getElementById("addJadwalBtn")
    .addEventListener("click", () => addJadwalRow());

// Mulai dengan 1 baris kosong
addJadwalRow();
