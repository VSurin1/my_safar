const textBlock = document.querySelector(".author__description");
const showMoreBtn = document.querySelector(".author__excerpt");
const text = textBlock.querySelector("p");
const initialText = text.textContent.split(" ").slice(0, 50).join(" ");
const fullText = text.textContent.trim();
const openGallery = document.querySelector(".gallery_experience");
const closeGallery = document.querySelector(".gallery-close-btn");
const fullPageGallery = document.querySelector(".full-page-gallery");
const body = document.body;

text.textContent = initialText + "...";

let isFullTextVisible = false;


openGallery.addEventListener("click", () => {
	fullPageGallery.style.display = "block";
	body.style.overflowY = "hidden";
});
closeGallery.addEventListener("click", () => {
	fullPageGallery.style.display = "none";
	body.style.overflowY = "visible";
});

let swiper = new Swiper(".swiper-container", {
	slidesPerView: 1,
	spaceBetween: 10,
	loop: true,
	pagination: {
		el: ".swiper-pagination",
		clickable: true,
		type: "fraction",
	},
	navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
	},
});
