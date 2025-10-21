function updateCountdowns() {
    const now = Math.floor(Date.now() / 1000);
    document.querySelectorAll('.countdown').forEach(el => {
      const deadline = parseInt(el.dataset.deadline, 10);
      const diff = deadline - now;

      const timeSpan = el.querySelector('.time');
      if (!timeSpan) return;

      if (diff > 0) {
        const days = Math.floor(diff / 86400);
        const hours = Math.floor((diff % 86400) / 3600);
        const minutes = Math.floor((diff % 3600) / 60);
        const seconds = diff % 60;

        let timeStr = '';
        if (days > 0) timeStr += `${days}d `;
        timeStr += `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

        timeSpan.textContent = timeStr;
      } else {
        timeSpan.textContent = 'Expired';
      }
    });
}

  updateCountdowns();
  setInterval(updateCountdowns, 1000);

