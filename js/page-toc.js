jQuery(document).ready(function ($) {
  const sidenav = document.querySelector("#sidenav");

  window.addEventListener("scroll", function () {
    if (window.pageYOffset > 70) {
      sidenav.classList.add("active");
    } else {
      sidenav.classList.remove("active");
    }
  });

  // On Click - Nav Links, href change position
  $("#sidenav li a").click(function (event) {
    var id = $(this).attr("href");
    console.log(id);
    changePosition(id);
    event.preventDefault();
  });

  // nav scroll highlight (not working)
  const sections = document.querySelectorAll(".blog__content h2");
  const navLi = document.querySelectorAll("#sidenav li");
  window.onscroll = () => {
    var current = "";

    sections.forEach((section) => {
      const sectionTop = section.offsetTop;
      if (window.pageYOffset >= sectionTop - 200) {
        current = section.getAttribute("id");
      }
    });

    navLi.forEach((li) => {
      li.classList.remove("active");
      if (li.classList.contains(current)) {
        li.classList.add("active");
      }
    });
  };

  // Animate Change Position
  function changePosition(id) {
    id = id.replace("#", "");
    var target = $("[name='" + id + "']").offset().top;

    if ($(window).width() > 1200) {
      target = target - 160;
    } else {
      // small screen correction
      target = target - 120;
    }

    $("html, body").animate({ scrollTop: target }, 500);
    window.location.hash = id;
  }
});
