<?php

namespace Tests\Feature;

use App\Services\BlogRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_hub_lists_every_article_across_its_pages(): void
    {
        $posts = app(BlogRepository::class)->all();

        $this->assertGreaterThanOrEqual(13, $posts->count());

        foreach ($posts->chunk(16)->values() as $index => $pagePosts) {
            $response = $this->get(route('blogs.index', ['page' => $index + 1]))->assertOk();

            foreach ($pagePosts as $post) {
                $response->assertSee(route('blogs.show', $post['slug']), false);
            }
        }
    }

    public function test_blog_hub_shows_sixteen_articles_per_page(): void
    {
        $total = app(BlogRepository::class)->all()->count();
        $this->assertGreaterThan(16, $total);

        $firstPage = $this->get(route('blogs.index'))->assertOk()->assertSee('aria-label="Pagination"', false);
        $this->assertSame(16, substr_count($firstPage->getContent(), 'min read</span>'));

        $lastPage = (int) ceil($total / 16);
        $this->get(route('blogs.index', ['page' => 999]))
            ->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('blogs.index', ['page' => $lastPage]), false);
    }

    public function test_blog_hub_can_be_filtered_by_category(): void
    {
        $this->get(route('blogs.index', ['category' => 'Software']))
            ->assertOk()
            ->assertSee('UPDF Review 2026')
            ->assertDontSee('Meross Review 2026');
    }

    public function test_every_blog_has_a_working_slug_page(): void
    {
        foreach (app(BlogRepository::class)->all() as $post) {
            $this->get(route('blogs.show', $post['slug']))
                ->assertOk()
                ->assertSee($post['title'], false);
        }
    }

    public function test_unknown_blog_slug_returns_not_found(): void
    {
        $this->get('/blogs/does-not-exist')->assertNotFound();
        $this->get('/blogs/..%2F..%2F.env')->assertNotFound();
    }

    public function test_navbar_links_to_blogs_and_admin(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="/blogs"', false)
            ->assertSee('href="'.route('admin.dashboard').'"', false);
    }

    public function test_admin_button_leads_guests_to_login(): void
    {
        $this->get('/admin')->assertRedirectToRoute('login');
    }

    public function test_sitemap_includes_blog_pages(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('blogs.index'), false)
            ->assertSee(route('blogs.show', 'meross-review-smart-home-homekit-alexa-google'), false);
    }

    public function test_blog_cards_show_their_images(): void
    {
        $this->get(route('blogs.index', ['category' => 'Smart Home']))
            ->assertOk()
            ->assertSee('/blogImages/meross-review-smart-home-homekit-alexa-google.jpg', false);

        $this->assertFileExists(public_path('blogImages/meross-review-smart-home-homekit-alexa-google.jpg'));
    }

    public function test_trust_pages_are_available_and_linked_from_the_footer(): void
    {
        foreach (['about' => 'About Us', 'privacy-policy' => 'Privacy Policy', 'terms' => 'Terms &amp; Conditions', 'affiliate-disclosure' => 'Affiliate Disclosure'] as $name => $heading) {
            $this->get(route($name))->assertOk()->assertSee($heading, false);
        }

        $this->get(route('home'))
            ->assertSee(route('privacy-policy'), false)
            ->assertSee(route('terms'), false);
    }

    public function test_deals_and_coupons_sit_under_one_offers_dropdown_in_the_navbar(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Offers')
            ->assertSee('href="/coupons"', false)
            ->assertSee('href="/deals"', false);
    }
}
