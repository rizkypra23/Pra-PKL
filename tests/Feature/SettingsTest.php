<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_dashboard_media_and_access_theme_settings(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertSee('Mode terang')
            ->assertSee('Mode gelap');

        $this->actingAs($admin)
            ->put(route('settings.update'), [
                'media' => UploadedFile::fake()->image('banner.jpg'),
            ])
            ->assertRedirect(route('settings.edit'));

        $mediaPath = Setting::query()->where('key', 'dashboard_media_path')->value('value');

        $this->assertNotNull($mediaPath);
        Storage::disk('public')->assertExists($mediaPath);

        $mediaUrl = asset('storage/' . $mediaPath);

        $this->actingAs($admin)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertSee($mediaUrl);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<aside class="sidebar">', false)
            ->assertDontSee('user-navigation')
            ->assertSee($mediaUrl);

        $this->actingAs($admin)
            ->get(route('kunjungan.index'))
            ->assertOk()
            ->assertSee('app-background')
            ->assertSee($mediaUrl);

        $this->actingAs($admin)
            ->get(route('siswa.index'))
            ->assertOk()
            ->assertSee('app-background')
            ->assertSee($mediaUrl);
    }

    public function test_admin_can_remove_dashboard_media(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('dashboard/old.jpg', 'old media');
        Setting::query()->create([
            'key' => 'dashboard_media_path',
            'value' => 'dashboard/old.jpg',
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('settings.update'), ['remove_media' => '1'])
            ->assertRedirect(route('settings.edit'));

        $this->assertDatabaseMissing('settings', ['key' => 'dashboard_media_path']);
        Storage::disk('public')->assertMissing('dashboard/old.jpg');
    }

    public function test_non_admin_cannot_access_settings(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('dashboard/shared.jpg', 'image data');
        Setting::query()->create([
            'key' => 'dashboard_media_path',
            'value' => 'dashboard/shared.jpg',
        ]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('settings.edit'))
            ->assertRedirect(route('dashboard'));

        foreach (['dashboard', 'kunjungan.index', 'siswa.index', 'obat.index'] as $route) {
            $this->actingAs($user)
                ->get(route($route))
                ->assertOk()
                ->assertDontSee('app-background')
                ->assertDontSee(asset('storage/dashboard/shared.jpg'));
        }
    }
}
