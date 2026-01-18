function closeAlert() {
    const alert = document.getElementById('successAlert');
    if (alert) {
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 300);
    }
}

// auto remove after 3 seconds
setTimeout(() => {
    closeAlert();
}, 3000);

document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        if (activeTab) {
            const tabEl = document.querySelector(`button[data-bs-target="#${activeTab}"]`);
            if (tabEl) {
                bootstrap.Tab.getInstance(tabEl)?.show() || new bootstrap.Tab(tabEl).show();
            }
        }
    });