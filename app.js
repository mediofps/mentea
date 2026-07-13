function showNotification(message, type = 'info') {
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
        <span>${message}</span>
    `;

    notification.style.cssText = `
        display: flex;
        align-items: center;
        gap: 10px;
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease forwards';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

async function logout() {
    try {
        await fetch('api/logout.php', { method: 'POST' });
    } catch (_) {}
    localStorage.removeItem('menteaUser');
    localStorage.removeItem('menteaChat');
    showNotification('Sesión cerrada correctamente', 'success');
    setTimeout(() => {
        window.location.href = 'index.html';
    }, 1000);
}

function formatDate(date) {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('es-ES', options);
}

function getDayName(dayIndex) {
    const days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
    return days[dayIndex];
}

function getMonthName(monthIndex) {
    const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                   'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    return months[monthIndex];
}

document.addEventListener('DOMContentLoaded', function() {
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100px);
            }
        }
    `;
    document.head.appendChild(style);

    const protectedPages = ['chatbot.html', 'emociones.html'];
    const currentPage = window.location.pathname.split('/').pop();

    if (protectedPages.includes(currentPage)) {
        const user = JSON.parse(localStorage.getItem('menteaUser'));
        if (!user) {
            window.location.href = 'index.html';
        }
    }

    const user = JSON.parse(localStorage.getItem('menteaUser'));
    if (user && document.getElementById('userAvatar')) {
        const avatar = document.getElementById('userAvatar');
        if (user.name) {
            avatar.innerHTML = `<span>${user.name.charAt(0).toUpperCase()}</span>`;
            avatar.style.fontSize = '1rem';
            avatar.style.fontWeight = '600';
        }
    }

    console.log('🌿 Mentea cargado correctamente');
});

function saveToStorage(key, data) {
    try {
        localStorage.setItem(key, JSON.stringify(data));
        return true;
    } catch (error) {
        console.error('Error al guardar en localStorage:', error);
        return false;
    }
}

function getFromStorage(key) {
    try {
        const data = localStorage.getItem(key);
        return data ? JSON.parse(data) : null;
    } catch (error) {
        console.error('Error al leer de localStorage:', error);
        return null;
    }
}

function removeFromStorage(key) {
    try {
        localStorage.removeItem(key);
        return true;
    } catch (error) {
        console.error('Error al eliminar de localStorage:', error);
        return false;
    }
}

function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

function validatePassword(password) {
    let score = 0;
    const checks = {
        length: password.length >= 8,
        lowercase: /[a-z]/.test(password),
        uppercase: /[A-Z]/.test(password),
        number: /[0-9]/.test(password),
        special: /[^a-zA-Z0-9]/.test(password)
    };

    Object.values(checks).forEach(passed => {
        if (passed) score++;
    });

    let strength = 'muy débil';
    if (score >= 5) strength = 'muy fuerte';
    else if (score >= 4) strength = 'fuerte';
    else if (score >= 3) strength = 'media';
    else if (score >= 2) strength = 'débil';

    return { score, strength, checks };
}

async function sendMessageToAI(message) {
    try {
        const response = await fetch("api/chatbot.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ mensaje: message })
        });

        const data = await response.json();

        if (data.success) {
            return data.respuesta;
        } else {
            console.error(data);
            return "Error: " + data.error;
        }

    } catch (error) {
        console.error("Error IA:", error);
        return "Error de conexión con el servidor.";
    }
}

window.MenteaApp = {
    showNotification,
    togglePassword,
    logout,
    formatDate,
    getDayName,
    getMonthName,
    saveToStorage,
    getFromStorage,
    removeFromStorage,
    isValidEmail,
    validatePassword,
    sendMessageToAI
};
