<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBlogControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_blog_management(): void
    {
        $this->get(route('admin.blogs.index'))->assertRedirectToRoute('login');
    }

    public function test_non_admin_cannot_manage_blogs(): void
    {
        config(['admin.username' => 'admin@example.com']);
        $user = User::factory()->create(['email' => 'user@example.com']);

        $this->actingAs($user)->get(route('admin.blogs.index'))->assertForbidden();
    }

    public function test_blog_list_shows_built_in_articles(): void
    {
        $this->signInAsAdmin();

        $this->get(route('admin.blogs.index'))
            ->assertOk()
            ->assertSee('Turn Any Wall Into a Big Screen for Less')
            ->assertSee(route('admin.blogs.edit', 'aurzen'), false);
    }

    public function test_admin_can_write_an_article_with_a_cover_image(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();

        $this->post(route('admin.blogs.store'), $this->payload([
            'image' => UploadedFile::fake()->image('cover.jpg', 1600, 667),
        ]))->assertRedirectToRoute('admin.blogs.index');

        $blog = Blog::query()->where('slug', 'test-store-deals')->firstOrFail();
        $this->assertSame(1600, $blog->image_width);
        $this->assertSame(667, $blog->image_height);
        Storage::disk('public')->assertExists(substr($blog->image, strlen('/storage/')));
        $this->assertSame([
            ['type' => 'h2', 'text' => 'About Test Store'],
            ['type' => 'p', 'text' => 'Test Store sells **useful** things.'],
            ['type' => 'list', 'bullet' => true, 'items' => ['First tip', 'Second tip']],
        ], $blog->blocks);

        $this->get(route('blogs.show', 'test-store-deals'))
            ->assertOk()
            ->assertSee('Test Store Deals Explained')
            ->assertSee('<strong>useful</strong>', false)
            ->assertSee('Second tip');

        $this->get(route('blogs.index', ['category' => 'Software']))->assertSee(route('blogs.show', 'test-store-deals'), false);
    }

    public function test_draft_articles_are_not_public(): void
    {
        $this->signInAsAdmin();

        $this->post(route('admin.blogs.store'), $this->payload(['is_published' => '0']))
            ->assertRedirectToRoute('admin.blogs.index');

        $this->get(route('blogs.show', 'test-store-deals'))->assertNotFound();
        $this->get(route('blogs.index'))->assertDontSee('Test Store Deals Explained');
    }

    public function test_slug_must_be_unique_and_cannot_take_a_built_in_article(): void
    {
        $this->signInAsAdmin();

        $this->post(route('admin.blogs.store'), $this->payload(['slug' => 'aurzen']))
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('blogs', 0);
    }

    public function test_editing_a_built_in_article_replaces_it_and_undo_restores_it(): void
    {
        $this->signInAsAdmin();

        $this->get(route('admin.blogs.edit', 'aurzen'))
            ->assertOk()
            ->assertSee('## About Aurzen', false);

        $this->put(route('admin.blogs.update', 'aurzen'), $this->payload([
            'slug' => 'something-else',
            'title' => 'Aurzen, Edited',
            'brand' => 'Aurzen',
        ]))->assertRedirectToRoute('admin.blogs.index');

        $blog = Blog::query()->where('slug', 'aurzen')->firstOrFail();
        $this->assertSame('/blogImages/aurzen.jpg', $blog->image);
        $this->get(route('blogs.show', 'aurzen'))->assertOk()->assertSee('Aurzen, Edited');

        $this->delete(route('admin.blogs.destroy', 'aurzen'))->assertRedirectToRoute('admin.blogs.index');

        $this->assertDatabaseCount('blogs', 0);
        $this->get(route('blogs.show', 'aurzen'))->assertOk()->assertSee('Turn Any Wall Into a Big Screen for Less');
    }

    public function test_admin_can_delete_an_article_and_its_uploaded_image(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $this->post(route('admin.blogs.store'), $this->payload([
            'image' => UploadedFile::fake()->image('cover.jpg', 800, 400),
        ]));
        $image = Blog::query()->firstOrFail()->image;

        $this->delete(route('admin.blogs.destroy', 'test-store-deals'))->assertRedirectToRoute('admin.blogs.index');

        $this->assertDatabaseCount('blogs', 0);
        Storage::disk('public')->assertMissing(substr($image, strlen('/storage/')));
        $this->get(route('blogs.show', 'test-store-deals'))->assertNotFound();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Test Store Deals Explained',
            'slug' => 'test-store-deals',
            'brand' => 'Test Store',
            'category' => 'Software',
            'excerpt' => 'Everything about Test Store deals.',
            'body' => "## About Test Store\n\nTest Store sells **useful**\nthings.\n\n- First tip\n- Second tip",
            'stats' => "Free | shipping\n30 days | returns",
            'is_published' => '1',
        ], $overrides);
    }

    private function signInAsAdmin(): User
    {
        config(['admin.username' => 'admin@example.com']);
        $admin = User::factory()->create(['email' => 'admin@example.com']);
        $this->actingAs($admin);

        return $admin;
    }
}
