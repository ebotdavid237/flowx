
// Swap networks function
function swapNetworks(){
    const from = document.getElementById("fromNetwork");
    const to = document.getElementById("toNetwork");
    const temp = from.value;
    from.value = to.value;
    to.value = temp;
}

// Calculate fee and total dynamically
function calculateTotal() {
    const amountInput = document.getElementById('amount');
    const amount = parseFloat(amountInput.value) || 0;
    
    // Calculate fee as 1% of amount
    const fee = amount * 0.01;
    
    // Calculate total
    const total = amount + fee;
    
    // Format numbers with thousand separators
    const amountDisplay = amount > 0 ? amount.toLocaleString('fr-FR') : '0';
    const feeDisplay = fee > 0 ? fee.toFixed(0) : '0';
    const totalDisplay = total > 0 ? total.toFixed(0) : '0';
    
    // Update display elements
    document.getElementById('amountDisplay').textContent = amountDisplay + ' FCFA';
    document.getElementById('feeDisplay').textContent = feeDisplay + ' FCFA';
    document.getElementById('totalDisplay').textContent = totalDisplay + ' FCFA';
}

// Handle form submission and calculations
document.addEventListener('DOMContentLoaded', function() {
    const amountInput = document.getElementById('amount');
    const form = document.querySelector('form');
    
    // Listen for amount input changes
    if (amountInput) {
        amountInput.addEventListener('input', calculateTotal);
    }
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const fromNetwork = document.getElementById('fromNetwork').value;
            const toNetwork = document.getElementById('toNetwork').value;
            const senderNumber = document.getElementById('senderNumber').value;
            const recipientNumber = document.getElementById('recipientNumber').value;
            const amount = document.getElementById('amount').value;
            
            // Validate form
            if (!fromNetwork || !toNetwork || !senderNumber || !recipientNumber || !amount) {
                alert('Please fill in all fields');
                return;
            }
            
            // Store transfer data in session storage
            sessionStorage.setItem('transferData', JSON.stringify({
                fromNetwork: fromNetwork,
                toNetwork: toNetwork,
                senderNumber: senderNumber,
                recipientNumber: recipientNumber,
                amount: amount
            }));
            
            // Redirect to success page
            window.location.href = 'success.html';
        });
    }
});