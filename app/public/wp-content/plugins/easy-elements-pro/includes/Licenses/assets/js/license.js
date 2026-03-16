(function ($) {
    'use strict';

    function licenseAjax(action){
        var licenseKey = $('#easyel_license_key').val();
        $('#easyel_license_message').text('Processing...');

        $.post(easy_license_obj.ajax_url, {
            action: 'easyel_license_' + action,
            license_key: licenseKey,
            _ajax_nonce: easy_license_obj.nonce,
        }, function(response){
            $('#easyel_license_message').text(response.data.message );
            if(response.success){
                location.reload();
            }
        });
    }

    $('#easyel_activate').on('click', function(e){ 
        e.preventDefault(); 
        licenseAjax('activate'); 
    });
    $('#easyel_deactivate').on('click', function(e){ 
        e.preventDefault(); 
        licenseAjax('deactivate'); 
    });

})(jQuery);