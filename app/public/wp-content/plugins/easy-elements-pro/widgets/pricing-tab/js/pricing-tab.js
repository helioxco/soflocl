(function ($) {
    "use strict";
    
  const eelPricingTabs = ($scope) => {
		const $area = $scope.find(".eel-pricing-tab-area");
		if (!$area.length) return;

		/*=========== Tab Button Control ===========*/
		$area.each(function () {
			const $this = $(this);
			const $tabs = $this.find(".eel-tab-content");
			const $buttons = $this.find(".eel-tab-btn");

			if (!$buttons.length || !$tabs.length) return;

			// Tab button click
			$buttons.on("click", function () {
				const tabId = $(this).data("tab");
				$buttons.removeClass("active");
				$(this).addClass("active");

				$tabs.removeClass("open").hide();
				$this.find("#" + tabId).addClass("open").show();
			});

			// Open first tab by default
			$buttons.first().trigger("click");
		});

		/*=========== Switcher Control (Monthly and Yearly) ===========*/
		$area.each(function () {
			const $this = $(this);
			const $switcher = $this.find(".eelPriceSwitch");
			const $tabs = $this.find(".eel-tab-content");

			if ($tabs.length < 2 || !$switcher.length) return;

			const [$monthly, $yearly] = [$tabs.eq(0), $tabs.eq(1)];

			// Default Monthly open
			$monthly.addClass("open").show();
			$yearly.removeClass("open").hide();

			// Toggle switch
			$switcher.on("change", function () {
				const isYearly = $(this).is(":checked");
				$monthly.toggleClass("open", !isYearly).toggle(!isYearly);
				$yearly.toggleClass("open", isYearly).toggle(isYearly);
			});
		});
	};

    // Elementor frontend hook support
	$(window).on("elementor/frontend/init", () => {
		elementorFrontend.hooks.addAction( "frontend/element_ready/eel-pricing-tab.default", eelPricingTabs);
	});
})(jQuery);