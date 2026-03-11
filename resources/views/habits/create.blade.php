@extends('layouts.app')

@section('title', 'Create Habit — Habit Tracker')

@section('content')

    <div class="form-card">
        {{-- Page Header --}}
        <div class="mb-4">
            <a href="{{ route('habits.index') }}" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
            <h2 class="fw-bold mt-2">✨ Create New Habit</h2>
            <p class="text-muted">Define a new habit you want to track daily.</p>
        </div>

        {{-- Create Habit Form --}}
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('habits.store') }}" method="POST" id="create-habit-form">
                    @csrf

                    {{-- Habit Name --}}
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">
                            <i class="bi bi-tag"></i> Habit Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control form-control-lg @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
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
                                  maxlength="1000">{{ old('description') }}</textarea>
                        {{-- Show validation error for description --}}
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Maximum 1000 characters.</div>
                    </div>

                    {{-- Submit Buttons --}}
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-add-habit" id="btn-submit-habit">
                            <i class="bi bi-check-lg"></i> Create Habit
                        </button>
                        <a href="{{ route('habits.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
