@extends('layouts.app')


@section('title', 'All Courses')

@section('styles')
<style>
    .course-card {
        transition: transform 0.3s;
    }
    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,.15);
    }
    .course-video {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px 8px 0 0;
    }
    .course-stats {
        display: flex;
        justify-content: space-around;
        padding: 1rem 0;
        border-top: 1px solid #dee2e6;
        margin-top: 1rem;
    }
    .stat-item {
        text-align: center;
    }
    .stat-value {
        font-size: 1.5rem;
        font-weight: bold;
        color: #0d6efd;
    }
    .stat-label {
        font-size: 0.875rem;
        color: #6c757d;
    }
    .badge-level {
        font-size: 0.75rem;
    }
</style>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="fas fa-book"></i> All Courses</h2>
            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Course
            </a>
        </div>
    </div>
</div>

@if($courses->isEmpty())
    <div class="row">
        <div class="col-12">
            <div class="card text-center py-5">
                <div class="card-body">
                    <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                    <h4>No Courses Yet</h4>
                    <p class="text-muted">Start creating your first course!</p>
                    <a href="{{ route('courses.create') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-plus"></i> Create Course
                    </a>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="row">
        @foreach($courses as $course)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card course-card h-100">
                    @if($course->feature_video)
                        <video class="course-video" controls>
                            <source src="{{ asset('storage/' . $course->feature_video) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    @else
                        <div class="course-video bg-secondary d-flex align-items-center justify-content-center">
                            <i class="fas fa-video fa-3x text-white"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $course->title }}</h5>
                            <span class="badge bg-{{ $course->level === 'beginner' ? 'success' : ($course->level === 'intermediate' ? 'warning' : 'danger') }} badge-level">
                                {{ ucfirst($course->level) }}
                            </span>
                        </div>

                        <p class="text-muted mb-2">
                            <i class="fas fa-tag"></i> {{ $course->category }}
                        </p>

                        <p class="card-text flex-grow-1">
                            {{ Str::limit($course->description, 100) }}
                        </p>

                        @if($course->price)
                            <p class="text-success fw-bold mb-2">
                                <i class="fas fa-dollar-sign"></i> {{ number_format($course->price, 2) }}
                            </p>
                        @else
                            <p class="text-primary fw-bold mb-2">
                                <i class="fas fa-gift"></i> Free
                            </p>
                        @endif

                        <div class="course-stats">
                            <div class="stat-item">
                                <div class="stat-value">{{ $course->modules->count() }}</div>
                                <div class="stat-label">Modules</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $course->contents->count() }}</div>
                                <div class="stat-label">Contents</div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <button class="btn btn-danger delete-course" data-course-id="{{ $course->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Delete Course
    $('.delete-course').click(function() {
        const courseId = $(this).data('course-id');

        if (confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
            $.ajax({
                url: `/courses/${courseId}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        alert('Course deleted successfully!');
                        location.reload();
                    }
                },
                error: function(xhr) {
                    alert('Failed to delete course: ' + (xhr.responseJSON?.message || 'Unknown error'));
                }
            });
        }
    });
});
</script>
@endsection
