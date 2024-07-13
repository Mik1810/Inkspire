//update carosello no img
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

    // update carosello img
        document.querySelectorAll('.pic-btn').forEach(button => {
            button.addEventListener('click', function() {
              const id = button.getAttribute('data-id');
              const fileInput = document.getElementById('immagine-input-' + id);
              fileInput.click(); 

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
          
    // update testimonial
    document.querySelectorAll('.update-test-btn').forEach(button => {
        button.addEventListener('click', function() {
          const id = button.getAttribute('data-id');
          const name = 'nome-'+ id;
          const descr = 'descrizione-'+ id;
          const text = 'testo-'+id;
          const nome = document.getElementById(name).value
          const descrizione = document.getElementById(descr).value
          const testo =document.getElementById(text).value
  
          $.ajax({
              url: 'contenuti-admin-crud.php',
              type: 'POST',
              data: {
                  state: 3,
                  id: id,
                  nome: nome,
                  descrizione: descrizione,
                  testo: testo
              },
              success: function (response){
                  console.log('Server response:', response); 
                  
                      if (response.success) {
                          alert('Elemento aggiornato');
                          //location.reload();
                      } else {
                          alert('Errore durante l\'aggiornamento: ' + response.message);
                      }
  
              },
              error: function(xhr, status, error) {
                console.error(xhr.responseText);
              }               
           })
         
      });
      });

      document.querySelectorAll('.fa-trash').forEach(icon => {
        icon.addEventListener('click', function() {
            const id = icon.getAttribute('data-id');
            const isConfirmed = confirm('Sei sicuro di voler eliminare questo elemento?');
            if (isConfirmed) {
                $.ajax({
                    url: 'contenuti-admin-crud.php',
                    type: 'POST',
                    data: {
                        state: 4,
                        id: id
                    },
                    success: function (response){
                        console.log('Server response:', response); 
                        
                            if (response.success) {
                                alert('Elemento eliminato');
                                location.reload();
                            } else {
                                alert('Errore durante l\'eliminazione: ' + response.message);
                            }

                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }               
                 })
                
            }
        });
    });
      
  });

  function viewCard() {
    console.log('sono qui');
    const card = document.getElementById('overlay-card');
    console.log('break 2')
    card.style.display = 'block';
}

function toggleCard() {
    const card = document.getElementById('overlay-card');
    card.style.display = (card.style.display === 'block') ? 'none' : 'block';
}

function saveTestimonial(){
    const nome = document.getElementById('nome-input').value
    const descrizione = document.getElementById('descrizione-input').value
    const testo = document.getElementById('testo-input').value

    $.ajax({
        url: 'contenuti-admin-crud.php',
        type: 'POST',
        data:{
            state:5,
            nome: nome,
            descrizione: descrizione,
            testo: testo
        },
        success: function (response){
            console.log('Server response:', response); 
            
                if (response.success) {
                    alert('Elemento aggiunto');
                    location.reload();
                } else {
                    alert('Errore durante l\'inserimento: ' + response.message);
                }

        },
        error: function (xhr, status, error) {
            console.error(xhr.responseText);
        }               
    })
}

