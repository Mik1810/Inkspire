document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.update-btn').forEach(button => {
      button.addEventListener('click', function() {
        const row = button.closest('tr');
        const id = row.getAttribute('data-id');
        const nome = row.querySelector('.nome-input').value;
        const descrizione = row.querySelector('.descrizione-input').value;
        const categoria = row.querySelector('.categoria-input').value;
        const venditoreId = row.querySelector('.venditore-input').value;

        console.log(nome)

        fetch('prodotti-admin.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: new URLSearchParams({
            id: id,
            nome: nome,
            descrizione: descrizione,
            categoria: categoria,
            venditore_id: venditoreId
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Prodotto aggiornato');
          } else {
            alert('Errore nell\'aggiornamento del prodotto');
          }
        })
        .catch(error => console.error('Error:', error));
      });
    });
  });

  document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.delete-icon').forEach(icon => {
      icon.addEventListener('click', function() {
          const id = icon.getAttribute('data-id');
          const isConfirmed = confirm('Sei sicuro di voler eliminare questo elemento?');
          if (isConfirmed) {
              fetch('delete-prodotto.php', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/x-www-form-urlencoded'
                  },
                  body: new URLSearchParams({
                      
                      id: id
                  })
              })
              .then(response => response.json())
              .then(data => {
                  if (data.success) {
                      alert('Elemento eliminato');
                      location.reload();
                  } else {
                      alert('Errore durante l\'eliminazione dell\'elemento');
                  }
              })
              .catch(error => console.error('Errore:', error));
          }
      });
  });
});
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('create-new-product').addEventListener('click', function() {
        const table = document.querySelector('table tbody');
        const newRow = document.createElement('tr');

        // Ottieni tutte le opzioni delle categorie esistenti
        const existingCategoriaOptions = Array.from(document.querySelector('select.categoria-input').options)
            .map(option => `<option value="${option.value}">${option.textContent}</option>`)
            .join('');

        // Ottieni tutte le opzioni dei venditori esistenti
        const existingVenditoreOptions = Array.from(document.querySelector('select.venditore-input').options)
            .map(option => `<option value="${option.value}">${option.textContent}</option>`)
            .join('');

        newRow.innerHTML = `
            <td>
                <input type="text" value="" class="nome-input">
            </td>
            <td>
                <input type="text" value="" class="descrizione-input">
            </td>
            <td>
                <select class="categoria-input">
                    <option value="" selected>Select Category</option>
                    ${existingCategoriaOptions}
                </select>
            </td>
            <td>
                <select class="venditore-input">
                    <option value="" selected>Select Vendor</option>
                    ${existingVenditoreOptions}
                </select>
            </td>
            <td>
                <button class="save-btn pink-btn">Salva</button>
            </td>
            <td>
                <i class="fa fa-times" aria-hidden="true" style="cursor: pointer;"></i>
            </td>
        `;
        table.insertBefore(newRow, table.firstChild);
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

            fetch('add-prodotto.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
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
