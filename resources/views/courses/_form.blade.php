@csrf

<div class="row g-3">
    <!-- Course Name -->
    <div class="col-12">
        <label for="name" class="form-label">Course Name *</label>
        <input
            type="text"
            id="name"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $course->name ?? '') }}"
            placeholder="Enter course name"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Description -->
    <div class="col-12">
        <label for="description" class="form-label">Description *</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Describe the course"
            required
        >{{ old('description', $course->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Duration -->
    <div class="col-md-6">
        <label for="duration" class="form-label">Duration (weeks) *</label>
        <input
            type="number"
            id="duration"
            name="duration"
            min="1"
            max="104"
            class="form-control @error('duration') is-invalid @enderror"
            value="{{ old('duration', $course->duration ?? '') }}"
            placeholder="e.g. 12"
            required
        >
        @error('duration')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Fee -->
    <div class="col-md-6">
        <label for="fee" class="form-label">Course Fee *</label>
        <input
            type="number"
            id="fee"
            name="fee"
            min="0"
            max="999999.99"
            step="0.01"
            class="form-control @error('fee') is-invalid @enderror"
            value="{{ old('fee', $course->fee ?? '') }}"
            placeholder="Enter course fee"
            required
        >
        @error('fee')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Difficulty -->
    <div class="col-md-6">
        <label for="difficulty" class="form-label">Difficulty Level *</label>
        <select
            id="difficulty"
            name="difficulty"
            class="form-select @error('difficulty') is-invalid @enderror"
            required
        >
            <option value="">Select difficulty</option>

            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option
                    value="{{ $level }}"
                    {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}
                >
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('difficulty')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Active Status -->
    <div class="col-12">
        <div class="form-check form-switch mt-2">
            <input
                class="form-check-input"
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
            >
            <label class="form-check-label fw-semibold" for="is_active">
                Currently offered (active)
            </label>
        </div>
        <small class="text-secondary">
            Enable this option if students can currently enrol in the course.
        </small>
    </div>
</div>

<!-- Form Actions -->
<div class="d-flex flex-wrap gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        {{ isset($course->id) ? 'Update Course' : 'Save Course' }}
    </button>

    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
        Cancel
    </a>
</div>
