(function($){
    "use strict";

    const EasyElementsCustomCSS = {
        addCustomCss: (css, context) => {
            if (!context?.model) return css;

            const model = context.model;
            const settings = model.get('settings') ?? {};
            const customCSS = (typeof settings.get === 'function'
                ? settings.get('easy_custom_css') ?? settings.get('custom_css')
                : settings.easy_custom_css ?? settings.custom_css
            ) ?? '';

            if (!customCSS) return css;

            const selector = model.get('elType') === 'document'
                ? elementor.config.document.settings.cssWrapperSelector
                : `.elementor-element.elementor-element-${model.get('id')}`;

            return css + String(customCSS).replace(/selector/g, selector);
        },

        init: () => {
            elementor?.hooks?.addFilter('editor/style/styleText', EasyElementsCustomCSS.addCustomCss);
        }
    };

    $(window).on('elementor:init', EasyElementsCustomCSS.init);

})(jQuery);
