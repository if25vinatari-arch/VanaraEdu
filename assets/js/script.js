
document.addEventListener("DOMContentLoaded", function () {

    // Toggle sidebar untuk tampilan mobile
    const menuToggle = document.querySelector(".menu-toggle");
    const sidebar = document.querySelector(".sidebar");

    if (menuToggle && sidebar) {
        menuToggle.addEventListener("click", function () {
            sidebar.classList.toggle("show");
        });
    }

    // Menutup sidebar saat klik di luar sidebar
    document.addEventListener("click", function (event) {
        if (
            sidebar &&
            menuToggle &&
            !sidebar.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {
            sidebar.classList.remove("show");
        }
    });

    // Konfirmasi logout
    const logoutLinks = document.querySelectorAll(".logout-link");

    logoutLinks.forEach(function (link) {
        link.addEventListener("click", function (event) {
            const konfirmasi = confirm("Apakah Anda yakin ingin keluar?");

            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    });

    // Menampilkan tanggal hari ini
    const dateElements = document.querySelectorAll(".current-date");

    dateElements.forEach(function (element) {
        const tanggal = new Date();

        const options = {
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric"
        };

        element.textContent = tanggal.toLocaleDateString("id-ID", options);
    });

    // Toggle password pada halaman login
    const passwordInput = document.querySelector("#password");
    const togglePassword = document.querySelector("#toggle-password");

    if (passwordInput && togglePassword) {
        togglePassword.addEventListener("click", function () {
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                togglePassword.textContent = "Sembunyikan";
            } else {
                passwordInput.type = "password";
                togglePassword.textContent = "Tampilkan";
            }
        });
    }

    // Pencarian tabel
    const searchInput = document.querySelector("#searchInput");
    const table = document.querySelector("#dataTable");

    if (searchInput && table) {
        searchInput.addEventListener("input", function () {
            const keyword = searchInput.value.toLowerCase();
            const rows = table.querySelectorAll("tbody tr");

            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();

                if (text.includes(keyword)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    }


const searchUser = document.getElementById("searchUser");

if (searchUser) {
    searchUser.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll("#userTable tbody tr");

        rows.forEach(function (row) {
            const text = row.innerText.toLowerCase();

            row.style.display = text.includes(keyword)
                ? ""
                : "none";
        });
    });
}


const searchAdmin = document.getElementById("searchAdmin");

if (searchAdmin) {
    searchAdmin.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll("#adminTable tbody tr");

        rows.forEach(function (row) {
            const text = row.innerText.toLowerCase();

            row.style.display = text.includes(keyword)
                ? ""
                : "none";
        });
    });
}

// Pencarian Data Tutor
const searchTutor = document.getElementById("searchTutor");
const tutorTable = document.getElementById("tutorTable");

if (searchTutor && tutorTable) {
    searchTutor.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = tutorTable.querySelectorAll("tbody tr");

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();

            if (text.includes(keyword)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
}

// Pencarian Data Siswa
const searchSiswa = document.getElementById("searchSiswa");
const siswaTable = document.getElementById("siswaTable");

if (searchSiswa && siswaTable) {
    searchSiswa.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = siswaTable.querySelectorAll("tbody tr");

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(keyword) ? "" : "none";
        });
    });
}

// Pencarian Data Orang Tua
const searchOrangTua = document.getElementById("searchOrangTua");
const orangTuaTable = document.getElementById("orangTuaTable");

if (searchOrangTua && orangTuaTable) {
    searchOrangTua.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = orangTuaTable.querySelectorAll("tbody tr");

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(keyword) ? "" : "none";
        });
    });
}

// Pencarian Data Kursus
const searchKursus = document.getElementById("searchKursus");
const kursusTable = document.getElementById("kursusTable");

if (searchKursus && kursusTable) {
    searchKursus.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = kursusTable.querySelectorAll("tbody tr");

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(keyword) ? "" : "none";
        });
    });
}

// Pencarian Data Kelas
const searchKelas = document.getElementById("searchKelas");
const kelasTable = document.getElementById("kelasTable");

if (searchKelas && kelasTable) {
    searchKelas.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = kelasTable.querySelectorAll("tbody tr");

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(keyword) ? "" : "none";
        });
    });
}

// Pencarian Data Jadwal
const searchJadwal = document.getElementById("searchJadwal");
const jadwalTable = document.getElementById("jadwalTable");

if (searchJadwal && jadwalTable) {
    searchJadwal.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = jadwalTable.querySelectorAll("tbody tr");

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(keyword) ? "" : "none";
        });
    });
}

// Pencarian Data Pendaftaran
const searchPendaftaran = document.getElementById("searchPendaftaran");
const pendaftaranTable = document.getElementById("pendaftaranTable");

if (searchPendaftaran && pendaftaranTable) {
    searchPendaftaran.addEventListener("keyup", function () {
        const keyword = this.value.toLowerCase();
        const rows = pendaftaranTable.querySelectorAll("tbody tr");

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(keyword) ? "" : "none";
        });
    });
}

});