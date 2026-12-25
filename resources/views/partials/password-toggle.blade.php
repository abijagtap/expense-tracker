<script>
    document.querySelectorAll('input[type="password"]').forEach(input => {
        const wrapper = document.createElement('div');
        wrapper.className = 'relative';
        input.before(wrapper);
        wrapper.append(input);
        input.style.paddingRight = '3rem';

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-indigo-800 rounded-xl';
        button.innerHTML = `
            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12Q6 5 12 5T22 12Q18 19 12 19T2 12Z"/>
                <circle cx="12" cy="12" r="3"/>
                <path class="slash" d="M3 3L21 21"/>
            </svg>`;
        const slash = button.querySelector('.slash');
        const label = input.name.replaceAll('_', ' ');

        function setVisible(visible) {
            input.type = visible ? 'text' : 'password';
            slash.style.display = visible ? '' : 'none';
            button.setAttribute('aria-label', (visible ? 'Hide ' : 'Show ') + label);
        }

        setVisible(false);
        button.addEventListener('click', () => setVisible(input.type === 'password'));
        wrapper.append(button);
    });
</script>
