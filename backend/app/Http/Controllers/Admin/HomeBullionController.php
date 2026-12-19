<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImageOptimizer;
use App\Support\HomeBullion;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Admin → Homepage bullion: the "Gold & silver bullion" block on the home page. */
class HomeBullionController extends Controller
{
    public function edit()
    {
        return view('admin.home-bullion', ['b' => HomeBullion::current(Settings::get('home_bullion')), 'rowCount' => HomeBullion::ROWS]);
    }

    public function update(Request $request, ImageOptimizer $optimizer)
    {
        $d = $request->validate([
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',
            'label' => 'nullable|string|max:80',
            'title' => 'required|string|max:160',
            'text' => 'nullable|string|max:600',
            'rows' => 'nullable|array|max:'.HomeBullion::ROWS,
            'rows.*.name' => 'nullable|string|max:60',
            'rows.*.value' => 'nullable|string|max:160',
            'buy_title' => 'nullable|string|max:40',
            'buy_main' => 'nullable|string|max:80',
            'buy_sub' => 'nullable|string|max:100',
            'button1_label' => 'nullable|string|max:40',
            'button1_message' => 'nullable|string|max:300',
            'button2_label' => 'nullable|string|max:40',
            'button2_link' => ['nullable', 'string', 'max:300', 'regex:/^(#\/|https?:\/\/|\/)/'],
        ], [
            'button2_link.regex' => 'Start with #/ (a page of the shop), / or https://.',
        ]);

        $old = HomeBullion::current(Settings::get('home_bullion'));
        $image = $old['image'];
        if ($request->hasFile('image_file')) {
            $this->removeFile($image);
            $image = $optimizer->store($request->file('image_file'), 'home');
        } elseif ($request->boolean('remove_image')) {
            $this->removeFile($image);
            $image = null;
        }

        Settings::put(['home_bullion' => [
            'show' => $request->boolean('show'),
            'image' => $image,
            'label' => (string) ($d['label'] ?? ''),
            'title' => $d['title'],
            'text' => (string) ($d['text'] ?? ''),
            'rows' => array_values(array_filter(array_map(fn ($r) => ['name' => trim((string) ($r['name'] ?? '')), 'value' => trim((string) ($r['value'] ?? ''))], $d['rows'] ?? []), fn ($r) => $r['name'] !== '' || $r['value'] !== '')),
            'show_rates' => $request->boolean('show_rates'),
            'buy_title' => (string) ($d['buy_title'] ?? ''),
            'buy_main' => (string) ($d['buy_main'] ?? ''),
            'buy_sub' => (string) ($d['buy_sub'] ?? ''),
            'button1_label' => (string) ($d['button1_label'] ?? ''),
            'button1_message' => (string) ($d['button1_message'] ?? ''),
            'button2_label' => (string) ($d['button2_label'] ?? ''),
            'button2_link' => (string) ($d['button2_link'] ?? ''),
        ]]);

        return back()->with('ok', 'Bullion section saved.');
    }

    /** Back to the wording and photo the site shipped with. */
    public function reset()
    {
        $this->removeFile(HomeBullion::current(Settings::get('home_bullion'))['image']);
        Settings::put(['home_bullion' => null]);

        return back()->with('ok', 'The bullion section is back to its original wording and photo.');
    }

    private function removeFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
