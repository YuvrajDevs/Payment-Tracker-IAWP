
document.getElementById('getStartedBtn').onclick = function() {
  document.getElementById('landing').classList.add('hidden');
  document.getElementById('tracker').classList.remove('hidden');
};

document.getElementById('backToLanding').onclick = function() {
  document.getElementById('tracker').classList.add('hidden');
  document.getElementById('landing').classList.remove('hidden');
};

document.getElementById('clearAll').onclick = function(e) {
  if (!confirm('Are you sure you want to clear all payments? This action cannot be undone.')) {
    e.preventDefault(); // Stop the link from being followed
  }
};

const deleteButtons = document.querySelectorAll('.delete-button');
for (let button of deleteButtons) {
  button.onclick = function(e) {
    if (!confirm('Are you sure you want to delete this payment?')) {
      e.preventDefault(); // Stop the link from being followed
    }
  };
}

const paymentForm = document.getElementById('paymentForm');
paymentForm.onsubmit = function(e) {
  const reason = document.getElementById('paymentReason').value;
  const amount = parseFloat(document.getElementById('paymentAmount').value);

  if (!reason || !amount || amount <= 0) {
    alert('Please enter a valid description and amount.');
    e.preventDefault(); // Stop the form from submitting
  }
};


