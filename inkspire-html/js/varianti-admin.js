document.addEventListener('DOMContentLoaded', function() {
    // create
    document.getElementById('create-new').addEventListener('click', function() {
        const newRow = document.getElementById('new-variante-row');
        newRow.style.display = '';

        addSaveEvent(newRow.querySelector('.save-btn'));
        addDeleteEvent(newRow.querySelector('.fa-times'));
    });

    function addSaveEvent(button) {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const colore = row.querySelector('.colore-input').value;
            const prezzo = parseFloat(row.querySelector('.prezzo-input').value);
            const disponibilita = row.querySelector('.disponibilita-input').value;
            const prodottoId = row.getAttribute('data-id');
            //const url_immagine = 'url';
            fetch('varianti-admin-crud.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    state: 1,
                    colore: colore,
                   // url_immagine: url_immagine,
                   prezzo: prezzo,
                   disponibilita: disponibilita,
                   prodottoId: prodottoId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Nuova variante aggiunta');
                    location.reload();
                } else {
                    alert('Errore nell\'aggiunta');
                }
            })
            .catch(error => console.error('Errore:', error));
        });
    }

    function addDeleteEvent(icon) {
        icon.addEventListener('click', function() {
            const row = icon.closest('tr');
            row.remove();
        });
    }

    // update
    document.querySelectorAll('.update-btn').forEach(button => {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const id = row.getAttribute('data-id');
            const colore = row.querySelector('.colore-input').value;
            const prezzo = parseFloat(row.querySelector('.prezzo-input').value);
            const disponibilita = parseInt(row.querySelector('.disponibilita-input').value);

            fetch('varianti-admin-crud.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    state: 2,
                    id: id,
                    colore: colore,
                    prezzo: prezzo,
                    disponibilita: disponibilita
                })
            })
            .then(response => response.text())
            .then(text => {
                console.log('Server response:', text);
                const data = JSON.parse(text);
                if (data.success) {
                    alert('Elemento aggiornato');
                } else {
                    alert('Errore durante l\'aggiornamento');
                }
            })
            .catch(error => {
                console.error('Errore di rete:', error);
                alert('Errore di rete: ' + error.message);
            });
        });
    });

    // delete
    document.querySelectorAll('.delete-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const id = icon.getAttribute('data-id');
            const isConfirmed = confirm('Sei sicuro di voler eliminare questo elemento?');
            if (isConfirmed) {
                fetch('varianti-admin-crud.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        state: 3,
                        id: id
                    })
                })
                .then(response => response.text()) 
                .then(text => {
                    
                    try {
                        const data = JSON.parse(text);
                        if (data.success) {
                            alert('Elemento eliminato');
                            location.reload();
                        } else {
                            alert('Errore durante l\'eliminazione dell\'elemento');
                        }
                    } catch (error) {
                        console.error('Errore di parsing JSON:', error);
                        alert('Errore di parsing della risposta del server.');
                    }
                })
                .catch(error => console.error('Errore:', error));
            }
        });
    });

    // Search
    const searchInput = document.getElementById('search-input');
    const newProductRow = document.getElementById('new-variante-row');

    searchInput.addEventListener('input', function() {
        const searchText = searchInput.value.trim().toLowerCase();
        
        const tableRows = document.querySelectorAll('table tbody tr');
        
        tableRows.forEach(row => {
            const color = row.querySelector('.colore-input').value.toLowerCase();
            if (color.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        if (searchText === '') {
            newProductRow.style.display = 'none';
        }
    });

    // update descrizione
    const descrizioneButton = document.getElementById('descrizione-btn');
    const text = document.getElementById('descrizione-input');

    descrizioneButton.addEventListener('click', function(){
        console.log('clicked')
        const id = text.getAttribute('data-id');
        const descrizione = text.value;
        fetch('prodotti-admin-crud.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                state: 4,
                id: id,
                descrizione: descrizione
            })
        })
        .then(response => response.text())
        .then(text => {
            console.log('Server response:', text);
            const data = JSON.parse(text);
            if (data.success) {
                alert('Elemento aggiornato');
            } else {
                alert('Errore durante l\'aggiornamento');
            }
        })
        .catch(error => {
            console.error('Errore di rete:', error);
            alert('Errore di rete: ' + error.message);
        });
    })
});