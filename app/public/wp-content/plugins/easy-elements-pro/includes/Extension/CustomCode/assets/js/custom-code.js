(function ($) {
  "use strict";

  /* =====================================================
   * MAIN CONTROLLER
   * ===================================================== */
  const EasyEL = {
    init() {
      this.cacheDOM();
      this.bindEvents();
      this.loadExistingConditions();
    },

    cacheDOM() {
      this.$wrapper = $("#easyel-custom-code-conditions-wrapper");
      this.$addBtn = $("#easyel-custom-code-condition-add");
    },

    bindEvents() {
      const self = this;

      /* ADD ROW */
      self.$addBtn.on("click", function (e) {
        e.preventDefault();
        self.addConditionRow();
      });

      /* REMOVE ROW */
      $(document).on("click", ".easyel-custom-code-remove-row", function () {
        if ($(".easyel-custom-code-condition-row").length > 1) {
          $(this).closest(".easyel-custom-code-condition-row").remove();
        }
      });

      /* MAIN CHANGE */
      $(document).on("change", ".easyel-custom-code-condition-main", function () {
        const $main = $(this);
        const $row = $main.closest(".easyel-custom-code-condition-row");
        const $sub = $row.find(".easyel-custom-code-condition-sub");

        populateSubOptions($main, "all", function () {
          if ($main.val() === "entire-site") {
           $sub.hide();
            $row.find(".easyel-custom-code-condition-child-sub")
              .val("")
              .hide();
            return;
          }
          populateCustomChildSubOptions($sub, "");
        });
      });

      /* SUB CHANGE */
      $(document).on(
        "change",
        ".easyel-custom-code-condition-sub",
        function () {
          populateCustomChildSubOptions($(this), "");
        }
      );
    },

    /* =====================================================
     * ADD ROW
     * ===================================================== */
    addConditionRow() {
      const $firstRow = this.$wrapper
        .find(".easyel-custom-code-condition-row")
        .first();

      if (!$firstRow.length) return;

      const $row = $firstRow.clone();

      $row.find(".easyel-custom-code-include-type").val("include");
      $row.find(".easyel-custom-code-condition-main").val("entire-site");

      const $sub = $row.find(".easyel-custom-code-condition-sub");
      const $child = $row.find(".easyel-custom-code-condition-child-sub");

      $sub.empty().hide().data("selected-sub", "all");
      $child.empty().hide();

      this.$wrapper.append($row);
    },

    /* =====================================================
     * LOAD EXISTING DATA (EDIT MODE)
     * ===================================================== */

    loadExistingConditions() {
      $(".easyel-custom-code-condition-row").each(function() {
          const $row = $(this);
          const $main = $row.find(".easyel-custom-code-condition-main");
          const $sub = $row.find(".easyel-custom-code-condition-sub");
          const $childSub = $row.find(".easyel-custom-code-condition-child-sub");
          const $childHidden = $row.find(".easyel-child-sub-hidden");

          const selectedSub = $sub.data("selected-sub") || $sub.val() || "all";
          const selectedChild = $childHidden.val() || "";

          if ($main.val() === "entire-site") {
              $sub.hide();
              $childSub.hide();
              $childHidden.val("");
              return;
          }

          populateSubOptions($main, selectedSub, function() {
              populateCustomChildSubOptions($sub, selectedChild);
          });
      });
    }

  };

  /* =====================================================
   * SUB OPTIONS LOADER
   * ===================================================== */
  function populateSubOptions($mainSelect, selectedSub = "", callback = null) {
    const $row = $mainSelect.closest(".easyel-custom-code-condition-row");
    const $subSelect = $row.find(".easyel-custom-code-condition-sub");

    const mainValue = $mainSelect.val();

    /* HARD RESET */
    $subSelect.find("optgroup, option").remove().hide();

    if (mainValue === "entire-site") {
      $subSelect.append('<option value="all">All</option>');
      if (callback) callback();
      return;
    }

    $subSelect.show();

    const action =
      mainValue === "archives"
        ? "easyel_custom_code_get_archives"
        : "easyel_custom_code_get_singulars";

    $.ajax({
      url: easyel_custom_code_obj.ajax_url,
      type: "POST",
      data: { action },
      success(res) {
        if (!res.success) {
          if (callback) callback();
          return;
        }

        appendOptions($subSelect, res.data);

        if (mainValue === "archives") {
          if ($subSelect.find('option[value="all"]').length) {
            $subSelect
              .val("all")
              .prop("disabled", false)
              .trigger("change");
          }

          return;
        }

        /* ===============================
        * NORMAL CASE
        * =============================== */
        if (selectedSub) {
          $subSelect.val(selectedSub);
        }

        if (callback) callback();
      }

    });
  }

  /* =====================================================
   * APPEND OPTIONS SAFELY
   * ===================================================== */
 function appendOptions($select, data, selectedSub) {
  $select.find("optgroup, option").remove();

  /**
   * Convert slug to human readable
   * core_archive -> Core Archive
   */
  const prettifyLabel = label =>
    label
      .replace(/_/g, " ")
      .replace(/\b\w/g, l => l.toUpperCase());

  /**
   * ARRAY FORMAT
   */
  if (Array.isArray(data)) {
    const groups = {};

    data.forEach(item => {
      const group = item.group || "_ungrouped";
      if (!groups[group]) {
        groups[group] = [];
      }
      groups[group].push(item);
    });

    Object.keys(groups).forEach(group => {
    
      if (!groups[group].length) return;

      if (group !== "_ungrouped") {
        const $group = $("<optgroup>", {
          label: prettifyLabel(group),
        });

        groups[group].forEach(item => {
          $("<option>", {
            value: item.value,
            text: item.label,
          }).appendTo($group);
        });

        if ($group.children("option").length) {
          $select.append($group);
        }
      } else {
        groups[group].forEach(item => {
          $("<option>", {
            value: item.value,
            text: item.label,
          }).appendTo($select);
        });
      }
    });
  }

  /**
   * OBJECT FORMAT
   */
  else {
    Object.keys(data).forEach(group => {
      if (!Array.isArray(data[group]) || !data[group].length) return;

      const $group = $("<optgroup>", {
        label: prettifyLabel(group),
      });

      data[group].forEach(item => {
        $("<option>", {
          value: item.value,
          text: item.label,
        }).appendTo($group);
      });

      if ($group.children("option").length) {
        $select.append($group);
      }
    });
  }

  if (selectedSub) {
    $select.val(selectedSub);
  }
}


  /* =====================================================
   * CHILD SUB (SELECT2)
   * ===================================================== */
 

  function populateCustomChildSubOptions($subSelect, selectedChild = "") {
      if (!$subSelect || !$subSelect.length) return;

      const $row = $subSelect.closest(".easyel-custom-code-condition-row");
      const $childSub = $row.find(".easyel-custom-code-condition-child-sub");
      const $childHidden = $row.find(".easyel-child-sub-hidden");

      const type = String($subSelect.val() || "");
      const noChild = (easyel_custom_code_obj.no_child_sub || []).map(String);

      if (noChild.includes(type)) {
          if ($childSub.hasClass("select2-hidden-accessible")) $childSub.select2("destroy");
          $childSub.prop("disabled", true).hide();
          $childHidden.val("");
          return;
      }

      if ($childSub.hasClass("select2-hidden-accessible")) $childSub.select2("destroy");
      $childSub.prop("disabled", false).show().empty();

      let $dropdownParent = $row.closest(".easyel-custom-code-wrapper");
      if (!$dropdownParent.length) $dropdownParent = $(document.body);

      $childSub.select2({
          width: "300px",
          dropdownParent: $dropdownParent,
          placeholder: "Search...",
          allowClear: true,
          minimumInputLength: 0,
          ajax: {
              url: easyel_custom_code_obj.ajax_url,
              type: "POST",
              delay: 250,
              data: function(params) {
                  return {
                      action: "easyel_custom_code_get_child_sub_options",
                      nonce: easyel_custom_code_obj.nonce,
                      type: type,
                      search: params.term || ""
                  };
              },
              processResults: function(res) {
                  return res;
              },
              cache: true
          }
      });

      // ==========================================
      // PRESELECT (ID + Title)
      // ==========================================
      if (selectedChild) {
          $.ajax({
              url: easyel_custom_code_obj.ajax_url,
              type: "POST",
              data: {
                  action: "easyel_custom_code_get_child_sub_options",
                  nonce: easyel_custom_code_obj.nonce,
                  type: type,
                  search: "", 
              },
              success: function(res) {
                  if (!res || !Array.isArray(res.results)) return;

                  const selectedOption = res.results.find(item => String(item.id) === String(selectedChild));
                  if (selectedOption) {
                      const option = new Option(selectedOption.text, selectedChild, true, true);
                      $childSub.append(option).trigger("change");
                      $childHidden.val(selectedChild);
                  }
              }
          });
      }

      $childSub.on("change", function() {
          $childHidden.val($(this).val() || "");
      });
  }


  $(function($){
      const textarea = document.getElementById('easyel_custom_code');

      if (typeof wp !== 'undefined' && wp.codeEditor && textarea) {

          const settings = wp.codeEditor.defaultSettings ? _.clone(wp.codeEditor.defaultSettings) : {};
          settings.codemirror = _.extend({}, settings.codemirror, {
              mode: 'htmlmixed',
              lineNumbers: true,
              styleActiveLine: true,
              lineWrapping: true,
              theme: easyel_custom_code_obj.theme, 
          });

          const editor = wp.codeEditor.initialize(textarea, settings);

          window.easyelEditor = editor.codemirror;

          $(editor.codemirror.display.wrapper).css({
              display: 'block',
              border: '1px solid #d1d5db',
              borderRadius: '6px',
              fontSize: '14px',
              height: '250px'
          });

          $('#easyel_code_theme').on('change', function() {
              const selectedTheme = $(this).val();
              if (window.easyelEditor) {
                  window.easyelEditor.setOption('theme', selectedTheme);
              }
          });
      }
  });

  /* =====================================================
   * INIT
   * ===================================================== */
  $(document).ready(() => EasyEL.init());

})(jQuery);