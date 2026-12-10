<?php

namespace Tests\Feature;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;
use Modules\WhatsApp\Providers\WhatsAppServiceProvider;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ModuleScaffoldTest extends TestCase
{
    public function test_module_index_views_resolve_and_unimplemented_view_actions_return_501(): void
    {
        foreach (['Activities', 'Customers', 'Dashboard', 'Installments', 'Invoices', 'Leads', 'Payments', 'Quotations', 'Reports', 'Services', 'Settings', 'Subscriptions', 'Users'] as $module) {
            $this->assertTrue(app('modules')->findOrFail($module)->isEnabled());
            $controller = app("Modules\\{$module}\\Http\\Controllers\\{$module}Controller");
            $view = strtolower($module).'::index';

            $this->assertTrue(view()->exists($view), $view);
            $index = $controller->index();
            $this->assertInstanceOf(View::class, $index);
            $this->assertSame($view, $index->name());

            foreach (['create', 'show', 'edit'] as $action) {
                try {
                    $controller->{$action}(...($action === 'create' ? [] : [1]));
                    $this->fail("{$module}::{$action} should return HTTP 501.");
                } catch (HttpException $exception) {
                    $this->assertSame(501, $exception->getStatusCode());
                }
            }
        }
    }

    public function test_whatsapp_scaffold_is_preserved_but_not_registered(): void
    {
        $module = app('modules')->findOrFail('WhatsApp');

        $this->assertFalse($module->isEnabled());
        $this->assertFileExists(module_path('WhatsApp', 'module.json'));
        $this->assertFileExists(module_path('WhatsApp', 'resources/views/index.blade.php'));
        $this->assertFalse($this->app->providerIsLoaded(WhatsAppServiceProvider::class));
        $this->assertArrayNotHasKey('whatsapp', view()->getFinder()->getHints());
        $this->assertFalse(Route::has('whatsapp.index'));
    }
}
