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
    document.querySelectorAll('.delete-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const id = icon.getAttribute('data-id');
            const isConfirmed = confirm('Sei sicuro di voler eliminare questo elemento?');
            if (isConfirmed) {
                $.ajax({
                    url: 'venditori-admin-crud.php',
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
                 })
                
            }
        });
    }); 

    // Create
    document.getElementById('create-new').addEventListener('click', function() {
        const newRow = document.getElementById('new-vendor-row');
        newRow.style.display = '';

        addSaveEvent(newRow.querySelector('.save-btn'));
        addDeleteEvent(newRow.querySelector('.fa-times'));
    });

    function addSaveEvent(button) {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const nome = row.querySelector('.nome-input').value;
            const email = row.querySelector('.email-input').value;
            const piva = row.querySelector('.piva-input').value;
            const telefono = row.querySelector('.telefono-input').value;

            $.ajax({
                url: 'venditori-admin-crud.php',
                type: 'POST',
                data: {
                    state: 3,
                    nome: nome,
                    email: email,
                    piva: piva,
                    telefono: telefono
                },
                success: function (response){
                    console.log('Server response:', response); 
                    
                        if (response.success) {
                            alert('Elemento aggiunto con successo');
                            location.reload();
                        } else {
                            alert('Errore durante l\'inserimento: ' + json.message);
                        }

                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                }               
             })

        });
    }

    function addDeleteEvent(icon) {
        icon.addEventListener('click', function() {
            const row = icon.closest('tr');
            const nome = row.querySelector('.nome-input');
            const email = row.querySelector('.email-input');
            const piva = row.querySelector('.piva-input');
            const telefono = row.querySelector('.telefono-input');

            nome.value = ''
            email.value = ''
            piva.value = ''
            telefono.value = ''
            row.style = "display: none;";

        });
    }

 // Search
 const searchInput = document.getElementById('search-input');
 const newProductRow = document.getElementById('new-vendor-row');

 searchInput.addEventListener('input', function() {
     const searchText = searchInput.value.trim().toLowerCase();
     
     const tableRows = document.querySelectorAll('table tbody tr');
     
     tableRows.forEach(row => {
        const nome = row.querySelector('.nome-input').value.toLowerCase();
        const email = row.querySelector('.email-input').value.toLowerCase();
        const piva = row.querySelector('.piva-input').value.toLowerCase();

       
         if ( nome.includes(searchText) || email.includes(searchText) || piva.includes(searchText)) {
             row.style.display = '';
         } else {
             row.style.display = 'none';
         }
     });
     if (searchText === '') {
         newProductRow.style.display = 'none';
     }
 });

});