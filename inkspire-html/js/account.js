$(document).ready(function() {

    $('#order-sort').on('change', function() {
        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        // Controllo in che stato è la select
        if($('#stato-span').text() === '1') {

            // Mi prendo la categoria selezionata
            let category = $('#order-sort').val();

            fetch_orders(category);
        } else if($('#stato-span').text() === '2') {

            let category = $('#order-sort').val();

            fetch_returned(category);
        } else {
            console.log('Errore nella stato della select!');
        }
    });

    function fetch_orders(categoria) {
        console.log("Fetching data 2...")
        $.ajax({
            url: 'account.php',
            type: 'POST',
            data: {
                category: categoria,
            },

            success: function (response) {
                console.log("Data fetched...")

                populate_page_orders(response)
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function populate_page_orders(response) {
        const data = JSON.parse(response);

        const badges = {
            'In elaborazione': 'badge-primary',
            'Consegnato': 'badge-success',
            'In consegna': 'badge-warning'
        }

        console.log(data)
        let html_string = '';

        /* data = 12/07/2024
        * <tr>
            <td><a class="navi-link" href="order-summary.php?order_id=<[ordine.id]>"><[ordine.codice_ordine]></a></td>
            <td><[ordine.data]></td>
            <td><span class="badge <[ordine.badge]> m-0"><[ordine.stato]></span></td>
            <td><span>€ <[ordine.prezzo]></span></td>
        * </tr>
        */

        for(let ordine of data) {
            html_string += `
            <tr>
                <td><a class="navi-link" href="order-summary.php?order_id=${ordine['id']}">${ordine['codice_ordine']}</a></td>
                <td>${formatDate(ordine['data_emissione'])}</td>
                <td><span class="badge ${badges[ordine['stato']]} m-0">${ordine['stato']}</span></td>
                <td><span>€ ${ordine['prezzo']}</span></td>
            </tr>`;
        }
        $('#tbody-orders').prepend(html_string);


    }

    function formatDate(dateString) {
        // Estrarre la data dalla stringa
        let date = new Date(dateString);

        // Ottenere il giorno, il mese e l'anno
        let day = String(date.getDate()).padStart(2, '0');
        let month = String(date.getMonth() + 1).padStart(2, '0'); // I mesi partono da 0
        let year = date.getFullYear();

        // Restituire la data formattata
        return `${day}/${month}/${year}`;
    }

    $('#returned-a').click(function() {
        $('#orders-a').removeClass('active');
        $('#returned-a').addClass('active');
        console.log("cliccando")
        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        // Rimpiazzio le categorie della select
        $('#order-sort').empty();
        $('#order-sort').append('<option value="Tutti">Tutti</option>');
        $('#order-sort').append('<option value="In elaborazione">In elaborazione</option>');
        $('#order-sort').append('<option value="Accettato">Accettato</option>');
        $('#order-sort').append('<option value="Rifiutato">Rifiutato</option>');

        $('#stato-span').text('2');

        // Rimpiazzio l'header della tabella
        $('#thead-orders').empty();
        $('#thead-orders').append(`
            <tr>
                <th>Reso</th>
                <th>Stato</th>
                <th>Motivazione</th>
                <th>Data richiesta</th>
            </tr>
        `);

        // Al cambiamento della select carico tutti i resi poichè l'option selezionata di default è 'Tutti'
        fetch_returned('Tutti');
    });

    function fetch_returned(categoria) {
        console.log("Fetching resi 2...")
        $.ajax({
            url: 'returned.php',
            type: 'POST',
            data: {
                category: categoria,
            },

            success: function (response) {
                console.log("Resi fetched...")
                populate_page_returned(response)
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }
    function populate_page_returned(response) {

        const data = JSON.parse(response);

        const badges = {
            'In elaborazione': 'badge-warning',
            'Accettato': 'badge-success',
            'Rifiutato': 'badge-error'
        }

        let html_string = '';
        /*  <tr>
                <th>Reso</th>
                <th>Stato</th>
                <th>Motivazione</th>
                <th>Data richiesta</th>
            </tr>
        */

        for(let reso of data) {
            html_string += `
            <tr>
                <td><a class="navi-link" href="returned.php?order_id=${reso['ordine']}">${reso['codice']}</a></td>
                <td><span class="badge ${badges[reso['stato']]} m-0">${reso['stato']}</span></td>
                <td>${reso['motivazione']}</td>
                 <td>${formatDate(reso['data_richiesta'])}</td>
            </tr>`;
        }
        $('#tbody-orders').prepend(html_string);
    }
});

