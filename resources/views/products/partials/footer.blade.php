<footer class="site-footer">
    Activity of Magsino, Kemberly M.
    <span id="footer-clock" class="footer-clock"></span>
</footer>

<script>
    (function () {
        const clockEl = document.getElementById('footer-clock');

        function updateClock() {
            const now = new Date();
            const dateStr = now.toLocaleDateString(undefined, {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
            });
            const timeStr = now.toLocaleTimeString(undefined, {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            });
            clockEl.textContent = dateStr + ' — ' + timeStr;
        }

        updateClock();
        setInterval(updateClock, 1000);
    })();
</script>
