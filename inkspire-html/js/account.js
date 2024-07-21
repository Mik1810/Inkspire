$(document).ready(function() {

    $('#order-sort').on('change', function () {
        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        // Controllo in che stato è la select
        if ($('#stato-span').text() === '1') {

            // Mi prendo la categoria selezionata
            let category = $('#order-sort').val();

            fetch_orders(category);
        } else if ($('#stato-span').text() === '2') {

            let category = $('#order-sort').val();

            fetch_returned(category);

        } else if ($('#stato-span').text() === '3') {
                
            let category = $('#order-sort').val();

            fetch_tickets(category);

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


        for (let ordine of data) {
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

    function formatScadenza(dateString) {
        // Estrarre la data dalla stringa
        let date = new Date(dateString);

        // Ottenere il giorno, il mese e l'anno
        let day = String(date.getDate()).padStart(2, '0');
        let month = String(date.getMonth() + 1).padStart(2, '0'); // I mesi partono da 0
        let year = String(date.getFullYear()).slice(2, 4);
        // Restituire la data formattata
        return `${month}/${year}`;
    }

    $('#returned-a').click(function () {
        $('#nav-menu').each(function () {
            $(this).find('a').removeClass('active');
        });
        $('#returned-a').addClass('active');
        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        $('#select-group').show();

        // Nascondo il bottone per aggiungere un indirizzo
        const addressAddButton = $('#add-button');
        addressAddButton.hide();

        // Rimpiazzio le categorie della select
        const select = $('#order-sort');

        select.empty();
        select.append('<option value="Tutti">Tutti</option>');
        select.append('<option value="In elaborazione">In elaborazione</option>');
        select.append('<option value="Accettato">Accettato</option>');
        select.append('<option value="Rifiutato">Rifiutato</option>');

        $('#stato-span').text('2');

        // Rimpiazzio l'header della tabella
        const thead = $('#thead-orders');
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

    $('#address-a').click(function () {
        $('#nav-menu').each(function () {
            $(this).find('a').removeClass('active');
        });
        $('#address-a').addClass('active');

        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        // Nascondo le categorie della select, non mi servono
        const select = $('#select-group');
        select.hide();

        // Mostro il bottone per aggiungere un indirizzo
        const addressAddButton = $('#add-button');
        addressAddButton.show();

        // Gli assegno una classe per riconoscere la categoria del bottone
        if(addressAddButton.hasClass('add-payment-btn')) {
            addressAddButton.removeClass('add-payment-btn');
            addressAddButton.addClass('add-address-btn');
        } else {
            addressAddButton.addClass('add-address-btn');
        }

        // Rimpiazzio l'header della tabella
        const thead = $('#thead-orders');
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

        // Al cambiamento della select carico tutti i resi
        fetch_addresses();
    });

    $('#payment-a').click(function () {
        $('#nav-menu').each(function () {
            $(this).find('a').removeClass('active');
        });
        $('#payment-a').addClass('active');

        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        // Nascondo le categorie della select, non mi servono
        const select = $('#select-group');
        select.hide();

        // Mostro il bottone per aggiungere un metodo di pagamento
        const addressAddButton = $('#add-button');
        addressAddButton.show();

        // Gli assegno una classe per riconoscere la categoria del bottone
        if(addressAddButton.hasClass('add-address-btn')) {
            addressAddButton.removeClass('add-address-btn');
            addressAddButton.addClass('add-payment-btn');
        } else {
            addressAddButton.addClass('add-payment-btn');
        }

        // Rimpiazzio l'header della tabella
        const thead = $('#thead-orders');
        thead.empty();
        thead.append(`
            <tr>
                <th>Numero carta</th>
                <th>Scadenza</th>
                <th>Titolare</th>
                <th>Modifica</th>
                <th>Elimina</th>
            </tr>
        `);

        // Al cambiamento della select carico tutti i metodi di pagamento'
        fetch_payment_methods();
    });

    $('#password-a').click(function () {
        $('#nav-menu').each(function () {
            $(this).find('a').removeClass('active');
        });
        $('#password-a').addClass('active');

        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        // Nascondo le categorie della select, non mi servono
        const select = $('#select-group');
        select.hide();

        // Rimpiazzio l'header della tabella
        const thead = $('#thead-orders');
        thead.empty();
        thead.append(`
            <tr>
                <th>Nome</th>
                <th>Cognome</th>
                <th>Email</th>
                <th>Modifica Password</th>
            </tr>
        `);

        // Al cambiamento della select carico tutti i metodi di pagamento'
        fetch_credentials();
    });

    $('#ticket-a').click(function () {
        $('#nav-menu').each(function () {
            $(this).find('a').removeClass('active');
        });
        $('#ticket-a').addClass('active');
        // Ripulisco la pagina dalle card presenti
        $('#tbody-orders').empty();

        $('#select-group').show();

        // Nascondo il bottone per aggiungere un indirizzo
        const addressAddButton = $('#add-button');
        addressAddButton.hide();

        // Rimpiazzio le categorie della select
        const select = $('#order-sort');

        select.empty();
        select.append('<option value="Tutti">Tutti</option>');
        select.append('<option value="Aperto">Aperti</option>');
        select.append('<option value="Risolto">Risolti</option>');

        $('#stato-span').text('3');

        // Rimpiazzio l'header della tabella
        const thead = $('#thead-orders');
        thead.empty();
        thead.append(`
            <tr>
                <th>Numero ticket</th>
                <th>Data emissione</th>
                <th>Descrizione</th>
                <th>Stato</th>
                <th>Risposta</th>
            </tr>
        `);

        // Al cambiamento della select carico tutti i ticket poichè l'option selezionata di default è 'Tutti'
        fetch_tickets('Tutti');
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

        for (let reso of data) {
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

    function fetch_payment_methods() {

        $.ajax({
            url: 'manage-cards.php',
            type: 'POST',
            data: {
                type: 'fetch',
            },

            success: function (response) {
                console.log("Data fetched...")

                const data = JSON.parse(response);
                console.log(data)
                let html_string = '';

                for (let method of data) {
                    html_string += `
                    <tr>
                        <td style="display: none">${method['id']}</td>
                        <td>${method['numero_carta'].match(/.{1,4}/g).join(' ')}</a></td>
                        <td>${formatScadenza(method['scadenza'])}</td>
                        <td>${method['titolare']}</td>
                        <td><button class="btn btn-primary modify-method-btn">Modifica</button></td>
                        <td><button class="btn btn-danger delete-method-btn">Elimina</button></td>
                    </tr>`;
                }
                $('#tbody-orders').prepend(html_string);
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function fetch_credentials() {

        $.ajax({
            url: 'change-password.php',
            type: 'POST',
            data: {
                type: 'fetch',
            },

            success: function (response) {
                console.log("Data fetched...")

                const data = JSON.parse(response);
                console.log(data)
                let html_string = '';

                for (let credential of data) {
                    html_string += `
                    <tr>
                        <td style="display: none">${credential['id']}</td>
                        <td>${credential['nome']}</a></td>
                        <td>${credential['cognome']}</td>
                        <td>${credential['email']}</td>
                        <td class="d-flex justify-content-center"><button class="btn btn-primary modify-credential-btn">Modifica</button></td>
                    </tr>`;
                }
                $('#tbody-orders').prepend(html_string);
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function fetch_tickets(categoria) {
        console.log("Fetching tickets...")
        $.ajax({
            url: 'tickets.php',
            type: 'POST',
            data: {
                category: categoria,
            },

            success: function (response) {
                console.log("Tickets fetched...")
                console.log(response)
                populate_page_tickets(response)
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function populate_page_tickets(response) {

        const data = JSON.parse(response);

        const badges = {
            'Aperto': 'badge-primary',
            'Risolto': 'badge-success'
        }

        let html_string = '';

        for (let tickets of data) {
            html_string += `
            <tr>
                <td style="display: none">${tickets['id']}</td>
                        <td>${tickets['codice']}</td>
                        <td>${formatDate(tickets['data'])}</td>
                        <td>${tickets['descrizione']}</td>
                        <td><span class="badge ${badges[tickets['stato']]} m-0">${tickets['stato']}</span></td>
                        <td>${tickets['risposta']}</td>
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

                for (let address of data) {
                    html_string += `
                    <tr>
                        <td style="display: none">${address['id']}</td>
                        <td>${address['via']}</a></td>
                        <td>${address['civico']}</td>
                        <td>${address['citta']}</td>
                        <td>${address['provincia']}</td>
                        <td><button class="btn btn-primary modify-address-btn">Modifica</button></td>
                        <td><button class="btn btn-danger delete-address-btn">Elimina</button></td>
                    </tr>`;
                }
                $('#tbody-orders').prepend(html_string);
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    // Delega degli eventi per i bottoni Modifica ed Elimina
    $('#tbody-orders').on('click', '.modify-credential-btn', function (event) {
        console.log("Modifica pulsante cliccato.");

        const credentials = {
            'id': $(this).closest('tr').find('td:eq(0)').text(),
            'nome': $(this).closest('tr').find('td:eq(1)').text(),
            'cognome': $(this).closest('tr').find('td:eq(2)').text(),
            'email': $(this).closest('tr').find('td:eq(3)').text(),
        }

        modifyPassword(credentials);
    });

    // Delega degli eventi per i bottoni Modifica ed Elimina
    $('#tbody-orders').on('click', '.modify-address-btn', function (event) {
        console.log("Modifica pulsante cliccato.");

        const address = {
            'id': $(this).closest('tr').find('td:eq(0)').text(),
            'via': $(this).closest('tr').find('td:eq(1)').text(),
            'civico': $(this).closest('tr').find('td:eq(2)').text(),
            'citta': $(this).closest('tr').find('td:eq(3)').text(),
            'provincia': $(this).closest('tr').find('td:eq(4)').text(),
        }
        modifyAddress(address);
    });

    $('#tbody-orders').on('click', '.delete-address-btn', function (event) {
        console.log("Elimina pulsante cliccato.");

        const address = {
            'id': $(this).closest('tr').find('td:eq(0)').text(),
            'via': $(this).closest('tr').find('td:eq(1)').text(),
            'civico': $(this).closest('tr').find('td:eq(2)').text(),
            'citta': $(this).closest('tr').find('td:eq(3)').text(),
            'provincia': $(this).closest('tr').find('td:eq(4)').text(),
        }
        deleteAddress(address);
    });

    $('#tbody-orders').on('click', '.modify-method-btn', function (event) {

        const method = {
            'id': $(this).closest('tr').find('td:eq(0)').text(),
            'numero_carta': $(this).closest('tr').find('td:eq(1)').text(),
            'CVV': $(this).closest('tr').find('td:eq(2)').text(),
            'scadenza': $(this).closest('tr').find('td:eq(3)').text(),
            'titolare': $(this).closest('tr').find('td:eq(4)').text(),
        }
        modifyPaymentMethod(method);
    });

    $('#tbody-orders').on('click', '.delete-method-btn', function (event) {

        const method = {
            'id': $(this).closest('tr').find('td:eq(0)').text(),
            'numero_carta': $(this).closest('tr').find('td:eq(1)').text(),
            'CVV': $(this).closest('tr').find('td:eq(2)').text(),
            'scadenza': $(this).closest('tr').find('td:eq(3)').text(),
            'titolare': $(this).closest('tr').find('td:eq(4)').text(),
        }

        deleteMethod(method);
    });

    function modifyPassword(credentials) {

        Swal.fire({
            title: 'Inserisci la nuova password',
            html:

                `<input style="display: none" id="id" class="mb-2 form-control" value="${credentials.id}">
                <input id="password" class="mb-2 form-control" placeholder="Password...">`,
            showCancelButton: true,
            customClass: {
                confirmButton: 'custom-confirm-btn'
            },
            confirmButtonText: 'Invia',
            cancelButtonText: 'Annulla',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const id = document.getElementById('id').value;
                const password = document.getElementById('password').value;

                // Qua una golosa chiamata ajax
                $.ajax({
                    url: 'change-password.php',
                    type: 'POST',
                    data: {
                        type: 'modify',
                        id: id,
                        password: password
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
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Operazione completata!',
                    text: 'Password modificata con successo',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            }
        }).then(() => {
            // Questo totalmente inutile ma ce lo lasciamo
            $('#password-a').click();
        });
    }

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
                        type: 'modify',
                        id: id,
                        via: via,
                        civico: civico,
                        citta: citta,
                        provincia: provincia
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
            if (result.isConfirmed) {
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

    function modifyPaymentMethod(method) {

        Swal.fire({
            title: 'Inserisci i tuoi dati',
            html:
                `<input style="display: none" id="id" class="mb-2 form-control" value="${method.id}">
                <input id="numero_carta" class="mb-2 form-control" value="${method.numero_carta}">
                <input id="CVV" class="mb-2 form-control" value="${method.CVV}">
                <input id="scadenza" class="mb-2 form-control" value="${method.scadenza}">
                <input id="nome_titolare" class="mb-2 form-control" value="${method.titolare.split(' ')[0]}">
                <input id="cognome_titolare" class="mb-2 form-control" value="${method.titolare.split(' ')[1]}">`,
            showCancelButton: true,
            customClass: {
                confirmButton: 'custom-confirm-btn'
            },
            confirmButtonText: 'Invia',
            cancelButtonText: 'Annulla',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const id = document.getElementById('id').value;
                const numero_carta = document.getElementById('numero_carta').value;
                const CVV = document.getElementById('CVV').value;
                const scadenza = document.getElementById('scadenza').value;
                const nome_titolare = document.getElementById('nome_titolare').value;
                const cognome_titolare = document.getElementById('cognome_titolare').value;

                // Qua una golosa chiamata ajax
                $.ajax({
                    url: 'manage-cards.php',
                    type: 'POST',
                    data: {
                        type: 'modify',
                        id: id,
                        numero_carta: numero_carta,
                        CVV: CVV,
                        scadenza: scadenza,
                        nome_titolare: nome_titolare,
                        cognome_titolare: cognome_titolare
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
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Operazione completata!',
                    text: 'Metodo di pagamento salvato con successo.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            }
        }).then(() => {
            $('#payment-a').click();
        });
    }

    function deleteMethod(method) {
        Swal.fire({

            title: 'Conferma Cancellazione',
            html: `
                <p>Sei sicuro di voler cancellare questo metodo di pagamento?</p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sì, cancella',
            cancelButtonText: 'Annulla',
            customClass: {
                confirmButton: 'custom-confirm-btn'
            },
            preConfirm: () => {
                const id = method.id;

                // Qua una golosa chiamata ajax
                $.ajax({
                    url: 'manage-cards.php',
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
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Cancellazione Completata',
                    text: 'Il metodo di pagamento è stato cancellato con successo.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
                $('#payment-a').click();
            }
        });
    }

    $('#add-button-containter').on('click', '.add-address-btn', function (event) {
        console.log("Aggiungi indirizzo cliccato.");

        Swal.fire({
            title: 'Inserisci i dati del nuovo indirizzo',
            html:

                `<input id="nome" class="mb-2 form-control" placeholder="Nome...">
                <input id="cognome" class="mb-2 form-control" placeholder="Cognome...">
                <input id="via" class="mb-2 form-control" placeholder="Via...">
                <input id="civico" class="mb-2 form-control" placeholder="Civico...">
                <input id="citta" class="mb-2 form-control" placeholder="Città...">
                <input id="provincia" class="mb-2 form-control" placeholder="Provincia...">`,
            showCancelButton: true,
            customClass: {
                confirmButton: 'custom-confirm-btn'
            },
            confirmButtonText: 'Invia',
            cancelButtonText: 'Annulla',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const nome = document.getElementById('nome').value;
                const cognome = document.getElementById('cognome').value;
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
                        nome: nome,
                        cognome: cognome,
                        via: via,
                        civico: civico,
                        citta: citta,
                        provincia: provincia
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

    });

    $('#add-button-containter').on('click', '.add-payment-btn', function (event) {
        console.log("Aggiungi metodo di pagamento cliccato.");

        Swal.fire({
            title: 'Inserisci i dati del nuovo indirizzo',
            html:
                    `<input id="nome_titolare" class="mb-2 form-control" placeholder="Nome titolare...">
                    <input id="cognome_titolare" class="mb-2 form-control" placeholder="Cognome titolare...">
                    <input id="numero_carta" class="mb-2 form-control" placeholder="Numero carta...">
                    <input id="CVV" class="mb-2 form-control" placeholder="CVV..">
                    <input id="scadenza" class="mb-2 form-control" placeholder="Scadenza...">
                    `,
            showCancelButton: true,
            customClass: {
                confirmButton: 'custom-confirm-btn'
            },
            confirmButtonText: 'Invia',
            cancelButtonText: 'Annulla',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const numero_carta = document.getElementById('numero_carta').value;
                const CVV = document.getElementById('CVV').value;
                const scadenza = document.getElementById('scadenza').value;
                const nome_titolare = document.getElementById('nome_titolare').value;
                const cognome_titolare = document.getElementById('cognome_titolare').value;

                // Qua una golosa chiamata ajax
                $.ajax({
                    url: 'manage-cards.php',
                    type: 'POST',
                    data: {
                        type: 'insert',
                        numero_carta: numero_carta,
                        CVV: CVV,
                        scadenza: scadenza,
                        nome_titolare: nome_titolare,
                        cognome_titolare: cognome_titolare
                    },

                    success: function (response) {
                        console.log("Result:", response)
                        if (JSON.parse(response)['code'] === '200') return {'isConfirmed': true}
                    },

                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                        return {'isConfirmed': false}
                    }
                })            }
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
            $('#payment-a').click();
        });

    });

    //Fine document ready
});


