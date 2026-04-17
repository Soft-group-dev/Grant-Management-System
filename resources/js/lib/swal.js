const fallback = (message) => {
    window.alert(message);
};

const fire = ({ icon, title, text }) => {
    if (window.Swal?.fire) {
        return window.Swal.fire({
            icon,
            title,
            text,
            confirmButtonText: 'OK',
            customClass: {
                container: 'swal-over-modal',
            },
        });
    }

    fallback(text || title || '');
    return Promise.resolve();
};

export const showSuccess = (text, title = 'Muvaffaqiyatli') => fire({ icon: 'success', title, text });

export const showError = (text, title = 'Xatolik') => fire({ icon: 'error', title, text });

export const showWarning = (text, title = 'Ogohlantirish') => fire({ icon: 'warning', title, text });
