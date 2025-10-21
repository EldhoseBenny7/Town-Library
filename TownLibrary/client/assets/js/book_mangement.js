document.getElementById('searchBox').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#bookTableBody tr');
    
    rows.forEach(row => {
        // Get text from all cells except the first (image) and last (actions)
        const title = row.cells[1].innerText.toLowerCase();
        const genre = row.cells[2].innerText.toLowerCase();
        const year = row.cells[3].innerText.toLowerCase();
        
        if (title.includes(filter) || genre.includes(filter) || year.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
