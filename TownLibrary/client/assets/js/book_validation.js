document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById("bookForm");

  // --- BOOK TYPE OTHER ---
  const bookTypeOther = document.getElementById('book_type_other');
  const bookTypeOtherInput = document.getElementById('bookTypeOtherInput');
  const bookTypeCheckboxes = document.querySelectorAll('input[name="book_types[]"]');

  bookTypeOther.addEventListener('change', function () {
    if (this.checked) {
      bookTypeOtherInput.classList.remove('d-none');
      bookTypeCheckboxes.forEach(cb => {
        if (cb !== this) cb.disabled = true;
      });
    } else {
      bookTypeOtherInput.classList.add('d-none');
      bookTypeCheckboxes.forEach(cb => cb.disabled = false);
    }
  });

  // --- GENRE OTHER ---
  const genreOther = document.getElementById('genre_other');
  const genreOtherInput = document.getElementById('genreOtherInput');
  const genreCheckboxes = document.querySelectorAll('input[name="genres[]"]');

  genreOther.addEventListener('change', function () {
    if (this.checked) {
      genreOtherInput.classList.remove('d-none');
      genreCheckboxes.forEach(cb => {
        if (cb !== this) cb.disabled = true;
      });
    } else {
      genreOtherInput.classList.add('d-none');
      genreCheckboxes.forEach(cb => cb.disabled = false);
    }
  });

  // --- AUTHOR FIELD GENERATOR ---
  const authorSelect = document.getElementById('authorCount');
  const authorFields = document.getElementById('authorFields');

  authorSelect.addEventListener('change', function () {
    const count = parseInt(this.value);
    authorFields.innerHTML = '';
    if (!isNaN(count) && count > 0 && count <= 50) {
      for (let i = 1; i <= count; i++) {
        const div = document.createElement('div');
        div.className = 'mb-2';
        div.innerHTML = `
          <label class="form-label">Author ${i} Name</label>
          <input type="text" class="form-control author-name" name="author_name[]" required>
        `;
        authorFields.appendChild(div);
      }
    }
  });

  // --- FORM VALIDATION ---
  form.addEventListener("submit", function (event) {
    let valid = true;

    // Validate publication year
    const yearInput = form.querySelector('input[name="publication_year"]');
    const yearVal = yearInput.value.trim();
    const year = parseInt(yearVal);
    const currentYear = new Date().getFullYear();
    if (!/^\d{4}$/.test(yearVal) || year < 1000 || year > currentYear) {
      yearInput.setCustomValidity("Enter a valid 4-digit year.");
      valid = false;
    } else {
      yearInput.setCustomValidity("");
    }

    // Validate edition
    const editionInput = form.querySelector('input[name="edition"]');
    const editionVal = editionInput.value.trim();
    const editionRegex = /^(?:[1-9][0-9]?|[1-9][0-9]?(st|nd|rd|th))$/;
    const isFourDigit = /^\d{4}$/.test(editionVal);
    if (!editionRegex.test(editionVal) || isFourDigit) {
      editionInput.setCustomValidity("Enter a valid edition (e.g., 1, 2nd, 3rd). Avoid 4-digit years.");
      valid = false;
    } else {
      editionInput.setCustomValidity("");
    }

    // Validate author names
    const authorInputs = document.querySelectorAll(".author-name");
    authorInputs.forEach(input => {
      if (!/^[A-Za-z\s.]+$/.test(input.value.trim())) {
        input.setCustomValidity("Only letters and spaces allowed and periods allowed.");
        valid = false;
      } else {
        input.setCustomValidity("");
      }
    });

    // Validate at least one genre selected
    const anyGenreChecked = [...genreCheckboxes].some(cb => cb.checked);
    if (!anyGenreChecked) {
      alert("Please select at least one genre.");
      valid = false;
    }

    // Validate cover image
    const cover = form.querySelector('input[name="book_img"]');
    if (!cover.value) {
      cover.setCustomValidity("Please upload a book cover image.");
      valid = false;
    } else {
      cover.setCustomValidity("");
    }

    if (!form.checkValidity() || !valid) {
      event.preventDefault();
      event.stopPropagation();
    }

    form.classList.add("was-validated");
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

// Show/Hide "Other" text input for Book Type
document.getElementById('book_type_other').addEventListener('change', function () {
  document.getElementById('bookTypeOtherInput').classList.toggle('d-none', !this.checked);
});

// Show/Hide "Other" text input for Genre
document.getElementById('genre_other').addEventListener('change', function () {
  document.getElementById('genreOtherInput').classList.toggle('d-none', !this.checked);
});

