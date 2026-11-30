<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $mediaPath = Setting::query()
            ->where('key', 'dashboard_media_path')
            ->value('value');

        return view('settings.edit', [
            'mediaUrl' => $mediaPath ? asset('storage/' . $mediaPath) : null,
            'mediaType' => $mediaPath && in_array(pathinfo($mediaPath, PATHINFO_EXTENSION), ['mp4', 'webm'], true)
                ? 'video'
                : 'image',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,webm', 'max:51200'],
            'remove_media' => ['sometimes', 'boolean'],
        ], [
            'media.mimes' => 'Media harus berupa foto JPG, PNG, WebP atau video MP4, WebM.',
            'media.max' => 'Ukuran media maksimal 50 MB.',
        ]);

        $setting = Setting::query()->firstOrNew(['key' => 'dashboard_media_path']);
        $oldPath = $setting->value;
        $newPath = $oldPath;

        if ($request->hasFile('media')) {
            $newPath = $request->file('media')->store('dashboard', 'public');

            if ($newPath === false) {
                throw new RuntimeException('Media dashboard gagal disimpan.');
            }
        } elseif ($request->boolean('remove_media')) {
            $newPath = null;
        }

        if ($newPath !== $oldPath) {
            if ($newPath === null) {
                $setting->delete();
            } else {
                $setting->value = $newPath;
                $setting->save();
            }

            if ($oldPath && ! Storage::disk('public')->delete($oldPath)) {
                Log::warning('Media dashboard lama gagal dihapus.', ['path' => $oldPath]);
            }
        }

        return redirect()->route('settings.edit')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
