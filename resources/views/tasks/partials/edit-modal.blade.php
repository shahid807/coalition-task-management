
@foreach ($tasks as $task)

<div class="modal fade" id="editTaskModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          Edit Task
        </h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">
              Project
            </label>

            <select name="project_id" class="form-select" required>
              @foreach ($projects as $project)
              <option value="{{ $project->id }}" {{ $task->project_id == $project->id ? 'selected' : '' }}>
                {{ $project->name }}
              </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">
              Task Title
            </label>

            <input type="text" name="title" class="form-control" value="{{ $task->title }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">
              Priority
            </label>

            <input type="number" name="priority" class="form-control" value="{{ $task->priority }}" min="1" required>
          </div>

        </div>

        <div class="modal-footer">

          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancel
          </button>

          <button type="submit" class="btn btn-primary">
            Update Task
          </button>

        </div>

      </form>

    </div>
  </div>
</div>

@endforeach
