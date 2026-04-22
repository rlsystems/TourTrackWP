// Load YouTube API globally (outside jQuery)
let apiReady = false;

const tag = document.createElement("script");
tag.src = "https://www.youtube.com/iframe_api";
const firstScriptTag = document.getElementsByTagName("script")[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

// Global player variable
let player;

// This function must be global for the YouTube API to call it
function onYouTubeIframeAPIReady() {
  apiReady = true;
}

jQuery(document).ready(function ($) {
  // hero -----------------------------------------------------------------------------------------------------
  // YouTube player variable
  let player;

  // Initialize YouTube API
  function onYouTubeIframeAPIReady() {
    // Don't create the player yet - we'll do it when the modal opens
  }

  const videoModal = document.querySelector("#videoModal");
  const videoPlayButton = document.querySelector(".video-play-button");
  const videoCloseButton = document.querySelector(".video-close-button");

  videoPlayButton.addEventListener("click", () => {
    videoModal.style.display = "flex";
    body.classList.add("no-scroll");

    const playerContainer = document.getElementById("player-container");

    if (!player && apiReady) {
      try {
        player = new YT.Player("player-container", {
          height: "100%",
          width: "100%",
          videoId: "WeJJ_podYV8",
          playerVars: {
            autoplay: 1,
            playsinline: 1,
            rel: 0,
            modestbranding: 1,
          },
        });
      } catch (e) {
        console.error("Error creating YouTube player:", e);
        // Fallback: Create iframe directly
        playerContainer.innerHTML = `
        <iframe 
          src="https://www.youtube.com/embed/WeJJ_podYV8?autoplay=1&playsinline=1&rel=0&modestbranding=1" 
          title="YouTube video player" 
          frameborder="0" 
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
          allowfullscreen>
        </iframe>
      `;
      }
    } else if (player && player.playVideo) {
      player.playVideo();
    }
  });

  videoCloseButton.addEventListener("click", () => {
    closeModals();
  });

  const allModals = [...document.querySelectorAll(".modal")];
  window.onclick = function (event) {
    allModals.forEach((modal) => {
      if (event.target == modal) {
        closeModals();
      }
    });
  };

  function closeModals() {
    allModals.forEach((modal) => {
      modal.style.display = "none";
    });
    body.classList.remove("no-scroll");
    if (player) {
      player.stopVideo();
    }
  }

  // components -----------------------------------------------------------------------------------------------
  var componentsSwiper = new Swiper("#components-gallery-slider", {
    slidesPerView: 1,
    spaceBetween: 15,
    observer: true,
    observeParents: true,
    watchSlidesProgress: true,

    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      600: {
        slidesPerView: 1.5,
      },
    },
  });

  // components group filter buttons
  const componentFilterButtons = [...document.querySelectorAll(".component-filter-button")];
  componentFilterButtons.forEach((button) => {
    button.addEventListener("click", () => {
      var group = button.getAttribute("group");

      componentFilterButtons.forEach((button) => {
        button.classList.remove("active");
      });
      button.classList.add("active");
      filterComponentSlides(group);
    });
  });

  const componentSlides = [...document.querySelectorAll(".component-slide")];
  function filterComponentSlides(group) {
    componentSlides.forEach((item) => {
      if (group == "all") {
        item.style.display = "";
      } else {
        item.style.display = "none"; //loop each departure card, set all to display none
        if (item.getAttribute("group") == group) {
          item.style.display = "";
        }
      }
    });
    componentsSwiper.updateSize();
    componentsSwiper.updateSlides();
    componentsSwiper.updateProgress();
    componentsSwiper.updateSlidesClasses();
    componentsSwiper.slideTo(0);
    componentsSwiper.scrollbar.updateSize();
  }

  // frameworks --------------------------------------------------------------------------------------------
  const frameworksPanels = [...document.querySelectorAll(".frameworks-panel")];
  const frameworksButtons = [...document.querySelectorAll(".frameworks-button")];
  frameworksButtons.forEach((button) => {
    button.addEventListener("click", () => {
      var tabId = button.getAttribute("tab");

      frameworksButtons.forEach((button) => {
        button.classList.remove("active");
      });
      button.classList.add("active");

      frameworksPanels.forEach((panel) => {
        panel.classList.remove("active");
        var current = panel.getAttribute("tab");
        if (current == tabId) {
          panel.classList.add("active");
        }
      });
    });
  });
});
