<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerpusTest extends TestCase
{
    use RefreshDatabase;

    // ---------- alat bantu ----------
    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function petugas(): User
    {
        return User::factory()->create(['role' => 'petugas']);
    }

    private function anggota(): User
    {
        return User::factory()->create(['role' => 'anggota']);
    }

    private function buatBuku(int $stok = 2, string $judul = 'Laskar Pelangi'): Book
    {
        $kategori = Category::firstOrCreate(['name' => 'Novel']);

        return Book::create([
            'category_id' => $kategori->id,
            'title' => $judul,
            'author' => 'Andrea Hirata',
            'published_year' => 2005,
            'stock' => $stok,
        ]);
    }

    private function dataBuku(array $tambahan = []): array
    {
        $kategori = Category::firstOrCreate(['name' => 'Novel']);

        return array_merge([
            'category_id' => $kategori->id,
            'title' => 'Bumi Manusia',
            'author' => 'Pramoedya',
            'published_year' => 1980,
            'stock' => 3,
        ], $tambahan);
    }

    // ---------- autentikasi ----------
    public function test_tamu_tidak_bisa_membuka_halaman_buku(): void
    {
        $this->get('/books')->assertRedirect(route('login'));
    }

    public function test_pendaftaran_membuat_akun_anggota_dan_data_anggota_terhubung(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => 'siswa@test.com',
            'nim' => '2022001',
            'phone' => '0811111111',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'siswa@test.com')->first();
        $this->assertEquals('anggota', $user->role);
        $this->assertDatabaseHas('members', ['nim' => '2022001', 'user_id' => $user->id]);
    }

    public function test_pendaftaran_gagal_jika_nim_sudah_terdaftar(): void
    {
        Member::create(['name' => 'Sudah Ada', 'nim' => '2022001']);

        $response = $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => 'siswa@test.com',
            'nim' => '2022001',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('nim');
        $this->assertDatabaseMissing('users', ['email' => 'siswa@test.com']);
    }

    public function test_pendaftaran_gagal_jika_password_tidak_sama(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => 'siswa@test.com',
            'nim' => '2022001',
            'password' => 'rahasia123',
            'password_confirmation' => 'beda12345',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'siswa@test.com']);
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        $user = User::factory()->create(); // password bawaan factory = "password"

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_lupa_password_mengirim_notifikasi(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_dengan_token_valid(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $response = $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'passwordbaru1',
            'password_confirmation' => 'passwordbaru1',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('passwordbaru1', $user->fresh()->password));
    }

    // ---------- role: petugas ----------
    public function test_petugas_dilarang_membuka_halaman_admin(): void
    {
        $petugas = $this->petugas();

        $this->actingAs($petugas)->get(route('categories.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('books.create'))->assertForbidden();
        $this->actingAs($petugas)->post(route('books.store'), $this->dataBuku())->assertForbidden();
        $this->actingAs($petugas)->get(route('users.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('loans.report'))->assertForbidden();
        $this->actingAs($petugas)->get(route('my.loans'))->assertForbidden(); // halaman khusus anggota

        $this->assertEquals(0, Book::count());
    }

    public function test_petugas_boleh_membuka_halaman_biasa(): void
    {
        $petugas = $this->petugas();

        $this->actingAs($petugas)->get(route('dashboard'))->assertOk();
        $this->actingAs($petugas)->get(route('books.index'))->assertOk();
        $this->actingAs($petugas)->get(route('members.index'))->assertOk();
        $this->actingAs($petugas)->get(route('loans.index'))->assertOk();
    }

    // ---------- role: anggota ----------
    public function test_anggota_dilarang_membuka_halaman_staf_dan_admin(): void
    {
        $anggota = $this->anggota();

        $terlarang = [
            route('members.index'),
            route('members.create'),
            route('loans.index'),
            route('loans.create'),
            route('categories.index'),
            route('books.create'),
            route('users.index'),
            route('loans.report'),
        ];

        foreach ($terlarang as $url) {
            $this->actingAs($anggota)->get($url)->assertForbidden();
        }

        $this->actingAs($anggota)->post(route('loans.store'), [])->assertForbidden();
    }

    public function test_anggota_boleh_membuka_katalog_dan_pinjaman_saya(): void
    {
        $anggota = $this->anggota();

        $this->actingAs($anggota)->get(route('books.index'))->assertOk();
        $this->actingAs($anggota)->get(route('my.loans'))->assertOk();
        // dashboard anggota = halaman pinjaman saya
        $this->actingAs($anggota)->get(route('dashboard'))->assertRedirect(route('my.loans'));
    }

    public function test_anggota_hanya_melihat_pinjaman_miliknya(): void
    {
        $anggota = $this->anggota();

        $saya = Member::create(['name' => 'Siti', 'nim' => '1001']);
        $saya->user()->associate($anggota)->save();
        $lain = Member::create(['name' => 'Budi', 'nim' => '1002']);

        $bukuSaya = $this->buatBuku(2, 'Judul Milik Saya');
        $bukuLain = $this->buatBuku(2, 'Judul Orang Lain');

        Loan::create([
            'member_id' => $saya->id,
            'book_id' => $bukuSaya->id,
            'loan_date' => today(),
            'due_date' => today()->addDays(7),
        ]);
        Loan::create([
            'member_id' => $lain->id,
            'book_id' => $bukuLain->id,
            'loan_date' => today(),
            'due_date' => today()->addDays(7),
        ]);

        $this->actingAs($anggota)->get(route('my.loans'))
            ->assertOk()
            ->assertSee('Judul Milik Saya')
            ->assertDontSee('Judul Orang Lain');
    }

    public function test_anggota_tanpa_data_anggota_melihat_pesan(): void
    {
        $this->actingAs($this->anggota())->get(route('my.loans'))
            ->assertOk()
            ->assertSee('belum terhubung');
    }

    // ---------- role: admin ----------
    public function test_admin_bisa_membuka_semua_halaman(): void
    {
        $admin = $this->admin();
        $buku = $this->buatBuku();
        $anggota = Member::create(['name' => 'Budi', 'nim' => '2021001']);
        Loan::create([
            'member_id' => $anggota->id,
            'book_id' => $buku->id,
            'loan_date' => today(),
            'due_date' => today()->addDays(7),
        ]);

        $halaman = [
            route('dashboard'),
            route('categories.index'),
            route('categories.create'),
            route('categories.edit', $buku->category_id),
            route('books.index'),
            route('books.create'),
            route('books.edit', $buku),
            route('members.index'),
            route('members.create'),
            route('members.edit', $anggota),
            route('members.show', $anggota),
            route('loans.index'),
            route('loans.create'),
            route('users.index'),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_bisa_mengubah_role_pengguna(): void
    {
        $admin = $this->admin();
        $target = $this->anggota();

        $this->actingAs($admin)->patch(route('users.role', $target), ['role' => 'petugas'])
            ->assertSessionHas('success');
        $this->assertEquals('petugas', $target->fresh()->role);

        $this->actingAs($admin)->patch(route('users.role', $target), ['role' => 'admin']);
        $this->assertEquals('admin', $target->fresh()->role);

        $this->actingAs($admin)->patch(route('users.role', $target), ['role' => 'anggota']);
        $this->assertEquals('anggota', $target->fresh()->role);
    }

    public function test_admin_tidak_bisa_mengubah_role_sendiri(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->patch(route('users.role', $admin), ['role' => 'petugas']);

        $response->assertSessionHas('error');
        $this->assertEquals('admin', $admin->fresh()->role);
    }

    // ---------- file (PDF) ----------
    public function test_upload_pdf_valid_tersimpan(): void
    {
        Storage::fake('local');
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/books', $this->dataBuku([
            'ebook' => UploadedFile::fake()->create('buku.pdf', 200, 'application/pdf'),
        ]));

        $response->assertRedirect(route('books.index'));
        $buku = Book::first();
        $this->assertNotNull($buku->ebook);
        Storage::disk('local')->assertExists($buku->ebook);
    }

    public function test_upload_file_bukan_pdf_ditolak(): void
    {
        Storage::fake('local');
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/books', $this->dataBuku([
            'ebook' => UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload'),
        ]));

        $response->assertSessionHasErrors('ebook');
        $this->assertEquals(0, Book::count());
    }

    public function test_upload_pdf_terlalu_besar_ditolak(): void
    {
        Storage::fake('local');
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/books', $this->dataBuku([
            'ebook' => UploadedFile::fake()->create('besar.pdf', 6000, 'application/pdf'),
        ]));

        $response->assertSessionHasErrors('ebook');
        $this->assertEquals(0, Book::count());
    }

    // ---------- peminjaman (dilakukan oleh petugas) ----------
    public function test_peminjaman_mengurangi_stok(): void
    {
        $petugas = $this->petugas();
        $buku = $this->buatBuku(2);
        $anggota = Member::create(['name' => 'Budi', 'nim' => '2021001']);

        $response = $this->actingAs($petugas)->post('/loans', [
            'member_id' => $anggota->id,
            'book_id' => $buku->id,
            'loan_date' => today()->toDateString(),
            'due_date' => today()->addDays(7)->toDateString(),
        ]);

        $response->assertRedirect(route('loans.index'));
        $this->assertEquals(1, $buku->fresh()->stock);
        $this->assertEquals(1, Loan::count());
    }

    public function test_peminjaman_ditolak_jika_stok_habis(): void
    {
        $petugas = $this->petugas();
        $buku = $this->buatBuku(0);
        $anggota = Member::create(['name' => 'Budi', 'nim' => '2021001']);

        $response = $this->actingAs($petugas)->post('/loans', [
            'member_id' => $anggota->id,
            'book_id' => $buku->id,
            'loan_date' => today()->toDateString(),
            'due_date' => today()->addDays(7)->toDateString(),
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(0, Loan::count());
    }

    public function test_pengembalian_terlambat_menghitung_denda_dan_menambah_stok(): void
    {
        $petugas = $this->petugas();
        $buku = $this->buatBuku(0);
        $anggota = Member::create(['name' => 'Budi', 'nim' => '2021001']);
        $pinjam = Loan::create([
            'member_id' => $anggota->id,
            'book_id' => $buku->id,
            'loan_date' => today()->subDays(10),
            'due_date' => today()->subDays(3), // terlambat 3 hari
        ]);

        $this->actingAs($petugas)->patch(route('loans.return', $pinjam));

        $pinjam = $pinjam->fresh();
        $this->assertNotNull($pinjam->returned_date);
        $this->assertEquals(3000, $pinjam->fine); // 3 hari x Rp 1.000
        $this->assertEquals(1, $buku->fresh()->stock);
    }

    // ---------- aturan data ----------
    public function test_kategori_yang_punya_buku_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $buku = $this->buatBuku();

        $response = $this->actingAs($admin)->delete(route('categories.destroy', $buku->category_id));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $buku->category_id]);
    }

    // ---------- laporan PDF ----------
    public function test_laporan_peminjaman_berupa_pdf(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->get(route('loans.report'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }
}
