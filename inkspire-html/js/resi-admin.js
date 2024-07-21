document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.view-button').forEach(button => {
        button.addEventListener('click', function() {
            const ordineCard = document.getElementById('overlay-card');
            const id = button.getAttribute('data-id');

            $.ajax({
                url: 'resi-admin-crud.php',
                type: 'GET',
                data: {
                    state: 1,
                    id: id
                },
                success: function(response) {
                    console.log('Server response:', response); 

                    if (response.success) {
                        const data = response.data;

                        ordineCard.style.display = 'block';
                        document.getElementById('card-title').textContent = 'Reso per Ordine #'+data.codice;
                        document.querySelector('#overlay-card .utente').textContent = `${data.email}`;
                        document.querySelector('#overlay-card .destinatario').textContent = `${data.nome} ${data.cognome}`;
                        const importo = Number(data.prezzo)+Number(data.spedizione)
                        document.querySelector('#overlay-card .importo').textContent = `€`+importo;
                        const statoSelect = document.getElementById('stato');
                        statoSelect.value = data.stato; 
                        statoSelect.setAttribute('data-id', data.reso_id);

                        $.ajax({
                            url: 'ordini-admin-crud.php',
                            type: 'GET',
                            data: {
                                state: 3,
                                id: data.id
                            },
                            success: function(response) {
                                if (response){
                                    const prodotti = response.data;
                                    console.log('Prodotti:', prodotti);
                                    let prodottiHtml = 'PRODOTTI:';
                                    prodotti.forEach(prodotto => {
                                        prodottiHtml += `<p>${prodotto.codice} - ${prodotto.colore} - Quantità: ${prodotto.quantita}</p>`;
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

    // Search
    const searchInput = document.getElementById('search-input');

    searchInput.addEventListener('input', function() {
        const searchText = searchInput.value.trim().toLowerCase();
        const tableRows = document.querySelectorAll('table tbody tr');
        
        tableRows.forEach(row => {
            const codice = row.querySelector('.codice-input').innerText.toLowerCase();
            if (codice.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
    });

    const orderSort = document.getElementById('order-sort');
    const tableBody = document.getElementById('table-body');

    orderSort.addEventListener('change', function() {
        const selectedValue = orderSort.value.toLowerCase();
        const tableRows = tableBody.querySelectorAll('tr');

        tableRows.forEach(row => {
            const status = row.getAttribute('data-status').toLowerCase();
            if (selectedValue === 'tutti' || status === selectedValue) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

});

function updateStatus() {
    const selectElement = document.getElementById('stato')
    const stato = selectElement.value;
    const id = selectElement.getAttribute('data-id');

    $.ajax({
        url: 'resi-admin-crud.php',
        type: 'POST',
        data: {
            state: 2,
            id: id,
            stato: stato
        },
        success: function(response) {
            console.log('Status update response:', response);
            if (response.success) {
                location.reload()
            } else {
                console.error('Errore durante l\'aggiornamento dello stato');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', xhr.responseText);
        }
    });
}

function toggleCard() {
    const ordineCard = document.getElementById('overlay-card');
    ordineCard.style.display = (ordineCard.style.display === 'block') ? 'none' : 'block';
}
