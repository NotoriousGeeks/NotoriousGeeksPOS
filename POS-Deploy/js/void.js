function showToast(message, type = 'info') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.setAttribute('id', 'toast-container');
        document.body.appendChild(container);
    }
    
    let toast = document.createElement('div');
    toast.className = `toast-message toast-${type}`;
    toast.innerText = message;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);
    
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 3000);
}

/**
 * Called when a transaction card is clicked.
 * Selects the radio inside, highlights the card, and updates the auth panel display.
 */
function selectVoidCard(cardEl) {
    // Deselect all cards
    document.querySelectorAll('.void-card').forEach(c => c.classList.remove('selected'));

    // Select this card
    cardEl.classList.add('selected');

    // Check the radio inside
    let radio = cardEl.querySelector('input[type="radio"]');
    if (radio) radio.checked = true;

    // Update the selected ref display in the auth panel
    let ref = cardEl.getAttribute('data-ref');
    let display = document.getElementById('selected-ref-display');
    if (display) display.textContent = '#' + ref;
}

/**
 * Filters the transaction list based on search input (Reference ID or Date).
 */
function filterVoidList(query) {
    let cards = document.querySelectorAll('.void-card');
    let q = query.toLowerCase().trim();

    cards.forEach(card => {
        let ref  = (card.getAttribute('data-ref')  || '').toLowerCase();
        let date = (card.getAttribute('data-date') || '').toLowerCase();

        if (ref.includes(q) || date.includes(q)) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}

/**
 * Opens the admin auth modal after validating a transaction is selected.
 */
function openVoidModal() {
    let selectedRadio = document.querySelector('input[name="reference-id"]:checked');
    if (!selectedRadio) {
        showToast("Please select a transaction to void first.", "error");
        return;
    }

    // Clear previous credentials
    document.getElementById("void-username").value = "";
    document.getElementById("void-password").value = "";

    document.getElementById("void-auth-modal").style.display = "flex";
    setTimeout(() => document.getElementById("void-username").focus(), 100);
}

/**
 * Closes the admin auth modal.
 */
function closeVoidModal() {
    document.getElementById("void-auth-modal").style.display = "none";
}

/**
 * Validates inputs and triggers the void via server.js voidItem().
 */
function voidAnItem(){
    let selectedRadio = document.querySelector('input[name="reference-id"]:checked');
    if (!selectedRadio) {
        showToast("Please select a transaction to void.", "error");
        return;
    }
    let sendReference = selectedRadio.value;
    let username = document.getElementById("void-username").value.trim();
    let password = document.getElementById("void-password").value;
    
    if (username === "" || password === "") {
        showToast("Please enter both Admin Name and Password.", "error");
        return;
    }
    
    voidItem(sendReference, username, password, (success, errorMsg) => {
        if (success) {
            closeVoidModal();
            showToast("Void Successful! Redirecting...", "success");
            setTimeout(() => {
                window.location.href = "pos.php?success=voidsuccess";
            }, 1200);
        } else {
            showToast("Void Failed: " + errorMsg, "error");
        }
    });
}

// Close modal when clicking the overlay background
document.addEventListener("DOMContentLoaded", () => {
    let overlay = document.getElementById("void-auth-modal");
    if (overlay) {
        overlay.addEventListener("click", (e) => {
            if (e.target === overlay) closeVoidModal();
        });
    }
});

// Keyboard: Escape to close, Enter to submit
document.addEventListener("keydown", (e) => {
    let modal = document.getElementById("void-auth-modal");
    if (modal && modal.style.display === "flex") {
        if (e.key === "Escape") closeVoidModal();
        if (e.key === "Enter") voidAnItem();
    }
});