<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\Support\TestCase;

final class DocumentTest extends TestCase
{
    public function testAdminUploadsDocumentAndOwnerCanDownloadIt(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);

        $this->login($admin);
        $content = "%PDF-1.4 test document\n";
        $response = $this->request('POST', '/admin/pets/' . $pet['id'] . '/documents', [
            'title' => 'آزمایش خون',
            'category' => 'lab',
            'return_to' => '/admin/pets/' . $pet['id'],
        ], [], ['document' => $this->uploadedFile('lab-result.pdf', $content)]);

        $this->assertSame(302, $response->status);
        $row = $this->db->first('SELECT * FROM pet_documents WHERE pet_id = ?', [(int) $pet['id']]);
        $this->assertTrue($row !== null, 'Document row was not stored.');
        $this->assertSame('آزمایش خون', $row['title']);
        $this->assertSame('lab', $row['category']);
        $this->assertTrue($this->storageFileExists((string) $row['stored_name']), 'Stored file is missing.');

        // The owner (customer) can download the file through the customer route.
        $this->login($customer);
        $download = $this->request('GET', '/customer/documents/' . $row['id'] . '/download');
        $this->assertSame(200, $download->status);
        $this->assertSame($content, $download->body);
        $this->assertTrue(str_contains((string) $download->header('Content-Disposition'), 'attachment'), 'Missing attachment header.');

        $this->removeStoredFile((string) $row['stored_name']);
    }

    public function testOtherCustomerCannotDownloadDocument(): void
    {
        $admin = $this->createAdmin();
        $owner = $this->createCustomerWithLogin();
        $strangerUser = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $owner['id']);

        $this->login($admin);
        $this->request('POST', '/admin/pets/' . $pet['id'] . '/documents', [
            'title' => 'تصویربرداری',
            'category' => 'imaging',
        ], [], ['document' => $this->uploadedFile('xray.png', 'png-bytes', 'image/png')]);

        $row = $this->db->first('SELECT * FROM pet_documents WHERE pet_id = ?', [(int) $pet['id']]);
        $this->assertTrue($row !== null);

        $this->login($strangerUser);
        $response = $this->request('GET', '/customer/documents/' . $row['id'] . '/download');
        $this->assertSame(404, $response->status);

        $this->removeStoredFile((string) $row['stored_name']);
    }

    public function testUnsafeFileTypesAreRejected(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);

        $this->login($admin);
        $response = $this->request('POST', '/admin/pets/' . $pet['id'] . '/documents', [
            'title' => 'shell',
            'category' => 'other',
            'return_to' => '/admin/pets/' . $pet['id'],
        ], [], ['document' => $this->uploadedFile('shell.php', '<?php echo 1;', 'application/x-php')]);

        $this->assertSame(302, $response->status);
        $this->assertSame(0, $this->dbCount('pet_documents'), 'Unsafe upload created a database row.');
        $this->assertSame(0, count(glob(PET_ROOT . '/storage/documents/*.php') ?: []), 'Unsafe file was written to disk.');
    }

    public function testOversizedUploadIsRejected(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);

        $file = $this->uploadedFile('big.pdf', '%PDF-1.4');
        $file['size'] = 50 * 1024 * 1024;

        $this->login($admin);
        $response = $this->request('POST', '/admin/pets/' . $pet['id'] . '/documents', [
            'title' => 'بزرگ',
            'return_to' => '/admin/pets/' . $pet['id'],
        ], [], ['document' => $file]);

        $this->assertSame(302, $response->status);
        $this->assertSame(0, $this->dbCount('pet_documents'));
    }

    public function testDoctorCanUploadAndDeleteDocument(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);

        $this->login($doctor);
        $this->request('POST', '/doctor/pets/' . $pet['id'] . '/documents', [
            'title' => 'نسخه',
            'category' => 'prescription',
        ], [], ['document' => $this->uploadedFile('rx.pdf', '%PDF-1.4 rx')]);

        $row = $this->db->first('SELECT * FROM pet_documents WHERE pet_id = ?', [(int) $pet['id']]);
        $this->assertTrue($row !== null);
        $this->assertTrue($this->storageFileExists((string) $row['stored_name']));

        $response = $this->request('POST', '/doctor/documents/' . $row['id'] . '/delete', [
            'return_to' => '/doctor',
        ]);
        $this->assertSame(302, $response->status);
        $this->assertSame(0, $this->dbCount('pet_documents'));
        $this->assertSame(false, $this->storageFileExists((string) $row['stored_name']), 'File was not removed.');
    }

    public function testGuestCannotDownloadDocument(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);

        $this->login($admin);
        $this->request('POST', '/admin/pets/' . $pet['id'] . '/documents', [
            'title' => 'محرمانه',
        ], [], ['document' => $this->uploadedFile('secret.pdf', '%PDF-1.4 secret')]);

        $row = $this->db->first('SELECT * FROM pet_documents WHERE pet_id = ?', [(int) $pet['id']]);
        $this->assertTrue($row !== null);

        $this->logout();
        $response = $this->request('GET', '/admin/documents/' . $row['id'] . '/download');
        $this->assertSame(302, $response->status);
        $this->assertTrue(
            str_contains((string) $response->header('Location'), '/login'),
            'Guest was not redirected to login (status ' . $response->status . ', location ' . ($response->header('Location') ?? '-') . ').'
        );

        $this->removeStoredFile((string) $row['stored_name']);
    }
}
