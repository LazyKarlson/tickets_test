$(document).ready(function() {
    const API_URL = '/api';

    // Переключение между вкладками
    $('.tab-btn').click(function() {
        const tab = $(this).data('tab');
        
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        
        $('.tab-content').removeClass('active');
        $(`#${tab}-form`).addClass('active');
        
        $('#message').text('').removeClass('error success');
    });

    // Обработка формы входа
    $('#loginForm').submit(function(e) {
        e.preventDefault();
        
        const username = $('#login-username').val();
        const password = $('#login-password').val();

        $.ajax({
            url: `${API_URL}/auth/login`,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ username, password }),
            success: function(response) {
                if (response.success) {
                    // Перенаправляем в зависимости от роли
                    if (response.data.user.role === 'admin') {
                        window.location.href = 'admin.html';
                    } else {
                        window.location.href = 'client.html';
                    }
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showMessage(response.message || 'Ошибка входа', 'error');
            }
        });
    });

    // Обработка формы регистрации
    $('#registerForm').submit(function(e) {
        e.preventDefault();
        
        const username = $('#register-username').val();
        const password = $('#register-password').val();
        const passwordConfirm = $('#register-password-confirm').val();

        if (password !== passwordConfirm) {
            showMessage('Пароли не совпадают', 'error');
            return;
        }

        $.ajax({
            url: `${API_URL}/auth/register`,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ username, password }),
            success: function(response) {
                if (response.success) {
                    showMessage('Регистрация успешна! Теперь вы можете войти.', 'success');
                    // Переключаемся на форму входа
                    setTimeout(() => {
                        $('.tab-btn[data-tab="login"]').click();
                        $('#login-username').val(username);
                    }, 1500);
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showMessage(response.message || 'Ошибка регистрации', 'error');
            }
        });
    });

    function showMessage(text, type) {
        $('#message')
            .text(text)
            .removeClass('error success')
            .addClass(type)
            .show();
    }
});

