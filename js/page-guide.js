jQuery(document).ready(function ($) {
  const sidenav = document.querySelector(".guide__content__sidenav ul");
  const guideCloseButton = document.querySelector(".mobile-close-button");
  const guideMobileMenu = page_vars.isBlog ? document.querySelector(".blog-mobile-menu") : document.querySelector(".mobile-page-nav-menu");
  const guideOpenButton = document.querySelector(".mobile-page-nav-button");

  // secondary navigation 
  guideCloseButton.addEventListener("click", () => {
    guideMobileMenu.classList.remove("active");
  });
  guideOpenButton.addEventListener("click", () => {
    guideMobileMenu.classList.add("active");
  });
  document.addEventListener("click", (evt) => {
    const isMenu = guideMobileMenu.contains(evt.target);
    const isMenuOpen = guideMobileMenu.classList.contains("active");
    const isGuideOpenButton = guideOpenButton.contains(evt.target);

    if (isMenuOpen && !isMenu && !isGuideOpenButton) {
      guideMobileMenu.classList.remove("active");
    }
  });

  // on scroll down add fixed sidenav
  window.addEventListener("scroll", function () {

    let distanceToBottom = document.documentElement.scrollHeight - (window.innerHeight + window.scrollY);


    if (window.pageYOffset > 70 && distanceToBottom > 620) {
      sidenav.classList.add("active");
    } else {
      sidenav.classList.remove("active");
    }
  });

  // on resize remove active mobile menu
  window.addEventListener("resize", function () {
    guideMobileMenu.classList.remove("active");
  });

  // nav scroll highlight
  const sections = document.querySelectorAll(".guide__content h2");
  const navLi = document.querySelectorAll(".guide__content__sidenav li");
  window.onscroll = () => {
    var current = "";

    sections.forEach((section) => {
      const sectionTop = section.offsetTop;
      if (window.pageYOffset >= sectionTop - 200) {
        const innerDiv = section.querySelector("div");
          current = innerDiv.getAttribute("name");
      }
    });

    navLi.forEach((li) => {
      li.classList.remove("active");
      if (li.classList.contains(current)) {
        li.classList.add("active");
      }
      if (current == "" && navLi) {
        navLi[0].classList.add("active");
      }
    });
  };

  // On Click - Nav Links, href change position
  $(".guide__content__sidenav ul li a").click(function (event) {
    var id = $(this).attr("href");
    changePositionBlog(id);

    event.preventDefault();
  });
  

  // On Click - Blog Menu Links
  $(".blog-mobile-menu ul li a").click(function (event) {
    var id = $(this).attr("href");
    changePositionBlog(id);

    event.preventDefault();
    guideMobileMenu.classList.remove("active");

  });


  // Blog Change Position -- blog uses the generated headings
  function changePositionBlog(id) {
    id = id.replace("#", "");
    var target = $("[name='" + id + "']").offset().top;

    if ($(window).width() > 1200) {
      target = target - 160;
    } else {
      target = target - 120;
    }

    $("html, body").animate({ scrollTop: target }, 500);
    window.location.hash = id;
  }
});
