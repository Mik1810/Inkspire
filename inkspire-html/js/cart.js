function stepUp(event) {
    let target = event.target
    if(target.tagName === 'I') {
        target = target.parentNode
    }
    const id = target.parentNode.querySelector('#id_variante').innerText
    const quantitySpan = target.parentNode.querySelector('#quantity')
    $.ajax({
        url: 'manage_cart.php',
        type: 'POST',
        data: {
            id: id,
            action: 'increase',
            quantity: 1
        },

        success: function (response) {
            json = JSON.parse(response)
            console.log(json)
            quantitySpan.innerText = json['items'][id]['quantity']
            const number = parseFloat(json['price']);
            if (!isNaN(number)) {

                const roundedNumber = Math.round(number * 100) / 100
                let total = roundedNumber
                delivery = document.querySelector("#delivery-select").value
                if(delivery === "1") {
                    total += 2
                } else {
                    total += 5
                }
                document.querySelector('#items-price').innerText = json['price'] = "€ "+roundedNumber.toString();
                document.querySelector('#total-price').innerText = ' € ' + total.toFixed(2).toString()
            } else {
                console.err("Il price non è un valore numerico!")
            }
        },

        error: function (xhr, status, error) {
            console.error(xhr.responseText);
        }
    });

}

function stepDown(event) {
    let target = event.target
    if(target.tagName === 'I') {
        target = target.parentNode
    }
    const id = target.parentNode.querySelector('#id_variante').innerText
    const quantitySpan = target.parentNode.querySelector('#quantity')
    $.ajax({
        url: 'manage_cart.php',
        type: 'POST',
        data: {
            id: id,
            action: 'decrease'
        },

        success: function (response) {
            json = JSON.parse(response)
            console.log(json)
            quantitySpan.innerText = json['items'][id]['quantity']
            const number = parseFloat(json['price']);
            if (!isNaN(number)) {
                const roundedNumber = Math.round(number * 100) / 100
                let total = roundedNumber
                let delivery = document.querySelector("#delivery-select").value
                if(delivery === "1") {
                    total += 2
                } else {
                    total += 5
                }
                document.querySelector('#items-price').innerText = json['price'] = "€ "+roundedNumber.toString();
                document.querySelector('#total-price').innerText = ' € ' + total.toFixed(2).toString()
            } else {
                console.error("Il price non è un valore numerico!")
            }
            if(json['items'][id]['quantity'] === 0) {
                target.parentNode.parentNode.remove()
            }
        },

        error: function (xhr, status, error) {
            console.error(xhr.responseText);
        }
    })

}

document.querySelector('#delivery-select').addEventListener('change', function() {
    const number = parseFloat(document.querySelector('#items-price').innerText.substring(2));
    if (!isNaN(number)) {
        const roundedNumber = Math.round(number * 100) / 100
        let total = roundedNumber
        let delivery = document.querySelector("#delivery-select").value
        if(total === 0) {
            document.querySelector('#total-price').innerText = ' € 0'
            return
        }
        if(delivery === "1") {
            total += 2
        } else {
            total += 5
        }
        document.querySelector('#total-price').innerText = ' € ' + total.toFixed(2).toString()
    } else {
        console.error("Il price non è un valore numerico!")
    }
})

function removeItem(event) {
    let target = event.target
    if(target.tagName === 'I') {
        target = target.parentNode
    }
    const id = target.parentNode.parentNode.querySelector('#id_variante').innerText
    $.ajax({
        url: 'manage_cart.php',
        type: 'POST',
        data: {
            id: id,
            action: 'remove'
        },

        success: function (response) {
            const json = JSON.parse(response)
            console.log(json)
            target.parentNode.parentNode.remove()

            const number = parseFloat(json['price']);
            if (!isNaN(number)) {
                const roundedNumber = Math.round(number * 100) / 100
                let total = roundedNumber
                let delivery = document.querySelector("#delivery-select").value
                if(delivery === "1") {
                    total += 2
                } else {
                    total += 5
                }
                document.querySelector('#items-price').innerText = json['price'] = "€ "+roundedNumber.toString();
                document.querySelector('#total-price').innerText = ' € ' + total.toString()
            } else {
                document.querySelector('#items-price').innerText = json['price'] = 0;

                let delivery = document.querySelector("#delivery-select").value
                if(delivery === "1") {
                    document.querySelector('#total-price').innerText = ' € 0'
                } else {
                    document.querySelector('#total-price').innerText = ' € 0'
                }
            }
        },

        error: function (xhr, status, error) {
            console.error(xhr.responseText);
        }
    })

}

document.addEventListener('DOMContentLoaded', function() {

    const button = document.querySelector("#buy-button");
    const id_utente = document.querySelector('#id_utente').innerText


    button.addEventListener('click', function() {
        showLoading();
    });

    function showLoading() {
        document.getElementById("overlay").style.display = "block";
        setTimeout(async () => {
            const address_id = document.querySelector("#address-select").value
            await save_shipping_method()
            if(address_id === 0 || address_id === "0") {
                alert("Non sei loggato!");
                window.location.href = `cart.php`
            } else{
                window.location.href = `payment.php?address_id=${address_id}`
            }
        }, 3000);
    }

    async function save_shipping_method() {
        const deliveryCost = document.querySelector("#delivery-select").value
        console.log(deliveryCost)
        $.ajax({
            url: 'manage_cart.php',
            type: 'POST',
            data: {
                action: "shipping",
                shipping: deliveryCost,
            },

            success: function (response) {
                console.log(response)
            },

            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        })
    }
});
