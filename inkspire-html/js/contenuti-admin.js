//update
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.update-btn').forEach(button => {
      button.addEventListener('click', function() {
        const id = button.getAttribute('data-id');
        const txt1 = 'testo1-'+ id;
        const txt2 = 'testo2-'+ id;
        const testo1 = document.getElementById(txt1).value
        const testo2 = document.getElementById(txt2).value

        $.ajax({
            url: 'contenuti-admin-crud.php',
            type: 'POST',
            data: {
                state: 1,
                id: id,
                testo1: testo1,
                testo2: testo2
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

        document.querySelectorAll('.custom-file-button').forEach(button => {
            button.addEventListener('click', function() {
              const id = button.getAttribute('data-id');
              const fileInput = document.getElementById('immagine-input-' + id);
              fileInput.click(); 

              fileInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                const formData = new FormData();
                formData.append('file', file);
            
                /* fetch('/upload.php', {
                    method: 'POST',
                    body: formData
                  })
                  .then(response => response.json())
                  .then(data => {
                    console.log('Server response:', data);
                    // Gestisci la risposta del server qui
                  })
                  .catch(error => {
                    console.error('Error:', error);
                  }); */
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
                  url: 'contenuti-admin-crud.php',
                  type: 'POST',
                  data: {
                    state: 2,
                    id: id,
                    url_immagine: file.name
                  },
                  
                  success: function(response) {
                    console.log('Server response:', response);
                    if (response.success) {
                      alert('Immagine aggiornata');
                      location.reload()
                    } else {
                      alert('Errore durante l\'aggiornamento dell\'immagine: ' + response.message);
                    }
                  },
                  error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                  }
                });

              });
            });
          });
          
      
  });