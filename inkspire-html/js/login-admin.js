$(document).ready(function() {

    // Controllo se l'admin è già loggato, in tal caso devo fare uan chiamata per reimpostare
    // il nome nella navbar
    $.ajax({
        url: 'login-admin.php',
        type: 'POST',
        data: {
            check: "logged"
        },
        success: function(response) {
            console.log(JSON.parse(response))
            if(JSON.parse(response)['logged']) {
                $('#logged-in').text(response);
            }
        }
    });
});