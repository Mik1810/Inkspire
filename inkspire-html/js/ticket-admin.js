document.addEventListener('DOMContentLoaded', function() {
    const orderSort = document.getElementById('order-sort');
    const ticketTableBody = document.getElementById('ticket-table-body');

    orderSort.addEventListener('change', function() {
        const selectedValue = orderSort.value.toLowerCase();
        const tableRows = ticketTableBody.querySelectorAll('tr');

        tableRows.forEach(row => {
            const status = row.getAttribute('data-status').toLowerCase();
            if (selectedValue === 'tutti' || status === selectedValue) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
