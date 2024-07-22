function showCard(){
    const card = document.getElementById('create-card')
    card.style.display = 'block' 
}


function toggleCard() {
const card = document.getElementById('overlay-card');
card.style.display = (card.style.display === 'block') ? 'none' : 'block';
}




    document.addEventListener('DOMContentLoaded', function() {
        const productSearchInput = document.getElementById('product-search-input');
        const searchResults = document.getElementById('search-results').querySelector('table');
        const createButton = document.getElementById('create-button');
        const gravitaSelect = document.querySelector('#gravita-div select');
        const chosenResultsTable = document.getElementById('chosen-results').querySelector('table');
        const closeButton = document.getElementById('close-button')
        let dataArray = [];
        let isCreatingRequest = false;
    
        function updateCreateButtonVisibility() {
            const hasSelectedProducts = dataArray.length > 0;
            const allProductsHaveQuantities = dataArray.every(item => item.quantita && item.quantita > 0);
            const gravitaSelected = gravitaSelect.value !== '';
            
            if (hasSelectedProducts && allProductsHaveQuantities && gravitaSelected) {
                document.getElementById('create-div').style.display = 'block';
            } else {
                document.getElementById('create-div').style.display = 'none';
            }
        }
    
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
                                row.classList.add('pointer');

                                row.innerHTML = `
                                    <td><img src="inkspire-html/images/${product.url_immagine}" style="width: 40px"></td>
                                    <td>${product.nome}</td>
                                    <td>${product.colore}</td>
                                `;
                                row.addEventListener('click', function() {
                                    const selectedProduct = {
                                        id_var: product.var,
                                        img: product.url_immagine,
                                        nome: product.nome,
                                        colore: product.colore,
                                        quantita: 0
                                    };
    
                                    if (!dataArray.some(item => item.id_var === selectedProduct.id_var)) {
                                        dataArray.push(selectedProduct);
    
                                        const tabellaScelti = document.getElementById('chosen-results').querySelector('table');
                                        const selectedRow = document.createElement('tr');
                                        selectedRow.setAttribute('data-id', selectedProduct.id_var);
                                        selectedRow.classList.add('selected-row');
                                        selectedRow.innerHTML = `
                                            <td><img src="inkspire-html/images/${selectedProduct.img}" style="width: 40px"></td>
                                            <td>${selectedProduct.nome}</td>
                                            <td>${selectedProduct.colore}</td>
                                            <td><input type="text" class="quantita-input custom-input nome-input" placeholder="Quantità" value="0"></td>
                                            <td><div class="remove-product">&times;</div></td>
                                        `;
    
                                        selectedRow.querySelector('.remove-product').addEventListener('click', function() {
                                            selectedRow.remove();
                                            dataArray = dataArray.filter(item => item.id_var !== selectedProduct.id_var);
                                            updateCreateButtonVisibility();
                                        });
    
                                        selectedRow.querySelector('.quantita-input').addEventListener('input', function(event) {
                                            const newValue = parseInt(event.target.value);
                                            const product = dataArray.find(item => item.id_var === selectedProduct.id_var);
                                            if (product) {
                                                product.quantita = newValue;
                                                updateCreateButtonVisibility();
                                            }
                                        });
    
                                        tabellaScelti.appendChild(selectedRow);
                                        updateCreateButtonVisibility();
                                    }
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
    
        gravitaSelect.addEventListener('change', function() {
            updateCreateButtonVisibility();
        });
    
        createButton.addEventListener('click', function() {
            if (isCreatingRequest) return;  
            isCreatingRequest = true;
            
            const gravita = gravitaSelect.value;
            const dataEmissione = new Date().toISOString().split('T')[0]; 

            $.ajax({
                url: 'richiesta-produzione-crud.php',
                type: 'POST',
                data: {
                    state: 2,
                    data: dataEmissione,
                    gravita: gravita
                },
                success: function(response) {
                    if (response.success) {
                        const richiestaId = response.id;
                        const requests = dataArray.map(product => {
                            return $.ajax({
                                url: 'richiesta-produzione-crud.php',
                                type: 'POST',
                                data: {
                                    state: 5,
                                    id: richiestaId,
                                    variante: product.id_var,
                                    quantita: product.quantita
                                }
                            });
                        });
    
                            alert('Richiesta creata con successo!');
                            dataArray = [];
                            searchResults.innerHTML = '';
                            document.getElementById('chosen-results').querySelector('table').innerHTML = '';
                            productSearchInput.value = '';
                            gravitaSelect.value = '';
                            updateCreateButtonVisibility();
                            location.reload()

                       
                }},
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    isCreatingRequest = false;
                }
            });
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

    function closeCard() {
        dataArray = [];
        productSearchInput.value = '';
        searchResults.innerHTML = '';
        chosenResultsTable.innerHTML = '';
        gravitaSelect.value = '';
        updateCreateButtonVisibility();
        document.getElementById('create-card').style.display = 'none'; 
    }

    closeButton.addEventListener('click', closeCard);
    
});