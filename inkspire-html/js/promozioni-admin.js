document.addEventListener('DOMContentLoaded', function() {
    // Update
    document.querySelectorAll('.update-btn').forEach(button => {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const id = row.getAttribute('data-id');
            const prezzo = parseFloat(row.querySelector('.prezzo-input').value);
            $.ajax({
                url: 'promozioni-admin-crud.php',
                type: 'POST',
                data: {
                    state: 1,
                    id: id,
                    prezzo_nuovo: prezzo
                },
                success: function (response){
                    console.log('Server response:', response); 
                    
                    if (response.success) {
                        alert('Elemento aggiornato');
                    } else {
                        alert('Errore durante l\'aggiornamento: ' + response.message);
                    }
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                }               
            });
        });
    });

    // Delete
    document.querySelectorAll('.delete-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const id = icon.getAttribute('data-id');
            const isConfirmed = confirm('Sei sicuro di voler eliminare questo elemento?');
            if (isConfirmed) {
                $.ajax({
                    url: 'promozioni-admin-crud.php',
                    type: 'POST',
                    data: {
                        state: 2,
                        id: id
                    },
                    success: function (response){
                        console.log('Server response:', response); 
                        
                        if (response.success) {
                            alert('Elemento eliminato');
                            location.reload();
                        } else {
                            alert('Errore durante l\'operazione: ' + response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }               
                });
            }
        });
    });

    // Search
    const searchInput = document.getElementById('search-input');

    searchInput.addEventListener('input', function() {
        const searchText = searchInput.value.trim().toLowerCase();
        
        const tableRows = document.querySelectorAll('table tbody tr');
        
        tableRows.forEach(row => {
            const product = row.querySelector('.prodotto-span').textContent.toLowerCase();
        
            if (product.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Product search in overlay card
    const productSearchInput = document.getElementById('product-search-input');
    const searchResults = document.getElementById('search-results').querySelector('table');

    productSearchInput.addEventListener('input', function() {
        const searchText = productSearchInput.value.trim().toLowerCase();

        if (searchText.length > 0) {
            $.ajax({
                url: 'promozioni-admin-crud.php',
                type: 'GET',
                data: {
                    state: 3,
                    search: searchText
                },
                success: function(response) {
                    if (response.success) {
                        searchResults.innerHTML = '';
                        response.products.forEach(product => {
                            const row = document.createElement('tr');
                            row.setAttribute('data-id', product.id);
                            row.classList.add('custom-table-row');
                            row.classList.add('pointer');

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
                                    url: 'promozioni-admin-crud.php',
                                    type: 'GET',
                                    data: {
                                        state: 4,
                                        id: selectedProduct
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            tabellaVarianti.innerHTML = '';
                                            if (response.varianti.length > 0) {
                                            response.varianti.forEach(variante => {
                                                const row = document.createElement('tr');
                                                row.setAttribute('data-id', variante.id);
                                                row.classList.add('custom-table-row');
                                                row.classList.add('pointer');
                                                row.innerHTML = `
                                                    <td><img src="inkspire-html/images/${variante.url_immagine}"/ style="width: 40px"></td>
                                                    <td>${variante.colore}</td>
                                                    <td>${variante.prezzo}</td>
                                                `;
                                                row.addEventListener('click', function() {
                                                   tabellaVarianti.style.display = 'none';
                                                   titoloVarianti.style.display = 'none';
                                                   const prezzoSection = document.getElementById('prezzo-div')
                                                   prezzoSection.style.display = 'block';
                                                   const aggiungiButton = document.getElementById('aggiungi-btn')
                                                   aggiungiButton.setAttribute('data-id', variante.id)
                                                });
                                                tabellaVarianti.appendChild(row);
                                            });
                                        } else {
                                            tabellaVarianti.innerHTML = '<tr><td colspan="3">Questo prodotto è già in promozione</td></tr>';
                                        }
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

function showCard(){
    const card = document.getElementById('overlay-card')
    card.style.display = 'block' 
    document.getElementById('card-title').style.display = 'block';
    const searchResults = document.getElementById('product-search-input');
    searchResults.style.display = 'block';
    // Pulisce i risultati della ricerca
    searchResults.querySelector('table').innerHTML = '';

    document.getElementById('seleziona-varianti').style.display = 'none';
    document.getElementById('varianti-div').querySelector('table').innerHTML = '';
    document.getElementById('prezzo-div').style.display = 'none';
    document.getElementById('prezzo-input').value = '';
    
}

function toggleCard() {
        const card = document.getElementById('overlay-card');
    const productSearchInput = document.getElementById('product-search-input');
    const searchResults = document.getElementById('search-results').querySelector('table');
    const titoloVarianti = document.getElementById('seleziona-varianti');
    const tabellaVarianti = document.getElementById('varianti-div').querySelector('table');
    const prezzoSection = document.getElementById('prezzo-div');
    const prodottiDiv = document.getElementById('prodotti-div');

    card.style.display = (card.style.display === 'block') ? 'none' : 'block';

    document.getElementById('card-title').style.display = 'block';
    productSearchInput.style.display = 'block';
    searchResults.style.display = 'block';
    titoloVarianti.style.display = 'none';
    tabellaVarianti.style.display = 'block';
    prezzoSection.style.display = 'none';
    prodottiDiv.style.display = 'block';

    productSearchInput.value = '';
    searchResults.innerHTML = '';
    tabellaVarianti.innerHTML = '';
}

function addPromozione(){
    const nuovoPrezzo = parseFloat(document.getElementById('prezzo-input').value)
    const aggiungiButton = document.getElementById('aggiungi-btn')
    const variante = parseInt(aggiungiButton.getAttribute('data-id'))
    console.log('la variante è: '+variante)
    $.ajax({
        url: 'promozioni-admin-crud.php',
                    type: 'POST',
                    data: {
                        state: 5,
                        prodotto: variante,
                        nuovoPrezzo: nuovoPrezzo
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
}

