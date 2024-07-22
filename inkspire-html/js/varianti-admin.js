    // update descrizione
    function updateDescrizione(event) {
        let target = event.target;
        const id = target.getAttribute('data-id')
        const descrizione = target.parentNode.querySelector('#descrizione-input').value.trim();  
        
        $.ajax({
            url: 'prodotti-admin-crud.php',
            type: 'POST',
            data: {
                state: 4,
                id: id,
                descrizione: descrizione
            },
            success: function (response){
                console.log('Server response:', response); 
                console.log('descr: ', descrizione, 'fine')
                    if (response.success) {
                        alert('Descrizione aggiornata');
                    } else {
                        alert('Errore durante l\'aggiornamento: ' + json.message);
                    }

            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }  


        })
    }

document.addEventListener('DOMContentLoaded', function() {
    // create
    document.getElementById('create-new').addEventListener('click', function() {
        const newRow = document.getElementById('new-variante-row');
        newRow.style.display = '';

        const button = document.getElementById('pic-btn-new')
        button.addEventListener('click', function(){
            const fileInput = document.getElementById('file-input')
            fileInput.click()

            fileInput.addEventListener('change', function(event){
                const file = event.target.files[0];
                const formData = new FormData();
                formData.append('file', file);

                $.ajax({
                    url: 'upload.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false, 
                    success: function(response) {
                        console.log('Server response:', response);

                        try {
                            const jsonResponse = JSON.parse(response);
                            if (jsonResponse.success) {
                                const filePath = jsonResponse.file_path;
                                console.log('File path:', filePath);

                                const imagePreview = document.getElementById('image-preview');
                                imagePreview.src = filePath;

                                const fileName = filePath.split('/').pop();
                                console.log('File name:', fileName);

                                newRow.setAttribute('data-file-path', fileName);

                            } else {
                                alert('Errore durante il caricamento: ' + jsonResponse.message);
                            }
                        } catch (error) {
                            console.error('Errore durante il parsing della risposta:', error);
                        }
                      },
                      error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                      }
                });
            })
        })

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
            const url = row.getAttribute('data-file-path');
            

            $.ajax({
                url: 'varianti-admin-crud.php',
                type: 'POST',
                data: {
                    state: 1,
                    colore: colore,
                   url_immagine: url,
                   prezzo: prezzo,
                   disponibilita: disponibilita,
                   prodottoId: prodottoId
                },
                success: function (response){
                    console.log('Server response:', response); 
                    
                        if (response.success) {
                            alert('Elemento aggiunto');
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
            const coloreInput = row.querySelector('.colore-input');
            const prezzoInput = row.querySelector('.prezzo-input');
            const dispoInput = row.querySelector('.disponibilita-input');
    
            row.setAttribute('data-file-path', '')
            row.querySelector('.image-preview').src = '';


            if (coloreInput) coloreInput.value = '';
            if (prezzoInput) prezzoInput.value = '';
            if (dispoInput) dispoInput.value = '';

            row.style = "display: none;";
        });
    }

    // update
    document.querySelectorAll('.update-btn').forEach(button => {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const id = row.getAttribute('data-id');
            console.log('id: '+id)
            const colore = row.querySelector('.colore-input').value;
            const prezzo = parseFloat(row.querySelector('.prezzo-input').value);
            const disponibilita = parseInt(row.querySelector('.disponibilita-input').value);

            $.ajax({
                url: 'varianti-admin-crud.php',
                type: 'POST',
                data: {
                    state: 2,
                    id: id,
                    colore: colore,
                    prezzo: prezzo,
                    disponibilita: disponibilita
                },
                success: function (response){
                    console.log('Server response:', response); 
                    
                        if (response.success) {
                            alert('Elemento aggiornato');
                            //location.reload();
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

    // delete
    document.querySelectorAll('.delete-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const id = icon.getAttribute('data-id');
            const isConfirmed = confirm('Sei sicuro di voler eliminare questo elemento?');
            if (isConfirmed) {
                $.ajax({
                    url: 'varianti-admin-crud.php',
                    type: 'POST',
                    data: {
                        state: 3,
                        id: id
                    },
                    success: function (response){
                        console.log('Server response:', response); 
                        
                            if (response.success) {
                                alert('Elemento eliminato');
                                location.reload();
                            } else {
                                alert('Errore durante l\'eliminazione: ' + json.message);
                            }

                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }               
                 })
                
            }
        });
    });

    // update immagine
    document.querySelectorAll('.pic-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = button.getAttribute('data-id');
            const fileInput = document.getElementById('file-input-'+id);
            fileInput.click()
            

            fileInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                const formData = new FormData();
                formData.append('file', file);

                $.ajax({
                    url: 'upload.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false, 
                    success: function(response) {
                        console.log('Server response:', response);
                      },
                      error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                      }
                });
      
             $.ajax({
                url: 'varianti-admin-crud.php',
                type: 'POST',
                data: {
                    state: 4,
                    url_immagine: file.name,
                    id: id
                },
                success: function (response){
                    console.log('Server response:', response); 
                    
                    if (response.success) {
                        alert('Caricamento andato a buon fine!');
                        location.reload();
                    } else {
                        alert('Errore durante il caricamento: ' + response.message); 
                    }

                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                }               
             });

        });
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


});