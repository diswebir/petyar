<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Core\Request;
use Tests\Support\TestCase;

final class InstallerTest extends TestCase
{
    public function testInstalledApplicationBlocksInstallerRoutes(): void
    {
        // Default test app is installed → installer must be unreachable.
        $response = $this->get('/install');

        $this->assertStatus($response, 404);
    }

    public function testUninstalledApplicationRedirectsToInstaller(): void
    {
        $app = $this->bootApp(false);

        $response = $app->handle(Request::create('GET', '/'));

        $this->assertTrue($response->isRedirect(), 'Expected a redirect to the installer.');
        $this->assertStringContains('/install', (string) $response->header('Location'));
    }

    public function testInstallerWizardRendersRequirementsStep(): void
    {
        $app = $this->bootApp(false);

        $response = $app->handle(Request::create('GET', '/install'));

        $this->assertSame(200, $response->status);
        $this->assertStringContains('نصب', $response->body);
        $this->assertStringContains('requirements', $response->body);
        $this->assertStringNotContains('Fatal error', $response->body);
    }
}
