
@csrf

<div class="row g-3">

    <!-- Course Title -->
    <div class="col-12">
        <label for="title" class="form-label">Course Name *</label>
        <input
            type="text"
            id="title"
            name="title"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $course->title ?? '') }}"
            placeholder="Enter course name"
            required
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Course Code -->
    <div class="col-md-6">
        <label for="code" class="form-label">Course Code *</label>
        <input
            type="text"
            id="code"
            name="code"
            class="form-control @error('code') is-invalid @enderror"
            value="{{ old('code', $course->code ?? '') }}"
            placeholder="e.g. CS102"
            required
        >
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Duration -->
    <div class="col-md-6">
        <label for="duration_weeks" class="form-label">
            Duration (weeks) *
        </label>
        <input
            type="number"
            id="duration_weeks"
            name="duration_weeks"
            min="1"
            class="form-control @error('duration_weeks') is-invalid @enderror"
            value="{{ old('duration_weeks', $course->duration_weeks ?? 1) }}"
            required
        >
        @error('duration_weeks')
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
