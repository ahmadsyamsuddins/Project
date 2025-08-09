let menu = document.querySelector("#menu-bars");
let navbar = document.querySelector(".navbar");

menu.onclick = () => {
  menu.classList.toggle("fa-bars");
  menu.classList.toggle("fa-xmark");
  navbar.classList.toggle("active");
};
window.onscroll = () => {
  menu.classList.remove("fa-bars");
  menu.classList.remove("fa-xmark");
  navbar.classList.remove("active");
};

document.querySelector("#search-icon").onclick = () => {
  document.querySelector("#search-form").classList.toggle("active");
};
document.querySelector("#close").onclick = () => {
  document.querySelector("#search-form").classList.remove("active");
};
var swiper = new Swiper(".home-slider", {
  // Menambahkan properti slidesPerView untuk memastikan hanya satu slide yang terlihat.
  slidesPerView: 1,
  // Menghapus atau mengatur spaceBetween menjadi 0 agar tidak ada celah antar slide.
  spaceBetween: 0,
  // Mengatur centeredSlides menjadi false agar slide tidak terpusat, tetapi dimulai dari kiri.
  centeredSlides: false,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  loop: true,
});
// Untuk SLide
