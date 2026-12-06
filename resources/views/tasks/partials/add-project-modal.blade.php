
<div class="modal fade" id="addProjectModal" tabindex="-1" aria-labelledby="addProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProjectModalLabel">
                    Add Project
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>
            </div>

            <div class="modal-body">
                <form action="{{ route('projects.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="projectName" class="form-label">
                            Project Name
                        </label>

                        <input
                            type="text"
                            class="form-control py-1 px-2 @error('name') is-invalid @enderror"
                            id="projectName"
                            name="name"
                            value="{{ old('name') }}"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="projectDescription" class="form-label">
                            Project Description
                        </label>

                        <textarea
                            class="form-control py-1 px-2"
                            id="projectDescription"
                            name="description"
                        >{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm py-1 px-2">
                        Add Project
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@if ($errors->has('name'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('addProjectModal');
            const modal = new bootstrap.Modal(modalElement);

            modal.show();
        });
    </script>
@endif
