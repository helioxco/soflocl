(function (window, document, $, undefined) {
  "use strict";

  var EasyMegaMenu = {
    init: function () {
      this.addMegaMenuToggle();
      this.updateCheckboxValue();
      $(document)
        .on(
          "click.EasyMegaMenu",
          ".easyel-save-mega-menu",
          this.saveMenuOptions
        )
        .on(
          "click.EasyMegaMenu",
          ".easyel-mega-menu-opener",
          this.openMegaMenuModal
        )
        .on(
          "click.EasyMegaMenu",
          "#easyel-mega-menu-setting-modal .easyel-mega-menu-modal-closer",
          this.closeMegaMenuModal
        )
        .on(
          "click.EasyMegaMenu",
          "#easyel-mega-menu-editor-modal .easyel-mega-menu-modal-closer",
          this.closeMegaMenuEditorModal
        )
        .on(
          "click.EasyMegaMenu",
          ".easyel-save-mega-menu-item-options",
          this.updateMenuItemSettings
        )
        .on(
          "click.EasyMegaMenu",
          ".easyel-mega-menu-edit-template",
          this.editTemplate
        )
        .on(
          "click.EasyMegaMenu",
          ".easyel-mega-menu-add-template",
          this.createTemplate
        )
        .on(
          "click.EasyMegaMenu",
          ".easyel-mega-menu-delete-template",
          this.deleteTemplate
        )
    },
    addMegaMenuToggle: function () {
      let menuItemsIds = [];
      $('#menu-to-edit li.menu-item-depth-0').each(function () {
        let menuItemId = $(this).find('.menu-item-checkbox').data('menu-item-id');
        menuItemsIds.push(menuItemId);

        if ($(this).find('.easyel-mega-menu-opener').length === 0) {
          $(this)
            .find("label.item-title")
            .append(
              '<span class="easyel-mega-menu-opener" data-menu_item_id="' +
              menuItemId +
              '"><span class="dashicons dashicons-welcome-widgets-menus"></span>Mega Menu</span>'
            );
        }
      });

      if (menuItemsIds.length > 0) {
        $.ajax({
          type: 'POST',
          url: ajaxurl,
          data: {
            action: 'easyel_check_menu_item_template',
            menu_item_ids: menuItemsIds,
            nonce: easyMegaMenu.nonce,
          },
          cache: false,
          success: function (response) {
            if (response.success && response.data) {
              $.each(response.data, function (menuItemId, templateId) {
                if (templateId !== '') {
                  $('#menu-to-edit li .menu-item-checkbox[data-menu-item-id="' + menuItemId + '"]')
                    .closest('li')
                    .addClass('easyel-has-mega-menu');
                }
              });
            }
          }
        });
      }
    },
    updateCheckboxValue: function () {
      $('#easyel-mega-menu-setting-modal input[type="checkbox"]').each(
        function () {
          $(this).change(function () {
            if ($(this).prop("checked")) {
              $(this).val("on");
            } else {
              $(this).val("off");
            }
          });
        }
      );
    },
    openMegaMenuModal: function (that) {
      $("#easyel-mega-menu-setting-modal").css("display", "flex");
      $("div#easyel-mega-menu-setting-modal #tabs-nav li").removeClass(
        "active"
      );
      $("div#easyel-mega-menu-setting-modal #tabs-nav li:first-child").addClass(
        "active"
      );
      let menuItemId = $(this).attr("data-menu_item_id");
      $(".easyel-save-mega-menu-item-options").attr(
        "data-menu_item_id",
        menuItemId
      );
      // $(".easyel-delete-menu-item-options").attr(
      //   "data-menu_item_id",
      //   menuItemId
      // );
      EasyMegaMenu.showMegaMenuModalAjaxLoader($(this));
      EasyMegaMenu.getMenuItemOptions(menuItemId);
    },
    closeMegaMenuModal: function (e) {
      $(".easyel-mega-menu-modal").css("display", "none");
    },
    closeMegaMenuEditorModal: function (e) {
      $("#easyel-mega-menu-editor-modal").css("display", "none");
    },
    showMegaMenuModalAjaxLoader: function () {
      $(".easyel-mega-menu-modal .ajax-loader").css("display", "flex");
    },
    hideMegaMenuModalAjaxLoader: function () {
      $(".easyel-mega-menu-modal .ajax-loader").css("display", "none");
    },
   
    getMenuItemOptions: function (menu_item_id) {
      $.ajax({
        type: "POST",
        url: easyMegaMenu.ajax_url,
        data: {
          action: "easyel_mega_menu_get_menu_options",
          menu_item_id: menu_item_id,
          nonce: easyMegaMenu.nonce,
        },
        cache: false,
        success: function (response) {
          $("#easyel-mega-menu-setting-modal .tab-contents-wrapper").html(
            response
          );
          EasyMegaMenu.hideMegaMenuModalAjaxLoader($(this));
        },
      });
    },

    saveMenuOptions: function (that) {
      var spinner = $(this).parent().parent().find(".ajax-loader");
      spinner.addClass("show");

      let menu_id = $("#nav-menu-meta-object-id").val();

      var settings = {
        enable_menu:
          $(".rt_mega_menu_switch").is(":checked") === true ? "on" : "off",
      };

      $.ajax({
        type: "POST",
        url: easyMegaMenu.ajax_url,
        data: {
          action: "easyel_mega_menu_update_menu_options",
          actualAction: "saveMenuOptions",
          settings: settings,
          menu_id: menu_id,
          nonce: easyMegaMenu.nonce,
        },
        cache: false,
        success: function (response) {
          // $('.easyel-mega-menu-switch-wrapper .ajax-loader').removeClass('show');
          location.reload();
        },
      });
    },
    updateMenuItemSettings: function (that) {
      let footerAction = $(this).attr("data-action");
      EasyMegaMenu.showMegaMenuModalAjaxLoader($(this));
      let menu_id = $("#nav-menu-meta-object-id").val();
      let menu_item_id = $(this).attr("data-menu_item_id");
      let status_form = $("#easyel-mega-menu-setting-modal .form-status");

      let css = {};
      let settings = {};

      // Iterate over each input in the form
      $(".easyel_mega_menu_items_settings")
        .find("input, select")
        .each(function () {
          // Exclude the submit button from the values
          if (
            $(this).attr("type") !== "submit" &&
            $(this).attr("name") !== "search_rt_icon"
          ) {
            settings[$(this).attr("name")] = $(this).val();
          }
        });

      // Iterate over each input in the form
      $("#easyel_mega_menu_items_css")
        .find("input, select")
        .each(function () {
          // Exclude the submit button from the values
          if ($(this).attr("type") !== "submit") {
            css[$(this).attr("name")] = $(this).val();
          }
        });

      $.ajax({
        type: "POST",
        url: easyMegaMenu.ajax_url,
        data: {
          action: "easyel_mega_menu_update_menu_options",
          actualAction: "saveMenuItemSettings",
          settings: settings,
          css: css,
          menu_id: menu_id,
          menu_item_id: menu_item_id,
          nonce: easyMegaMenu.nonce,
        },
        cache: false,
        success: function (response) {
          if (response.success == true) {
            $(status_form).html(
              '<span class="easyel-mega-menu-text-success">Settings Saved!</span>'
            );
            setTimeout(() => {
              $(status_form).html("");
            }, 2000);
            EasyMegaMenu.hideMegaMenuModalAjaxLoader($(this));
            if (footerAction == "save-close") {
              EasyMegaMenu.closeMegaMenuModal();
            }
          }
        },
      });
    },
    editTemplate: function (e) {
      e.preventDefault();
      let template_id = $("#easyel-mega-menu-edit-template").attr(
        "data-template-id"
      );
      EasyMegaMenu.loadTemplateEditor(template_id);
    },
    createTemplate: function (e) {
      e.preventDefault();
      let menu_item_id = $("#easyel-mega-menu-add-template").attr(
        "data-menu-item-id"
      );

      let template_id = "";
      let template_data = "";
      let template_title = "";

      let template_select_el = $("select#easyel-mega-template-select");

      // create template
      $.ajax({
        type: "POST",
        url: easyMegaMenu.ajax_url,
        data: {
          action: "easyel_mega_menu_create_template",
          menu_item_id: menu_item_id,
          nonce: easyMegaMenu.nonce,
        },
        cache: false,
        success: function (response) {

          if (response.success == true) {
            template_data = response.data;
            template_id = template_data.id;
            template_title = template_data.title;

            if (template_id) {
              template_select_el.append('<option value="' + template_id + '">' + template_title + '</option>');
              // select the new template
              template_select_el.val(template_id);
              // update edit and delete button data attributes
              $("#easyel-mega-menu-edit-template").attr("data-template-id", template_id);
              $("#easyel-mega-menu-delete-template").attr("data-template-id", template_id);
              EasyMegaMenu.loadTemplateEditor(template_id, menu_item_id);
            }
          }
        },
      });

    },
    loadTemplateEditor: function (template_id = "", menu_item_id = "") {
      $("#easyel-mega-menu-editor-modal").css("display", "flex");
      //$("#easyel-mega-menu-setting-modal").css("display", "none");
      EasyMegaMenu.showMegaMenuModalAjaxLoader($(this));
      $.ajax({
        type: "POST",
        url: easyMegaMenu.ajax_url,
        data: {
          action: "easyel_mega_menu_edit_template",
          template_id: template_id,
          menu_item_id: menu_item_id,
          nonce: easyMegaMenu.nonce,
        },
        cache: false,
        success: function (response) {
          $("#easyel-mega-menu-template-iframe-wrap").html(response);
          // hide add new button
          $("#easyel-mega-menu-add-template").css("display", "none");
          $("#easyel-mega-menu-edit-template").css("display", "inline-flex");
          $("#easyel-mega-menu-delete-template").css("display", "inline-flex");
          setTimeout(() => {
            EasyMegaMenu.hideMegaMenuModalAjaxLoader($(this));
          }, 2000);
          setTimeout(() => {
            $("div#easyel-mega-menu-editor-modal .easyel-mega-menu-modal-closer").css("display", "block");
          }, 5000);
        },
      });
    },
    deleteTemplate: function (e) {
      e.preventDefault();
      let template_id = $("#easyel-mega-menu-delete-template").attr(
        "data-template-id"
      );
      let menu_item_id = $("#easyel-mega-menu-delete-template").attr(
        "data-menu-item-id"
      );
      EasyMegaMenu.showMegaMenuModalAjaxLoader($(this));
      $.ajax({
        type: "POST",
        url: easyMegaMenu.ajax_url,
        data: {
          action: "easyel_mega_menu_delete_template",
          template_id: template_id,
          menu_item_id: menu_item_id,
          nonce: easyMegaMenu.nonce,
        },
        cache: false,
        success: function (response) {

          $("#easyel-mega-menu-add-template").css("display", "inline-flex");
          $("#easyel-mega-menu-edit-template").css("display", "none");
          $("#easyel-mega-menu-delete-template").css("display", "none");

          $("select#easyel-mega-template-select").val('');
          $(document).find("select#easyel-mega-template-select option[value='" + template_id + "']").remove();
          EasyMegaMenu.hideMegaMenuModalAjaxLoader($(this));

        },
      });
    },
  };
  jQuery(document).ready(function ($) {
    if (easyMegaMenu.current_screen === 'nav-menus') {
      EasyMegaMenu.init();
    }
  });

    // tab js

   // Show the first tab and hide the rest
    $('div#easyel-mega-menu-setting-modal #tabs-nav li:first-child').addClass('active');
    $('div#easyel-mega-menu-setting-modal .tab-content').hide();
    $('div#easyel-mega-menu-setting-modal .tab-content:first').show();

    // Click function
    $('div#easyel-mega-menu-setting-modal #tabs-nav li').click(function(){
        $('div#easyel-mega-menu-setting-modal #tabs-nav li').removeClass('active');
        $(this).addClass('active');
        $('div#easyel-mega-menu-setting-modal .tab-content').hide();
        
        let activeTab = $(this).find('a').attr('href');
        $(activeTab).fadeIn();
        return false;
    });

})(window, document, jQuery);
