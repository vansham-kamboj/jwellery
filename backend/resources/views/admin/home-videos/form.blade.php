@extends('admin.layout')
@php $editing = $video->exists; @endphp
@section('title', $editing ? 'Edit video' : 'New video')
@section('crumbs')<a href="{{ route('admin.homepage-videos.index') }}">Homepage videos</a> / {{ $editing ? 'Edit' : 'New' }}@endsection

@section('content')
    <form method="post" action="{{ $editing ? route('admin.homepage-videos.update', $video) : route('admin.homepage-videos.store') }}" enctype="multipart/form-data" class="grid" style="gap:22px">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="page-head">
            <h1>{{ $editing ? 'Edit video' : 'New video' }}</h1>
            <div class="form-actions"><a href="{{ route('admin.homepage-videos.index') }}" class="btn ghost">Cancel</a><button class="btn">Save video</button></div>
        </div>

        <div class="split">
            <section class="card card-pad grid" style="gap:16px">
                <h3>Video</h3>
                @if ($editing)
                    <div class="grid" style="gap:6px"><span class="muted">Current video</span><video src="{{ $video->url() }}" controls playsinline preload="metadata" style="width:100%;max-width:420px;border-radius:8px;background:#111"></video></div>
                @endif
                <label class="field"><span>{{ $editing ? 'Replace the video' : 'Video file' }}</span><input type="file" name="video_file" data-max-mb="100" accept="video/mp4,video/webm,video/quicktime" {{ $editing ? '' : 'required' }}>@error('video_file')<span class="err">{{ $message }}</span>@enderror<span class="hint">MP4, WebM or MOV, up to 100 MB. MP4 plays on every phone and browser. Short clips (under a minute) load fastest.</span></label>
                <label class="field"><span>Title (optional)</span><input type="text" name="title" maxlength="120" value="{{ old('title', $video->title) }}" placeholder="Inside our Mississauga studio">@error('title')<span class="err">{{ $message }}</span>@enderror<span class="hint">Shown under the video on the home page.</span></label>
            </section>

            <section class="card card-pad grid" style="gap:12px">
                <h3>Show on the site</h3>
                <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $video->is_active))> Show this video</label>
                <label class="field"><span>Position</span><input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $video->sort_order) }}"><span class="hint">1 is first. Lower numbers come first.</span></label>
            </section>
        </div>
    </form>

    @if ($editing)
        <form method="post" action="{{ route('admin.homepage-videos.destroy', $video) }}" data-confirm="Delete this video?">@csrf @method('DELETE')<button class="btn danger">Delete video</button></form>
    @endif
@endsection
