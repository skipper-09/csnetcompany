<script>
    (function() {
        function hidePreloader() {
            var l = document.getElementById('loading');
            if (!l || l.dataset.done) return;
            l.dataset.done = '1';
            l.style.transition = 'opacity .4s';
            l.style.opacity = '0';
            setTimeout(function() {
                l.style.display = 'none';
            }, 400);
        }

        if (document.readyState !== 'loading') hidePreloader();
        else document.addEventListener('DOMContentLoaded', hidePreloader);

        window.addEventListener('load', hidePreloader);
        window.addEventListener('pageshow', hidePreloader);
        setTimeout(hidePreloader, 3000);
    })();
</script>
