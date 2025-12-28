/**
 * EM Maintenance - Admin JavaScript
 */
jQuery(document).ready(function ($) {

    // Media uploader for background image
    var mediaUploader;

    $('#em-upload-bg').on('click', function (e) {
        e.preventDefault();

        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        mediaUploader = wp.media({
            title: 'Select Background Image',
            button: {
                text: 'Use This Image'
            },
            multiple: false
        });

        mediaUploader.on('select', function () {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#em_maintenance_bg_image').val(attachment.url);
            $('#em-bg-preview').html('<img src="' + attachment.url + '" style="max-width:200px;">');
        });

        mediaUploader.open();
    });

    $('#em-remove-bg').on('click', function (e) {
        e.preventDefault();
        $('#em_maintenance_bg_image').val('');
        $('#em-bg-preview').html('');
    });

});
