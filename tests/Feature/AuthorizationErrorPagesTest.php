<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class AuthorizationErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_the_401_page_for_a_protected_web_route(): void
    {
        $this->get('/admin/dashboard')
            ->assertStatus(401)
            ->assertSee('401')
            ->assertSee('Anda Perlu Login Terlebih Dahulu');

        $this->get('/courses')->assertUnauthorized();
    }

    public function test_user_without_the_required_role_sees_the_403_page(): void
    {
        $user = new User();
        $user->role = 'mahasiswa';

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden()
            ->assertSee('403')
            ->assertSee('Akses ke Halaman Ini Ditolak');
    }

    public function test_api_unauthenticated_response_remains_json(): void
    {
        $this->getJson('/api/v1/me')
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);
    }

    public function test_invalid_login_message_is_shown_below_the_password_field(): void
    {
        $this->from('/login')
            ->followingRedirects()
            ->post('/login', [
                'identity' => 'nim-tidak-valid',
                'password' => 'kata-sandi-salah',
            ])
            ->assertOk()
            ->assertSeeInOrder([
                'Kata Sandi',
                'NIM/Email atau kata sandi salah. Silakan periksa kembali.',
            ]);
    }

    public function test_authenticated_navbar_has_a_logout_confirmation_dialog(): void
    {
        Route::get('/test-navbar', fn () => view('components.navbar'))
            ->middleware('auth');

        foreach (['admin', 'dosen', 'mahasiswa'] as $role) {
            $user = new User();
            $user->name = 'Pengguna Tes';
            $user->role = $role;

            $this->actingAs($user)
                ->get('/test-navbar')
                ->assertOk()
                ->assertSee('Yakin ingin keluar?')
                ->assertSee('Ya, keluar')
                ->assertSee('Batal')
                ->assertSee('logout-dialog--confirmation', false)
                ->assertDontSee('logout-dialog__icon', false)
                ->assertSee('x-teleport="body"', false);
        }
    }

    public function test_error_pages_500_419_503_render_correctly(): void
    {
        $view500 = view('errors.500')->render();
        $this->assertStringContainsString('500', $view500);
        $this->assertStringContainsString('Terjadi Kesalahan pada Server', $view500);

        $view419 = view('errors.419')->render();
        $this->assertStringContainsString('419', $view419);
        $this->assertStringContainsString('Sesi Halaman Telah Berakhir', $view419);
        $this->assertStringContainsString('Data formulir yang belum dikirim mungkin tidak tersimpan.', $view419);
        $this->assertStringContainsString('Masuk Kembali', $view419);

        $view503 = view('errors.503')->render();
        $this->assertStringContainsString('503', $view503);
        $this->assertStringContainsString('Sistem Dalam Pemeliharaan', $view503);
    }

    public function test_404_page_does_not_expose_exception_message_in_the_title(): void
    {
        $view = view('errors.404', [
            'exception' => new NotFoundHttpException('Sensitive internal detail'),
        ])->render();

        $this->assertStringContainsString('404 — Halaman Tidak Ditemukan | EduSpace', $view);
        $this->assertStringNotContainsString('Sensitive internal detail', $view);
    }

    public function test_about_member_details_are_not_misrepresented_as_a_modal_dialog(): void
    {
        $view = view('tentang')->render();

        $this->assertStringContainsString('role="region"', $view);
        $this->assertStringNotContainsString('aria-modal="true"', $view);
    }

    public function test_navbar_has_mobile_hamburger_and_brand(): void
    {
        $user = new User();
        $user->name = 'Pengguna Tes';
        $user->role = 'mahasiswa';

        $view = $this->actingAs($user)->view('components.navbar');
        $view->assertSee('navbar__hamburger', false)
            ->assertSee('navbar__brand-name', false)
            ->assertSee('EduSpace')
            ->assertSee('navbar__mobile-drawer', false);
    }
}
