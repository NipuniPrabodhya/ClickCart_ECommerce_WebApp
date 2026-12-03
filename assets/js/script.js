const message = document.getElementById('message');
const messageCount = document.getElementById('message-count');

if (message && messageCount) {
    function updateMessageCount() {
        messageCount.textContent = `${message.value.length} / 5000 characters`;
    }

    message.addEventListener('input', updateMessageCount);
    updateMessageCount();
}

const passwordToggle = document.getElementById('password-toggle');
const passwordInput = document.getElementById('login-password');

if (passwordToggle && passwordInput) {
    passwordToggle.addEventListener('click', function () {
        const visible = passwordInput.type === 'password';
        passwordInput.type = visible ? 'text' : 'password';
        passwordToggle.textContent = visible ? 'Hide' : 'Show';
        passwordToggle.setAttribute('aria-pressed', String(visible));
    });
}
