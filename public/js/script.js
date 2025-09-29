const mainImage = document.getElementById("mainImage");
const thumbs = document.querySelectorAll(".thumb");

thumbs.forEach((thumb) => {
    thumb.addEventListener("click", () => {
        // ganti gambar utama
        mainImage.src = thumb.src;

        // reset border semua thumbnail
        thumbs.forEach((t) => t.classList.remove("border-red-500"));
        thumbs.forEach((t) => t.classList.add("border-transparent"));

        // aktifkan border di thumbnail yg diklik
        thumb.classList.remove("border-transparent");
        thumb.classList.add("border-red-500");
    });
});
