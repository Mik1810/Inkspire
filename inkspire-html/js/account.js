$(document).ready(function() {

    $('#order-sort').on('change', function() {
        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        // Mi prendo la categoria selezionata
        let category = $('#order-sort').val();

        fetch_data(category);
    });

    function fetch_data(categoria) {
        console.log("Fetching data 2...")
        $.ajax({
            url: 'account.php',
            type: 'POST',
            data: {
                category: categoria,
            },

            success: function (response) {
                console.log("Data fetched...")

                populate_page(response)
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function populate_page(response) {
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
});

