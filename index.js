// Star field background
(function() {
    const container = document.getElementById('stars');
    if (!container) return;
    for (let i = 0; i < 80; i++) {
        const star = document.createElement('div');
        star.className = 'star';
        star.style.left = Math.random() * 100 + '%';
        star.style.top  = Math.random() * 100 + '%';
        star.style.setProperty('--dur',   (2 + Math.random() * 4) + 's');
        star.style.setProperty('--delay', (Math.random() * 4) + 's');
        container.appendChild(star);
    }
})();

// Live clock in status bar
(function() {
    const clock = document.getElementById('statusClock');
    if (!clock) return;
    function tick() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        clock.textContent = h + ':' + m + ':' + s;
    }
    tick();
    setInterval(tick, 1000);
})();

// Keyboard navigation: Enter triggers form submit
(function() {
    document.querySelectorAll('.pixel-input').forEach(function(input) {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const form = input.closest('form');
                if (form) form.submit();
            }
        });
    });
})();
