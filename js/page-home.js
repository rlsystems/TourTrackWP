jQuery(document).ready(function ($) {

  // Add click event handler for the "Read More" button
  $('#pricing-button').on('click', function() {
    const featuresSection = document.getElementById('section-features');
    if (featuresSection) {
      featuresSection.scrollIntoView({ behavior: 'smooth' });
    }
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
