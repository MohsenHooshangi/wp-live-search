jQuery(document).ready(function($){
$('.keyword').on('keyup',function () {
    let keyword = $(this).val();
    if(keyword!=''){
        $.ajax({
            url: wc_ls_ajax.wc_ls_ajaxurl,
            type: "POST",
            dataType: "JSON",
            data: {
                action: "wc_live_search",
                keyword:keyword,
                _nonce:wc_ls_ajax._wc_ls_nonce
            },
            beforeSend: function () {
                $('.loading').show();
                $('#data-fetch li,#wc-ls-swiper-wrapper').css('opacity','.5');
            },
            success: function (response) {
                if(response){
                    $('#data-fetch').show();
                    $('.wc-ls-swiper').show();
                    $('#data-fetch').html(response.total_result);
                    $('#wc-ls-swiper-wrapper').html(response.total_slider_result);
                }
            },
            error: function (error) {
            },
            complete: function () {
                $('.loading').hide();
                $('#data-fetch li,#wc-ls-swiper-wrapper').css('opacity','1');
            },
        });

    }else{
        $('#data-fetch,#wc-ls-swiper-wrapper').html('');
       /* $('#wc-ls-swiper-wrapper').html('');*/

    }
})
})