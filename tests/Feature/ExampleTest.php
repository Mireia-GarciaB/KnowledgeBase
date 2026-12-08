<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_redirects_to_the_page_listing(): void
    {
        $this->followingRedirects()
            ->get('/')
            ->assertOk()
            ->assertSee('Wiki')
            ->assertSee('Totes les pàgines')
            ->assertSee('No hi ha cap pàgina.');
    }

    public function test_a_page_can_load_and_create_revisions(): void
    {
        $now = now();
        $pageId = DB::table('pages')->insertGetId([
            'title' => 'Revision test',
            'slug' => 'revision-test',
            'body' => 'Current content',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $page = Page::findOrFail($pageId);
        $revision = $page->revisions()->create(['body' => 'Original content']);

        $this->assertSame('Original content', $revision->body);
        $this->assertCount(1, $page->fresh()->revisions);

        $this->get(route('pages.show', $page))
            ->assertOk()
            ->assertSee('Revision test')
            ->assertSee('Historial');
    }
}
