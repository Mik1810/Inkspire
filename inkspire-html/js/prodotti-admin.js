document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.update-btn').forEach(button => {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const id = row.getAttribute('data-id');
            const nome = row.querySelector('.nome-input').value;
            const descrizione = row.querySelector('.descrizione-input').value;
            const categoria = row.querySelector('.categoria-input').value;
            const venditoreId = row.querySelector('.venditore-input').value;

            fetch('prodotti-admin-crud.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    state: 1,
                    id: id,
                    nome: nome,
                    descrizione: descrizione,
                    categoria: categoria,
                    venditore_id: venditoreId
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
});

  document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.delete-icon').forEach(icon => {
      icon.addEventListener('click', function() {
          const id = icon.getAttribute('data-id');
          const isConfirmed = confirm('Sei sicuro di voler eliminare questo elemento?');
          if (isConfirmed) {
              fetch('prodotti-admin-crud.php', {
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
});
document.addEventListener('DOMContentLoaded', function() {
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
            const descrizione = row.querySelector('.descrizione-input').value;
            const categoria = row.querySelector('.categoria-input').value;
            const venditoreId = row.querySelector('.venditore-input').value;

            fetch('prodotti-admin-crud.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    state: 2,
                    nome: nome,
                    descrizione: descrizione,
                    categoria: categoria,
                    venditore_id: venditoreId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Prodotto aggiunto');
                    location.reload();
                } else {
                    alert('Errore nell\'aggiunta del prodotto');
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
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    const newProductRow = document.getElementById('new-product-row');

    searchInput.addEventListener('input', function() {
        const searchText = searchInput.value.trim().toLowerCase();
        
        const tableRows = document.querySelectorAll('table tbody tr');
        
        tableRows.forEach(row => {
            const productName = row.querySelector('.nome-input').value.toLowerCase();
            const productDescription = row.querySelector('.descrizione-input').value.toLowerCase();
            const productCategory = row.querySelector('.categoria-input').value.toLowerCase();
            const vendorName = row.querySelector('.venditore-input').value.toLowerCase();
          

            if (productName.includes(searchText) || productDescription.includes(searchText) || productCategory.includes(searchText) || vendorName.includes(searchText)) {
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
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.view-button').forEach(button => {
        button.addEventListener('click', function() {
            const id = button.getAttribute('data-id');
            window.location.href = 'varianti-admin.php?id=' + id;
        });
    });
});
