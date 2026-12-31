(() => {
    if (!window.isSecureContext || !('serviceWorker' in navigator)) return;

    const worker = document.currentScript.dataset.worker;
    navigator.serviceWorker.register(worker, { updateViaCache: 'none' })
        .catch(error => console.warn('ExpenseFlow offline notice unavailable', error));

    let installPrompt;
    const standalone = matchMedia('(display-mode: standalone)');

    function updateVisibility() {
        const panel = document.getElementById('install-app');
        if (!panel) return;
        panel.hidden = standalone.matches || !installPrompt;
        panel.querySelector('button').hidden = false;
        document.getElementById('install-help').hidden = true;
    }

    window.addEventListener('beforeinstallprompt', event => {
        event.preventDefault();
        installPrompt = event;
        updateVisibility();
    });

    window.addEventListener('appinstalled', () => {
        installPrompt = null;
        updateVisibility();
    });

    document.addEventListener('DOMContentLoaded', () => {
        updateVisibility();
        const button = document.querySelector('#install-app button');
        const help = document.getElementById('install-help');
        button.addEventListener('click', async () => {
            if (!installPrompt) return;
            const prompt = installPrompt;
            installPrompt = null;
            updateVisibility();
            try {
                await prompt.prompt();
            } catch (error) {
                console.warn('Install prompt unavailable', error);
                button.hidden = true;
                help.hidden = false;
                document.getElementById('install-app').hidden = false;
            }
        });
    });
})();
