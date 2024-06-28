$(document).ready(function() {

    const variante_id = $('#variante-id').text();

    $('#button-addon1').on('click', function() {
        let quantity = parseInt($('#quantity-to-buy').text());
        if(quantity > 1) {
            $('#quantity-to-buy').text(--quantity);
        }
    });

    $('#button-addon2').on('click', function() {
        let quantity = parseInt($('#quantity-to-buy').text());
        $('#quantity-to-buy').text(++quantity);
    });

    $('#carrello-button').on('click', function(e) {
        e.preventDefault();
        const is_regalo = $('#is_regalo').is(':checked') ? 1 : 0;
        $.ajax({
            url: 'manage_cart.php',
            type: 'POST',
            data: {
                id: variante_id,
                is_regalo: is_regalo,
                action: "increase",
                quantity: $('#quantity-to-buy').text()
            },

            success: function (response) {
                console.log(JSON.parse(response))
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});