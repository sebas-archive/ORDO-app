// NotionApp — Interacciones del cliente
document.addEventListener('DOMContentLoaded', () => {

    // Flash message auto-dismiss
    const flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transition = 'opacity .3s';
            setTimeout(() => flash.remove(), 300);
        }, 3000);
    }

});
