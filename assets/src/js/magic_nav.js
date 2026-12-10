import "./../scss/magic_nav.scss";

(function ($, elementor) {
  "use strict";

  const emkMagicNav = {
    onInit: function () {
      const E_FRONT = elementorFrontend;
      const map = {
        "em_kit_magic_nav.default": emkMagicNav.widget,
      };

      $.each(map, function (widgetName, callback) {
        E_FRONT.hooks.addAction("frontend/element_ready/" + widgetName, callback);
      });
    },

    widget: function ($scope) {
      const $root = $scope.find(".magic-nav").first();
      if (!$root.length) {
        return;
      }

      const scopeId = $scope.data("id") || "global";
      const ns = "emkitMagicNav." + scopeId;

      const initializeSticky = function () {
        $(window).off("scroll." + ns).off("resize." + ns);

        if (!$root.hasClass("magic-nav--sticky")) {
          return;
        }

        let $placeholder = $root.next(".magic-nav__sticky-placeholder");
        if (!$placeholder.length) {
          $placeholder = $("<div/>", {
            class: "magic-nav__sticky-placeholder",
            "aria-hidden": "true",
          }).insertAfter($root);
        }

        const root = $root.get(0);
        let ticking = false;

        const lengthToPixels = function (value) {
          const amount = parseFloat(value) || 0;
          if (value.indexOf("rem") !== -1) {
            return amount * (parseFloat(getComputedStyle(document.documentElement).fontSize) || 16);
          }
          if (value.indexOf("em") !== -1) {
            return amount * (parseFloat(getComputedStyle(root).fontSize) || 16);
          }
          return amount;
        };

        const getTopOffset = function () {
          const configuredOffset = getComputedStyle(root).getPropertyValue("--magic-nav-sticky-offset").trim();
          const adminBarOffset = document.body.classList.contains("admin-bar")
            ? (window.innerWidth <= 782 ? 46 : 32)
            : 0;

          return lengthToPixels(configuredOffset) + adminBarOffset;
        };

        const updateSticky = function () {
          const isStuck = $root.hasClass("is-stuck");
          const placeholder = $placeholder.get(0);
          const reference = isStuck ? placeholder : root;
          const bounds = reference.getBoundingClientRect();
          const originalTop = bounds.top + window.pageYOffset;
          const shouldStick = window.pageYOffset + getTopOffset() >= originalTop;

          if (shouldStick) {
            $placeholder.css({
              display: "block",
              height: bounds.height + "px",
            });
            root.style.setProperty("--magic-nav-sticky-left", bounds.left + "px");
            root.style.setProperty("--magic-nav-sticky-width", bounds.width + "px");
            $root.addClass("is-stuck");
          } else {
            $root.removeClass("is-stuck");
            $placeholder.css({
              display: "none",
              height: "0px",
            });
            root.style.removeProperty("--magic-nav-sticky-left");
            root.style.removeProperty("--magic-nav-sticky-width");
          }
        };

        const scheduleStickyUpdate = function () {
          if (ticking) {
            return;
          }

          ticking = true;
          window.requestAnimationFrame(function () {
            updateSticky();
            ticking = false;
          });
        };

        $(window)
          .on("scroll." + ns, scheduleStickyUpdate)
          .on("resize." + ns, scheduleStickyUpdate);

        updateSticky();
      };

      initializeSticky();

      const breakpoint = parseInt($root.data("breakpoint"), 10) || 1023;
      const $toggle = $root.find(".magic-nav__toggle");
      let $panel = $root.find(".magic-nav__panel");
      let $backdrop = $root.find(".magic-nav__backdrop");
      let $close = $root.find(".magic-nav__close");
      const isVertical = $root.hasClass("magic-nav--vertical");
      const $existingPortal = $(".magic-nav-portal[data-magic-nav-scope='" + scopeId + "']");

      // Escape Elementor overflow/transform stacking so the panel overlays page content.
      if ($panel.length) {
        $existingPortal.remove();
        const $portal = $("<div/>", {
          class: [
            "magic-nav-portal",
            "elementor-element-" + scopeId,
            $root.hasClass("magic-nav--panel-left") ? "magic-nav--panel-left" : "magic-nav--panel-right",
          ].join(" "),
          "data-magic-nav-scope": scopeId,
        });
        $portal.appendTo(document.body);
        $portal.append($panel);
        if ($backdrop.length) {
          $portal.append($backdrop);
        }
      } else if ($existingPortal.length) {
        $panel = $existingPortal.find(".magic-nav__panel");
        $backdrop = $existingPortal.find(".magic-nav__backdrop");
        $close = $existingPortal.find(".magic-nav__close");
      }

      const isMobile = function () {
        return window.matchMedia("(max-width: " + breakpoint + "px)").matches;
      };

      const openPanel = function () {
        $panel.addClass("is-open").attr("aria-hidden", "false");
        $backdrop.addClass("is-open").prop("hidden", false);
        $toggle.attr("aria-expanded", "true");
        document.body.classList.add("magic-nav-open");
      };

      const closePanel = function () {
        $panel.removeClass("is-open").attr("aria-hidden", "true");
        $backdrop.removeClass("is-open").prop("hidden", true);
        $toggle.attr("aria-expanded", "false");
        document.body.classList.remove("magic-nav-open");
        $panel.find(".menu-item-has-children.active").removeClass("active");
      };

      $toggle.off("click." + ns).on("click." + ns, function (event) {
        event.preventDefault();
        event.stopPropagation();
        if ($panel.hasClass("is-open")) {
          closePanel();
        } else {
          openPanel();
        }
      });

      $close.off("click." + ns).on("click." + ns, function (event) {
        event.preventDefault();
        closePanel();
      });

      $backdrop.off("click." + ns).on("click." + ns, function () {
        closePanel();
      });

      $(document)
        .off("keyup." + ns)
        .on("keyup." + ns, function (event) {
          if (event.key === "Escape" && $panel.hasClass("is-open")) {
            closePanel();
          }
        });

      $(window)
        .off("resize." + ns)
        .on("resize." + ns, function () {
          if (!isMobile() && $panel.hasClass("is-open")) {
            closePanel();
          }
        });

      // Submenu toggle: mobile panel always; vertical layout always; placeholder links on desktop.
      $root
        .find(".magic-nav__menu .menu-item-has-children > a")
        .add($panel.find(".magic-nav__mobile-menu .menu-item-has-children > a"))
        .off("click." + ns)
        .on("click." + ns, function (event) {
          const link = this;
          const parent = link.parentElement;
          const hasSubMenu = parent.querySelector(":scope > .sub-menu");
          const href = link.getAttribute("href");
          const isPlaceholder = !href || href === "#" || href === "";
          const inMobilePanel = !!link.closest(".magic-nav__panel");

          if (!hasSubMenu) {
            return;
          }

          if (isVertical || inMobilePanel || isPlaceholder || isMobile()) {
            event.preventDefault();
            parent.classList.toggle("active");

            parent.parentElement
              ?.querySelectorAll(":scope > .menu-item-has-children.active")
              .forEach(function (sibling) {
                if (sibling !== parent) {
                  sibling.classList.remove("active");
                }
              });
          }
        });
    },
  };

  let didInit = false;
  const boot = function () {
    if (typeof elementorFrontend === "undefined" || !elementorFrontend.hooks) {
      return false;
    }
    if (!didInit) {
      emkMagicNav.onInit();
      didInit = true;
    }
    return true;
  };

  if (!boot()) {
    $(elementor).on("elementor/frontend/init", boot);
  }
})(jQuery, window);
