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
        $(this).toggleClass("bi-eye bi-eye-slash");
    });
    $("#togglePassword2").on("click", function () {
        const $input = $("#InputPassword2");
        const isHidden = $input.attr("type") == "password";

        $input.attr("type", isHidden ? "text" : "password");
        $(this).toggleClass("bi-eye bi-eye-slash");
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

// Cari Pasien Untuk Kunjungan
$(document).ready(function () {
    function renderPatientCards(pasiens) {
        $("#searchResults").find(".patient-hit").remove(); // bersihkan hasil pencarian sebelumnya

        const $template = $("#patientCardTemplate");

        $.each(pasiens, function (i, p) {
            // clone dari <template>, bukan bikin HTML string manual
            const $clone = $($template.prop("content"))
                .find(".patient-hit")
                .clone();

            $clone
                .attr("data-id", p.id)
                .attr("data-nama", p.nama)
                .attr("data-nik", p.nik)
                .attr("data-hp", p.no_telepon);

            $clone.find(".avatar-text").text(
                p.nama
                    .split(" ")
                    .map((w) => w[0])
                    .slice(0, 2)
                    .join("")
                    .toUpperCase(),
            );
            $clone.find(".nama-text").text(p.nama);
            $clone.find(".detail-text").text(`NIK ${p.nik} · ${p.no_telepon}`);

            $("#searchResults").append($clone);
        });
    }

    $("#searchBtn").on("click", function () {
        const q = $("#searchInput").val().trim();
        if (!q) return;

        $.get(
            "{{ route('pendaftaran.pasien.cari') }}",
            { q: q },
            function (pasiens) {
                if (pasiens.length === 0) {
                    $("#searchEmpty").removeClass("step-hidden");
                    $("#searchResults").addClass("step-hidden");
                    return;
                }
                $("#searchEmpty").addClass("step-hidden");
                renderPatientCards(pasiens);
                $("#searchResults").removeClass("step-hidden");
            },
        );
    });

    $("#searchInput").on("keydown", function (e) {
        if (e.key === "Enter") $("#searchBtn").click();
    });

    // Event delegation tetap dipakai — card hasil clone tadi baru ada
    // setelah pencarian, jadi harus didaftarkan lewat $(document), bukan $('.patient-hit')
    $(document).on("click", ".patient-hit", function () {
        const $card = $(this);

        $("#pasien_id").val($card.data("id"));
        $("#selNama").text($card.data("nama"));
        $("#selDetail").text(`NIK ${$card.data("nik")} · ${$card.data("hp")}`);
        $("#selNama-avatar").text(
            $card
                .data("nama")
                .split(" ")
                .map((w) => w[0])
                .slice(0, 2)
                .join("")
                .toUpperCase(),
        );

        $("#stepCari").addClass("step-hidden");
        $("#stepKunjungan").removeClass("step-hidden");
    });

    $("#gantiPasienBtn").on("click", function () {
        $("#stepKunjungan").addClass("step-hidden");
        $("#stepCari").removeClass("step-hidden");
        $("#pasien_id").val("");
    });
});
