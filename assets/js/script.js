jQuery(document).ready(function($){

function updatePrice(){

let base_price = parseFloat($('.summary .price .amount').first().text().replace('$','')) || 0;
let extra = 0;

$('.wpa-addons input:checked, .wpa-addons select').each(function(){

let price = $(this).data('price');

if(price){
extra += parseFloat(price);
}

});

let total = base_price + extra;

$('.summary .price .amount').text('$'+total);

}

$(document).on('change','.wpa-addons input, .wpa-addons select',function(){
updatePrice();
});

});

$(document).on('change','.wpa-addons select',function(){

let selected = $(this).val();

$('.conditional-field').hide();

$('.conditional-field[data-condition="'+selected+'"]').show();

});