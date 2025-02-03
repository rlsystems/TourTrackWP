jQuery(document).ready(function ($) {
  // hero -----------------------------------------------------------------------------------------------------
  new Swiper("#hero-slider", {
    slidesPerView: 1,
    watchSlidesProgress: true,
    autoHeight: true, // enable auto height
    updateOnImagesReady: true,

    calculateHeight: true,
    effect: "fade",
    fadeEffect: {
      crossFade: true,
    },
    autoplay: {
      delay: 3000,
    },
    disableOnInteraction: false,
  });

  // Add click event handler for the "Read More" button
  $('#pricing-button').on('click', function() {
    const featuresSection = document.getElementById('section-features');
    if (featuresSection) {
      featuresSection.scrollIntoView({ behavior: 'smooth' });
    }
  });


  // essentials --------------------------------------------------------------------------------------------------------
  var galleryThumbs = new Swiper("#gallery-thumbs", {
    spaceBetween: 10,
    slidesPerView: "auto",
    watchSlidesProgress: true,
    slideToClickedSlide: true,
  });

  new Swiper("#gallery-top", {
    spaceBetween: 10,
    thumbs: {
      swiper: galleryThumbs,
    },
    effect: "fade",
    fadeEffect: {
      crossFade: true,
    },
    on: {
      slideChange: function () {
        let activeIndex = this.activeIndex + 1;
        let nextSlide = document.querySelector(`#gallery-thumbs .swiper-slide:nth-child(${activeIndex + 1})`);
        let prevSlide = document.querySelector(`#gallery-thumbs .swiper-slide:nth-child(${activeIndex - 1})`);

        if (nextSlide && !nextSlide.classList.contains("swiper-slide-visible")) {
          this.thumbs.swiper.slideNext();
        } else if (prevSlide && !prevSlide.classList.contains("swiper-slide-visible")) {
          this.thumbs.swiper.slidePrev();
        }
      },
    },
  });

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
