jQuery(document).ready( function($) {
    // Show premium upsell modal for locked snippets
    $(document).on('click', '.wbcr-inp-premium-snippet-button', function() {
        $('#winp-premium-snippet-modal').show();
    });
    
    // Импортировать выбранный сниппет из списка
    $( '.wbcr-inp-enable-snippet-button' ).click( function() {
        if ( confirm(winp_snippet_library.is_import) ) {
            var button = $(this);
            if (button.hasClass('disabled')) return;

            button.addClass('disabled');

            $.post(
                ajaxurl,
                {
                    action: 'winp_snippet_create',
                    winp_ajax_custom_list_nonce: $('#winp_ajax_custom_list_nonce').val(),
                    snippet_id: button.data('snippet'),
					common: button.data('common')
                },
                function(data) {
                    if (data) {
                        window.location = 'post.php?post=' + data + '&action=edit';
                    } else {
                        button.removeClass('disabled');
                        alert(winp_snippet_library.import_failed);
                    }
                }
            ).fail(function() {
                button.removeClass('disabled');
                alert(winp_snippet_library.import_failed);
            });
        }
    });
    
    // Close premium modal
    $(document).on('click', '#winp-modal-close', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#winp-premium-snippet-modal').hide();
    });
    
    $(document).on('click', '#winp-premium-snippet-modal', function(e) {
        if (e.target === this) {
            e.preventDefault();
            $('#winp-premium-snippet-modal').hide();
        }
    });

    // Удалить выбранный сниппет из списка
    $( '.wbcr-inp-delete-snippet-button' ).click( function() {
        if ( confirm(winp_snippet_library.is_delete) ) {
            var button = $(this);
            if (button.hasClass('disabled')) return;

            button.addClass('disabled');
            var snippet_id = button.data('snippet');

            $.post(
                ajaxurl,
                {
                    action: 'winp_snippet_delete',
					winp_ajax_snippet_delete_nonce: $('#winp_ajax_snippet_delete_' + snippet_id).val(),
                    snippet_id: snippet_id
                },
                function(data) {
                    if (data) {
                        window.location.reload();
                    } else {
                        button.removeClass('disabled');
                        alert(winp_snippet_library.delete_failed);
                    }
                }
            ).fail(function() {
                button.removeClass('disabled');
                alert(winp_snippet_library.delete_failed);
            });
        }
    });
});