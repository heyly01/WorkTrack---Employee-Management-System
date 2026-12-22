<div class="row">
    <div class="col-md-6 mb-4">
        <label for="name" class="form-label">
            Employee Name <span class="required">*</span>
        </label>

        <input type="text" id="name" name="name" class="form-control" placeholder="Enter employee name"
            value="{{ old('name', $employee->name ?? '') }}" required>


    </div>

    <div class="col-md-6 mb-4">
        <label for="email" class="form-label">
            Email Address <span class="required">*</span>
        </label>

        <input type="email" id="email" name="email" class="form-control" placeholder="Enter email address"
            value="{{ old('email', $employee->email ?? '') }}" required>


    </div>

    <div class="col-md-6 mb-4">
        <label for="phone" class="form-label">
            Phone Number <span class="required">*</span>
        </label>

        <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter phone number"
            value="{{ old('phone', $employee->phone ?? '') }}" required>


    </div>

    <div class="col-md-6 mb-4">
        <label for="designation" class="form-label">
            Designation <span class="required">*</span>
        </label>

        <input type="text" id="designation" name="designation" class="form-control"
            placeholder="e.g. software developer" value="{{ old('designation', $employee->designation ?? '') }}"
            required>


    </div>

    <div class="col-md-6 mb-4">
        <label for="salary" class="form-label">
            Salary
        </label>

        <input type="number" min="0" id="salary" name="salary" class="form-control" placeholder="Enter salary"
            value="{{ old('salary', $employee->salary ?? '') }}">


    </div>

    <div class="col-md-6 mb-4">
        <label for="department_id" class="form-label">
            Department <span class="required">*</span>
        </label>

        <select id="department_id" name="department_id" class="form-select" required>
            <option value="">Select Department</option>

            @foreach ($departments as $department)
                <option value="{{ $department->id }}" {{ old('department_id', $employee->department_id ?? '') == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-4">
        <label for="joining_date" class="form-label">
            Joining Date <span class="required">*</span>
        </label>


        <input type="date" id="joining_date" name="joining_date" class="form-control"
            value="{{ old('joining_date', isset($employee) ? $employee->joining_date?->format('Y-m-d') : '') }}"
            required>
    </div>


    <div class="col-md-6 mb-4">
        <label for="status" class="form-label">Employee Status</label>

        <select id="status" name="status" class="form-select">
            <option value="1" {{ old('status', $employee->status ?? 1) == '1' ? 'selected' : '' }}>
                Active
            </option>

            <option value="0" {{ old('status', $employee->status ?? 1) == '0' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>
    </div>
</div>