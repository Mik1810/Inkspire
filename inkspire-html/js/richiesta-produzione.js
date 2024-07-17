function showCard(){
    const card = document.getElementById('overlay-card')
    card.style.display = 'block' 
}


function toggleCard() {
const card = document.getElementById('overlay-card');
card.style.display = (card.style.display === 'block') ? 'none' : 'block';
}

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
                    state: 1,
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
                                <td>${product.codice} -</td>
                                <td> ${product.nome}</td>
                            `;
                            row.addEventListener('click', function() {
                                console.log(`Selected product: ${product.id}`);
                                const selectedProduct = product.id;
                                document.getElementById('card-title').style.display = 'none';
                                productSearchInput.style.display = 'none';
                                searchResults.style.display ='none';
                                const titoloVarianti = document.getElementById('seleziona-varianti');
                                titoloVarianti.style.display = 'block';
                                const tabellaVarianti = document.getElementById('varianti-div').querySelector('table');
                                $.ajax({
                                    url: 'richiesta-produzione-crud.php',
                                    type: 'GET',
                                    data: {
                                        state: 2,
                                        id: selectedProduct
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            tabellaVarianti.innerHTML = '';
                                            
                                            response.varianti.forEach(variante => {
                                                const row = document.createElement('tr');
                                                row.setAttribute('data-id', variante.id);
                                                row.classList.add('custom-table-row');
                                                row.innerHTML = `
                                                    <td><img src="inkspire-html/images/${variante.url_immagine}"/ style="width: 40px"></td>
                                                    <td>${variante.colore}</td>
                                                `;
                                                row.addEventListener('click', function() {
                                                   tabellaVarianti.style.display = 'none';
                                                   titoloVarianti.style.display = 'none';
                                                   const qtSection = document.getElementById('qt-div')
                                                   qtSection.style.display = 'block';
                                                   const aggiungiButton = document.getElementById('create-button')
                                                   aggiungiButton.setAttribute('data-id', variante.id)
                                                });
                                                tabellaVarianti.appendChild(row);
                                            });
                                        
                                        } else {
                                            console.error('Search error:', response.message);
                                        }
                                    }
                                })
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
});