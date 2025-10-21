
            document.addEventListener("DOMContentLoaded", function () {
                const commentForm = document.getElementById("commentForm");
                if (commentForm) {
                    commentForm.addEventListener("submit", function (event) {
                        event.preventDefault(); // Prevent page reload
                        const formData = new FormData(this);

                        fetch("/TownLibrary/server/controllers/add_comment.php", {
                            method: "POST",
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // Reload the page to see the new comment
                                    location.reload();
                                } else {
                                    alert("Error: " + (data.message || "Could not post comment."));
                                }
                            })
                            .catch(error => console.error("Submission error:", error));
                    });
                }

                // Like button
                document.querySelectorAll(".like-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        let commentId = this.dataset.id;
                        fetch("/TownLibrary/server/controllers/like_comment.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/x-www-form-urlencoded" },
                            body: "id=" + commentId + "&action=like"
                        })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    // UPDATE BOTH COUNTS
                                    document.getElementById("like-count-" + commentId).innerText = data.like_count;
                                    document.getElementById("dislike-count-" + commentId).innerText = data.dislike_count;

                                    // Toggle visual styles for buttons
                                    const dislikeBtn = this.closest('.d-flex').querySelector('.dislike-btn');
                                    this.classList.toggle('active-like');
                                    dislikeBtn.classList.remove('active-dislike');
                                }
                            });
                    });
                });

                // Dislike button
                document.querySelectorAll(".dislike-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        let commentId = this.dataset.id;
                        fetch("/TownLibrary/server/controllers/like_comment.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/x-www-form-urlencoded" },
                            body: "id=" + commentId + "&action=dislike"
                        })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    // UPDATE BOTH COUNTS
                                    document.getElementById("like-count-" + commentId).innerText = data.like_count;
                                    document.getElementById("dislike-count-" + commentId).innerText = data.dislike_count;

                                    // Toggle visual styles for buttons
                                    const likeBtn = this.closest('.d-flex').querySelector('.like-btn');
                                    this.classList.toggle('active-dislike');
                                    likeBtn.classList.remove('active-like');
                                }
                            });
                    });
                });

                // Delete button
                document.querySelectorAll(".delete-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        let commentId = this.dataset.id;
                        if (confirm("Are you sure you want to delete this comment?")) {

                            // Use the correct absolute path to the controller
                            fetch("/TownLibrary/server/controllers/delete_comment.php", {
                                method: "POST",
                                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                                body: "id=" + commentId
                            })
                                .then(res => res.json()) // Parse the JSON response from PHP
                                .then(data => {
                                    // Check if the server confirmed success
                                    if (data.success) {
                                        // Find the closest parent '.comment-box' and remove it
                                        this.closest('.comment-box').remove();
                                    } else {
                                        // Show an error message if it failed
                                        alert("Error: " + data.message);
                                    }
                                })
                                .catch(error => console.error("Deletion failed:", error));
                        }
                    });
                });

                // Show More button
                let showMoreBtn = document.getElementById("showMoreBtn");
                if (showMoreBtn) {
                    showMoreBtn.addEventListener("click", function () {
                        // Find all elements with the 'hidden-comment' class
                        document.querySelectorAll(".hidden-comment").forEach(comment => {
                            // Change their style to make them visible
                            comment.style.display = 'block';
                        });

                        // Hide the "Show More" button itself after it's been clicked
                        showMoreBtn.style.display = "none";
                    });
                }
            });
        
            // This script for the borrow form is separate and remains unchanged.
            document.querySelectorAll('.borrow-form').forEach(form => {
                form.addEventListener('submit', async function (e) {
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
