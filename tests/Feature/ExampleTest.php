<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The home page sends visitors to the orders list.
     */
    public function test_the_home_page_redirects_to_the_orders_list(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/orders');
    }
}
