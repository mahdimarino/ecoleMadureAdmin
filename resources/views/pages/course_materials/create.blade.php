@extends('layouts.master')

@section('page_title', 'Add Course Material')

@section('content')

<div class="card">

    <div class="card-header">
        <h5 class="mb-0">
            <i class="icon-plus3"></i>
            Add Course Material
        </h5>
    </div>

    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="materialForm"
              action="{{ route('teacher.course_materials.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">
                        <label>
                            Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title') }}"
                               placeholder="Example: Mathematics Chapter 1"
                               required>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="form-group">
                        <label>
                            Class <span class="text-danger">*</span>
                        </label>

                        <select name="class_id"
                                class="form-control"
                                required>

                            <option value="">
                                Select Class
                            </option>

                            @foreach($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <div class="col-md-12">

                    <div class="form-group">
                        <label>Description</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Optional description...">{{ old('description') }}</textarea>
                    </div>

                </div>

                <div class="col-md-12">

                    <div class="form-group">

                        <label>
                            Course Material <span class="text-danger">*</span>
                        </label>

                        <input type="file"
                               name="file"
                               class="form-control"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.webp"
                               required>

                        <small class="text-muted">
                            Allowed: PDF, Word, PowerPoint, JPG, PNG, WEBP.
                            Maximum size: 20 MB.
                        </small>

                    </div>

                </div>

            </div>

            <div class="mt-3">

                <button type="submit"
                        id="submitBtn"
                        class="btn btn-primary">
                    <i class="icon-upload" id="btnIcon"></i>
                    <span id="btnText">Upload Material</span>
                </button>

                <a href="{{ route('teacher.course_materials') }}"
                   class="btn btn-light">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<script>
document.getElementById('materialForm').addEventListener('submit', function () {
    var btn = document.getElementById('submitBtn');
    btn.disabled = true;
    document.getElementById('btnIcon').className = 'icon-spinner2 spinner';
    document.getElementById('btnText').textContent = 'Uploading... please wait';
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.querySelector('input[type="file"][name="file"]');

    if (!fileInput) {
        console.error('Course file input not found');
        return;
    }

    fileInput.addEventListener('change', function () {
        const dataTransfer = new DataTransfer();

        Array.from(this.files).forEach(file => {
            const dot = file.name.lastIndexOf('.');
            const extension = dot > 0 ? file.name.slice(dot).toLowerCase() : '';
            let filename = dot > 0 ? file.name.slice(0, dot) : file.name;

            filename = filename
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^A-Za-z0-9_-]+/g, '_')
                .replace(/_+/g, '_')
                .replace(/^[_-]+|[_-]+$/g, '');

            if (!filename) filename = 'file';

            dataTransfer.items.add(new File(
                [file],
                filename + extension,
                {
                    type: file.type,
                    lastModified: file.lastModified
                }
            ));
        });

        this.files = dataTransfer.files;

        console.log('Sanitized filename:', this.files[0]?.name);
    });
});
</script>

@endsection