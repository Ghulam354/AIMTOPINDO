import "./bootstrap";
// SET LANGUANGE

let currentLang = "id";

function toggleLanguage() {
    document.querySelectorAll(".lang").forEach((el) => {
        el.textContent = currentLang === "id" ? el.dataset.en : el.dataset.id;
    });

    currentLang = currentLang === "id" ? "en" : "id";
    event.target.textContent = currentLang === "id" ? "EN" : "ID";
}

//  VIDEO LOOP CONTROL

const video = document.getElementById("conceptVideo");

if (video) {
    const delay = 5000;

    video.addEventListener("ended", () => {
        setTimeout(() => {
            video.currentTime = 5;
            video.play();
        }, delay);
    });
}

Fancybox.bind("[data-fancybox='gallery']", {
    Thumbs: {
        autoStart: true,
    },

    Toolbar: {
        display: {
            left: ["infobar"],
            middle: [],
            right: ["zoom", "slideshow", "fullscreen", "close"],
        },
    },

    Carousel: {
        infinite: false,
    },

    Image: {
        zoom: true,
    },

    caption: function (fancybox, carousel, slide) {
        return `${slide.index + 1} of ${carousel.slides.length}<br>${slide.caption || ""}`;
    },
});
