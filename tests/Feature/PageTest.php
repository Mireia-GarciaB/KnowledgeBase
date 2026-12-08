<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_pagina(): void
    {
        $this->post('/pages', ['title' => 'Laravel', 'body' => '# HELLO'])
            ->assertRedirect('/pages/laravel');

        $this->assertDatabaseHas('pages', ['slug' => 'laravel']);
    }

    public function test_repetici_titols(): void
    {
        Page::create(['title' => 'Laravel', 'body' => 'X']);

        $this->post('/pages', ['title' => 'Laravel', 'body' => 'Y'])
            ->assertSessionHasErrors('title');
    }
}


