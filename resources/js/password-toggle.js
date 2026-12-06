// Shared password visibility toggle. A single function wires any
// button/input/eye-pair; the markup is identical across auth forms.

export function wirePasswordToggle(buttonId, inputId, hiddenId, visibleId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);
    const hidden = document.getElementById(hiddenId);
    const visible = document.getElementById(visibleId);

    if (!button || !input || !hidden || !visible) return;

    const sync = () => {
        const shown = input.type === 'text';
        input.type = shown ? 'password' : 'text';
        hidden.classList.toggle('hidden', shown);
        visible.classList.toggle('hidden', !shown);
        button.setAttribute('aria-label', shown ? 'Show password' : 'Hide password');
        button.setAttribute('aria-pressed', String(!shown));
        input.focus();
    };

    button.addEventListener('click', sync);
}
