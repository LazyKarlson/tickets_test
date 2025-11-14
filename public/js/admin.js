$(document).ready(function() {
    const API_URL = '/api';
    let currentTaskId = null;
    let allStatuses = [];
    let allTags = [];

    // Проверка авторизации
    checkAuth();

    // Загрузка данных
    loadStatuses();
    loadTags();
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

    // Переключение вкладок
    $('.tab-btn').click(function() {
        const tab = $(this).data('tab');
        
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        
        $('.tab-content').removeClass('active');
        $(`#${tab}-tab`).addClass('active');

        // Загружаем данные для активной вкладки
        if (tab === 'tasks') {
            loadTasks();
        } else if (tab === 'tags') {
            loadTagsTable();
        } else if (tab === 'statuses') {
            loadStatusesTable();
        }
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

    // Фильтрация и сортировка задач
    $('#search-input, #status-filter, #sort-select').on('change keyup', function() {
        loadTasks();
    });

    // Просмотр задачи
    $(document).on('click', '.view-task-btn', function() {
        const taskId = $(this).data('id');
        viewTask(taskId);
    });

    // Обновление статуса задачи
    $('#update-status-btn').click(function() {
        const statusId = $('#task-status-select').val();
        
        $.ajax({
            url: `${API_URL}/tasks/${currentTaskId}/status`,
            method: 'PUT',
            contentType: 'application/json',
            data: JSON.stringify({ status_id: statusId }),
            success: function(response) {
                if (response.success) {
                    alert('Статус обновлен');
                    viewTask(currentTaskId);
                    loadTasks();
                }
            },
            error: function() {
                alert('Ошибка обновления статуса');
            }
        });
    });

    // Обновление тегов задачи
    $('#update-tags-btn').click(function() {
        const tagIds = [];
        $('#task-tags-checkboxes input:checked').each(function() {
            tagIds.push(parseInt($(this).val()));
        });
        
        $.ajax({
            url: `${API_URL}/tasks/${currentTaskId}`,
            method: 'PUT',
            contentType: 'application/json',
            data: JSON.stringify({ tag_ids: tagIds }),
            success: function(response) {
                if (response.success) {
                    alert('Теги обновлены');
                    viewTask(currentTaskId);
                    loadTasks();
                }
            },
            error: function() {
                alert('Ошибка обновления тегов');
            }
        });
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
            error: function() {
                alert('Ошибка добавления комментария');
            }
        });
    });

    // Создание тега
    $('#create-tag-btn').click(function() {
        $('#tag-modal-title').text('Создать тег');
        $('#tag-id').val('');
        $('#tag-name').val('');
        $('#tag-modal').show();
    });

    $('#tag-form').submit(function(e) {
        e.preventDefault();

        const tagId = $('#tag-id').val();
        const name = $('#tag-name').val();
        const method = tagId ? 'PUT' : 'POST';
        const url = tagId ? `${API_URL}/tags/${tagId}` : `${API_URL}/tags`;

        $.ajax({
            url: url,
            method: method,
            contentType: 'application/json',
            data: JSON.stringify({ name }),
            success: function(response) {
                if (response.success) {
                    $('#tag-modal').hide();
                    loadTags();
                    loadTagsTable();
                    alert(tagId ? 'Тег обновлен' : 'Тег создан');
                }
            }
        });
    });

    // Редактирование тега
    $(document).on('click', '.edit-tag-btn', function() {
        const tagId = $(this).data('id');
        const tagName = $(this).data('name');

        $('#tag-modal-title').text('Редактировать тег');
        $('#tag-id').val(tagId);
        $('#tag-name').val(tagName);
        $('#tag-modal').show();
    });

    // Удаление тега
    $(document).on('click', '.delete-tag-btn', function() {
        if (!confirm('Удалить этот тег?')) return;

        const tagId = $(this).data('id');

        $.ajax({
            url: `${API_URL}/tags/${tagId}`,
            method: 'DELETE',
            success: function(response) {
                if (response.success) {
                    loadTags();
                    loadTagsTable();
                    alert('Тег удален');
                }
            }
        });
    });

    // Создание статуса
    $('#create-status-btn').click(function() {
        $('#status-modal-title').text('Создать статус');
        $('#status-id').val('');
        $('#status-name').val('');
        $('#status-modal').show();
    });

    $('#status-form').submit(function(e) {
        e.preventDefault();

        const statusId = $('#status-id').val();
        const name = $('#status-name').val();
        const method = statusId ? 'PUT' : 'POST';
        const url = statusId ? `${API_URL}/statuses/${statusId}` : `${API_URL}/statuses`;

        $.ajax({
            url: url,
            method: method,
            contentType: 'application/json',
            data: JSON.stringify({ name }),
            success: function(response) {
                if (response.success) {
                    $('#status-modal').hide();
                    loadStatuses();
                    loadStatusesTable();
                    alert(statusId ? 'Статус обновлен' : 'Статус создан');
                }
            }
        });
    });

    // Редактирование статуса
    $(document).on('click', '.edit-status-btn', function() {
        const statusId = $(this).data('id');
        const statusName = $(this).data('name');

        $('#status-modal-title').text('Редактировать статус');
        $('#status-id').val(statusId);
        $('#status-name').val(statusName);
        $('#status-modal').show();
    });

    // Удаление статуса
    $(document).on('click', '.delete-status-btn', function() {
        if (!confirm('Удалить этот статус?')) return;

        const statusId = $(this).data('id');

        $.ajax({
            url: `${API_URL}/statuses/${statusId}`,
            method: 'DELETE',
            success: function(response) {
                if (response.success) {
                    loadStatuses();
                    loadStatusesTable();
                    alert('Статус удален');
                }
            }
        });
    });

    // Функции загрузки данных
    function checkAuth() {
        $.ajax({
            url: `${API_URL}/auth/me`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#username-display').text(response.data.user.username);
                    // Если не админ - перенаправляем на клиентскую панель
                    if (response.data.user.role !== 'admin') {
                        window.location.href = 'client.html';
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
                    allStatuses = response.data.statuses;

                    // Обновляем фильтр
                    $('#status-filter').empty().append('<option value="">Все статусы</option>');
                    allStatuses.forEach(status => {
                        $('#status-filter').append(
                            `<option value="${status.id}">${status.name}</option>`
                        );
                    });
                }
            }
        });
    }

    function loadTags() {
        $.ajax({
            url: `${API_URL}/tags`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    allTags = response.data.tags;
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
            tbody.append('<tr><td colspan="8" style="text-align: center;">Нет обращений</td></tr>');
            return;
        }

        tasks.forEach(task => {
            let tagsHtml = '';
            if (task.tags && task.tags.length > 0) {
                tagsHtml = task.tags.map(tag => `<span class="tag-badge">${tag.name}</span>`).join(' ');
            }

            tbody.append(`
                <tr>
                    <td>${task.id}</td>
                    <td>${task.username}</td>
                    <td>${task.title}</td>
                    <td><span class="status-badge">${task.status_name}</span></td>
                    <td>${tagsHtml || '-'}</td>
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
                            <p><strong>Клиент:</strong> ${task.username}</p>
                            <p><strong>Название:</strong> ${task.title}</p>
                            <p><strong>Описание:</strong> ${task.description}</p>
                            <p><strong>Статус:</strong> <span class="status-badge">${task.status_name}</span></p>
                            <p><strong>Теги:</strong> ${tagsHtml || 'Нет тегов'}</p>
                            <p><strong>Дата создания:</strong> ${formatDate(task.created_at)}</p>
                            <p><strong>Дата изменения:</strong> ${formatDate(task.updated_at)}</p>
                        </div>
                    `);

                    // Заполняем селект статусов
                    $('#task-status-select').empty();
                    allStatuses.forEach(status => {
                        const selected = status.id == task.status_id ? 'selected' : '';
                        $('#task-status-select').append(
                            `<option value="${status.id}" ${selected}>${status.name}</option>`
                        );
                    });

                    // Заполняем чекбоксы тегов
                    $('#task-tags-checkboxes').empty();
                    const taskTagIds = task.tags.map(t => t.id);
                    allTags.forEach(tag => {
                        const checked = taskTagIds.includes(tag.id) ? 'checked' : '';
                        $('#task-tags-checkboxes').append(`
                            <label>
                                <input type="checkbox" value="${tag.id}" ${checked}>
                                ${tag.name}
                            </label>
                        `);
                    });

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

    function loadTagsTable() {
        $.ajax({
            url: `${API_URL}/tags`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const tbody = $('#tags-tbody');
                    tbody.empty();

                    if (response.data.tags.length === 0) {
                        tbody.append('<tr><td colspan="3" style="text-align: center;">Нет тегов</td></tr>');
                        return;
                    }

                    response.data.tags.forEach(tag => {
                        tbody.append(`
                            <tr>
                                <td>${tag.id}</td>
                                <td>${tag.name}</td>
                                <td>
                                    <button class="btn btn-sm edit-tag-btn" data-id="${tag.id}" data-name="${tag.name}">Редактировать</button>
                                    <button class="btn btn-sm btn-danger delete-tag-btn" data-id="${tag.id}">Удалить</button>
                                </td>
                            </tr>
                        `);
                    });
                }
            }
        });
    }

    function loadStatusesTable() {
        $.ajax({
            url: `${API_URL}/statuses`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const tbody = $('#statuses-tbody');
                    tbody.empty();

                    if (response.data.statuses.length === 0) {
                        tbody.append('<tr><td colspan="3" style="text-align: center;">Нет статусов</td></tr>');
                        return;
                    }

                    response.data.statuses.forEach(status => {
                        tbody.append(`
                            <tr>
                                <td>${status.id}</td>
                                <td>${status.name}</td>
                                <td>
                                    <button class="btn btn-sm edit-status-btn" data-id="${status.id}" data-name="${status.name}">Редактировать</button>
                                    <button class="btn btn-sm btn-danger delete-status-btn" data-id="${status.id}">Удалить</button>
                                </td>
                            </tr>
                        `);
                    });
                }
            }
        });
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleString('ru-RU');
    }
});

