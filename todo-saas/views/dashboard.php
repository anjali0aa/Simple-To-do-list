<div class="container mb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <h2 class="page-title mb-0">
            <i class="fas fa-list-check me-2"></i>My Tasks
        </h2>
        <button class="btn btn-primary btn-lg w-100 w-md-auto" data-bs-toggle="modal" data-bs-target="#taskModal">
            <i class="fas fa-plus me-2"></i>Add New Task
        </button>
    </div>

    <div id="taskList" class="task-list">
        <div class="text-center py-5">
            <i class="fas fa-spinner fa-spin fa-3x text-muted mb-3"></i>
            <p class="text-muted">Loading tasks...</p>
        </div>
    </div>

    <div class="mt-4 mt-md-5">
        <h3 class="mb-3 page-title">
            <i class="fas fa-history me-2"></i>Task History
        </h3>
        <div id="history" class="history-list">
            <div class="text-center py-3">
                <i class="fas fa-spinner fa-spin fa-2x text-muted mb-2"></i>
                <p class="text-muted">Loading history...</p>
            </div>
        </div>
    </div>
</div>
