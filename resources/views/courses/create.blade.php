@extends('layouts.app')

@section('title', 'Create New Course')

@section('styles')
<style>
    .module-card {
        background-color: #f8f9fa;
        border-left: 4px solid #0d6efd;
        margin-bottom: 1.5rem;
        border-radius: 0.25rem;
    }

    .content-item {
        background-color: #fff;
        border-left: 3px solid #6c757d;
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 0.25rem;
    }

    .file-info {
        font-size: 0.875rem;
        color: #6c757d;
        margin-top: 0.5rem;
    }

    #videoPreview {
        border-radius: 0.25rem;
        object-fit: cover;
    }

    .add-content,
    .remove-module,
    .remove-content {
        cursor: pointer;
    }

    .card-header strong {
        font-size: 1rem;
    }

    .card-header .btn {
        font-size: 0.8rem;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Create New Course</h4>
        </div>
        <div class="card-body">
            <form id="courseForm" enctype="multipart/form-data">
                @csrf

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="col-md-6">
                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option>Programming</option>
                            <option>Design</option>
                            <option>Business</option>
                            <option>Marketing</option>
                            <option>Photography</option>
                            <option>Music</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label for="level" class="form-label">Level <span class="text-danger">*</span></label>
                        <select class="form-select" id="level" name="level" required>
                            <option value="">Select Level</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="price" class="form-label">Price (USD)</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" min="0">
                    </div>
                    <div class="col-md-4">
                        <label for="feature_video" class="form-label">Feature Video (Optional)</label>
                        <input type="file" class="form-control" id="feature_video" name="feature_video" accept="video/*">
                        <div class="file-info" id="featureVideoInfo"></div>
                        <video id="videoPreview" width="100%" height="180" class="mt-2" style="display:none;" controls></video>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5><i class="fas fa-folder"></i> Course Modules</h5>
                    <button type="button" class="btn btn-success" id="addModuleBtn">
                        <i class="fas fa-plus"></i> Add Module
                    </button>
                </div>
                <div id="modulesContainer"></div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Create Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function() {
    let moduleIndex = 0;

    $('#feature_video').on('change', function() {
        const file = this.files[0];
        const info = $('#featureVideoInfo');
        const preview = $('#videoPreview');
        info.empty();
        preview.hide();

        if (file) {
            const sizeMB = (file.size / (1024*1024)).toFixed(2);
            info.text(`Selected: ${file.name} (${sizeMB} MB)`);
            if (file.type.startsWith('video/')) {
                const url = URL.createObjectURL(file);
                preview.attr('src', url).show();
            }
        }
    });

    $('#addModuleBtn').click(function() {
        moduleIndex++;
        $('#modulesContainer').append(`
        <div class="card module-card" data-module="${moduleIndex}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Module ${moduleIndex}</strong>
                <button type="button" class="btn btn-danger btn-sm remove-module">Remove</button>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label>Module Title</label>
                    <input type="text" name="modules[${moduleIndex}][title]" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Module Description</label>
                    <textarea name="modules[${moduleIndex}][description]" class="form-control"></textarea>
                </div>
                <div class="contents"></div>
                <button type="button" class="btn btn-info btn-sm add-content mt-2">+ Add Content</button>
            </div>
        </div>`);
    });

    $(document).on('click','.remove-module',function(){
        $(this).closest('.module-card').remove();
    });

    $(document).on('click','.add-content',function(){
        const $module = $(this).closest('.module-card');
        const moduleId = $module.data('module');
        const contentCount = $module.find('.content-item').length + 1;

        $module.find('.contents').append(`
        <div class="content-item border p-3 mt-2">
            <div class="d-flex justify-content-between align-items-center">
                <strong>Content ${contentCount}</strong>
                <button type="button" class="btn btn-danger btn-sm remove-content">×</button>
            </div>
            <div class="mt-2">
                <label>Content Title</label>
                <input type="text" name="modules[${moduleId}][contents][${contentCount}][title]" class="form-control" required>
            </div>
            <div class="mt-2">
                <label>Content Type</label>
                <select name="modules[${moduleId}][contents][${contentCount}][type]" class="form-select content-type" required>
                    <option value="">Select Type</option>
                    <option value="text">Text</option>
                    <option value="link">External Link</option>
                </select>
            </div>
            <div class="content-extra mt-2"></div>
        </div>`);
    });

    $(document).on('click','.remove-content',function(){
        $(this).closest('.content-item').remove();
    });

    $(document).on('change','.content-type',function(){
        const type = $(this).val();
        const $extra = $(this).closest('.content-item').find('.content-extra');
        $extra.empty();
        if(type === 'text') $extra.append('<textarea name="content" class="form-control mt-2" placeholder="Enter text content"></textarea>');
        if(type === 'link') $extra.append('<input type="url" name="external_link" class="form-control mt-2" placeholder="https://example.com">');
    });

    $('#courseForm').submit(function(e){
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: '{{ route("courses.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success() {
                Swal.fire('Success','Course created successfully!','success')
                    .then(()=>window.location.href='{{ route("courses.index") }}');
            },
            error(xhr) {
                Swal.fire('Error','Course creation failed! '+(xhr.responseJSON?.error ?? ''),'error');
            }
        });
    });
});
</script>
@endsection
