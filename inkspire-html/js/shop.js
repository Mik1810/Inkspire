$(document).ready(function() {
    let page = $('#page').text();

    $('#viewAllProducts').on('click', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'get_all_products.php',
            type: 'POST',
            data: {page: page},

            success: function (response) {
                console.log(JSON.parse(response))
                let data = JSON.parse(response);
                let html_string = '';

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
                                                </a>
                                            </div>
                                        </div>`;
                    }
                }
                $('#list-cardbox').append(html_string);
                page++;
                $('#page').text(page);
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});