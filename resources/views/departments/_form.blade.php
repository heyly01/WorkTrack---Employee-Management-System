@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <div class="form-card-heading">
        <h5>{{ $formHeading }}</h5>
        <p>Complete the information below.</p>
    </div>

    <form action="{{ $action }}" method="POST">
        @csrf

        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="mb-4">
            <label for="name" class="form-label">
                Department Name <span class="required">*</span>
            </label>

            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $department?->name) }}"
                placeholder="Enter department name" required>
        </div>

        <div class="mb-4">
            <label for="description" class="form-label">
                Description
            </label>

            <textarea id="description" name="description" class="form-control" rows="4"
                placeholder="Enter department description...">{{ old('description', $department?->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="status" class="form-label">
                Department Status
            </label>

            <select id="status" name="status" class="form-select">
                <option value="1" {{ old('status', $department?->status ?? 1) == 1 ? 'selected' : '' }}>
                    Active
                </option>

                <option value="0" {{ old('status', $department?->status ?? 1) == 0 ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                {{ $buttonText }}
            </button>

            <a href="{{ route('departments.index') }}" class="btn-cancel">
                Cancel
            </a>
        </div>

    </form>
</div>