document.querySelectorAll('.borrow-form').forEach(form => {
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const bookId = this.dataset.bookId;
        const formData = new FormData();
        formData.append('book_id', bookId);

        const response = await fetch('/TownLibrary/server/controllers/borrow_book.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        if (result.success) {
            alert('Book request submitted!');
            location.reload();
        } else {
            alert(result.message || 'Failed to borrow the book');
        }
    });
});

