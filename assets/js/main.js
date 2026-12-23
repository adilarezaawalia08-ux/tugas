
// ========================================
// FUNGSI KONFIRMASI HAPUS PRODUK
// ========================================
function initKonfirmasiHapus() {
    const tombolHapus = document.querySelectorAll(".btn-hapus");

    tombolHapus.forEach(function (tombol) {
        tombol.addEventListener("click", function (event) {
            event.preventDefault();

            const yakin = confirm(
                "Yakin ingin menghapus produk ini? Aksi ini tidak bisa dibatalkan."
            );

            if (yakin) {
                window.location.href = tombol.href;
            }
        });
    });
}

// ========================================
// FAQ ACCORDION EKSKLUSIF
// ========================================
function initFAQAccordion() {
    const faqButtons = document.querySelectorAll(".faq-question");

    faqButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const jawaban = button.nextElementSibling;

            if (!jawaban) return;

            const sedangTerbuka = !jawaban.classList.contains("hidden");

            faqButtons.forEach(function (item) {
                if (item.nextElementSibling) {
                    item.nextElementSibling.classList.add("hidden");
                }
            });

            if (!sedangTerbuka) {
                jawaban.classList.remove("hidden");
            }
        });
    });
}

// ========================================
// TOMBOL SALIN NOMOR TELEPON
// ========================================
function initCopyPhoneButton() {
    const tombolSalin = document.getElementById("salin-nomor");

    if (tombolSalin) {
        tombolSalin.addEventListener("click", function () {
            navigator.clipboard.writeText("0812-3456-7890")
                .then(function () {
                    alert("Nomor telepon berhasil disalin!");
                })
                .catch(function () {
                    alert("Nomor gagal disalin.");
                });
        });
    }
}

// ========================================
// MENU MOBILE
// ========================================
function initMobileMenu() {
    const tombolMenu = document.getElementById("mobile-menu-toggle");
    const menuNavigasi = document.getElementById("nav-menu");

    if (tombolMenu && menuNavigasi) {
        tombolMenu.addEventListener("click", function () {
            const sedangTerbuka =
                tombolMenu.getAttribute("aria-expanded") === "true";

            tombolMenu.setAttribute("aria-expanded", String(!sedangTerbuka));
            tombolMenu.textContent = sedangTerbuka
                ? "☰ Menu"
                : "✕ Tutup Menu";

            menuNavigasi.classList.toggle("hidden");
        });
    }
}

// ========================================
// DARK MODE
// ========================================
function initDarkMode() {
    const tombolDarkMode = document.getElementById("dark-mode-toggle");

    if (tombolDarkMode) {
        tombolDarkMode.addEventListener("click", function () {
            document.body.classList.toggle("dark-mode");

            tombolDarkMode.textContent =
                document.body.classList.contains("dark-mode")
                    ? "☀️ Light Mode"
                    : "🌙 Dark Mode";
        });
    }
}

// ========================================
// MODAL
// ========================================
function initModal() {
    const tombolBuka = document.querySelectorAll("[data-modal-open]");
    const semuaModal = document.querySelectorAll("[data-modal]");
    const tombolTutup = document.querySelectorAll("[data-modal-close]");

    function tutupModal(modal) {
        modal.classList.add("hidden");
        modal.setAttribute("aria-hidden", "true");
    }

    tombolBuka.forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            const idModal = tombol.getAttribute("data-modal-open");
            const modal = document.getElementById(idModal);

            if (modal) {
                modal.classList.remove("hidden");
                modal.setAttribute("aria-hidden", "false");
            }
        });
    });

    tombolTutup.forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            const modal = tombol.closest("[data-modal]");

            if (modal) {
                tutupModal(modal);
            }
        });
    });

    semuaModal.forEach(function (modal) {
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                tutupModal(modal);
            }
        });
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            semuaModal.forEach(function (modal) {
                tutupModal(modal);
            });
        }
    });
}

// ========================================
// TABS
// ========================================
function initTabs() {
    const semuaGrupTabs = document.querySelectorAll("[data-tabs]");

    semuaGrupTabs.forEach(function (grup) {
        const tombolTabs = grup.querySelectorAll("[data-tab-button]");
        const panelTabs = grup.querySelectorAll("[data-tab-panel]");

        if (tombolTabs.length === 0 || panelTabs.length === 0) return;

        function aktifkanTab(namaTab) {
            tombolTabs.forEach(function (tombol) {
                const aktif =
                    tombol.getAttribute("data-tab-button") === namaTab;

                tombol.setAttribute("aria-selected", String(aktif));
                tombol.classList.toggle("active", aktif);
            });

            panelTabs.forEach(function (panel) {
                const aktif =
                    panel.getAttribute("data-tab-panel") === namaTab;

                panel.classList.toggle("hidden", !aktif);
            });
        }

        tombolTabs.forEach(function (tombol) {
            tombol.addEventListener("click", function () {
                aktifkanTab(tombol.getAttribute("data-tab-button"));
            });
        });

        const tabAwal = grup.querySelector(
            '[data-tab-button][aria-selected="true"]'
        );

        aktifkanTab(
            tabAwal
                ? tabAwal.getAttribute("data-tab-button")
                : tombolTabs[0].getAttribute("data-tab-button")
        );
    });
}

// ========================================
// MENJALANKAN SEMUA FUNGSI
// ========================================
document.addEventListener("DOMContentLoaded", function () {
    initKonfirmasiHapus();
    initFAQAccordion();
    initCopyPhoneButton();
    initMobileMenu();
    initDarkMode();
    initModal();
    initTabs();
});
