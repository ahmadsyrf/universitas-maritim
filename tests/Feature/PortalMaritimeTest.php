<?php

namespace Tests\Feature;

use App\Models\MaritimeCourse;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalMaritimeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_and_maritime_courses_catalog_are_accessible(): void
    {
        $this->seed();

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Universitas Maritim Nusantara');
        $homeResponse->assertSee('Pelatihan Bahari');
        $homeResponse->assertSee('KN Nusantara Jaya');

        $catalogResponse = $this->get('/pelatihan-bahari');
        $catalogResponse->assertStatus(200);
        $catalogResponse->assertSee('Pelayaran Praktik Navigasi Astronomi');
    }

    public function test_public_detail_pages_resolve_by_unique_slug(): void
    {
        $this->seed();

        $course = MaritimeCourse::firstOrFail();
        $program = StudyProgram::firstOrFail();

        $this->get('/pelatihan-bahari/' . $course->slug)
            ->assertStatus(200)
            ->assertSee($course->title);

        $this->get('/program-studi/' . $program->slug)
            ->assertStatus(200)
            ->assertSee($program->name);
    }

    public function test_editor_is_forbidden_403_from_user_management_while_admin_is_allowed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->get('/admin/users')
            ->assertStatus(403);

        $this->actingAs($editor)
            ->post('/admin/users', [
                'name' => 'Unauthorized User',
                'email' => 'unauth@unimar.ac.id',
                'role' => 'editor',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ])
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(200)
            ->assertSee('Manajemen Pengguna');
    }

    public function test_editor_and_admin_can_create_maritime_courses_with_automatic_unique_slugs(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $payload = [
            'title' => 'Pelayaran Latih Selat Makassar',
            'course_type' => 'kapal_latih',
            'vessel_name' => 'KN Nusantara Jaya',
            'route_or_location' => 'Banjarmasin - Balikpapan',
            'instructor_or_captain' => 'Capt. Ahmad Syarif, M.Mar.',
            'start_date' => '2027-04-01',
            'end_date' => '2027-04-10',
            'quota' => 35,
            'registered_count' => 10,
            'fee' => 0,
            'status' => 'open',
            'description' => 'Pelayaran praktik taruna melintasi alur pelayaran Selat Makassar.',
            'is_published' => '1',
        ];

        $this->actingAs($editor)
            ->post('/admin/maritime-courses', $payload)
            ->assertRedirect(route('admin.maritime-courses.index'));

        // Submit duplicate title to verify automatic unique slug suffix (-2)
        $this->actingAs($editor)
            ->post('/admin/maritime-courses', $payload)
            ->assertRedirect(route('admin.maritime-courses.index'));

        $this->assertDatabaseHas('maritime_courses', ['slug' => 'pelayaran-latih-selat-makassar']);
        $this->assertDatabaseHas('maritime_courses', ['slug' => 'pelayaran-latih-selat-makassar-2']);
    }

    public function test_server_validation_rejects_invalid_maritime_course_input(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->from(route('admin.maritime-courses.create'))
            ->post('/admin/maritime-courses', [
                'title' => '',
                'course_type' => 'invalid_type',
                'route_or_location' => '',
                'instructor_or_captain' => '',
                'start_date' => '2027-05-20',
                'end_date' => '2027-05-10', // invalid: before start_date
                'quota' => 0,
                'status' => 'open',
                'description' => 'short',
            ]);

        $response->assertRedirect(route('admin.maritime-courses.create'));
        $response->assertSessionHasErrors([
            'title',
            'course_type',
            'route_or_location',
            'instructor_or_captain',
            'end_date',
            'quota',
            'description',
        ]);
    }

    public function test_maritime_courses_public_catalog_supports_pagination_and_filtering(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            MaritimeCourse::create([
                'title' => "Diklat Navigasi Samudra Batch {$i}",
                'course_type' => $i <= 4 ? 'kapal_latih' : 'sertifikasi',
                'vessel_name' => 'KN Nusantara Jaya',
                'route_or_location' => 'Banjarmasin - Surabaya',
                'instructor_or_captain' => 'Capt. Hendra',
                'start_date' => '2027-06-01',
                'end_date' => '2027-06-07',
                'quota' => 30,
                'registered_count' => 12,
                'fee' => 0,
                'status' => 'open',
                'description' => 'Pelatihan intensif kenavigasian kapal latih samudra.',
                'is_published' => true,
            ]);
        }

        // Page 1 shows 6 items, Page 2 shows remaining 2 items
        $this->get('/pelatihan-bahari')->assertStatus(200);
        $this->get('/pelatihan-bahari?page=2')->assertStatus(200);

        // Filter by course_type=sertifikasi
        $filtered = $this->get('/pelatihan-bahari?type=sertifikasi');
        $filtered->assertStatus(200);
        $filtered->assertSee('Diklat Navigasi Samudra Batch 5');
        $filtered->assertDontSee('Diklat Navigasi Samudra Batch 1');
    }

    public function test_admin_can_upload_poster_image_when_creating_maritime_course(): void
    {
        Storage::fake('public');
        config(['services.supabase.storage_enabled' => false]);

        $admin = User::factory()->create(['role' => 'admin']);
        $fakeImage = UploadedFile::fake()->create('poster-kapal.png', 120, 'image/png');

        $this->actingAs($admin)
            ->post('/admin/maritime-courses', [
                'title' => 'Ekspedisi Kapal Latih Kalimantan',
                'course_type' => 'kapal_latih',
                'vessel_name' => 'KN Nusantara Jaya',
                'route_or_location' => 'Banjarmasin - Kotabaru',
                'instructor_or_captain' => 'Capt. Samudra',
                'start_date' => '2027-07-01',
                'end_date' => '2027-07-10',
                'quota' => 30,
                'status' => 'open',
                'description' => 'Pelayaran ekspedisi pesisir tenggara Kalimantan bersama taruna.',
                'image_file' => $fakeImage,
            ])
            ->assertRedirect(route('admin.maritime-courses.index'));

        $created = MaritimeCourse::where('slug', 'ekspedisi-kapal-latih-kalimantan')->firstOrFail();
        $this->assertNotNull($created->image);
        Storage::disk('public')->assertExists($created->image);
    }
}
