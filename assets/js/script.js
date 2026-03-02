document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('transactionForm');
    const deleteLinks = document.querySelectorAll('[data-confirm]');

    if (form) {
        form.addEventListener('submit', (event) => {
            const amountField = form.querySelector('input[name="amount"]');
            const categoryField = form.querySelector('input[name="category"]');
            const dateField = form.querySelector('input[name="transaction_date"]');

            const amount = Number(amountField?.value || 0);
            const category = (categoryField?.value || '').trim();
            const date = dateField?.value || '';

            if (!Number.isFinite(amount) || amount <= 0) {
                event.preventDefault();
                alert('Amount must be greater than zero.');
                amountField?.focus();
                return;
            }

            if (category.length === 0) {
                event.preventDefault();
                alert('Category is required.');
                categoryField?.focus();
                return;
            }

            if (!date) {
                event.preventDefault();
                alert('Please select a valid transaction date.');
                dateField?.focus();
            }
        });
    }

    deleteLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            const message = link.getAttribute('data-confirm') || 'Are you sure?';
            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
