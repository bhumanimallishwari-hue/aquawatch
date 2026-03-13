// simple front-end helpers

// hide alert messages after a few seconds
window.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(a => {
        setTimeout(() => a.remove(), 5000);
    });
});

// inactivity check hide links (optional)
let idleTimer;
function resetIdle() {
    document.body.classList.remove('idle');
    clearTimeout(idleTimer);
    idleTimer = setTimeout(() => {
        document.body.classList.add('idle');
    }, 5 * 60 * 1000); // 5 minutes of idle
}
document.addEventListener('mousemove', resetIdle);
document.addEventListener('keydown', resetIdle);
resetIdle();
