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

    const rispostaInput = document.getElementById('risposta-input')
    const button = document.getElementById('update-button');

    rispostaInput.addEventListener('input', function() {
        console.log('dentro event listener')
        const risposta = rispostaInput.value.trim(); 

        if (risposta === '') {
            button.classList.remove('pink-btn');
            button.classList.add('disabled-btn');
            button.disabled = true;
        } else {
            button.classList.remove('disabled-btn');
            button.classList.add('pink-btn');
            button.disabled = false;
        }
    })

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
                                const rispostaInput = document.querySelector('#overlay-card .risposta-input')
                                rispostaInput.style.display = 'block';
                                rispostaInput.value = '';
                                const updateBtn = document.getElementById('update-button')
                                updateBtn.style.display = 'block'
                                updateBtn.setAttribute('data-id', data.id)                        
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

        const searchInput = document.getElementById('search-input');

    searchInput.addEventListener('input', function() {
        const searchText = searchInput.value.trim().toLowerCase();
        const tableRows = document.querySelectorAll('table tbody tr');
        
        tableRows.forEach(row => {
            const codice = row.querySelector('.code-input').innerText.toLowerCase();
            if (codice.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
    }); 

    
    var btnApriPannello2 = document.getElementById('manage-problems');

    var pannello2 = document.getElementById('overlay-card-problem');

    btnApriPannello2.addEventListener('click', function() {
        pannello2.style.display = 'block';
    });

});

function toggleCard() {
    const ordineCard = document.getElementById('overlay-card');
    ordineCard.style.display = (ordineCard.style.display === 'block') ? 'none' : 'block';
}

function toggleCardProblems() {
    const problemCard = document.getElementById('overlay-card-problem');
    problemCard.style.display = (problemCard.style.display === 'block') ? 'none' : 'block';
}


function updateStatus() {
    const button = document.getElementById('update-button');
    const risposta = document.getElementById('risposta-input').value;
    const id = button.getAttribute('data-id');

        $.ajax({
            url: 'ticket-admin-crud.php',
            type: 'POST',
            data: {
                state: 2,
                id: id,
                risposta: risposta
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

// Adds new problem
function addProblem() {
    const problem = document.getElementById('problem-input').value;
    if (!problem) {
        alert('Il problema non può essere vuoto');
        return;
    }

    $.ajax({
        url: 'ticket-admin-crud.php',
        type: 'POST',
        data: {
            state: 3,
            problema: problem
        },
        success: function(response) {
            if (response.success) {
                alert('Problema aggiunto con successo');
                location.reload();
            } else {
                alert('Errore durante l\'aggiunta del problema: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Errore AJAX:', xhr.responseText);
        }
    });
}

// Deletes a problem
function deleteProblem() {
    const problem = document.getElementById('problem-list').value;
    if (problem == '0') {
        alert('Selezionare un problema da eliminare');
        return;
    }

    $.ajax({
        url: 'ticket-admin-crud.php',
        type: 'POST',
        data: {
            state: 4,
            id: problem
        },
        success: function(response) {
            if (response.success) {
                alert('Problema eliminato con successo');
                location.reload();
            } else {
                alert('Errore durante l\'eliminazione del problema: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Errore AJAX:', xhr.responseText);
        }
    });
}