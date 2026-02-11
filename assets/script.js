jQuery(document).ready(function($) {
    const modal = $('#wcnp-modal');

    $('.wcnp-card').on('click', function() {
        const card = $(this);
        const id = card.data('id');
        
        // Fill Modal Content
        $('#wcnp-modal-author').text(card.data('author'));
        $('#wcnp-modal-meta').text(card.data('date'));
        $('#wcnp-modal-text').text(card.data('content'));

        // Populate Order Details
        const orderDetails = $('#wcnp-modal-order-details');
        orderDetails.empty();
        orderDetails
            .append(
                $('<span>')
                    .append($('<strong>').text('Order #:'))
                    .append(document.createTextNode(` ${card.data('order-number')}`))
            )
            .append(
                $('<span>')
                    .append($('<strong>').text('Placed On:'))
                    .append(document.createTextNode(` ${card.data('order-date')}`))
            )
            .append(
                $('<span>')
                    .append($('<strong>').text('Total:'))
                    .append(document.createTextNode(` ${card.data('order-total')}`))
            );
        
        modal.css('display', 'flex').hide().fadeIn(250);

        // AJAX: Mark as Read
        if (card.hasClass('unread')) {
            $.ajax({
                url: wcnp_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'wcnp_mark_as_read',
                    note_id: id,
                    nonce: wcnp_ajax.nonce
                },
                success: function(res) {
                    if(res.success) {
                        card.removeClass('unread').addClass('read');
                    }
                }
            });
        }
    });

    // Close logic
    $('.wcnp-close, .wcnp-modal-overlay').on('click', function(e) {
        if (e.target !== this && !$(e.target).hasClass('wcnp-modal-overlay')) return; // Check if overlay itself was clicked
        modal.fadeOut(200);
    });

    // Handle ESC key
    $(document).keyup(function(e) {
        if (e.key === "Escape") {
            modal.fadeOut(200);
        }
    });
});
