/* TAM Quote Manager - Admin JS */
(function($){
    'use strict';

    /* Live line-total + grand-total recalculation */
    function recalcTotals(){
        var grand = 0;
        $('.tqm-price-input').each(function(){
            var price = parseFloat($(this).val()) || 0;
            var qty   = parseInt($(this).data('qty')) || 1;
            var line  = price * qty;
            grand += line;
            $(this).closest('tr').find('.tqm-line-total').text( formatPrice(line) );
        });
        $('#tqm-grand-total').text( formatPrice(grand) );
    }

    function formatPrice(val){
        return trioqumaAdmin.currencySymbol
            ? trioqumaAdmin.currencySymbol + parseFloat(val).toFixed(2)
            : parseFloat(val).toFixed(2);
    }

    $(document).on('input change', '.tqm-price-input', recalcTotals);
    recalcTotals(); // run on load

    /* Send quote AJAX */
    $('#tqm-send-quote-form').on('submit', function(e){
        e.preventDefault();

        if ( ! confirm( trioqumaAdmin.i18n.confirm_send ) ) return;

        var $btn     = $('#tqm-send-quote-btn');
        var $spinner = $('.tqm-spinner');
        var $msg     = $('.tqm-send-msg');

        $btn.prop('disabled', true).text( trioqumaAdmin.i18n.sending );
        $spinner.css('visibility','visible');
        $msg.hide();

        var data = $(this).serializeArray();
        data.push({ name:'action', value:'trioquma_send_quote' });

        $.post( trioqumaAdmin.ajaxurl, data )
            .done(function(res){
                if ( res.success ){
                    $msg.text( res.data.message ).css('color','green').show();
                    $btn.text( trioqumaAdmin.i18n.sent );
                    setTimeout(function(){ location.reload(); }, 1500 );
                } else {
                    $msg.text( res.data.message ).css('color','red').show();
                    $btn.prop('disabled', false).text( '📧 Save & Send Quote to Customer' );
                }
            })
            .fail(function(){
                $msg.text( trioqumaAdmin.i18n.error ).css('color','red').show();
                $btn.prop('disabled', false).text( '📧 Save & Send Quote to Customer' );
            })
            .always(function(){
                $spinner.css('visibility','hidden');
            });
    });

})(jQuery);
