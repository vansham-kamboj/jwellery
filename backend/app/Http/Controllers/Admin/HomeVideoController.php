<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeVideo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class HomeVideoController extends Controller implements HasMiddleware
{
    /** Until the database update has created the table, send the admin to the button that does it instead of failing. */
    public static function middleware(): array
    {
        return [function (Request $request, \Closure $next) {
            if (! Schema::hasTable('home_videos')) {
                return redirect()->route('admin.settings.edit')->with('error', 'Homepage videos needs a database update first. Press “Run database updates” on this page, then open Homepage videos again.');
            }

            return $next($request);
        }];
    }

    /** Largest video accepted, in KB (100 MB). The server's own upload limit may be lower. */
    public const MAX_KB = 102400;

    public function index()
    {
        return view('admin.home-videos.index', ['videos' => HomeVideo::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.home-videos.form', ['video' => new HomeVideo(['is_active' => true, 'sort_order' => (int) HomeVideo::max('sort_order') + 1])]);
    }

    public function edit(HomeVideo $homeVideo)
    {
        return view('admin.home-videos.form', ['video' => $homeVideo]);
    }

    public function store(Request $request)
    {
        $this->save($request, new HomeVideo);

        return redirect()->route('admin.homepage-videos.index')->with('ok', 'Video added.');
    }

    public function update(Request $request, HomeVideo $homeVideo)
    {
        $this->save($request, $homeVideo);

        return redirect()->route('admin.homepage-videos.index')->with('ok', 'Video saved.');
    }

    public function destroy(HomeVideo $homeVideo)
    {
        $this->removeFile($homeVideo->path);
        $homeVideo->delete();

        return redirect()->route('admin.homepage-videos.index')->with('ok', 'Video deleted.');
    }

    private function save(Request $request, HomeVideo $video): HomeVideo
    {
        $d = $request->validate([
            'video_file' => [$video->exists ? 'nullable' : 'required', 'file', 'mimes:mp4,webm,mov,m4v', 'max:'.self::MAX_KB],
            'title' => 'nullable|string|max:120',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ], [
            'video_file.max' => 'This video is too big. The limit is 100 MB — compress it or use a shorter clip.',
            'video_file.mimes' => 'Use an MP4, WebM or MOV video.',
            'video_file.uploaded' => 'The video did not upload. It is probably larger than the server allows — try a smaller file.',
        ]);

        if ($request->hasFile('video_file')) {
            $old = $video->path;
            $video->path = $request->file('video_file')->store('videos', 'public');
            if ($old) {
                $this->removeFile($old);
            }
        }
        $video->fill([
            'title' => $d['title'] ?? null,
            'sort_order' => $d['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ])->save();

        return $video;
    }

    private function removeFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
