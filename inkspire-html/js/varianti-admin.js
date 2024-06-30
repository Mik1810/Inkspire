document.addEventListener('DOMContentLoaded', function() {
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
            const url_immagine = 'url';
            fetch('varianti-admin-crud.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    state: 1,
                    colore: colore,
                    url_immagine: url_immagine,
                    prezzo: prezzo,
                    disponibilita: disponibilita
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
        });
    }

    function addDeleteEvent(icon) {
        icon.addEventListener('click', function() {
            const row = icon.closest('tr');
            row.remove();
        });
    }
});