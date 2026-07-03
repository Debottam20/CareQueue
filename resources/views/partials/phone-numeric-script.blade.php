<script>
(function () {
    var maxLen = 10;
    var allowed = ['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];

    function sanitize(el) {
        el.value = el.value.replace(/\D/g, '').slice(0, maxLen);
    }

    function isPhone(el) {
        return el && el.classList && el.classList.contains('phone-numeric-only');
    }

    document.addEventListener('input', function (e) {
        if (isPhone(e.target)) sanitize(e.target);
    });

    document.addEventListener('keydown', function (e) {
        if (!isPhone(e.target)) return;
        if (allowed.indexOf(e.key) !== -1) return;
        if ((e.ctrlKey || e.metaKey) && ['a', 'c', 'v', 'x'].indexOf(e.key.toLowerCase()) !== -1) return;
        if (e.key.length === 1 && !/^\d$/.test(e.key)) e.preventDefault();
    });

    document.addEventListener('paste', function (e) {
        if (!isPhone(e.target)) return;
        setTimeout(function () { sanitize(e.target); }, 0);
    });

    function initAll() {
        document.querySelectorAll('.phone-numeric-only').forEach(sanitize);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();
</script>
