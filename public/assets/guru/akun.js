const inputFotoGuru = document.getElementById('input-foto-guru');
document.getElementById('pilih-foto-guru').addEventListener('click', () => inputFotoGuru.click());
inputFotoGuru.addEventListener('change', () => {
    if (inputFotoGuru.files.length) inputFotoGuru.form.requestSubmit();
});

for (const button of document.querySelectorAll('[data-password-field]')) {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordField);
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
    });
}
