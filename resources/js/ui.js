export function showToast(message, type = 'info') {
    const toast = document.getElementById('toast');
    const colors = {
        info: 'bg-slate-800',
        success: 'bg-emerald-600',
        error: 'bg-red-600',
    };

    toast.textContent = message;
    toast.className = `fixed bottom-6 right-6 z-50 rounded-lg px-4 py-3 text-sm text-white shadow-lg ${colors[type]}`;
    toast.classList.remove('hidden');

    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => toast.classList.add('hidden'), 3500);
}

export function showErrors(error, container) {
    container.innerHTML = '';

    if (error.errors && Object.keys(error.errors).length) {
        const list = document.createElement('ul');
        list.className = 'mt-3 list-disc space-y-1 pl-5 text-sm text-red-600';

        Object.values(error.errors).flat().forEach((msg) => {
            const li = document.createElement('li');
            li.textContent = msg;
            list.appendChild(li);
        });

        container.appendChild(list);
        return;
    }

    container.textContent = error.message || 'Something went wrong.';
    container.className = 'mt-3 text-sm text-red-600';
}

export function setLoading(isLoading) {
    document.getElementById('loading-overlay').classList.toggle('hidden', !isLoading);
}
