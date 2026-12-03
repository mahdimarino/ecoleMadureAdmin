@extends('layouts.master')

@section('page_title', 'Discussion des enseignants')

@section('content')
@php
    $canWrite = in_array(Auth::user()->user_type, [
        'admin',
        'super_admin',
        'teacher'
    ]);
@endphp

    <style>
        .discussion-header {
            border: 0;
            border-radius: 12px;
            background: linear-gradient(120deg, #ffffff, #f5f8ff);
            box-shadow: 0 2px 12px rgba(0, 0, 0, .04);
        }

        .discussion-card {
            border: 1px solid #edf0f4;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
            transition: box-shadow .2s ease;
        }

        .discussion-card:hover {
            box-shadow: 0 5px 18px rgba(0, 0, 0, .06);
        }

        .discussion-card.announcement {
            border-left: 4px solid #f0ad4e;
            background: #fffdf8;
        }

        .discussion-avatar {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #f0f2f5;
        }

        .discussion-avatar.reply-avatar {
            width: 30px;
            height: 30px;
        }

        .discussion-user-name {
            font-size: 14px;
            font-weight: 600;
            color: #303846;
        }

        .discussion-meta {
            font-size: 11px;
            color: #9299a5;
        }

        .discussion-content {
            font-size: 14px;
            line-height: 1.7;
            color: #424b5a;
            overflow-wrap: anywhere;
        }

        .discussion-title {
            font-size: 16px;
            font-weight: 700;
            color: #303846;
        }

        .discussion-replies {
            margin-top: 16px;
            padding: 12px 0 0 18px;
            border-top: 1px solid #edf0f4;
            border-left: 2px solid #edf0f4;
        }

        .discussion-reply {
            background: #f6f8fb;
            border: 1px solid #edf0f4;
            border-radius: 9px;
            padding: 10px 12px;
            margin-bottom: 9px;
        }

        .discussion-reply:last-child {
            margin-bottom: 0;
        }

        .discussion-reply-input {
            border-radius: 8px !important;
            height: 40px;
            font-size: 13px;
            background: #fafbfc;
        }

        .discussion-reply-input:focus {
            background: #fff;
        }

        .discussion-send-btn {
            border-radius: 8px !important;
            padding: 0 16px;
        }

        .discussion-delete {
            border-radius: 7px;
            opacity: .65;
        }

        .discussion-delete:hover {
            opacity: 1;
            background: #fff0f0;
        }

        .discussion-section-label {
            font-size: 12px;
            font-weight: 600;
            color: #9299a5;
        }

        .discussion-compose {
            border-radius: 12px;
            border: 1px solid #edf0f4;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
        }

        .discussion-compose textarea {
            resize: vertical;
            min-height: 100px;
            border-radius: 8px;
            font-size: 14px;
        }

        /* Attachments */
        .attachment-picker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border: 1px solid #e2e7ef;
            border-radius: 8px;
            background: #fff;
            color: #536174;
            font-size: 13px;
            cursor: pointer;
            transition: .2s;
        }

        .attachment-picker:hover {
            background: #f5f8ff;
            border-color: #b8c9ed;
            color: #2875d0;
        }

        .attachment-picker input {
            display: none;
        }

        .attachment-selection {
            font-size: 12px;
            color: #788394;
            margin-top: 8px;
            overflow-wrap: anywhere;
        }

        .discussion-attachments {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .discussion-attachment-image {
            width: 145px;
            height: 115px;
            object-fit: cover;
            border-radius: 9px;
            border: 1px solid #e8edf3;
            cursor: pointer;
            transition: .2s;
        }

        .discussion-attachment-image:hover {
            opacity: .85;
        }

        .discussion-attachment-file {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 180px;
            max-width: 260px;
            padding: 10px 12px;
            border: 1px solid #e8edf3;
            border-radius: 9px;
            background: #fff;
            color: #465365;
            text-decoration: none !important;
        }

        .discussion-attachment-file:hover {
            background: #f5f8ff;
            border-color: #cbd8ed;
            color: #2875d0;
        }

        .attachment-file-icon {
            font-size: 23px;
            color: #d45b5b;
        }

        .attachment-file-info {
            min-width: 0;
            flex: 1;
        }

        .attachment-file-name {
            display: block;
            font-size: 12px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .attachment-file-size {
            display: block;
            font-size: 10px;
            color: #9299a5;
            margin-top: 3px;
        }

        .attachment-download-icon {
            font-size: 15px;
            color: #9299a5;
        }

        .attachment-error {
            font-size: 12px;
            color: #dc3545;
            margin-top: 6px;
        }

        @media (max-width: 576px) {
            .discussion-replies {
                padding-left: 10px;
            }

            .discussion-card .card-body {
                padding: 14px;
            }

            .discussion-attachment-image {
                width: 110px;
                height: 95px;
            }
        }

        .discussion-reply-toggle {
    border: 0;
    background: transparent;
    color: #2875d0;
    font-size: 12px;
    font-weight: 600;
    padding: 0;
    margin-left: 12px;
    cursor: pointer;
}

.discussion-reply-toggle:hover {
    color: #1559a5;
    text-decoration: underline;
}

.discussion-reply-form {
    display: none;
    margin-top: 12px;
}

.discussion-reply-form.show {
    display: block;
}
    </style>

    <div class="row">
        <div class="col-md-12">

            {{-- Header --}}
            <div class="card discussion-header mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="font-weight-semibold mb-1">
                            <i class="icon-comments mr-2 text-primary"></i>
                             Communication scolaire
                        </h4>
                        <p class="text-muted mb-0" style="font-size:13px;">
                            Retrouvez ici les dernières annonces, actualités et communications officielles de l'administration scolaire.
                        </p>
                    </div>

                    <span class="badge badge-success p-2">
                        <i class="icon-lock mr-1"></i> Groupe privé
                    </span>
                </div>
            </div>

            {{-- Success message --}}
            @if (session('flash_success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('flash_success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Veuillez vérifier les informations :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
@if($canWrite)
            {{-- Create post --}}
            <div class="card discussion-compose mb-4">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="font-weight-semibold mb-0">
                        <i class="icon-pencil mr-2 text-primary"></i>
                        Nouvelle publication
                    </h6>
                </div>

                <div class="card-body">
                    <form action="{{ route('discussion.store') }}" method="POST" enctype="multipart/form-data"
                        class="discussion-upload-form">
                        @csrf

                        <div class="form-group mb-3">
                            <input type="text" name="title" class="form-control"
                                placeholder="Titre de votre publication (facultatif)" value="{{ old('title') }}">
                        </div>

                        <div class="form-group">
                            <textarea name="content" class="form-control" rows="4" placeholder="Partagez un message avec votre équipe..."
                                required>{{ old('content') }}</textarea>
                        </div>

                        @if (Qs::userIsTeamSA())
                            <div class="custom-control custom-checkbox mb-3">
                                <input type="checkbox" class="custom-control-input" id="is_announcement"
                                    name="is_announcement" value="1">
                                <label class="custom-control-label text-warning font-weight-semibold" for="is_announcement">
                                    <i class="icon-megaphone mr-1"></i>
                                    Publier comme annonce officielle
                                </label>
                            </div>
                        @endif

                        {{-- Attachments --}}
                        <div class="mb-3">
                            <label class="attachment-picker">
                                <svg aria-hidden="true" focusable="false" viewBox="0 0 16 16" width="16" height="16"
                                    fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                                    style="vertical-align: -0.125em;">
                                    <path
                                        d="M4.5 8.5 9.8 3.2a2.1 2.1 0 0 1 3 3L6.1 12.9a3.5 3.5 0 0 1-5-5l7-7a.75.75 0 0 1 1.1 1l-7 7a2 2 0 0 0 2.8 2.8l6.7-6.7a.6.6 0 0 0-.8-.8L5.6 10.5a.75.75 0 0 1-1.1-1l5.3-5.3a2.1 2.1 0 0 1 3 3l-6.7 6.7a3.5 3.5 0 0 1-5-5l7-7" />
                                </svg>
                                Joindre des fichiers
                                <input type="file" name="attachments[]" class="discussion-file-input" multiple
                                    accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip,.rar">
                            </label>

                            <div class="attachment-selection"></div>

                            <small class="text-muted d-block mt-1">
                                Maximum 5 fichiers, 10 MB par fichier.
                            </small>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="icon-paperplane mr-1"></i>
                                Publier
                            </button>
                        </div>
                    </form>
                </div>
            </div>
@endif
            {{-- Discussion feed --}}
            @forelse($posts as $post)

                <div class="card discussion-card mb-3 {{ $post->is_announcement ? 'announcement' : '' }}">
                    <div class="card-body p-4">

                        {{-- Post header --}}
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="media align-items-center">
                                <img src="{{ $post->user->photo }}" class="discussion-avatar mr-3" alt="User">

                                <div class="media-body">
                                    <div class="discussion-user-name">
                                        {{ $post->user->name }}

                                        @if ($post->is_announcement)
                                            <span class="badge badge-warning ml-1">
                                                <i class="icon-megaphone"></i> Annonce
                                            </span>
                                        @endif
                                    </div>

                                    <div class="discussion-meta">
                                        {{ ucfirst(str_replace('_', ' ', $post->user->user_type)) }}
                                        · {{ $post->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>

                            {{-- Delete post --}}
                            @if ($post->user_id == Auth::id() || Qs::userIsTeamSA())
                                <form action="{{ route('discussion.destroy', $post->id) }}" method="POST"
                                    onsubmit="return confirm('Supprimer cette publication ?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-light text-danger discussion-delete"
                                        title="Supprimer">
                                        <i class="icon-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>

                        {{-- Post content --}}
                        <div class="mt-3">
                            @if ($post->title)
                                <h5 class="discussion-title mb-2">
                                    {{ $post->title }}
                                </h5>
                            @endif

                            <div class="discussion-content">
                                {{ $post->content }}
                            </div>
                        </div>

                        {{-- Post attachments --}}
                        @if ($post->attachments->count())
                            <div class="discussion-attachments">
                                @foreach ($post->attachments as $attachment)
                                    @if (\Illuminate\Support\Str::startsWith($attachment->mime_type, 'image/'))
                                        <a href="{{ route('discussion.attachment.preview', $attachment->id) }}"
                                            target="_blank" rel="noopener">
                                            <img src="{{ route('discussion.attachment.preview', $attachment->id) }}"
                                                class="discussion-attachment-image" alt="{{ $attachment->original_name }}">
                                        </a>
                                    @else
                                        <a href="{{ route('discussion.attachment.download', $attachment->id) }}"
                                            class="discussion-attachment-file">
                                            <i class="icon-file-pdf attachment-file-icon"></i>

                                            <span class="attachment-file-info">
                                                <span class="attachment-file-name">
                                                    {{ $attachment->original_name }}
                                                </span>
                                                <span class="attachment-file-size">
                                                    {{ number_format($attachment->file_size / 1048576, 2) }} MB
                                                </span>
                                            </span>

                                            <i class="icon-download attachment-download-icon"></i>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        {{-- Replies count --}}
                       {{-- Replies count --}}
<div class="discussion-section-label mt-3 d-flex align-items-center">
    <span>
        <i class="icon-bubbles4 mr-1"></i>
        {{ $post->replies_count }}
        {{ $post->replies_count == 1 ? 'réponse' : 'réponses' }}
    </span>
@if($canWrite)
    <button type="button"
        class="discussion-reply-toggle"
        onclick="toggleReplyForm(this)">
        <i class="icon-pencil mr-1"></i>
        Écrire une réponse
    </button>
    @endif
</div>

                        {{-- Existing replies --}}
                        @if ($post->replies->count())
                            <div class="discussion-replies">

                                @foreach ($post->replies as $reply)
                                    <div class="discussion-reply">

                                        <div class="d-flex align-items-start">
                                            <img src="{{ $reply->user->photo }}"
                                                class="discussion-avatar reply-avatar mr-2" alt="User">

                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center">

                                                    <div>
                                                        <span class="discussion-user-name" style="font-size:12px;">
                                                            {{ $reply->user->name }}
                                                        </span>

                                                        <span class="discussion-meta ml-1">
                                                            {{ ucfirst(str_replace('_', ' ', $reply->user->user_type)) }}
                                                        </span>
                                                    </div>
@if($canWrite)
                                                    @if ($reply->user_id == Auth::id() || Qs::userIsTeamSA())
                                                        <form
                                                            action="{{ route('discussion.reply.destroy', ['replyId' => $reply->id]) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Supprimer cette réponse ?');">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                class="btn btn-sm text-danger p-1 discussion-delete"
                                                                title="Supprimer">
                                                                <i class="icon-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
@endif
                                                </div>

                                                <div class="discussion-reply-content">
                                                    {{ $reply->content }}
                                                </div>

                                                {{-- Reply attachments --}}
                                                @if ($reply->attachments->count())
                                                    <div class="discussion-attachments">
                                                        @foreach ($reply->attachments as $attachment)
                                                            @if (\Illuminate\Support\Str::startsWith($attachment->mime_type, 'image/'))
                                                                <a href="{{ route('discussion.attachment.preview', $attachment->id) }}"
                                                                    target="_blank" rel="noopener">
                                                                    <img src="{{ route('discussion.attachment.preview', $attachment->id) }}"
                                                                        class="discussion-attachment-image"
                                                                        alt="{{ $attachment->original_name }}">
                                                                </a>
                                                            @else
                                                                <a href="{{ route('discussion.attachment.download', $attachment->id) }}"
                                                                    class="discussion-attachment-file">
                                                                    <i class="icon-file-pdf attachment-file-icon"></i>

                                                                    <span class="attachment-file-info">
                                                                        <span class="attachment-file-name">
                                                                            {{ $attachment->original_name }}
                                                                        </span>
                                                                        <span class="attachment-file-size">
                                                                            {{ number_format($attachment->file_size / 1048576, 2) }}
                                                                            MB
                                                                        </span>
                                                                    </span>

                                                                    <i class="icon-download attachment-download-icon"></i>
                                                                </a>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif

                                                <small class="discussion-meta">
                                                    {{ $reply->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @endif

                        {{-- Reply form --}}
<div class="discussion-reply-form">

    <form action="{{ route('discussion.reply', $post->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="discussion-upload-form">

        @csrf

        <div class="input-group">
            <input type="text"
                name="content"
                class="form-control discussion-reply-input"
                placeholder="Écrire une réponse..."
                required
                maxlength="3000">

            <div class="input-group-append">
                <button type="submit" class="btn btn-primary discussion-send-btn">
                    <i class="icon-paperplane"></i>
                </button>
            </div>
        </div>

        <div class="mt-2">
            <label class="attachment-picker mb-0">
                <i class="icon-attachment"></i>
                Joindre un fichier

                <input type="file"
                    name="attachments[]"
                    class="discussion-file-input"
                    multiple
                    accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip,.rar">
            </label>

            <div class="attachment-selection"></div>
        </div>

    </form>
</div>

                    </div>
                </div>

            @empty

                <div class="card discussion-card">
                    <div class="card-body text-center py-5">
                        <i class="icon-bubbles4 icon-3x text-muted"></i>
                        <h5 class="mt-3">Aucune discussion pour le moment</h5>
                        <p class="text-muted mb-0">
                            Soyez le premier à partager une publication avec l'équipe.
                        </p>
                    </div>
                </div>

            @endforelse

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $posts->links() }}
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.discussion-upload-form').forEach(function(form) {

                var input = form.querySelector('.discussion-file-input');
                var selection = form.querySelector('.attachment-selection');

                if (!input || !selection) return;

                input.addEventListener('change', function() {

                    selection.innerHTML = '';

                    var files = Array.from(input.files);

                    if (!files.length) return;

                    if (files.length > 5) {
                        selection.innerHTML =
                            '<div class="attachment-error">Maximum 5 fichiers autorisés.</div>';

                        input.value = '';
                        return;
                    }

                    var list = document.createElement('div');

                    files.forEach(function(file) {

                        var item = document.createElement('div');
                        item.className = 'mt-1';

                        var size = (file.size / 1048576).toFixed(2);

                        item.textContent = '📎 ' + file.name + ' (' + size + ' MB)';

                        if (file.size > 10 * 1024 * 1024) {
                            item.style.color = '#dc3545';
                            item.textContent += ' — Dépasse 10 MB';
                        }

                        list.appendChild(item);
                    });

                    selection.appendChild(list);
                });
            });

        });
    </script>
    <script>
        function toggleReplyForm(button) {
    var card = button.closest('.discussion-card');
    var form = card.querySelector('.discussion-reply-form');

    form.classList.toggle('show');

    if (form.classList.contains('show')) {
        form.querySelector('input[name="content"]').focus();
        button.innerHTML = '<i class="icon-close mr-1"></i> Fermer';
    } else {
        button.innerHTML = '<i class="icon-pencil mr-1"></i> Écrire une réponse';
    }
}
    </script>
  <script>
document.addEventListener('change', function (event) {
    const input = event.target;

    // Only handle discussion attachment inputs
    if (
        !input.matches('.discussion-upload-form input[type="file"], .discussion-file-input')
    ) {
        return;
    }

    if (!input.files || input.files.length === 0) {
        return;
    }

    const dataTransfer = new DataTransfer();

    Array.from(input.files).forEach(file => {
        const dot = file.name.lastIndexOf('.');
        const extension = dot > 0
            ? file.name.slice(dot).toLowerCase()
            : '';

        let filename = dot > 0
            ? file.name.slice(0, dot)
            : file.name;

        filename = filename
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^A-Za-z0-9_-]+/g, '_')
            .replace(/_+/g, '_')
            .replace(/^[_-]+|[_-]+$/g, '');

        if (!filename) {
            filename = 'file';
        }

        dataTransfer.items.add(new File(
            [file],
            filename + extension,
            {
                type: file.type,
                lastModified: file.lastModified
            }
        ));
    });

    input.files = dataTransfer.files;

    console.log(
        'Discussion attachment filenames:',
        Array.from(input.files).map(file => file.name)
    );

}, true);
</script>

@endsection
