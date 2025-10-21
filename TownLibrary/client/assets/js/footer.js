document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('editProfileForm');
    if (!editForm) return;

    const firstNameInput = document.getElementById('firstName');
    const lastNameInput = document.getElementById('lastName');
    const emailInput = document.getElementById('email'); 

    const firstNameError = document.getElementById('firstNameError');
    const lastNameError = document.getElementById('lastNameError');
     const emailError = document.getElementById('emailError'); 

    const modalAlertContainer = document.getElementById('modal-alert-container');
    const namePattern = /^[A-Za-z\s]+$/;
     const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Function to show field-specific errors
    const showError = (input, errorElement, message) => {
        input.classList.add('is-invalid');
        errorElement.textContent = message;
    };

    // Function to clear field-specific errors
    const clearError = (input, errorElement) => {
        input.classList.remove('is-invalid');
        errorElement.textContent = '';
    };

    // Real-time validation for First Name
    firstNameInput.addEventListener('input', () => {
        if (!namePattern.test(firstNameInput.value.trim())) {
            showError(firstNameInput, firstNameError, 'Please use letters and spaces only.');
        } else {
            clearError(firstNameInput, firstNameError);
        }
    });

    // Real-time validation for Last Name
    lastNameInput.addEventListener('input', () => {
        if (!namePattern.test(lastNameInput.value.trim())) {
            showError(lastNameInput, lastNameError, 'Please use letters and spaces only.');
        } else {
            clearError(lastNameInput, lastNameError);
        }
    });
    
    emailInput.addEventListener('input', () => {
        if (!emailPattern.test(emailInput.value.trim())) {
            showError(emailInput, emailError, 'Please enter a valid email address.');
        } else {
            clearError(emailInput, emailError);
        }
    });

    // Handle AJAX form submission
    editForm.addEventListener('submit', function (e) {
        e.preventDefault();

        // Final client-side check before submitting
        const isFirstNameValid = namePattern.test(firstNameInput.value.trim());
        const isLastNameValid = namePattern.test(lastNameInput.value.trim());
        const isEmailValid = emailPattern.test(emailInput.value.trim());

        if (!isFirstNameValid || !isLastNameValid) {
            if (!isFirstNameValid) showError(firstNameInput, firstNameError, 'Please use letters and spaces only.');
            if (!isLastNameValid) showError(lastNameInput, lastNameError, 'Please use letters and spaces only.');
              if (!isEmailValid) showError(emailInput, emailError, 'Please enter a valid email address.');
            return;
        }

        const formData = new FormData(editForm);

        fetch('/TownLibrary/server/controllers/update_profile.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            let alertClass = data.success ? 'alert-success' : 'alert-danger';
            modalAlertContainer.innerHTML = `<div class="alert ${alertClass}" role="alert">${data.message}</div>`;

            if (data.success) {
                // Update the name in the header navbar
                const profileBtnSpan = document.querySelector('.profile-btn span');
                if (profileBtnSpan) {
                    profileBtnSpan.textContent = data.newFirstName;
                }
                // Optionally close the modal after a short delay
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
                    modal.hide();
                }, 2000);
            }
        })
        .catch(error => {
            modalAlertContainer.innerHTML = `<div class="alert alert-danger" role="alert">A network error occurred. Please try again.</div>`;
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('.search-input');
    const searchResultsContainer = document.getElementById('search-results');
    let debounceTimer;

    searchInput.addEventListener('input', function () {
        const query = this.value.trim();

        // Clear previous timer
        clearTimeout(debounceTimer);

        if (query.length < 2) {
            searchResultsContainer.style.display = 'none';
            searchResultsContainer.innerHTML = '';
            return;
        }

        // Set a new timer to avoid too many requests
        debounceTimer = setTimeout(() => {
            fetch(`/TownLibrary/server/controllers/search_books.php?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    searchResultsContainer.innerHTML = ''; // Clear previous results

                    if (data.length > 0) {
                        data.forEach(book => {
                            const item = document.createElement('a');
                            item.href = `book_details.php?book_id=${book.book_id}`;
                            item.className = 'search-result-item';
                            item.innerHTML = `
                                <div>${book.title}</div>
                                <div class="author">${book.author_name || ''}</div>
                            `;
                            searchResultsContainer.appendChild(item);
                        });
                    } else {
                        searchResultsContainer.innerHTML = '<div class="search-result-item">The book is not in the library.</div>';
                    }
                    searchResultsContainer.style.display = 'block';
                })
                .catch(error => {
                    console.error('Search error:', error);
                    searchResultsContainer.style.display = 'none';
                });
        }, 300); // Wait 300ms after user stops typing
    });

    // Hide results when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.search-container')) {
            searchResultsContainer.style.display = 'none';
        }
    });
});
