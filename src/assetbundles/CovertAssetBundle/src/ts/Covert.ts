(function () {
    function toggleCovertType(event: Event) {
        if (event.target instanceof HTMLElement) {
            let target = event.target.closest('.covert-toggle-btn');
            if (target && target.parentElement) {
                let input = target.parentElement.querySelector('input');
                if (input && input.getAttribute('type') == 'password') {
                    input.setAttribute('type', 'text');
                } else if (input) {
                    input.setAttribute('type', 'password');
                }
            }
        }
    }
    document.addEventListener('click', toggleCovertType);
    document.addEventListener('touchend', toggleCovertType);
})();
