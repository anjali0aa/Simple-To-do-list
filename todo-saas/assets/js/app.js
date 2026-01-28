// TodoSaaS - Complete JavaScript Functionality

document.addEventListener("DOMContentLoaded", () => {
    // Initialize
    loadTasks();
    loadStats();
    loadHistory();
    
    // Task Form Handler
    const taskForm = document.getElementById('taskForm');
    if (taskForm) {
        taskForm.addEventListener('submit', handleTaskSubmit);
    }
    
    // Modal Reset
    const taskModal = document.getElementById('taskModal');
    if (taskModal) {
        taskModal.addEventListener('hidden.bs.modal', resetTaskForm);
    }
});

// Load Tasks
async function loadTasks() {
    const taskList = document.getElementById('taskList');
    if (!taskList) return;
    
    try {
        const response = await fetch('api/task_read.php');
        const tasks = await response.json();
        
        if (tasks.length === 0) {
            taskList.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-clipboard-list"></i>
                    <h4>No tasks yet</h4>
                    <p>Click "Add New Task" to get started!</p>
                </div>
            `;
            return;
        }
        
        taskList.innerHTML = tasks.map(task => createTaskHTML(task)).join('');
        
        // Attach event listeners
        attachTaskListeners();
    } catch (error) {
        console.error('Error loading tasks:', error);
        taskList.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error loading tasks. Please refresh the page.
            </div>
        `;
    }
}

// Create Task HTML
function createTaskHTML(task) {
    const priorityClass = `priority-${task.priority.toLowerCase()}`;
    const statusClass = task.status === 'Completed' ? 'completed' : '';
    const completedIcon = task.status === 'Completed' ? 'fa-check-circle' : 'fa-circle';
    
    return `
        <div class="task-item ${priorityClass} ${statusClass}" data-id="${task.id}">
            <div class="task-header">
                <h5 class="task-title">${escapeHtml(task.title)}</h5>
                <div class="task-actions">
                    ${task.status === 'Pending' ? `
                        <button class="btn btn-success btn-sm" onclick="completeTask(${task.id})">
                            <i class="fas fa-check me-1"></i>Complete
                        </button>
                    ` : `
                        <button class="btn btn-warning btn-sm" onclick="uncompleteTask(${task.id})">
                            <i class="fas fa-undo me-1"></i>Undo
                        </button>
                    `}
                    <button class="btn btn-primary btn-sm" onclick="editTask(${task.id})">
                        <i class="fas fa-edit me-1"></i>Edit
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="deleteTask(${task.id})">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                </div>
            </div>
            ${task.description ? `<p class="task-description">${escapeHtml(task.description)}</p>` : ''}
            <div class="task-meta">
                <div class="task-badges">
                    <span class="badge badge-priority-${task.priority.toLowerCase()}">
                        <i class="fas fa-flag me-1"></i>${task.priority}
                    </span>
                    <span class="badge badge-status-${task.status.toLowerCase()}">
                        <i class="fas ${completedIcon} me-1"></i>${task.status}
                    </span>
                </div>
                <small class="text-muted">
                    <i class="fas fa-calendar me-1"></i>
                    ${formatDate(task.created_at)}
                </small>
            </div>
        </div>
    `;
}

// Attach Task Listeners
function attachTaskListeners() {
    // Any additional listeners can be added here
}

// Handle Task Form Submit
async function handleTaskSubmit(e) {
    e.preventDefault();
    
    const taskId = document.getElementById('taskId').value;
    const title = document.getElementById('title').value.trim();
    const description = document.getElementById('description').value.trim();
    const priority = document.getElementById('priority').value;
    
    if (!title) {
        showAlert('Please enter a task title', 'danger');
        return;
    }
    
    const formData = new FormData();
    formData.append('title', title);
    formData.append('description', description);
    formData.append('priority', priority);
    
    if (taskId) {
        formData.append('id', taskId);
        formData.append('status', document.querySelector(`.task-item[data-id="${taskId}"]`)?.classList.contains('completed') ? 'Completed' : 'Pending');
    }
    
    try {
        const url = taskId ? 'api/task_update.php' : 'api/task_create.php';
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success !== false) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('taskModal'));
            if (modal) modal.hide();
            
            // Reload tasks and stats
            loadTasks();
            loadStats();
            loadHistory();
            
            showAlert(taskId ? 'Task updated successfully!' : 'Task created successfully!', 'success');
        } else {
            showAlert(result.message || 'Error saving task', 'danger');
        }
    } catch (error) {
        console.error('Error saving task:', error);
        showAlert('Error saving task. Please try again.', 'danger');
    }
}

// Edit Task
async function editTask(taskId) {
    try {
        const response = await fetch('api/task_read.php');
        const tasks = await response.json();
        const task = tasks.find(t => t.id == taskId);
        
        if (task) {
            document.getElementById('taskId').value = task.id;
            document.getElementById('title').value = task.title;
            document.getElementById('description').value = task.description || '';
            document.getElementById('priority').value = task.priority;
            document.getElementById('modalTitle').textContent = 'Edit Task';
            
            const modal = new bootstrap.Modal(document.getElementById('taskModal'));
            modal.show();
        }
    } catch (error) {
        console.error('Error loading task:', error);
        showAlert('Error loading task', 'danger');
    }
}

// Complete Task
async function completeTask(taskId) {
    await updateTaskStatus(taskId, 'Completed');
}

// Uncomplete Task
async function uncompleteTask(taskId) {
    await updateTaskStatus(taskId, 'Pending');
}

// Update Task Status
async function updateTaskStatus(taskId, status) {
    try {
        const response = await fetch('api/task_read.php');
        const tasks = await response.json();
        const task = tasks.find(t => t.id == taskId);
        
        if (!task) {
            showAlert('Task not found', 'danger');
            return;
        }
        
        const formData = new FormData();
        formData.append('id', taskId);
        formData.append('title', task.title);
        formData.append('description', task.description || '');
        formData.append('priority', task.priority);
        formData.append('status', status);
        
        const updateResponse = await fetch('api/task_update.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await updateResponse.json();
        
        if (result.success !== false) {
            // Log history
            const historyFormData = new FormData();
            historyFormData.append('task_id', taskId);
            historyFormData.append('action', `Task ${status}`);
            await fetch('api/task_create.php', { method: 'POST', body: historyFormData });
            
            loadTasks();
            loadStats();
            loadHistory();
            showAlert(`Task marked as ${status}!`, 'success');
        } else {
            showAlert('Error updating task', 'danger');
        }
    } catch (error) {
        console.error('Error updating task:', error);
        showAlert('Error updating task. Please try again.', 'danger');
    }
}

// Delete Task
async function deleteTask(taskId) {
    if (!confirm('Are you sure you want to delete this task?')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('id', taskId);
        
        const response = await fetch('api/task_delete.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success !== false) {
            loadTasks();
            loadStats();
            loadHistory();
            showAlert('Task deleted successfully!', 'success');
        } else {
            showAlert(result.message || 'Error deleting task', 'danger');
        }
    } catch (error) {
        console.error('Error deleting task:', error);
        showAlert('Error deleting task. Please try again.', 'danger');
    }
}

// Load Stats
async function loadStats() {
    try {
        const response = await fetch('api/dashboard_stats.php');
        const stats = await response.json();
        
        const totalEl = document.getElementById('total');
        const completedEl = document.getElementById('completed');
        const pendingEl = document.getElementById('pending');
        
        if (totalEl) animateNumber(totalEl, stats.total);
        if (completedEl) animateNumber(completedEl, stats.completed);
        if (pendingEl) animateNumber(pendingEl, stats.pending);
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

// Animate Number
function animateNumber(element, target) {
    const start = 0;
    const duration = 1000;
    const increment = target / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}

// Load History
async function loadHistory() {
    const historyDiv = document.getElementById('history');
    if (!historyDiv) return;
    
    try {
        const response = await fetch('api/history_read.php');
        const history = await response.json();
        
        if (history.length === 0) {
            historyDiv.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-history"></i>
                    <p>No history yet</p>
                </div>
            `;
            return;
        }
        
        historyDiv.innerHTML = history.map(item => `
            <div class="history-item">
                <div>
                    <div class="history-action">
                        <i class="fas fa-info-circle me-2"></i>${escapeHtml(item.action)}
                    </div>
                    <div class="history-task">${escapeHtml(item.title || 'Task')} - ${escapeHtml(item.priority)}</div>
                </div>
                <div class="history-date">${formatDate(item.created_at)}</div>
            </div>
        `).join('');
    } catch (error) {
        console.error('Error loading history:', error);
        historyDiv.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error loading history.
            </div>
        `;
    }
}

// Reset Task Form
function resetTaskForm() {
    document.getElementById('taskForm').reset();
    document.getElementById('taskId').value = '';
    document.getElementById('modalTitle').textContent = 'Add New Task';
}

// Show Alert
function showAlert(message, type) {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.alert-toast');
    existingAlerts.forEach(alert => alert.remove());
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-toast alert-dismissible fade show`;
    alert.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.remove();
    }, 3000);
}

// Utility Functions
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);
    
    if (days > 7) {
        return date.toLocaleDateString();
    } else if (days > 0) {
        return `${days} day${days > 1 ? 's' : ''} ago`;
    } else if (hours > 0) {
        return `${hours} hour${hours > 1 ? 's' : ''} ago`;
    } else if (minutes > 0) {
        return `${minutes} minute${minutes > 1 ? 's' : ''} ago`;
    } else {
        return 'Just now';
    }
}
