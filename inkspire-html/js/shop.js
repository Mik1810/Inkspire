$(document).ready(function() {
    let page = $('#page').text();

    $('#viewAllProducts').on('click', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'get_all_products.php',
            type: 'POST',
            data: {page: page},

            success: function (response) {
                $('#list-cardbox').append(response);
                page++;
                $('#page').text(page);
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});