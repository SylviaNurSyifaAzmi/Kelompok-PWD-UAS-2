document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('transactionForm');
    const amountInput = document.getElementById('amount');

    if (form && amountInput) {
        form.addEventListener('submit', function (event) {
            const amount = Number(amountInput.value);

            if (!Number.isInteger(amount) || amount <= 0) {
                event.preventDefault();
                alert('Nominal harus berupa bilangan bulat lebih dari 0.');
            }
        });
    }
});