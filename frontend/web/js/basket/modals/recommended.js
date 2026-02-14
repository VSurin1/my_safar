function recommendation() {
    const recommendationBlock = document.querySelector(".recommendation-for-passport");
    const closeBtn = document.querySelector(".recommendation__close");

    if (!recommendationBlock) return;

    function openRecommendation() {
        recommendationBlock.style.display = "block";
        setTimeout(() => {
            recommendationBlock.classList.add("active");
            recommendationBlock.classList.remove("hide");
        }, 10);
    }

    function closeRecommendation() {
        recommendationBlock.classList.remove("active");
        recommendationBlock.classList.add("hide");
        setTimeout(() => {
            recommendationBlock.style.display = "none";
        }, 400);
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", closeRecommendation);
    }

    openRecommendation();
}