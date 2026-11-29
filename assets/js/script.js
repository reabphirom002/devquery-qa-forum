document.addEventListener('DOMContentLoaded', function() {
    
    // Handle all vote buttons
    const voteForms = document.querySelectorAll('.vote-form');
    
    voteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent normal form submission

            const formData = new FormData(this);
            const actionUrl = this.action;
            
            // Find the score element related to this form
            const scoreElement = this.closest('.vote-container').querySelector('.vote-score');
            
            fetch(actionUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the score on the page
                    scoreElement.textContent = data.new_score;
                } else {
                    // Optionally, show an error message
                    alert(data.message || 'An error occurred.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while voting.');
            });
        });
    });

});