// ====menu====>
const menuBtn = document.getElementById("bars");
const navbar = document.querySelector(".navbar");

menuBtn.onclick = () => {
  menuBtn.classList.toggle("fa-times");
  navbar.classList.toggle("active");
  searchForm.classList.remove("active");
};

// =====search=====>
const searchBtn = document.getElementById("search");
const searchForm = document.querySelector(".form_search");

searchBtn.onclick = () => {
  searchForm.classList.toggle("active");
  menuBtn.classList.remove("fa-times");
  navbar.classList.remove("active");
};

// ======onscroll remove ======>

window.onscroll = () => {
  menuBtn.classList.remove("fa-times");
  navbar.classList.remove("active");
  searchForm.classList.remove("active");
};
