
<div class="card mb-4">

    <div class="card-header">
        <h5 class="mb-0">Filters</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('home') }}" method="GET">

            <div class="row align-items-end g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Select Project
                    </label>

                    <select name="project_id" class="form-select py-1 px-2">
                        <option value="">All Projects</option>

                        @foreach ($projects as $project)
                            <option
                                value="{{ $project->id }}"
                                {{ request('project_id') == $project->id ? 'selected' : '' }}
                            >
                                {{ $project->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">

                    <button type="submit" class="btn btn-primary btn-sm py-1 px-2" {{ $projects->count() ? '' : 'disabled' }}>
                        Apply Filter
                    </button>

                    <a href="{{ route('home') }}" class="btn btn-secondary btn-sm py-1 px-2">
                        Clear Filter
                    </a>

                </div>

            </div>

        </form>

    </div>
</div>
