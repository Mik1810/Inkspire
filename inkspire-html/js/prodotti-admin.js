document.addEventListener('DOMContentLoaded', function() {
    // Update
    document.querySelectorAll('.update-btn').forEach(button => {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const id = row.getAttribute('data-id');
            const nome = row.querySelector('.nome-input').value;
           // const descrizione = row.querySelector('.descrizione-input').value;
            const categoria = row.querySelector('.categoria-input').value;
            const venditoreId = row.querySelector('.venditore-input').value;

            if (!nome || !categoria || !venditoreId) {
                alert('Tutti i campi devono essere pieni per aggiornare il prodotto');
                return;
            }

            $.ajax({
                url: 'prodotti-admin-crud.php',
                type: 'POST',
                data: {
                    state: 1,
                    id: id,
                    nome: nome,
                    //descrizione: descrizione,
                    categoria: categoria,
                    venditore_id: venditoreId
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
                    url: 'prodotti-admin-crud.php',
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
                                alert('Errore durante l\'operazione: ' + json.message);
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
    document.getElementById('create-new-product').addEventListener('click', function() {
        const newRow = document.getElementById('new-product-row');
        newRow.style.display = '';

        addSaveEvent(newRow.querySelector('.save-btn'));
        addDeleteEvent(newRow.querySelector('.fa-times'));
    });

    function addSaveEvent(button) {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const nome = row.querySelector('.nome-input').value;
            //const descrizione = row.querySelector('.descrizione-input').value;
            const categoria = row.querySelector('.categoria-input').value;
            const venditoreId = row.querySelector('.venditore-input').value;

            if (!nome || !categoria || !venditoreId) {
                alert('Tutti i campi devono essere pieni per aggiornare il prodotto');
                return;
            }


            $.ajax({
                url: 'prodotti-admin-crud.php',
                type: 'POST',
                data: {
                    state: 2,
                    nome: nome,
                    categoria: categoria,
                    venditore_id: venditoreId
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
            //row.remove();

            // ripulisco gli input della row prima di nasconderla
            row.querySelector('.custom-input').value = '';

            // rimetto come default la prima option della select
            row.querySelector('.categoria-input').selectedIndex = 0;
            row.querySelector('.venditore-input').selectedIndex = 0;

            row.style = "display: none;";
        });
    }

    // Trova il pulsante tramite il suo ID
    var btnApriPannello = document.getElementById('manage-categories');

    // Trova il pannello che vuoi mostrare
    var pannello = document.getElementById('overlay-card');

    // Aggiungi un event listener al pulsante
    btnApriPannello.addEventListener('click', function() {
        // Cambia lo stile del pannello per renderlo visibile
        pannello.style.display = 'block';
    });

    // Search
    const searchInput = document.getElementById('search-input');
    const newProductRow = document.getElementById('new-product-row');

    searchInput.addEventListener('input', function() {
        const searchText = searchInput.value.trim().toLowerCase();
        
        const tableRows = document.querySelectorAll('table tbody tr');
        
        tableRows.forEach(row => {
            console.log("Searching ...")
            console.log(row)
            const productCode = row.querySelector('.codice-span').textContent.toLowerCase();
            const productName = row.querySelector('.nome-input').value.toLowerCase();
            //const productDescription = row.querySelector('.descrizione-input').value.toLowerCase();
            const productCategory = row.querySelector('.categoria-input').value.toLowerCase();
            const vendorName = row.querySelector('.venditore-input').value.toLowerCase();
          
            if ( productCode.includes(searchText) || productName.includes(searchText) || productCategory.includes(searchText) || vendorName.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        if (searchText === '') {
            newProductRow.style.display = 'none';
        }
    });

    // Getting to variants 
    document.querySelectorAll('.view-button').forEach(button => {
        button.addEventListener('click', function() {
            const id = button.getAttribute('data-id');
            window.location.href = 'varianti-admin.php?id=' + id;
        });
    });

    // Opens the tab for the new category
    document.addEventListener('DOMContentLoaded', function() {
        var btnApriPannello = document.getElementById('create-new-category');
    
        var pannello = document.getElementById('overlay-card');
    
        btnApriPannello.addEventListener('click', function() {
            pannello.style.display = 'block';
        });
    });
});

// Closes the tab for the new category
function toggleCard() {
    const categoryCard = document.getElementById('overlay-card');
    categoryCard.style.display = (categoryCard.style.display === 'block') ? 'none' : 'block';
}

// Add new category
function addCategory() {
    const categoryName = document.getElementById('category-input').value;
    if (!categoryName) {
        alert('Il nome della categoria non può essere vuoto');
        return;
    }

    $.ajax({
        url: 'prodotti-admin-crud.php',
        type: 'POST',
        data: {
            state: 5,
            nome_categoria: categoryName
        },
        success: function(response) {
            if (response.success) {
                alert('Categoria aggiunta con successo');
                location.reload();
            } else {
                alert('Errore durante l\'aggiunta della categoria: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Errore AJAX:', xhr.responseText);
        }
    });
}

// Deletes a category
function deleteCategory() {
    const category = document.getElementById('category-list').value;
    if (category == '0') {
        alert('Selezionare una categoria da eliminare');
        return;
    }

    $.ajax({
        url: 'prodotti-admin-crud.php',
        type: 'POST',
        data: {
            state: 6,
            nome: category
        },
        success: function(response) {
            if (response.success) {
                alert('Categoria eliminata con successo');
                location.reload();
            } else {
                alert('ERRORE: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Errore AJAX:', xhr.responseText);
        }
    });
}