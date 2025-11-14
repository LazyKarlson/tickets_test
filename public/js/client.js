$(document).ready(function() {
    const API_URL = '/api';
    let currentTaskId = null;

    // Проверка авторизации
    checkAuth();

    // Загрузка статусов для фильтра
    loadStatuses();

    // Загрузка задач
    loadTasks();

    // Выход
    $('#logout-btn').click(function() {
        $.ajax({
            url: `${API_URL}/auth/logout`,
            method: 'POST',
            success: function() {
                window.location.href = 'index.html';
            }
        });
    });

    // Открытие модального окна создания задачи
    $('#create-task-btn').click(function() {
        $('#create-task-modal').show();
    });

    // Закрытие модальных окон
    $('.close').click(function() {
        $(this).closest('.modal').hide();
    });

    $(window).click(function(e) {
        if ($(e.target).hasClass('modal')) {
            $('.modal').hide();
        }
    });

    // Создание задачи
    $('#create-task-form').submit(function(e) {
        e.preventDefault();
        
        const title = $('#task-title').val();
        const description = $('#task-description').val();

        $.ajax({
            url: `${API_URL}/tasks`,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ title, description }),
            success: function(response) {
                if (response.success) {
                    $('#create-task-modal').hide();
                    $('#create-task-form')[0].reset();
                    loadTasks();
                    alert('Обращение создано успешно!');
                }
            },
            error: function(xhr) {
                alert('Ошибка создания обращения');
            }
        });
    });

    // Фильтрация и сортировка
    $('#search-input, #status-filter, #sort-select').on('change keyup', function() {
        loadTasks();
    });

    // Просмотр задачи
    $(document).on('click', '.view-task-btn', function() {
        const taskId = $(this).data('id');
        viewTask(taskId);
    });

    // Добавление комментария
    $('#add-comment-form').submit(function(e) {
        e.preventDefault();
        
        const comment = $('#comment-text').val();

        $.ajax({
            url: `${API_URL}/tasks/${currentTaskId}/comments`,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ comment }),
            success: function(response) {
                if (response.success) {
                    $('#comment-text').val('');
                    loadComments(currentTaskId);
                }
            },
            error: function(xhr) {
                alert('Ошибка добавления комментария');
            }
        });
    });

    function checkAuth() {
        $.ajax({
            url: `${API_URL}/auth/me`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#username-display').text(response.data.user.username);
                    // Если админ - перенаправляем на админ панель
                    if (response.data.user.role === 'admin') {
                        window.location.href = 'admin.html';
                    }
                }
            },
            error: function() {
                window.location.href = 'index.html';
            }
        });
    }

    function loadStatuses() {
        $.ajax({
            url: `${API_URL}/statuses`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const statuses = response.data.statuses;
                    statuses.forEach(status => {
                        $('#status-filter').append(
                            `<option value="${status.id}">${status.name}</option>`
                        );
                    });
                }
            }
        });
    }

    function loadTasks() {
        const search = $('#search-input').val();
        const statusId = $('#status-filter').val();
        const sort = $('#sort-select').val().split('-');
        const orderBy = sort[0];
        const orderDir = sort[1];

        let url = `${API_URL}/tasks?order_by=${orderBy}&order_dir=${orderDir}`;
        if (search) url += `&search=${encodeURIComponent(search)}`;
        if (statusId) url += `&status_id=${statusId}`;

        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    displayTasks(response.data.tasks);
                }
            }
        });
    }

    function displayTasks(tasks) {
        const tbody = $('#tasks-tbody');
        tbody.empty();

        if (tasks.length === 0) {
            tbody.append('<tr><td colspan="6" style="text-align: center;">Нет обращений</td></tr>');
            return;
        }

        tasks.forEach(task => {
            tbody.append(`
                <tr>
                    <td>${task.id}</td>
                    <td>${task.title}</td>
                    <td><span class="status-badge">${task.status_name}</span></td>
                    <td>${formatDate(task.created_at)}</td>
                    <td>${formatDate(task.updated_at)}</td>
                    <td>
                        <button class="btn btn-sm view-task-btn" data-id="${task.id}">Просмотр</button>
                    </td>
                </tr>
            `);
        });
    }

    function viewTask(taskId) {
        currentTaskId = taskId;

        $.ajax({
            url: `${API_URL}/tasks/${taskId}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const task = response.data.task;
                    $('#view-task-id').text(task.id);

                    let tagsHtml = '';
                    if (task.tags && task.tags.length > 0) {
                        tagsHtml = task.tags.map(tag => `<span class="tag-badge">${tag.name}</span>`).join(' ');
                    }

                    $('#view-task-content').html(`
                        <div class="task-details">
                            <p><strong>Название:</strong> ${task.title}</p>
                            <p><strong>Описание:</strong> ${task.description}</p>
                            <p><strong>Статус:</strong> <span class="status-badge">${task.status_name}</span></p>
                            <p><strong>Теги:</strong> ${tagsHtml || 'Нет тегов'}</p>
                            <p><strong>Дата создания:</strong> ${formatDate(task.created_at)}</p>
                            <p><strong>Дата изменения:</strong> ${formatDate(task.updated_at)}</p>
                        </div>
                    `);

                    loadComments(taskId);
                    $('#view-task-modal').show();
                }
            }
        });
    }

    function loadComments(taskId) {
        $.ajax({
            url: `${API_URL}/tasks/${taskId}/comments`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    displayComments(response.data.comments);
                }
            }
        });
    }

    function displayComments(comments) {
        const list = $('#comments-list');
        list.empty();

        if (comments.length === 0) {
            list.append('<p>Нет комментариев</p>');
            return;
        }

        comments.forEach(comment => {
            const roleClass = comment.role === 'admin' ? 'admin-comment' : 'client-comment';
            list.append(`
                <div class="comment ${roleClass}">
                    <div class="comment-header">
                        <strong>${comment.username}</strong>
                        <span class="role-badge">${comment.role === 'admin' ? 'Администратор' : 'Клиент'}</span>
                        <span class="comment-date">${formatDate(comment.created_at)}</span>
                    </div>
                    <div class="comment-body">${comment.comment}</div>
                </div>
            `);
        });
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleString('ru-RU');
    }
});

