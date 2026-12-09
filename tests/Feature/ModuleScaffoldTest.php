<?php

namespace Tests\Feature;

use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ModuleScaffoldTest extends TestCase
{
    public function test_module_index_views_resolve_and_unimplemented_view_actions_return_501(): void
    {
        foreach (['Activities', 'Customers', 'Dashboard', 'Invoices', 'Leads', 'Payments', 'Settings', 'Users'] as $module) {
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
}
