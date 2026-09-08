import $ from "jquery";
import Swal from "sweetalert2";
import * as bootstrap from "bootstrap";

$("#mainNav .nav-link[data-target]").on("click", function (e) {
    e.preventDefault();

    $("#mainNav .nav-link").removeClass("active");
    $(this).addClass("active");

    const target = $(this).data("target");
    $(".page-section").each(function () {
        $(this).toggleClass("active", this.id === target);
    });

    const offcanvasEl = document.getElementById("sidebarOffcanvas");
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

const flashDataError = $(".flashDataError").data("flashdataerror");

if (flashDataError) {
    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: flashDataError,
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

$(document).ready(function () {
    $("#togglePassword").on("click", function () {
        const $input = $("#InputPassword");
        const isHidden = $input.attr("type") == "password";

        $input.attr("type", isHidden ? "text" : "password");
        $(this).toggleClass("bi-eye-fill bi-eye-slash-fill");
    });
    $("#togglePassword2").on("click", function () {
        const $input = $("#InputPassword2");
        const isHidden = $input.attr("type") == "password";

        $input.attr("type", isHidden ? "text" : "password");
        $(this).toggleClass("bi-eye-fill bi-eye-slash-fill");
    });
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
$(function () {
    const $jadwalList = $("#jadwalList");
    const templateHtml = $("#jadwalRowTemplate").html();
    // let rowIndex = 0; // counter index, terus naik, tidak boleh reset

    // di halaman EDIT, jadwalStartIndex sudah di-set dari Blade (misal 3)
    // di halaman CREATE, variabel tidak ada → mulai dari 0
    let rowIndex =
        typeof jadwalStartIndex !== "undefined" ? jadwalStartIndex : 0;

    function addJadwalRow(day, start, end) {
        const $clone = $(templateHtml);
        const index = rowIndex++;

        // Ubah __INDEX__ jadi angka asli di semua elemen ber-name
        $clone.find("[name]").each(function () {
            this.name = this.name.replace("__INDEX__", index);
        });

        if (day) $clone.find(".field-day_of_week").val(day);
        if (start) $clone.find(".field-start_time").val(start);
        if (end) $clone.find(".field-end_time").val(end);

        /*  $clone.find(".remove-jadwal-btn").on("click", function () {
            $(this).closest(".jadwal-row").remove();
        }); */

        $jadwalList.append($clone);
    }

    $("#addJadwalBtn").on("click", () => addJadwalRow());

    $jadwalList.on("click", ".remove-jadwal-btn", function () {
        $(this).closest(".jadwal-row").remove();
    });

    // hanya panggil baris kosong otomatis kalau di halaman crete
    // saat jadwalStartIndex belum di-set / bernilai 0 dan belum ada baris sama sekali
    if (typeof jadwalStartIndex === "undefined") {
        addJadwalRow();
    }
});

// Cari dokter berdasarkan poli untuk registration
document.addEventListener("DOMContentLoaded", function () {
    const poliSelect = document.getElementById("poli_id");
    if (!poliSelect) return;

    poliSelect.addEventListener("change", function () {
        const poliId = this.value;
        const dokterSelect = document.getElementById("dokter_id");
        const options = dokterSelect.querySelectorAll("option[data-poli-id]");

        dokterSelect.value = "";

        options.forEach((opt) => {
            const cocok = opt.dataset.poliId === poliId;
            opt.classList.toggle("d-none", !cocok);
            opt.disabled = !cocok;
        });
    });
});
