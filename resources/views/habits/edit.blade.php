@extends('layouts.app')

@section('title', 'Edit Habit — Habit Tracker')

@section('content')

    <div class="form-card">
        {{-- Page Header --}}
        <div class="mb-4">
            <a href="{{ route('habits.index') }}" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
            <h2 class="fw-bold mt-2">✏️ Edit Habit</h2>
            <p class="text-muted">Update the details for "{{ $habit->name }}".</p>
        </div>

        {{-- Edit Habit Form --}}
        <div class="card">
            <div class="card-body p-4">
                {{-- Use PUT method for updates (Laravel @method directive) --}}
                <form action="{{ route('habits.update', $habit) }}" method="POST" id="edit-habit-form">
                    @csrf
                    @method('PUT')

                    {{-- Habit Name --}}
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">
                            <i class="bi bi-tag"></i> Habit Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control form-control-lg @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name', $habit->name) }}"
                               placeholder="e.g., Exercise, Read, Meditate"
                               required
                               maxlength="255"
                               autofocus>
                        {{-- Show validation error for name --}}
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Habit Description --}}
                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">
                            <i class="bi bi-text-paragraph"></i> Description
                            <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description"
                                  name="description"
                                  rows="3"
                                  placeholder="Describe your habit, set goals, or add notes..."
                                  maxlength="1000">{{ old('description', $habit->description) }}</textarea>
                        {{-- Show validation error for description --}}
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Maximum 1000 characters.</div>
                    </div>

                    {{-- Submit Buttons --}}
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-add-habit" id="btn-update-habit">
                            <i class="bi bi-check-lg"></i> Update Habit
                        </button>
                        <a href="{{ route('habits.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Danger Zone: Delete Habit --}}
        <div class="card mt-4 border-danger border-opacity-25">
            <div class="card-body p-4">
                <h5 class="fw-bold text-danger"><i class="bi bi-exclamation-triangle"></i> Danger Zone</h5>
                <p class="text-muted mb-3">
                    Deleting this habit will permanently remove it and all its completion history.
                </p>
                <form action="{{ route('habits.destroy', $habit) }}" method="POST"
                      onsubmit="return confirm('Are you sure? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" id="btn-delete-habit">
                        <i class="bi bi-trash"></i> Delete This Habit
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection
