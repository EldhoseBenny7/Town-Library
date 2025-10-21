
document.addEventListener('DOMContentLoaded', () => {

    // --- AUTHOR LOGIC ---
    const authorFieldsContainer = document.getElementById('authorFields');
    const addAuthorBtn = document.getElementById('addAuthorBtn');

    if (addAuthorBtn) {
        addAuthorBtn.addEventListener('click', function () {
            const newAuthorField = document.createElement('div');
            newAuthorField.classList.add('input-group', 'mb-2');
            newAuthorField.innerHTML = `
                <input type="text" class="form-control author-name" name="author_name[]" placeholder="Enter author name" required>
                <button class="btn btn-outline-danger remove-author-btn" type="button">Remove</button>
            `;
            authorFieldsContainer.appendChild(newAuthorField);
        });
    }

    if (authorFieldsContainer) {
        authorFieldsContainer.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-author-btn')) {
                event.target.closest('.input-group').remove();
            }
        });
    }

    // --- GENRE "OTHER" CHECKBOX LOGIC ---
    const genreOther = document.getElementById('genre_other');
    const genreOtherInput = document.getElementById('genreOtherInput');
    if(genreOther) {
        genreOther.addEventListener('change', function () {
            genreOtherInput.classList.toggle('d-none', !this.checked);
        });
    }
    
    // --- BOOK TYPE "OTHER" CHECKBOX LOGIC ---
    const bookTypeOther = document.getElementById('book_type_other');
    const bookTypeOtherInput = document.getElementById('bookTypeOtherInput');
    if (bookTypeOther) {
        bookTypeOther.addEventListener('change', function () {
            bookTypeOtherInput.classList.toggle('d-none', !this.checked);
        });
    }

    // --- SINGLE SELECTION LOGIC FOR CHECKBOXES ---
    // Ensure only one checkbox is selected for Genres
    document.querySelectorAll('input[name="genres[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                document.querySelectorAll('input[name="genres[]"]').forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            }
        });
    });
    
    // Ensure only one checkbox is selected for Book Types
    document.querySelectorAll('input[name="book_types[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                document.querySelectorAll('input[name="book_types[]"]').forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            }
        });
    });

});

document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById('bookForm');
    const authorFieldsContainer = document.getElementById('authorFields');
    const addAuthorBtn = document.getElementById('addAuthorBtn');
    const genreOther = document.getElementById('genre_other');
    const genreOtherInput = document.getElementById('genreOtherInput');
    const bookTypeOther = document.getElementById('book_type_other');
    const bookTypeOtherInput = document.getElementById('bookTypeOtherInput');

    // --- AUTHOR LOGIC ---
    if (addAuthorBtn) {
        addAuthorBtn.addEventListener('click', function () {
            const newAuthorField = document.createElement('div');
            newAuthorField.classList.add('input-group', 'mb-2');
            newAuthorField.innerHTML = `
                <input type="text" class="form-control author-name" name="author_name[]" placeholder="Enter author name" required>
                <button class="btn btn-outline-danger remove-author-btn" type="button">Remove</button>
            `;
            authorFieldsContainer.appendChild(newAuthorField);
        });
    }
    if (authorFieldsContainer) {
        authorFieldsContainer.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-author-btn')) {
                event.target.closest('.input-group').remove();
            }
        });
    }

    // --- "OTHER" CHECKBOX LOGIC ---
    if(genreOther) {
        genreOther.addEventListener('change', function () {
            genreOtherInput.classList.toggle('d-none', !this.checked);
        });
    }
    if (bookTypeOther) {
        bookTypeOther.addEventListener('change', function () {
            bookTypeOtherInput.classList.toggle('d-none', !this.checked);
        });
    }

    // --- SINGLE SELECTION LOGIC FOR CHECKBOXES ---
    document.querySelectorAll('input[name="genres[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                document.querySelectorAll('input[name="genres[]"]').forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            }
        });
    });
    document.querySelectorAll('input[name="book_types[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                document.querySelectorAll('input[name="book_types[]"]').forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            }
        });
    });

    // --- FORM VALIDATION ON SUBMIT ---
    form.addEventListener("submit", function (event) {
        let isValid = true;

        // 1. Validate Publication Year
        const yearInput = form.querySelector('input[name="publication_year"]');
        const yearVal = yearInput.value.trim();
        const year = parseInt(yearVal);
        const currentYear = new Date().getFullYear();
        if (!/^\d{4}$/.test(yearVal) || year < 1000 || year > currentYear) {
            yearInput.setCustomValidity(`Enter a valid 4-digit year (e.g., up to ${currentYear}).`);
            isValid = false;
        } else {
            yearInput.setCustomValidity("");
        }

        // 2. Validate Edition
        const editionInput = form.querySelector('input[name="edition"]');
        const editionVal = editionInput.value.trim();
        const editionRegex = /^(?:[1-9][0-9]?|[1-9][0-9]?(st|nd|rd|th))$/i; // Case-insensitive
        if (!editionRegex.test(editionVal) || /^\d{4}$/.test(editionVal)) {
            editionInput.setCustomValidity("Enter a valid edition (e.g., 1, 2nd, 10th). Avoid 4-digit years.");
            isValid = false;
        } else {
            editionInput.setCustomValidity("");
        }

        // 3. Validate Author Names
        document.querySelectorAll(".author-name").forEach(input => {
            if (!/^[A-Za-z\s.'-]+$/.test(input.value.trim())) { // Allows dots, hyphens, and apostrophes
                input.setCustomValidity("Author names can only contain letters, spaces, and '.-");
                isValid = false;
            } else {
                input.setCustomValidity("");
            }
        });
        if (document.querySelectorAll(".author-name").length === 0) {
            alert('Please add at least one author.');
            isValid = false;
        }

        // 4. Validate Checkboxes (Genre & Book Type)
        const anyGenreChecked = Array.from(document.querySelectorAll('input[name="genres[]"]')).some(cb => cb.checked);
        if (!anyGenreChecked) {
            alert("Please select a genre.");
            isValid = false;
        }
        const anyBookTypeChecked = Array.from(document.querySelectorAll('input[name="book_types[]"]')).some(cb => cb.checked);
        if (!anyBookTypeChecked) {
            alert("Please select a book type.");
            isValid = false;
        }

        // 5. Validate "Other" text fields if their checkboxes are checked
        if (genreOther.checked && genreOtherInput.querySelector('input').value.trim() === '') {
            alert('Please enter a name for the "Other" genre.');
            isValid = false;
        }
        if (bookTypeOther.checked && bookTypeOtherInput.querySelector('input').value.trim() === '') {
            alert('Please enter a name for the "Other" book type.');
            isValid = false;
        }
        
        // Final check and submission prevention
        if (!isValid || !form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        form.classList.add("was-validated");
    });
});
