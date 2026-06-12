// Global Custom Toast Notification
function showToast(message, type = 'info') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed bottom-24 right-6 z-50 flex flex-col gap-2 pointer-events-none';
        document.body.appendChild(container);
    }
    
    const toast = document.createElement('div');
    toast.className = 'glass p-4 rounded-xl shadow-lg border border-[rgba(255,255,255,0.1)] pointer-events-auto transition-all duration-300 translate-y-2 opacity-0 text-sm font-semibold max-w-sm';
    
    if (type === 'success') {
        toast.className += ' !bg-[rgba(52,211,153,0.1)] !text-[#6ee7b7] !border-[rgba(52,211,153,0.2)]';
    } else if (type === 'error') {
        toast.className += ' !bg-[rgba(248,113,113,0.1)] !text-[#fca5a5] !border-[rgba(248,113,113,0.2)]';
    } else {
        toast.className += ' !bg-[rgba(79,70,229,0.1)] !text-[#c3c0ff] !border-[rgba(79,70,229,0.2)]';
    }
    
    toast.textContent = message;
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
    }, 10);
    
    setTimeout(() => {
        toast.classList.add('translate-y-2', 'opacity-0');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 3000);
}
