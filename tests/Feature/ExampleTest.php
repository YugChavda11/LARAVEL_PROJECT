<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Root URL redirects unauthenticated visitors to the login page.
     */
    public function test_root_redirects_to_login_when_unauthenticated(): void
    {
        $this->get('/')
             ->assertRedirect('/login');
    }

    /**
     * Login page is publicly accessible.
     */
    public function test_login_page_returns_200(): void
    {
        $this->get('/login')
             ->assertStatus(200);
    }
}
