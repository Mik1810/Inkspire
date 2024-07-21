$(document).ready(function() {
    $('#viewAllProducts').on('click', function(e) {
        e.preventDefault();

        const categoria = $('#order-sort').val();
        console.log("Fetching data...")
        fetch_data(categoria);

    });

    $('#order-sort').on('change', function() {
        // Ripulisco la pagina dalle card presenti
        $('#list-cardbox').empty();

        // Quando resetto la categoria reimposto il parametro page a 0
        $('#page').text(0);

        // Mi prendo la categoria selezionata
        let category = $('#order-sort').val();

        console.log(category);

        fetch_data(category);
    });

    function fetch_data(categoria) {
        console.log("Fetching data 2...")
        const pagina = $('#page').text();
        console.log(pagina)
        $.ajax({
            url: 'shop.php?',
            type: 'POST',
            data: {
                category: categoria,
                page: pagina,
            },

            success: function (response) {
                console.log("Data fetched...")
                console.log(response)
                populate_page(response)
                let page = $('#page').text()
                $('#page').text(++page);
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function populate_page(response) {
        const data = JSON.parse(response);
        let html_string = '';

        console.log("Response: ",data)

        for(let variante of data) {
            if(variante['prezzo_nuovo']) {
                html_string += `<div class="col-sm-6 col-md-4 col-lg-3"> 
                                            <div class="box prodotti-custom">
                                                <a href="detail.php?id=${variante['id_variante']}">
                                                    <div class="img-box">
                                                        <img class="image-products" src="inkspire-html/images/${variante['url_immagine']}" alt="">
                                                    </div>
                                                    <div class="detail-box">
                                                    <h6 class="title-card">${variante['nome']} - ${variante['colore']}</h6>
                                                    <div>
                                                        <h6 class="price-card">
                                                          <del>€
                                                          <span>
                                                            &nbsp;${variante['prezzo']}
                                                          </span>
                                                          </del>
                                                        </h6>
                                                        <h6 class="price-card">
                                                          €&nbsp;
                                                          <span>${variante['prezzo_nuovo']}</span>
                                                        </h6>
                                                      </div>
                                                    </div>
                                                    <div class="new">
                                                        <span>Promo</span>
                                                    </div>
                                                    <div class="heart-container">
                                                      <button type="submit" style="all: unset" onclick="addToWishlist(event, ${variante['id_variante']})">
                                                        <i class="heart far fa-heart"></i>
                                                      </button>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>`
            } else {
                html_string += `<div class="col-sm-6 col-md-4 col-lg-3"> 
                                            <div class="box prodotti-custom">
                                                <a href="detail.php?id=${variante['id_variante']}">
                                                    <div class="img-box">
                                                        <img class="image-products" src="inkspire-html/images/${variante['url_immagine']}" alt="">
                                                    </div>
                                                    <div class="detail-box">
                                                    <h6 class="title-card">${variante['nome']} - ${variante['colore']}</h6>
                                                    <h6 class="price-card">€ <span>&nbsp;${variante['prezzo']}</span></h6>
                                                    </div>
                                                    <div class="heart-container">
                                                      <button type="submit" style="all: unset" onclick="addToWishlist(event, ${variante['id_variante']})">
                                                        <i class="heart far fa-heart"></i>
                                                      </button>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>`;
            }
        }
        $('#list-cardbox').append(html_string);
    }

});

