"use strict";

(function ($, w) {
  "use strict";

  var $window = $(w);

  // Detect Safari browser (for floating disable)
  if (typeof window.easyCheckSafari === "undefined") {
    window.easyCheckSafari = (function () {
      var iOS = /iP(hone|ad|od)/i.test(navigator.userAgent) && !window.MSStream;
      if (iOS) {
        var allowedBrowser = /(Chrome|CriOS|OPiOS|FxiOS)/.test(navigator.userAgent);
        if (!allowedBrowser) {
          var isFireFox = "" === navigator.vendor;
          allowedBrowser = allowedBrowser || isFireFox;
        }
        var isSafari = /WebKit/i.test(navigator.userAgent) && !allowedBrowser;
      } else {
        var isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
      }
      return !!isSafari;
    })();
  }

  $window.on("elementor/frontend/init", function () {
      var EasyGlobalBadge = function EasyGlobalBadge($scope, $) {

      if (!$scope.hasClass('easy-gbadge-yes')) {
          return; 
      }
      var badgeData = $scope.data("easygbadge");

      if (!badgeData) {
          badgeData = $scope.find("[data-easygbadge]").data("easygbadge");
      }


      if (!badgeData) {
        return;
      }

      var id = $scope.data("id"),
        settings = badgeData;

      // Observe & generate badge
      generateGlobalBadge();

      /** ---------- Generate Badge ---------- **/
      function generateGlobalBadge() {
        var uniqueClass = "easy-global-badge-wrap-" + id;
        var badgeHtml = '<div class="easy-global-badge-wrap ' + uniqueClass + '">' + getBadgeHtml(settings) + "</div>";

        // Remove existing duplicates
        $scope.find("." + uniqueClass).remove();
        $scope.prepend(badgeHtml);

        // Handle icon type
        if (settings.icon) {
          if (settings.iconType === "icon" && settings.icon.library === "svg") {
            handleSvgIcon(settings.icon.value.url, id);
          } else if (settings.iconType === "lottie") {
            var $item = $scope.find(".easy-gb-lottie-icon");
            var animItem = lottie.loadAnimation({
              container: $item[0],
              loop: settings.icon.loop || true,
              path: settings.icon.url,
              autoplay: true,
            });
          }
        }

        // Floating animation
        if (settings.floating) {
          if ($scope.hasClass("easy-gb-disable-on-safari-yes") && window.easyCheckSafari) return;
          var target = "." + uniqueClass;
          applyFloatingEffects(settings.floating, target);
        }
      }

      /** ---------- Badge HTML ---------- **/
      function getBadgeHtml(settings) {
        var badgeHtml = '<div class="easy-badge-inner-area">';

        if (settings.text) {
          badgeHtml += '<span class="easy-global-badge-text">' + escapeHtml(settings.text) + "</span>";
        }

        if (settings.icon) {
          badgeHtml += '<span class="easy-gb-icon">';
          switch (settings.iconType) {
            case "icon":
              if (settings.icon.library !== "svg") {
                badgeHtml += '<i class="' + settings.icon.value + '"></i>';
              }
              break;

            case "image":
              badgeHtml += '<img class="easy-gb-img" src="' + settings.icon.url + '" alt="' + (settings.icon.alt || "badge img") + '">';
              break;

            case "lottie":
              badgeHtml +=
                '<div class="easy-gb-lottie-animation easy-gb-lottie-icon" data-lottie-url="' +
                settings.icon.url +
                '" data-lottie-loop="' +
                settings.icon.loop +
                '"></div>';
              break;
          }
          badgeHtml += "</span>";
        }

        badgeHtml += "</div>";
        return badgeHtml;
      }

      /** ---------- Escape HTML ---------- **/
      function escapeHtml(unsafe) {
        return unsafe.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
      }

      /** ---------- Handle SVG ---------- **/
      function handleSvgIcon(url, id) {
        var parser = new DOMParser();
        fetch(url)
          .then(function (response) {
            if (response.status !== 200) return;
            return response.text();
          })
          .then(function (text) {
            var parsed = parser.parseFromString(text, "text/html"),
              svg = parsed.querySelector("svg");
            $(svg).attr("class", "easy-gb-icon-svg");
            $scope.find(".easy-global-badge-wrap-" + id + " .easy-gb-icon").html(svg);
          });
      }

      /** ---------- Floating Animation ---------- **/
      function applyFloatingEffects(floating, target) {
        var animeSettings = {
          targets: target,
          loop: true,
          direction: "alternate",
          easing: "easeInOutSine",
        };

        // Translate
        if (floating.translate) {
          animeSettings.translateX = {
            value: [floating.translate.x_from || 0, floating.translate.x_to || 0],
            duration: floating.translate.speed || 1000,
          };
          animeSettings.translateY = {
            value: [floating.translate.y_from || 0, floating.translate.y_to || 0],
            duration: floating.translate.speed || 1000,
          };
        }

        // Rotate
        if (floating.rotate) {
          animeSettings.rotateX = {
            value: [floating.rotate.x_from || 0, floating.rotate.x_to || 0],
            duration: floating.rotate.speed || 1000,
          };
          animeSettings.rotateY = {
            value: [floating.rotate.y_from || 0, floating.rotate.y_to || 0],
            duration: floating.rotate.speed || 1000,
          };
          animeSettings.rotateZ = {
            value: [floating.rotate.z_from || 0, floating.rotate.z_to || 0],
            duration: floating.rotate.speed || 1000,
          };
        }

        // Scale
        if (floating.scale) {
          animeSettings.scaleX = {
            value: [floating.scale.x_from || 1, floating.scale.x_to || 1.2],
            duration: floating.scale.speed || 1000,
          };
          animeSettings.scaleY = {
            value: [floating.scale.y_from || 1, floating.scale.y_to || 1.2],
            duration: floating.scale.speed || 1000,
          };
        }

        // Opacity
        if (floating.opacity) {
          animeSettings.opacity = {
            value: [floating.opacity.from || 0, floating.opacity.to || 1],
            duration: floating.opacity.speed || 1000,
          };
        }

        // Blur / Grayscale (as filters)
        if (floating.blur || floating.grayscale) {
          var filterArr = [];
          if (floating.blur) {
            filterArr.push({
              value: [floating.blur.from, floating.blur.to],
              duration: floating.blur.speed,
            });
          }
          if (floating.grayscale) {
            filterArr.push({
              value: [floating.grayscale.from, floating.grayscale.to],
              duration: floating.grayscale.speed,
            });
          }
          animeSettings.filter = filterArr;
        }

        anime(animeSettings);
      }
    };

    // Bind to all frontend elements
    elementorFrontend.hooks.addAction( "frontend/element_ready/global", EasyGlobalBadge );
  });
})(jQuery, window);