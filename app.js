document.addEventListener('DOMContentLoaded', loadTasks);

function loadTasks() {
    let formData = new FormData();
    formData.append('action', 'load');

    fetch('api.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            const list = document.getElementById('taskList');
            list.innerHTML = '';
            data.forEach(task => {
                const li = document.createElement('li');
                li.className = task.status === 'completed' ? 'completed' : '';
                
                let owner = task.username ? `<small>(${task.username})</small>` : '';
                
                let html = `
                    <span class="task-desc" onclick="toggleTask(${task.id}, '${task.status}')">
                        ${task.description} ${owner}
                    </span>
                `;

                if (userRole === 'admin') {
                    html += `<button class="btn-delete" onclick="deleteTask(${task.id})">Eliminar</button>`;
                }

                li.innerHTML = html;
                list.appendChild(li);
            });
        });
}

function addTask() {
    const input = document.getElementById('taskInput');
    if (input.value.trim() === '') return;

    let formData = new FormData();
    formData.append('action', 'add');
    formData.append('description', input.value);

    fetch('api.php', { method: 'POST', body: formData })
        .then(() => {
            input.value = '';
            loadTasks();
        });
}

function toggleTask(id, currentStatus) {
    const newStatus = currentStatus === 'pending' ? 'completed' : 'pending';
    let formData = new FormData();
    formData.append('action', 'toggle');
    formData.append('id', id);
    formData.append('status', newStatus);

    fetch('api.php', { method: 'POST', body: formData }).then(loadTasks);
}

function deleteTask(id) {
    if (!confirm('¿Eliminar tarea?')) return;
    
    let formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);

    fetch('api.php', { method: 'POST', body: formData }).then(loadTasks);
}