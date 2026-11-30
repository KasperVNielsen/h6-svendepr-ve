    <footer class="border-t border-primary/10 bg-surface">
        <div class="mx-auto max-w-6xl px-6 py-5 text-sm text-content/60">
            &copy; <?= date('Y') ?> Bil kassen
        </div>
    </footer>
    <script>
        // Remove focus before the browser can change a number
        document.addEventListener('wheel', (event) => {
            const input = event.target instanceof Element
                ? event.target.closest('input[type="number"]')
                : null;

            if (input && document.activeElement === input) {
                input.blur();
            }
        }, { capture: true, passive: true });
    </script>
</body>
</html>
