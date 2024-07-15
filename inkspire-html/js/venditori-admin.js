document.addEventListener('DOMContentLoaded', function() {
    // Update
    document.querySelectorAll('.update-btn').forEach(button => {
        button.addEventListener('click', function() {
            console.log('sono qui')
            const row = button.closest('tr');
            const id = row.getAttribute('data-id');
            const nome = row.querySelector('#nome-input').value;
            const email = row.querySelector('#email-input').value;
            const piva = row.querySelector('#piva-input').value;
            const telefono = row.querySelector('#telefono-input').value;

            $.ajax({
                url: 'venditori-admin-crud.php',
                type: 'POST',
                data: {
                    state: 1,
                    id: id,
                    nome: nome,
                    email: email,
                    piva: piva,
                    telefono: telefono
                },
                success: function (response){
                    console.log('Server response:', response); 
                    
                        if (response.success) {
                            alert('Elemento aggiornato');
                            
                        } else {
                            alert('Errore durante l\'aggiornamento: ' + json.message);
                        }

                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                }               
             })

        });
    });

    // Delete 
    /* document.querySelectorAll('.delete-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const id = icon.getAttribute('data-id');
            const isConfirmed = confirm('Sei sicuro di voler eliminare questo elemento?');
            if (isConfirmed) {
                $.ajax({
                    url: 'prodotti-admin-crud.php',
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
                                alert('Errore durante l\'operazione: ' + json.message);
                            }
    
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }               
                 })
                
            }
        });
    }); */


    
});