document.addEventListener('DOMContentLoaded', function() {
    const orderSort = document.getElementById('order-sort');
    const ticketTableBody = document.getElementById('ticket-table-body');

    orderSort.addEventListener('change', function() {
        const selectedValue = orderSort.value.toLowerCase();
        const tableRows = ticketTableBody.querySelectorAll('tr');

        tableRows.forEach(row => {
            const status = row.getAttribute('data-status').toLowerCase();
            if (selectedValue === 'tutti' || status === selectedValue) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

        document.querySelectorAll('.view-button').forEach(button => {
            button.addEventListener('click', function() {
                console.log('clicked')
                const ordineCard = document.getElementById('overlay-card');
                const id = button.getAttribute('data-id');
    
                $.ajax({
                    url: 'ticket-admin-crud.php',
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
                            document.getElementById('card-title').textContent = 'Ordine #'+data.codice;
                            document.querySelector('#overlay-card .utente-data').textContent = `${data.email} il ${data.data} `;
                            document.querySelector('#overlay-card .problema').textContent = `${data.problema_nome}`;
                            document.querySelector('#overlay-card .descrizione').textContent = `${data.descrizione}`;
                            document.querySelector('#overlay-card .risposta').textContent = `${data.risposta}`;
                            if (data.stato.toLowerCase() === 'risolto'){
                                document.querySelector('#overlay-card .risposta').style.display = 'block';
                                document.querySelector('#overlay-card .risposta').textContent = `${data.risposta}`;
                                document.querySelector('#overlay-card .risposta-input').style.display = 'none'
                                const updateBtn = document.getElementById('update-button')
                                updateBtn.style.display = 'none'
                            }
                            if (data.stato.toLowerCase() === 'aperto'){
                                document.querySelector('#overlay-card .risposta').style.display = 'none';
                                document.querySelector('#overlay-card .risposta-input').style.display = 'block'
                                const updateBtn = document.getElementById('update-button')
                                updateBtn.style.display = 'block'
                            }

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

function toggleCard() {
    const ordineCard = document.getElementById('overlay-card');
    ordineCard.style.display = (ordineCard.style.display === 'block') ? 'none' : 'block';
}

