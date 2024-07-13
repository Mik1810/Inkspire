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
        console.log("Fetching orders...")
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
        $('#nav-menu').each(function() {
            $(this).find('a').removeClass('active');
        });
        $('#returned-a').addClass('active');
        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        $('#select-group').show();

        // Rimpiazzio le categorie della select
        const select = $('#order-sort');

        select.empty();
        select.append('<option value="Tutti">Tutti</option>');
        select.append('<option value="In elaborazione">In elaborazione</option>');
        select.append('<option value="Accettato">Accettato</option>');
        select.append('<option value="Rifiutato">Rifiutato</option>');

        $('#stato-span').text('2');

        // Rimpiazzio l'header della tabella
        const thead =  $('#thead-orders');
        thead.empty();
        thead.append(`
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

    $('#address-a').click(function() {
        $('#nav-menu').each(function () {
            $(this).find('a').removeClass('active');
        });
        $('#address-a').addClass('active');

        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        // Nascondo le categorie della select, non mi servono
        const select = $('#select-group');
        select.hide();
        $('#stato-span').text('2');

        // Rimpiazzio l'header della tabella
        const thead =  $('#thead-orders');
        thead.empty();
        thead.append(`
            <tr>
                <th>Via</th>
                <th>Civico</th>
                <th>Città</th>
                <th>Provincia</th>
                <th>Modifica</th>
                <th>Elimina</th>
            </tr>
        `);

        // Al cambiamento della select carico tutti i resi poichè l'option selezionata di default è 'Tutti'
        fetch_addresses();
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

    function fetch_addresses() {

        $.ajax({
            url: 'manage-address.php',
            type: 'POST',
            data: {
              type: 'fetch',
            },

            success: function (response) {
                console.log("Data fetched...")

                const data = JSON.parse(response);
                console.log(data)
                let html_string = '';

                for(let address of data) {
                    html_string += `
                    <tr>
                        <td style="display: none">${address['id']}</td>
                        <td>${address['via']}</a></td>
                        <td>${address['civico']}</td>
                        <td>${address['citta']}</td>
                        <td>${address['provincia']}</td>
                        <td><button class="btn btn-primary modify-btn">Modifica</button></td>
                        <td><button class="btn btn-danger delete-btn">Elimina</button></td>
                    </tr>`;
                }
                $('#tbody-orders').prepend(html_string);
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });

        // Delega degli eventi per i bottoni Modifica ed Elimina
        $('#tbody-orders').on('click', '.modify-btn', function(event) {
            console.log("Modifica pulsante cliccato.");

            const address = {
                'id' : $(this).closest('tr').find('td:eq(0)').text(),
                'via' : $(this).closest('tr').find('td:eq(1)').text(),
                'civico' : $(this).closest('tr').find('td:eq(2)').text(),
                'citta' : $(this).closest('tr').find('td:eq(3)').text(),
                'provincia' : $(this).closest('tr').find('td:eq(4)').text(),
            }
            modifyAddress(address);
        });

        $('#tbody-orders').on('click', '.delete-btn', function(event) {
            console.log("Elimina pulsante cliccato.");

            const address = {
                'id' : $(this).closest('tr').find('td:eq(0)').text(),
                'via' : $(this).closest('tr').find('td:eq(1)').text(),
                'civico' : $(this).closest('tr').find('td:eq(2)').text(),
                'citta' : $(this).closest('tr').find('td:eq(3)').text(),
                'provincia' : $(this).closest('tr').find('td:eq(4)').text(),
            }
            deleteAddress(address);
        });

        function modifyAddress(address) {

            Swal.fire({
                title: 'Inserisci i tuoi dati',
                html:

                    `<input style="display: none" id="id" class="mb-2 form-control" value="${address.id}">
                    <input id="via" class="mb-2 form-control" value="${address.via}">
                    <input id="civico" class="mb-2 form-control" value="${address.civico}">
                    <input id="citta" class="mb-2 form-control" value="${address.citta}">
                    <input id="provincia" class="mb-2 form-control" value="${address.provincia}">`,
                showCancelButton: true,
                customClass: {
                    confirmButton: 'custom-confirm-btn'
                },
                confirmButtonText: 'Invia',
                cancelButtonText: 'Annulla',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    const id = document.getElementById('id').value;
                    const via = document.getElementById('via').value;
                    const civico = document.getElementById('civico').value;
                    const citta = document.getElementById('citta').value;
                    const provincia = document.getElementById('provincia').value;

                    // Qua una golosa chiamata ajax
                    $.ajax({
                        url: 'manage-address.php',
                        type: 'POST',
                        data: {
                            type: 'insert',
                            id: id,
                            via: via,
                            civico: civico,
                            citta: citta,
                            provincia: provincia
                        },

                        success: function (response) {
                            console.log("Result code:", response)
                            if(JSON.parse(response)['code'] === '200') return {'isConfirmed': true}
                        },

                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                            return {'isConfirmed': false}
                        }
                    })
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Operazione completata!',
                        text: 'L\'azione è stata completata con successo.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                }
            }).then(() => {
                $('#address-a').click();
            });
        }

        function deleteAddress(address) {
            Swal.fire({

                title: 'Conferma Cancellazione',
                html: `
                    <p>Sei sicuro di voler cancellare questo indirizzo?</p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sì, cancella',
                cancelButtonText: 'Annulla',
                customClass: {
                    confirmButton: 'custom-confirm-btn'
                },
                preConfirm: () => {
                    const id = address.id;

                    // Qua una golosa chiamata ajax
                    $.ajax({
                        url: 'manage-address.php',
                        type: 'POST',
                        data: {
                            type: 'delete',
                            id: id,
                        },

                        success: function (response) {
                            console.log("Result code:", response)
                            if (JSON.parse(response)['code'] === '200') return {'isConfirmed': true}
                        },

                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                            return {'isConfirmed': false}
                        }
                    })
                }
            }).then((result) => {
                    if(result.isConfirmed) {
                        Swal.fire({
                            title: 'Cancellazione Completata',
                            text: 'L\'indirizzo è stato cancellato con successo.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                        $('#address-a').click();
                    }
            });
        }
    }


});

