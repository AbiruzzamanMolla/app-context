<?php

namespace Azmolla\AppContext\Tests;

use Azmolla\AppContext\Support\SafeAppContext;
use PHPUnit\Framework\TestCase;

class AppContextTest extends TestCase
{
    public function test_returns_null_for_missing_keys(): void
    {
        $context = new SafeAppContext(['site_name' => 'Test App']);

        $this->assertEquals('Test App', $context->site_name);
        $this->assertNull($context->non_existing_key);
    }

    public function test_can_set_and_get_values(): void
    {
        $context          = new SafeAppContext();
        $context->new_key = 'new_value';

        $this->assertEquals('new_value', $context->new_key);
    }

    public function test_supports_array_access(): void
    {
        $context = new SafeAppContext(['site_name' => 'Array Test']);

        $this->assertTrue(isset($context['site_name']));
        $this->assertEquals('Array Test', $context['site_name']);
    }

    public function test_returns_all_values(): void
    {
        $data    = ['a' => 1, 'b' => 2];
        $context = new SafeAppContext($data);

        $this->assertEquals($data, $context->all());
    }
}
