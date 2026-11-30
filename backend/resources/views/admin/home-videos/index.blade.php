@extends('admin.layout')
@section('title', 'Homepage videos')
@section('crumbs', 'Homepage videos')
@section('top-actions')<a href="{{ route('admin.homepage-videos.create') }}" class="btn">Add video</a>@endsection

@section('content')
    <div class="page-head"><div><h1>Homepage videos</h1><p class="muted">Videos shown in their own section on the home page. They are not shown on product pages. They appear in the order of the Position number. Turn one off to hide it without deleting it.</p></div></div>

    <section class="card">
        @if ($videos->isEmpty())
            <p class="empty">No videos. The home page shows no video section until you add one. <a href="{{ route('admin.homepage-videos.create') }}">Add a video</a>.</p>
        @else
            <div class="table-wrap"><table>
                <thead><tr><th>Video</th><th>Title</th><th>Position</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($videos as $v)
                    <tr>
                        <td><video src="{{ $v->url() }}#t=0.1" muted playsinline preload="metadata" style="width:150px;height:90px;object-fit:cover;border-radius:6px;background:#111"></video></td>
                        <td><b>{{ $v->title ?: 'No title' }}</b></td>
                        <td>{{ $v->sort_order }}</td>
                        <td><span class="badge {{ $v->is_active ? 'on' : 'off' }}">{{ $v->is_active ? 'Showing' : 'Hidden' }}</span></td>
                        <td class="num"><a href="{{ route('admin.homepage-videos.edit', $v) }}" class="btn ghost sm">Edit</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endif
    </section>
@endsection
