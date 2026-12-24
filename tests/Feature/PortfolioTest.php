<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_home_and_every_project_page_load(): void
    {
        $this->get('/')->assertOk()->assertSee(config('portfolio.first_name'));

        foreach (config('portfolio.projects') as $project) {
            $this->get('/work/'.$project['slug'])->assertOk()->assertSee($project['title']);
        }

        $this->get('/work/does-not-exist')->assertNotFound();
    }

    public function test_contact_section_links_to_email_whatsapp_and_socials(): void
    {
        $this->get('/')
            ->assertSee('mailto:'.config('portfolio.contact.email'), false)
            ->assertSee('https://wa.me/923265874740', false)
            ->assertSee('aria-label="Instagram"', false)
            ->assertSee('aria-label="Facebook"', false);
    }

    public function test_unset_links_are_hidden_in_production(): void
    {
        config(['portfolio.socials.2.url' => null]);
        $this->get('/')->assertSee('Link not set');
        $this->app['env'] = 'production';
        $this->get('/')->assertDontSee('Link not set');
    }

    public function test_every_image_and_video_in_the_config_exists(): void
    {
        $media = collect([config('portfolio.photo'), config('portfolio.photo_influencer'), config('portfolio.hero_photo')])
            ->merge(collect(config('portfolio.projects'))->pluck('image'))
            ->merge(collect(config('portfolio.posts'))->flatMap(fn ($post) => [$post['image'] ?? null, $post['video'] ?? null]))
            ->filter();

        foreach ($media as $path) {
            $this->assertFileExists(public_path($path));
        }
    }
}
