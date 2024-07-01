document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.view-button').forEach(button => {
        button.addEventListener('click', function() {
            const ordineCard = document.getElementById('overlay-card');
            ordineCard.style.display = 'block';
            const id = button.getAttribute('data-id');

            fetch('ordini-admin.php', {
            })
            
        });

    });
});