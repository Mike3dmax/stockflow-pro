export function initAjaxForms() {
    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!form.hasAttribute('data-ajax')) return;
        e.preventDefault();

        const btn = form.querySelector('[type="submit"]');
        const originalText = btn ? btn.innerHTML : '';
        if (btn) { btn.disabled = true; btn.innerHTML = 'Processing...'; }

        const url = form.getAttribute('action');
        const method = form.querySelector('input[name="_method"]')?.value || form.getAttribute('method') || 'POST';

        const formData = new FormData(form);

        clearErrors(form);
        clearMessages();

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: formData,
            });

            const data = await res.json();

            if (!res.ok) {
                if (data.errors) {
                    showFieldErrors(form, data.errors);
                    showMessage('error', data.message || 'Please correct the errors below.');
                } else {
                    showMessage('error', data.message || 'An error occurred.');
                }
                if (btn) { btn.disabled = false; btn.innerHTML = originalText; }
                return;
            }

            showMessage('success', data.message || 'Success!');
            if (btn) { btn.disabled = false; btn.innerHTML = originalText; }

            if (data.redirect) {
                setTimeout(() => { window.location.href = data.redirect; }, 500);
            }
        } catch (err) {
            showMessage('error', 'Network error. Please try again.');
            if (btn) { btn.disabled = false; btn.innerHTML = originalText; }
        }
    });
}

function clearErrors(form) {
    form.querySelectorAll('.input-error').forEach(el => el.remove());
    form.querySelectorAll('.border-red-500').forEach(el => el.classList.remove('border-red-500'));
}

function clearMessages() {
    const el = document.getElementById('ajax-messages');
    if (el) el.innerHTML = '';
}

function showFieldErrors(form, errors) {
    for (const [field, messages] of Object.entries(errors)) {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            input.classList.add('border-red-500');
            const errEl = document.createElement('p');
            errEl.className = 'input-error text-xs text-red-500 mt-1';
            errEl.textContent = messages[0];
            input.parentNode.appendChild(errEl);
        }
    }
}

function showMessage(type, text) {
    let container = document.getElementById('ajax-messages');
    if (!container) {
        container = document.createElement('div');
        container.id = 'ajax-messages';
        container.className = 'mb-4';
        const main = document.querySelector('main');
        if (main) main.prepend(container);
    }
    const cls = type === 'success'
        ? 'bg-emerald-50 border border-emerald-200 text-emerald-700'
        : 'bg-red-50 border border-red-200 text-red-700';
    container.innerHTML = `<div class="px-4 py-3 rounded-lg text-sm ${cls}">${text}</div>`;
}
