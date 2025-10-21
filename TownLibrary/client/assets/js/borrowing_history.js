document.addEventListener('DOMContentLoaded', () => {

    function formatTimeLeft(seconds) {
        if (seconds <= 0) return '00:00:00';
        const d = Math.floor(seconds / 86400);
        seconds %= 86400;
        const h = String(Math.floor(seconds / 3600)).padStart(2,'0');
        const m = String(Math.floor((seconds % 3600) / 60)).padStart(2,'0');
        const s = String(seconds % 60).padStart(2,'0');
        return (d > 0 ? `${d}d ` : '') + `${h}:${m}:${s}`;
    }

    async function postAction(data) {
        const res = await fetch(window.location.href, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        return res.json();
    }

    function updateCard(card) {
        const id = card.dataset.id;
        const reqStatus = card.dataset.requestStatus;
        const status = card.dataset.status;
        const borrowDate = card.dataset.borrowDate ? new Date(card.dataset.borrowDate) : null;
        const acceptedAt = card.dataset.acceptedAt ? new Date(card.dataset.acceptedAt) : null;
        const borrowedAt = card.dataset.borrowedAt ? new Date(card.dataset.borrowedAt) : null;
        const returnedAt = card.dataset.returnedAt ? new Date(card.dataset.returnedAt) : null;

        const msg = card.querySelector('.message');
        const timer = card.querySelector('.timer');
        const actions = card.querySelector('.actions');
        const dates = card.querySelector('.dates');

        msg.textContent = '';
        timer.textContent = '';
        actions.innerHTML = '';

        // Returned state
        if (returnedAt && borrowedAt) return;

        // Declined
        if (reqStatus === 'declined') {
            msg.textContent = 'Librarian rejected your request';
            msg.style.color = 'red';
            return;
        }

        const now = new Date();

        // Pending
        if (reqStatus === 'pending') {
            if (!borrowDate) return;
            const expire = new Date(borrowDate.getTime() + 24 * 3600 * 1000);
            const left = Math.floor((expire - now) / 1000);
            if (left > 0) {
                msg.textContent = 'Status: Pending';
                msg.style.color = 'orange';
                timer.textContent = 'Time left: ' + formatTimeLeft(left);

                const btn = document.createElement('button');
                btn.textContent = 'Cancel Request';
                btn.className = 'btn btn-danger btn-sm';
                btn.onclick = async () => {
                    alert("You cancelled");
                    const res = await postAction({ action: 'cancel', borrow_id: id });
                    if (res.success) {
                        msg.textContent = 'You cancelled the request';
                        msg.style.color = 'red';
                        card.dataset.status = 'returned';
                        card.dataset.requestStatus = 'cancelled';
                        card.dataset.returnedAt = new Date().toISOString();
                        dates.innerHTML += `<br>Cancelled: ${new Date().toLocaleString()}`;
                        updateCard(card);
                    }
                };
                actions.appendChild(btn);
            } else {
                msg.textContent = 'Time is expired';
                msg.style.color = 'red';
                if (!card.dataset.expired) {
                    card.dataset.expired = '1';
                    postAction({ action: 'expire', borrow_id: id });
                    card.dataset.status = 'returned';
                }
            }
            return;
        }

        // Accepted
        if (reqStatus === 'accepted' && !borrowedAt) {
            if (!acceptedAt) return;
            const expire = new Date(acceptedAt.getTime() + 24*3600*1000);
            const left = Math.floor((expire - now) / 1000);
            if (left > 0) {
                msg.textContent = 'You can take the book before time expires';
                msg.style.color = 'green';
                timer.textContent = 'Time left: ' + formatTimeLeft(left);
            } else {
                msg.textContent = 'Time expired — make another request';
                msg.style.color = 'red';
                if (!card.dataset.expired) {
                    card.dataset.expired = '1';
                    postAction({ action: 'expire', borrow_id: id });
                    card.dataset.status = 'returned';
                }
            }
            return;
        }

        // Borrowed
        if (borrowedAt && status === 'not returned') {
            const expire = new Date(borrowedAt.getTime() + 30*24*3600*1000);
            const left = Math.floor((expire - now) / 1000);
            if (left > 0) {
                msg.textContent = 'Return the book before time expires';
                msg.style.color = 'blue';
                timer.textContent = 'Time left: ' + formatTimeLeft(left);
            } else {
                msg.textContent = 'Please return the book';
                msg.style.color = 'red';
            }
           
            actions.appendChild(btn);
            return;
        }
    }

    const cards = document.querySelectorAll('.req');
    setInterval(() => cards.forEach(updateCard), 1000);
});
