jQuery(document).ready(function ($) {
  const body = document.querySelector("#body");
  const navFixed = document.querySelector(".nav-main--fixed");
  const closeDemoButtons = document.querySelectorAll(".demo-close-button");
  const demo = document.querySelector(".demo");
  const burgerMenus = [...document.querySelectorAll(".burger")];
  const mobileMenu = document.querySelector(".mobile-menu");

  checkNav();

  //Demo Menu
  const modalButtons = [...document.querySelectorAll(".demo-modal-button")];
  modalButtons.forEach((item) => {
    item.addEventListener("click", () => {
      demo.style.display = "grid";
      setTimeout(function () {
        demo.classList.add("active");
      }, 10);

      body.classList.add("no-scroll");
    });
  });
  
  closeDemoButtons.forEach((button) => {
    button.addEventListener("click", () => {
      closeDemoModal();

    });
  });



  function closeDemoModal() {
    demo.style.display = "none";
    demo.classList.remove("active");
    body.classList.remove("no-scroll");
    burgerMenus.forEach((item) => {
      item.classList.remove("active");
    });
    mobileMenu.classList.remove("active");
  }

  //escape key close modals
  document.onkeydown = function (evt) {
    evt = evt || window.event;
    var isEscape = false;
    if ("key" in evt) {
      isEscape = evt.key === "Escape" || evt.key === "Esc";
    } else {
      isEscape = evt.keyCode === 27;
    }
    if (isEscape) {
      closeDemoModal();
    }
  };

  burgerMenus.forEach((item) => {
    item.addEventListener("click", () => {
      item.classList.toggle("active");
      mobileMenu.classList.toggle("active");
      body.classList.toggle("no-scroll");
    });
  });

  //show / hide fixed menu
  window.addEventListener("scroll", function () {
    checkNav();
  });

  function checkNav() {
    if (window.pageYOffset >= 300) {
      setTimeout(function () {
        navFixed.classList.add("active");
      }, 10);
    } else {
      navFixed.classList.remove("active");
    }
  }

  //Resize Window - Close menus
  $(window).resize(function () {
    if ($(window).width() > 800) {
      burgerMenus.forEach((item) => {
        item.classList.remove("active");
      });
      mobileMenu.classList.remove("active");
    }
  });
});
