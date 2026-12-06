
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Task Management | Coalition Technologies</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      body {
        background-color: #f4f6f9;
        font-family: Arial, sans-serif;
      }

      .navbar {
        background: #212529;
      }

      .main-container {
        max-width: 1250px;
        margin: 40px auto;
      }

      .page-heading {
        font-weight: 700;
        color: #212529;
      }

      .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
      }

      .card-header {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 18px 22px;
      }

      .form-control,
      .form-select {
        padding: 10px 12px;
      }

      .btn-primary {
        padding: 10px 22px;
      }

      .table th {
        background: #f8f9fa;
        color: #495057;
        font-size: 14px;
        white-space: nowrap;
      }

      .drag-handle {
        cursor: grab;
      }

      .drag-handle:active {
        cursor: grabbing;
      }
    </style>
  </head>

  <body>

    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
          Coalition Technologies
        </a>

        <span class="navbar-text text-light">
          Task Management System
        </span>
      </div>
    </nav>

    <div class="container main-container">

      <div class="mb-4">
        <h2 class="page-heading">Task Management</h2>

        <p class="text-muted mb-0">
          Manage your projects and tasks in one place.
        </p>

        <small class="text-muted">
          Developed by Shahid Hussain | Laravel Developer
        </small>
      </div>

      @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      @endif

      <div class="row g-4">

        <div class="col-lg-4">
          <div class="card h-100">

            <div class="card-header">
              <h5 class="mb-0">Add New Task</h5>
            </div>

            <div class="card-body p-4">

              <form action="{{ route('tasks.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                  <label class="form-label">Project</label>
                  <button class="btn btn-outline-primary btn-sm float-end mb-2" type="button" data-bs-toggle="modal" data-bs-target="#addProjectModal">
                    Add Project
                  </button>

                  <select name="project_id" class="py-1 px-2 form-select @error('project_id') is-invalid @enderror">
                    <option value="">Select Project</option>

                    @foreach ($projects as $project)
                    <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                      {{ $project->name }}
                    </option>
                    @endforeach
                  </select>

                  @error('project_id')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label class="form-label">Task Title</label>

                  <input type="text" name="title" value="{{ old('title') }}" class="py-1 px-2 form-control @error('title') is-invalid @enderror" placeholder="Enter task title">

                  @error('title')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label class="form-label">Priority</label>

                  <input type="number" name="priority" value="{{ old('priority') }}" class="py-1 px-2 form-control @error('priority') is-invalid @enderror" placeholder="Enter priority">

                  @error('priority')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                  @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-sm py-1 px-2">
                  Save Task
                </button>
              </form>

            </div>
          </div>
        </div>

        <div class="col-lg-8">
          @include('tasks.partials.filters')

          <div class="card h-100">

            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="mb-0">Tasks List</h5>

              <span class="badge bg-primary">
                All Tasks
              </span>
            </div>

            <div class="card-body">

              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Project</th>
                      <th>Task</th>
                      <th>Priority</th>
                      <th>Created At</th>
                      <th>Actions</th>
                    </tr>
                  </thead>

                  <tbody id="tasksList">
                    @forelse ($tasks as $task)
                    <tr data-id="{{ $task->id }}">
                      <td>
                       @if($tasks->count() > 1)
                        <span class="drag-handle me-2">
                          ⠿
                        </span>
                       @endif

                        {{ $loop->iteration }}
                      </td>

                      <td>
                        {{ $task->project?->name ?? 'N/A' }}
                      </td>

                      <td>
                        {{ $task->title }}
                      </td>

                      <td class="priority">
                        {{ $task->priority }}
                      </td>

                      <td>
                        {{ $task->created_at->format('Y-m-d H:i:s') }}
                      </td>

                      <td class="text-nowrap">
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editTaskModal{{ $task->id }}">
                          Edit
                        </button>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?')">
                          @csrf
                          @method('DELETE')

                          <button type="submit" class="btn btn-sm btn-danger">
                            Delete
                          </button>
                        </form>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="6" class="text-center text-muted py-4">
                        No tasks available yet!
                      </td>
                    </tr>
                    @endforelse
                  </tbody>

                </table>
              </div>

            </div>
          </div>
        </div>

      </div>

      <footer class="text-center text-muted mt-4 mb-3">
        <small>
          © {{ date('Y') }} Shahid Hussain | Task Management
        </small>
      </footer>

    </div>

    @include('tasks.partials.edit-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>

    <script src="{{ asset('js/task/task-sortable.js') }}"></script>

    <div>
      @include('tasks.partials.add-project-modal')
    </div>

  </body>
</html>
