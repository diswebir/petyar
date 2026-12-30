<?php
namespace Tests\Feature;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use App\Modules\Core\Exceptions\DomainException;
use App\Modules\Core\Models\Notification;
use App\Modules\Core\Services\NotificationService;
use App\Modules\Core\Services\PrivateStorageService;
use App\Modules\Core\Services\SequenceCodeGenerator;
use App\Support\Jalali;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use RefreshDatabase;
    private User $admin; private User $customerUser; private Customer $customer; private Pet $pet; private Doctor $doctor;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::create(['full_name' => 'مدیر', 'mobile' => '09120000001', 'password' => Hash::make('password123'), 'is_active' => true]);
        $this->admin->assignRole('admin');
        $docUser = User::create(['full_name' => 'پزشک', 'mobile' => '09120000002', 'password' => Hash::make('password123'), 'is_active' => true]);
        $docUser->assignRole('doctor');
        $this->doctor = Doctor::create(['user_id' => $docUser->id, 'is_active' => true]);
        $this->customerUser = User::create(['full_name' => 'مشتری', 'mobile' => '09120000003', 'password' => Hash::make('password123'), 'is_active' => true]);
        $this->customerUser->assignRole('customer');
        $this->customer = Customer::create(['user_id' => $this->customerUser->id, 'customer_code' => Customer::nextCode(), 'first_name' => 'مشتری', 'last_name' => 'تست', 'preferred_doctor_id' => $this->doctor->id]);
        $this->pet = Pet::create(['customer_id' => $this->customer->id, 'name' => 'رکس']);
    }

    public function test_sequence_codes_format_year_and_uniqueness(): void
    {
        $gen = app(SequenceCodeGenerator::class);
        $jy = Jalali::fromGregorian((int) now()->format('Y'), (int) now()->format('n'), (int) now()->format('j'))[0];
        $a = $gen->generate('CUS'); $b = $gen->generate('CUS');
        $this->assertMatchesRegularExpression('/^CUS-' . $jy . '-\d{5}$/', $a);
        $this->assertNotSame($a, $b);
        $this->assertMatchesRegularExpression('/^DOC-\d{4}$/', $gen->generate('DOC', 4, false));
        $this->assertMatchesRegularExpression('/^APT-' . $jy . '-\d{6}$/', $gen->generate('APT', 6));
        // Customer::nextCode uses the same generator
        $this->assertMatchesRegularExpression('/^CUS-' . $jy . '-\d{5}$/', $this->customer->customer_code);
    }

    public function test_pet_auto_gets_pet_code_on_create(): void
    {
        $this->assertNotEmpty($this->pet->pet_code);
        $this->assertMatchesRegularExpression('/^PET-\d{4}-\d{5}$/', $this->pet->pet_code);
        $p2 = Pet::create(['customer_id' => $this->customer->id, 'name' => 'پشمک']);
        $this->assertNotSame($this->pet->pet_code, $p2->pet_code);
    }

    public function test_notification_service_owner_scoped_read_flow(): void
    {
        $svc = app(NotificationService::class);
        $n = $svc->notify($this->customerUser, 'appointment_created', 'نوبت ثبت شد', 'فردا ساعت ۱۰', '/customer/appointments/1', 'success');
        $this->assertNotNull($n);
        $this->assertSame(1, $svc->unreadCount($this->customerUser));
        // Another user cannot mark it read.
        $this->assertFalse($svc->markAsRead($n, $this->doctor->user));
        $this->assertTrue($svc->markAsRead($n, $this->customerUser));
        $this->assertSame(0, $svc->unreadCount($this->customerUser));
        $svc->notify($this->customerUser, 'x', 'دوم'); $svc->notify($this->customerUser, 'y', 'سوم');
        $this->assertSame(2, $svc->markAllAsRead($this->customerUser));
    }

    public function test_notifications_http_pages_and_ownership(): void
    {
        app(NotificationService::class)->notify($this->customerUser, 'appointment_created', 'نوبت شما ثبت شد');
        $this->actingAs($this->customerUser)->get('/notifications')->assertOk()->assertSee('نوبت شما ثبت شد');
        $other = Notification::where('user_id', $this->customerUser->id)->first();
        $this->actingAs($this->admin)->post('/notifications/' . $other->id . '/read')->assertNotFound();
        // Admin cannot mark customer's notification either (owner-scoped) — already asserted 404.
        $this->actingAs($this->customerUser)->post('/notifications/read-all')->assertRedirect();
        $this->assertSame(0, $this->customerUser->unreadNotificationsCount());
    }

    private function realFile(string $name, string $bytes, string $type): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'petyar') . '_' . preg_replace('/[^A-Za-z0-9.]/', '_', $name);
        file_put_contents($path, $bytes);
        return new UploadedFile($path, $name, $type, null, true);
    }
    private function pdfBytes(): string
    {
        return "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF\n";
    }

    public function test_private_storage_accepts_real_pdf_and_stores_uuid_path(): void
    {
        Storage::fake('private');
        $svc = app(PrivateStorageService::class);
        $rec = $svc->store($this->realFile('گزارش پزشکی.pdf', $this->pdfBytes(), 'application/pdf'), $this->customerUser, 'medical', 'pet', $this->pet->id);
        $this->assertModelExists($rec);
        $this->assertMatchesRegularExpression('/^medical\/\d{4}\/\d{2}\/[0-9a-f-]{36}\.pdf$/', $rec->relative_path);
        Storage::disk('private')->assertExists($rec->relative_path);
        $this->assertSame(hash('sha256', $this->pdfBytes()), $rec->checksum_sha256);
        $this->assertSame('application/pdf', $rec->mime_type);
    }

    public function test_private_storage_rejects_disguised_and_dangerous_files(): void
    {
        Storage::fake('private');
        $svc = app(PrivateStorageService::class);
        // PHP code named .pdf -> real MIME mismatch
        try { $svc->store($this->realFile('x.pdf', "<?php system(\$_GET['c']); ?>", 'application/pdf'), $this->customerUser); $this->fail('باید رد می‌شد'); }
        catch (ValidationException $e) { $this->assertArrayHasKey('file', $e->errors()); }
        // Double extension
        try { $svc->store($this->realFile('shell.php.jpg', "\xFF\xD8\xFF\xE0" . str_repeat("\x00", 64), 'image/jpeg'), $this->customerUser); $this->fail('باید رد می‌شد'); }
        catch (ValidationException $e) { $this->assertArrayHasKey('file', $e->errors()); }
        // SVG forbidden outright
        try { $svc->store($this->realFile('x.svg', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"></svg>', 'image/svg+xml'), $this->customerUser); $this->fail('باید رد می‌شد'); }
        catch (ValidationException $e) { $this->assertArrayHasKey('file', $e->errors()); }
        // Oversize (tighten cap via config)
        config(['petyar.private_upload_max_kb' => 1]);
        try { $svc->store($this->realFile('big.pdf', $this->pdfBytes() . str_repeat(' ', 4096), 'application/pdf'), $this->customerUser); $this->fail('باید رد می‌شد'); }
        catch (ValidationException $e) { $this->assertArrayHasKey('file', $e->errors()); }
    }

    public function test_private_file_http_upload_download_ownership(): void
    {
        Storage::fake('private');
        $file = $this->realFile('شناسنامه.pdf', $this->pdfBytes(), 'application/pdf');
        $this->actingAs($this->customerUser)->post('/files', [
            'file' => $file, 'category' => 'passport', 'owner_type' => 'pet', 'owner_id' => $this->pet->id,
        ])->assertRedirect();
        $rec = \App\Modules\Core\Models\UploadedFileRecord::first();
        $this->assertNotNull($rec);
        // Owner can download; unrelated doctor (no relation via appointment) gets 404 unless preferred — make an unrelated doctor:
        $this->actingAs($this->customerUser)->get('/files/' . $rec->id . '/download')->assertOk();
        $stranger = User::create(['full_name' => 'غریبه', 'mobile' => '09120000009', 'password' => Hash::make('password123'), 'is_active' => true]);
        $stranger->assignRole('customer');
        $this->actingAs($stranger)->get('/files/' . $rec->id . '/download')->assertNotFound();
        \Illuminate\Support\Facades\Auth::logout();
        $this->get('/files/' . $rec->id . '/download')->assertRedirect();
    }

    public function test_security_and_correlation_headers_present(): void
    {
        $res = $this->get('/login');
        $res->assertOk();
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $res->assertHeader('X-Frame-Options', 'DENY');
        $this->assertNotEmpty($res->headers->get('Content-Security-Policy'));
        $this->assertMatchesRegularExpression('/^ERR-[0-9A-F]{8}$/', (string) $res->headers->get('X-Correlation-Id'));
    }

    public function test_domain_exception_renders_persian_error(): void
    {
        Route::middleware('web')->get('/__domain-error', function () { throw new DomainException('خطای نمایشی برای تست', 409); });
        $this->get('/__domain-error')->assertStatus(409)->assertSee('خطای نمایشی برای تست');
        $this->getJson('/__domain-error')->assertStatus(409)->assertJsonFragment(['message' => 'خطای نمایشی برای تست']);
    }

    public function test_foundation_blade_components_render(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render('<x-button>ذخیره</x-button>');
        $this->assertStringContainsString('ذخیره', $html);
        $icon = \Illuminate\Support\Facades\Blade::render('<x-icon name="paw-print" />');
        $this->assertStringContainsString('<svg', $icon);
        $cal = \Illuminate\Support\Facades\Blade::render('<x-jalali-calendar :jy="1405" :jm="1" />');
        $this->assertStringContainsString('فروردین', $cal);
        $badge = \Illuminate\Support\Facades\Blade::render('<x-status-badge status="completed" />');
        $this->assertStringContainsString('انجام‌شده', $badge);
    }

    public function test_customer_booking_sends_notification_to_doctor(): void
    {
        $date = now()->addDay()->toDateString();
        $this->actingAs($this->customerUser)->post('/customer/appointments', [
            'pet_id' => $this->pet->id, 'doctor_id' => $this->doctor->id,
            'appointment_date' => $date, 'start_time' => '09:00', 'reason' => 'چکاپ',
        ])->assertRedirect();
        $this->assertDatabaseHas('notifications', ['user_id' => $this->doctor->user_id, 'type' => 'appointment_created']);
    }
}
