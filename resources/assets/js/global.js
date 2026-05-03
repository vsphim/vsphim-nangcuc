$(document).ready(function () {
  function openSubMenu() {
    $(this).find(".header_menu-sub").css("display", "block");
  }

  function closeSubMenu() {
    $(this).find(".header_menu-sub").css("display", "none");
  }

  function toggleClass(elements, className) {
    elements.forEach(function (element) {
      element.classList.toggle(className);
    });
  }

  function removeClass(elements, className) {
    elements.forEach(function (element) {
      element.classList.remove(className);
    });
  }

  // Mouse over category menu on header
  $(".header_menu-list> .nav-item").bind("mouseover", openSubMenu);
  $(".header_menu-list> .nav-item").bind("mouseout", closeSubMenu);

  // Hide search header on out focus
  var searchHeader = document.getElementById("search-header");
  document.addEventListener("click", function (e) {
    if (!searchHeader.contains(e.target)) {
      searchHeader.classList.remove("active");
    }
  });

  // Mobile
  document.getElementById("mobile_menu").addEventListener("click", function () {
    toggleClass([document.getElementById("sidebar_menu"), this], "active");
    document.getElementById("sidebar_menu_bg").classList.add("active");
    removeClass(
      [document.getElementById("search"), document.getElementById("header")],
      "active"
    );
    document.body.classList.toggle("body-hidden");
  });

  document
    .querySelectorAll(".toggle-sidebar, #sidebar_menu_bg")
    .forEach(function (element) {
      element.addEventListener("click", function () {
        removeClass(
          [
            document.getElementById("sidebar_menu"),
            document.getElementById("mobile_menu"),
            document.getElementById("sidebar_menu_bg"),
            document.getElementById("search"),
            document.getElementById("header"),
          ],
          "active"
        );
        document.body.classList.remove("body-hidden");
      });
    });

  document
    .getElementById("mobile_search")
    .addEventListener("click", function () {
      toggleClass([document.getElementById("header"), this], "active");
    });

  // Desktop
  var desktopSearchButton = document.getElementById("search-button-desktop");
  desktopSearchButton.addEventListener("click", function (e) {
    searchHeader.classList.toggle("active");
    e.stopPropagation();
  });

  // Hide header on scroll
  (function () {
    var doc = document.documentElement;
    var w = window;

    var prevScroll = w.scrollY || doc.scrollTop;
    var curScroll;
    var direction = 0;
    var prevDirection = 0;

    var header = document.getElementById("header");

    var checkScroll = function () {
      /*
       ** Find the direction of scroll
       ** 0 - initial, 1 - up, 2 - down
       */

      curScroll = w.scrollY || doc.scrollTop;
      if (curScroll > prevScroll) {
        //scrolled up
        direction = 2;
      } else if (curScroll < prevScroll) {
        //scrolled down
        direction = 1;
      }

      if (direction !== prevDirection || curScroll === 0) {
        toggleHeader(direction, curScroll);
      }

      prevScroll = curScroll;
    };

    var toggleHeader = function (direction, curScroll) {
      if (direction === 2 && curScroll > 52) {
        //replace 52 with the height of your header in px
        header.classList.add("hide");
        header.classList.remove("has-bg");
        prevDirection = direction;
      } else if (direction === 1) {
        header.classList.remove("hide");
        if (curScroll > 0) {
          header.classList.add("has-bg");
        } else {
          header.classList.remove("has-bg");
        }
        prevDirection = direction;
      }
    };

    window.addEventListener("scroll", checkScroll);
  })();

  function search() {
    var kw = $("#search-text").val();
    kw = $.trim(kw);
    // kw = kw.replace(/\ /gi, "-");
    if (kw) {
      window.location.href = "?search=" + kw;
    }
    return false;
  }

  $("#search-text").keypress(function (e) {
    if (e.which == 13) {
      $("#search-form").submit();
      return false;
    }
  });

  $("#search-form").submit(function (e) {
    return search();
  });

  $("#search-button-mobile").click(function () {
    return search();
  });
});
