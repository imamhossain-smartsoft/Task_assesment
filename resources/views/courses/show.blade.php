@extends('layouts.app')

@section('title', $course->title)

@section('styles')
<style>
    .course-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
    }
    .module-accordion .accordion-item {
        margin-bottom: 1rem;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,.1);
    }
    .module-header {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    .content-list {
        list-style: none;
        padding: 0;
    }
    .content-item {
        padding: 1rem;
        border-left: 3px solid #0d6efd;
        margin-bottom: 0.5rem;
        background-color: #f8f9fa;
    }
    .content-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #0d6efd;
        color: white;
        margin-right: 1rem;
    }
    .video-player {
        width: 100%;
        max-height: 500px;
        border-radius: 10px;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary mb-3">
            <i class="fas fa-arrow-left"></i> Back to Courses
        </a>
    </div>
</div>

<!-- Course Header -->
<div class="course-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1>{{ $course->title }}</h1>
            <p class="lead mb-3">{{ $course->description }}</p>
            <div class="d-flex gap-3 flex-wrap">
                <span class="badge bg-light text-dark">
                    <i class="fas fa-tag"></i> {{ $course->category }}
                </span>
                <span class="badge bg-light text-dark">
                    <i class="fas fa-signal"></i> {{ ucfirst($course->level) }}
                </span>
                <span class="badge bg-light text-dark">
                    <i class="fas fa-folder"></i> {{ $course->modules->count() }} Modules
                </span>
                <span class="badge bg-light text-dark">
                    <i class="fas fa-file"></i> {{ $course->contents->count() }} Contents
                </span>
                @if($course->price)
                    <span class="badge bg-success">
                        <i class="fas fa-dollar-sign"></i> ${{ number_format($course->price, 2) }}
                    </span>
                @else
                    <span class="badge bg-warning">
                        <i class="fas fa-gift"></i> Free
                    </span>
                @endif
            </div>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-danger btn-lg delete-course" data-course-id="{{ $course->id }}">
                <i class="fas fa-trash"></i> Delete Course
            </button>
        </div>
    </div>
</div>

<!-- Feature Video -->
@if($course->feature_video)
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-play-circle"></i> Feature Video</h5>
    </div>
    <div class="card-body">
        <video class="video-player" controls>
            <source src="{{ asset('storage/' . $course->feature_video) }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
</div>
@endif

<!-- Course Content -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-list"></i> Course Content</h5>
    </div>
    <div class="card-body">
        @if($course->modules->isEmpty())
            <p class="text-muted text-center py-4">No modules available</p>
        @else
            <div class="accordion module-accordion" id="modulesAccordion">
                @foreach($course->modules as $moduleIndex => $module)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading{{ $module->id }}">
                            <button class="accordion-button module-header {{ $moduleIndex !== 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse{{ $module->id }}">
                                <i class="fas fa-folder me-2"></i>
                                <strong>Module {{ $moduleIndex + 1 }}:</strong>&nbsp;{{ $module->title }}
                                <span class="badge bg-primary ms-3">{{ $module->contents->count() }} items</span>
                            </button>
                        </h2>
                        <div id="collapse{{ $module->id }}"
                             class="accordion-collapse collapse {{ $moduleIndex === 0 ? 'show' : '' }}"
                             data-bs-parent="#modulesAccordion">
                            <div class="accordion-body">
                                @if($module->description)
                                    <p class="text-muted mb-3">{{ $module->description }}</p>
                                @endif

                                @if($module->contents->isEmpty())
                                    <p class="text-muted">No content available in this module</p>
                                @else
                                    <ul class="content-list">
                                        @foreach($module->contents as $contentIndex => $content)
                                            <li class="content-item d-flex align-items-start">
                                                <div class="content-icon">
                                                    @switch($content->type)
                                                        @case('video')
                                                            <i class="fas fa-video"></i>
                                                            @break
                                                        @case('text')
                                                            <i class="fas fa-file-alt"></i>
                                                            @break
                                                        @case('image')
                                                            <i class="fas fa-image"></i>
                                                            @break
                                                        @case('link')
                                                            <i class="fas fa-link"></i>
                                                            @break
                                                        @case('pdf')
                                                            <i class="fas fa-file-pdf"></i>
                                                            @break
                                                    @endswitch
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1">{{ $contentIndex + 1 }}. {{ $content->title }}</h6>
                                                    <span class="badge bg-secondary">{{ ucfirst($content->type) }}</span>

                                                    @if($content->duration)
                                                        <span class="badge bg-info">
                                                            <i class="fas fa-clock"></i> {{ $content->duration }} min
                                                        </span>
                                                    @endif

                                                    <div class="mt-2">
                                                        @if($content->type === 'text')
                                                            <p class="mb-0">{{ Str::limit($content->content, 200) }}</p>
                                                            @if(strlen($content->content) > 200)
                                                                <button class="btn btn-sm btn-link p-0"
                                                                        type="button"
                                                                        data-bs-toggle="collapse"
                                                                        data-bs-target="#fullContent{{ $content->id }}">
                                                                    Read more
                                                                </button>
                                                                <div class="collapse mt-2" id="fullContent{{ $content->id }}">
                                                                    {{ $content->content }}
                                                                </div>
                                                            @endif
                                                        @elseif($content->type === 'link')
                                                            <a href="{{ $content->external_link }}"
                                                               target="_blank"
                                                               class="btn btn-sm btn-primary">
                                                                <i class="fas fa-external-link-alt"></i> Open Link
                                                            </a>
                                                        @elseif($content->file_path)
                                                            @if($content->type === 'video')
                                                                <video controls style="max-width: 100%; max-height: 300px;">
                                                                    <source src="{{ asset('storage/' . $content->file_path) }}" type="video/mp4">
                                                                </video>
                                                            @elseif($content->type === 'image')
                                                                <img src="{{ asset('storage/' . $content->file_path) }}"
                                                                     class="img-fluid rounded"
                                                                     style="max-height: 300px;">
                                                            @elseif($content->type === 'pdf')
                                                                <a href="{{ asset('storage/' . $content->file_path) }}"
                                                                   target="_blank"
                                                                   class="btn btn-sm btn-danger">
                                                                    <i class="fas fa-file-pdf"></i> View PDF
                                                                </a>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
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
                        window.location.href = '{{ route("courses.index") }}';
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
