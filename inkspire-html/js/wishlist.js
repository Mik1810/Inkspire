function addToWishlist(event, varianteId) {
    event.preventDefault();
    console.log('addToWishlist', varianteId);

    $.ajax({
        url: 'wishlist.php',
        type: 'POST',
        data: {
            variante_id: varianteId
        },

        success: function(response) {
            console.log('response', response);
            const data = JSON.parse(response);
            if (data['code'] === 200) {

                const quantityElement = document.querySelector('#wishlist-quantity')

                quantityElement.classList.add('badge')
                quantityElement.innerText = data['wishlist-quantity'];

                console.log("Prodotto aggiunto alla wishlist: ", varianteId);
            } else {
                console.log("Impossibile aggiungere il seguente prodotto alla wishlist: ", varianteId);
            }
        },
    });

}
