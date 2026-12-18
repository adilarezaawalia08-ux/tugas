// Menampilkan konfirmasi sebelum menghapus produk
function konfirmasiHapus(namaProduk) {
  return confirm(`Apakah kamu yakin ingin menghapus ${namaProduk}?`);
}

// Mengatur accordion FAQ
document.addEventListener("DOMContentLoaded", function () {
  const faqButtons = document.querySelectorAll(".faq-question");

  faqButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      const jawaban = button.nextElementSibling;
      jawaban.classList.toggle("hidden");
    });
  });
});