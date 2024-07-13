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
  });