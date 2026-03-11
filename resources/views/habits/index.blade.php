@extends('layouts.app')

@section('title', 'Dashboard — Habit Tracker')

@section('content')

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">📋 My Habits</h1>
            <p class="text-muted mb-0">Track your daily habits and build streaks!</p>
        </div>
        <a href="{{ route('habits.create') }}" class="btn btn-add-habit" id="btn-add-habit">
            <i class="bi bi-plus-lg"></i> Add New Habit
        </a>
    </div>

    {{-- Habit Cards --}}
    @if($habits->count() > 0)
        <div class="row g-4">
            @foreach($habits as $habit)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 {{ $habit->completed_today ? 'habit-completed' : '' }}" id="habit-card-{{ $habit->id }}">
                        <div class="card-body d-flex flex-column">

                            {{-- Habit Name and Streak --}}
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title fw-bold mb-0">
                                    @if($habit->completed_today)
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                    @else
                                        <i class="bi bi-circle text-muted"></i>
                                    @endif
                                    {{ $habit->name }}
                                </h5>
                                <span class="streak-badge {{ $habit->streak === 0 ? 'zero' : '' }}">
                                    🔥 {{ $habit->streak }}
                                </span>
                            </div>

                            {{-- Description --}}
                            @if($habit->description)
                                <p class="card-text text-muted flex-grow-1">
                                    {{ Str::limit($habit->description, 100) }}
                                </p>
                            @else
                                <p class="card-text text-muted flex-grow-1 fst-italic">
                                    No description added.
                                </p>
                            @endif

                            {{-- Action Buttons --}}
                            <div class="mt-auto pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center">

                                    {{-- Mark Complete / Undo Button --}}
                                    <form action="{{ route('habits.complete', $habit) }}" method="POST" class="d-inline">
                                        @csrf
                                        @if($habit->completed_today)
                                            <button type="submit" class="btn btn-undo btn-sm" id="btn-undo-{{ $habit->id }}"
                                                    title="Undo today's completion">
                                                <i class="bi bi-arrow-counterclockwise"></i> Undo
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-complete btn-sm" id="btn-complete-{{ $habit->id }}"
                                                    title="Mark as complete for today">
                                                <i class="bi bi-check-lg"></i> Complete
                                            </button>
                                        @endif
                                    </form>

                                    {{-- Edit & Delete --}}
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('habits.edit', $habit) }}"
                                           class="btn btn-outline-primary btn-sm" id="btn-edit-{{ $habit->id }}"
                                           title="Edit habit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('habits.destroy', $habit) }}" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this habit? All logs will be lost.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" id="btn-delete-{{ $habit->id }}"
                                                    title="Delete habit">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Empty State --}}
        <div class="card">
            <div class="empty-state">
                <i class="bi bi-journal-plus d-block"></i>
                <h4 class="fw-bold">No habits yet!</h4>
                <p class="mb-3">Start building great habits by adding your first one.</p>
                <a href="{{ route('habits.create') }}" class="btn btn-add-habit">
                    <i class="bi bi-plus-lg"></i> Create Your First Habit
                </a>
            </div>
        </div>
    @endif

@endsection
