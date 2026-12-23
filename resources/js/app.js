import 'bootstrap/js/dist/collapse';
import 'bootstrap/js/dist/dropdown';
import Modal from 'bootstrap/js/dist/modal';
import 'bootstrap/js/dist/offcanvas';

const root = document.documentElement;
root.classList.add('js');

// Tema chiaro/scuro: la scelta iniziale avviene nel <head>, qui si gestisce il pulsante.
const themeButtons = document.querySelectorAll('[data-theme-toggle]');

function describeTheme() {
    const next = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';
    themeButtons.forEach((button) => {
        button.setAttribute('aria-label', `Switch to ${next} theme`);
        button.title = `Switch to ${next} theme`;
    });
}

themeButtons.forEach((button) =>
    button.addEventListener('click', () => {
        root.dataset.bsTheme = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('theme', root.dataset.bsTheme);
        describeTheme();
    }),
);
describeTheme();

// Conferma prima di eliminare.
const confirmElement = document.getElementById('confirm-dialog');

if (confirmElement) {
    const modal = new Modal(confirmElement);
    let pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach((form) =>
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed) return;
            event.preventDefault();
            pendingForm = form;
            confirmElement.querySelector('[data-confirm-text]').textContent = form.dataset.confirm;
            modal.show();
        }),
    );

    confirmElement.querySelector('[data-confirm-accept]').addEventListener('click', () => {
        if (!pendingForm) return;
        pendingForm.dataset.confirmed = 'true';
        pendingForm.requestSubmit();
    });
}

// Stato di caricamento: niente doppi invii.
document.querySelectorAll('form[method="post"]').forEach((form) =>
    form.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
        const buttons = [form.querySelector('[type="submit"]')];
        if (form.dataset.confirmed) buttons.push(confirmElement.querySelector('[data-confirm-accept]'));
        buttons.filter(Boolean).forEach((button) => {
            button.disabled = true;
            button.classList.add('is-loading');
        });
        form.setAttribute('aria-busy', 'true');
    }),
);

// Tornando indietro il browser può ripristinare la pagina con i pulsanti ancora bloccati.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) window.location.reload();
});

// I filtri si applicano appena cambiano; senza JavaScript resta il pulsante "Apply".
document.querySelectorAll('[data-auto-submit]').forEach((form) =>
    form.addEventListener('change', () => form.requestSubmit()),
);

// La data di pubblicazione serve solo ai post programmati.
const type = document.getElementById('type');
const schedule = document.getElementById('schedule');

if (type && schedule) {
    const update = () => {
        const scheduled = type.value === 'Scheduled';
        schedule.hidden = !scheduled;
        schedule.querySelector('input').required = scheduled;
    };
    type.addEventListener('change', update);
    update();
}

// Anteprima dell'immagine scelta.
document.querySelectorAll('[data-preview]').forEach((input) => {
    const preview = document.getElementById(input.dataset.preview);
    let url = null;
    input.addEventListener('change', () => {
        if (url) URL.revokeObjectURL(url);
        const [file] = input.files;
        url = file ? URL.createObjectURL(file) : null;
        preview.hidden = !file;
        if (url) preview.src = url;
        else preview.removeAttribute('src');
    });
});
