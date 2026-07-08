/* TAM Quote Manager - Public JS */
(function($){
    'use strict';

    /* ---------------------------------------------------------------- *
     *  Quote submission form                                           *
     * ---------------------------------------------------------------- */
    $('#tqm-quote-form').on('submit', function(e){
        e.preventDefault();

        var $btn = $(this).find('.tqm-submit-btn');
        var $msg = $('#tqm-form-messages');

        $btn.prop('disabled', true).text( trioqumaPublic.i18n.submitting );
        $msg.removeClass('tqm-success tqm-error').html('');

        var data = $(this).serializeArray();
        data.push({ name:'action', value:'trioquma_submit_quote' });
        data.push({ name:'nonce',  value: trioqumaPublic.nonce });

        $.post( trioqumaPublic.ajaxurl, data )
            .done(function(res){
                if ( res.success ){
                    $msg.addClass('tqm-success').html(
                        '<p>' + res.data.message + '</p>'
                    ).show();
                    $btn.text('✅ Submitted!');
                    // Redirect to confirmation page
                    if ( res.data.quote_url ){
                        setTimeout(function(){
                            window.location.href = res.data.quote_url;
                        }, 1200);
                    }
                } else {
                    $msg.addClass('tqm-error').html(
                        '<p>' + res.data.message + '</p>'
                    ).show();
                    $btn.prop('disabled',false).text('📋 Submit Quote Request');
                }
            })
            .fail(function(){
                $msg.addClass('tqm-error').html('<p>' + trioqumaPublic.i18n.error + '</p>').show();
                $btn.prop('disabled',false).text('📋 Submit Quote Request');
            });
    });

    /* ---------------------------------------------------------------- *
     *  Quote view: live selected total                                 *
     * ---------------------------------------------------------------- */
    function updateSelectedTotal(){
        if ( ! $('#tqm-selected-total').length ) return;
        var total = 0;
        $('.tqm-item-check:checked').each(function(){
            var $row   = $(this).closest('tr');
            var qty    = parseInt( $row.find('td:nth-child(3)').text() ) || 1;
            // Get quoted price from the 5th td (index 4)
            var priceText = $row.find('td:nth-child(5)').text().replace(/[^0-9.]/g,'');
            var price  = parseFloat(priceText) || 0;
            total += price * qty;
        });
        $('#tqm-selected-total').html('<strong>' + formatPrice(total) + '</strong>');
    }

    function formatPrice(val){
        return (trioqumaPublic.currencySymbol || '') + parseFloat(val).toFixed(2);
    }

    $(document).on('change', '.tqm-item-check', updateSelectedTotal);
    updateSelectedTotal();

    /* ---------------------------------------------------------------- *
     *  Accept quote (buy selected items)                               *
     * ---------------------------------------------------------------- */
    $('#tqm-accept-form').on('submit', function(e){
        e.preventDefault();

        var selected = $('input[name="selected_items[]"]:checked');
        if ( selected.length === 0 ){
            alert( trioqumaPublic.i18n.select_one );
            return;
        }

        if ( ! confirm( trioqumaPublic.i18n.confirm_buy ) ) return;

        var $btn = $(this).find('.tqm-accept-btn');
        var $msg = $('#tqm-messages');

        $btn.prop('disabled', true).text( trioqumaPublic.i18n.accepting );
        $msg.html('');

        var data = $(this).serializeArray();
        data.push({ name:'action', value:'trioquma_accept_quote' });
        data.push({ name:'nonce',  value: trioqumaPublic.cusNonce });

        $.post( trioqumaPublic.ajaxurl, data )
            .done(function(res){
                if ( res.success ){
                    $msg.html('<p class="tqm-success-msg">'+res.data.message+'</p>');
                    if ( res.data.checkout_url ){
                        setTimeout(function(){
                            window.location.href = res.data.checkout_url;
                        }, 800 );
                    }
                } else {
                    $msg.html('<p class="tqm-error-msg">'+res.data.message+'</p>');
                    $btn.prop('disabled',false).text('🛒 Buy Selected Items');
                }
            })
            .fail(function(){
                $msg.html('<p class="tqm-error-msg">'+trioqumaPublic.i18n.error+'</p>');
                $btn.prop('disabled',false).text('🛒 Buy Selected Items');
            });
    });

    /* ---------------------------------------------------------------- *
     *  Decline quote                                                   *
     * ---------------------------------------------------------------- */
    $(document).on('click', '.tqm-decline-btn', function(){
        if ( ! confirm('Are you sure you want to decline this quote?') ) return;

        var quoteId = $('input[name="quote_id"]').val();
        var token   = $('input[name="token"]').val();
        var $btn    = $(this);
        $btn.prop('disabled', true);

        $.post( trioqumaPublic.ajaxurl, {
            action:   'trioquma_decline_quote',
            quote_id: quoteId,
            token:    token,
            nonce:    trioqumaPublic.cusNonce
        })
        .done(function(res){
            if ( res.success ){
                location.reload();
            } else {
                alert( res.data.message );
                $btn.prop('disabled',false);
            }
        });
    });

})(jQuery);
