document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.view-button').forEach(button => {
        button.addEventListener('click', function() {
            const ordineCard = document.getElementById('overlay-card');
            const id = button.getAttribute('data-id');

            $.ajax({
                url: 'ordini-admin-crud.php',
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

                       
                        document.getElementById('card-title').textContent = data.codice;
                        document.querySelector('#overlay-card .indirizzo').textContent = `${data.via}, ${data.civico}, ${data.citta}, ${data.provincia}`;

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
