function showCard(){
    const card = document.getElementById('create-card')
    card.style.display = 'block' 
}


function toggleCard() {
const card = document.getElementById('overlay-card');
card.style.display = (card.style.display === 'block') ? 'none' : 'block';
}

/* function createNew(){
    const quantita = parseFloat(document.getElementById('qt-input').value)
    const aggiungiButton = document.getElementById('create-button')
    const variante = parseInt(aggiungiButton.getAttribute('data-id'))
    $.ajax({
        url: 'richiesta-produzione-crud.php',
                    type: 'POST',
                    data: {
                        state: 3,
                        prodotto: variante,
                        quantita: quantita
                    },
                    success: function (response){
                        console.log('Server response:', response); 
                        
                        if (response.success) {
                            alert('Elemento aggiunto');
                            location.reload();
                        } else {
                            alert('Errore durante l\'operazione: ' + response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    } 
    })
} */


document.addEventListener('DOMContentLoaded', function() {
    const productSearchInput = document.getElementById('product-search-input');
    const searchResults = document.getElementById('search-results').querySelector('table');

    productSearchInput.addEventListener('input', function() {
        const searchText = productSearchInput.value.trim().toLowerCase();

        if (searchText.length > 0) {
            $.ajax({
                url: 'richiesta-produzione-crud.php',
                type: 'GET',
                data: {
                    state: 4,
                    search: searchText
                },
                success: function(response) {
                    if (response.success) {
                        searchResults.innerHTML = '';
                        response.products.forEach(product => {
                            const row = document.createElement('tr');
                            row.setAttribute('data-id', product.id);
                            row.classList.add('custom-table-row');
                            row.innerHTML = `
                                <td><img src="inkspire-html/images/${product.url_immagine}"/ style="width: 40px"></td>
                                <td> ${product.nome}</td>
                                <td> ${product.colore}</td>
                            `;
                            row.addEventListener('click', function() {
    
                                const selectedProduct = {id_var: product.var, img:  product.url_immagine, nome: product.nome, colore: product.colore}
                                
                                const tabellaScelti = document.getElementById('chosen-results').querySelector('table');
                            
                                const row = document.createElement('tr');
                                row.setAttribute('data-id', selectedProduct.id_var);
                                row.classList.add('selected-row');
                                row.innerHTML = `
                                
                                <td><img src="inkspire-html/images/${selectedProduct.img}"/ style="width: 40px"></td>
                                <td> ${selectedProduct.nome} </td>
                                <td> ${selectedProduct.colore} </td>
                                <td><input type="text" id="quantita-input" placeholder="Quantità" class="custom-input quantita-input"></td>   
                                <td><div class="remove-product">  &times;  </div></td>
                                `;

                                row.querySelector('.remove-product').addEventListener('click', function() {
                                    row.remove();
                                });

                                tabellaScelti.appendChild(row);
        
                               
                            });
                            searchResults.appendChild(row);
                        });
                    } else {
                        console.error('Search error:', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                }
            });
        } else {
            searchResults.innerHTML = '';
        }
    });



 

    document.querySelectorAll('.view-button').forEach(button => {
        button.addEventListener('click', function() {
            const card = document.getElementById('overlay-card');
            const id = button.getAttribute('data-id');
            console.log(button)

            $.ajax({
                url: 'richiesta-produzione-crud.php',
                type: 'GET',
                data: {
                    state: 1,
                    id: id
                },
                success: function(response) {
                    console.log('Server response:', response); 

                    if (response.success) {
                        const data = response.data;

                        card.style.display = 'block';
                        document.querySelector('#overlay-card .data').textContent = `${data.data_emissione}`;
                        document.querySelector('#overlay-card .gravita').textContent = `${data.gravita}`;
                        $.ajax({
                            url: 'richiesta-produzione-crud.php',
                            type: 'GET',
                            data: {
                                state: 3,
                                id: id
                            },
                            success: function(response) {
                                if (response){
                                    const prodotti = response.data;
                                    console.log('Prodotti:', prodotti);
                                    let prodottiHtml = 'PRODOTTI: <br>';
                                    prodotti.forEach(prodotto => {
                                        prodottiHtml += `<img src="inkspire-html/images/${prodotto.url_immagine}"/ style="width: 40px">`;
                                        prodottiHtml += `<p>${prodotto.nome} - ${prodotto.colore} - Quantità: ${prodotto.quantita}</p> <br>`;
                                    });
                                    document.querySelector('#overlay-card .prodotti').innerHTML = prodottiHtml;

                                } else {
                                    console.error('Prodotti non trovati');
                                }
                            }
                        })
                    } else {
                        console.error('Ordine non trovato');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    });

    
});