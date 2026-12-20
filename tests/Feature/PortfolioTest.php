<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\BolysSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_and_projects_are_visible_in_french(): void
    {
        $this->seed(BolysSeeder::class);
        $this->withSession(['locale' => 'fr'])->get('/')->assertOk()
            ->assertSeeInOrder(['Prosperius', 'Hardware Shop', 'Student Request Manager', 'Scrabbleo Max'])
            ->assertSee('Devia Technology')->assertDontSee('Télécharger mon CV');
        $this->get('/projects/prosperius')->assertOk()->assertSee('livraisons');
    }

    public function test_admin_can_publish_files(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk()->assertSee('Portrait');
        $this->post('/admin/settings', [
            'developer_name' => 'Bolys', 'role_title' => 'Flutter',
            'bio_short' => 'Laravel', 'availability' => 'Freelance',
            'email_contact' => 'test@example.org',
            'portrait' => UploadedFile::fake()->image('photo.jpg'),
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $this->post('/admin/projects', [
            'title' => 'Test', 'category' => 'Web', 'tagline' => 'Site',
            'description' => 'Site web', 'status' => 'published',
            'image' => UploadedFile::fake()->image('project.png'),
        ])->assertSessionHasNoErrors();
        $settings = SiteSetting::allKeyed();
        $home = $this->get('/')->assertOk();
        foreach ([$settings['cv'], $settings['portrait'], Project::firstOrFail()->image_url] as $url) {
            Storage::disk('public')->assertExists(substr($url, 9));
            $home->assertSee($url);
        }
    }
}
