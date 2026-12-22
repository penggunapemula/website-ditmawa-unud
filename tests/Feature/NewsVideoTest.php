<?php

namespace Tests\Feature;

use App\Support\VideoEmbed;
use Tests\TestCase;

class NewsVideoTest extends TestCase
{
    public function test_only_youtube_and_vimeo_links_are_embedded(): void
    {
        $this->assertSame('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', VideoEmbed::url('https://youtu.be/dQw4w9WgXcQ'));
        $this->assertSame('https://player.vimeo.com/video/123', VideoEmbed::url('https://vimeo.com/123'));
        $this->assertNull(VideoEmbed::url('https://evil.test/watch?v=dQw4w9WgXcQ'));
        $this->assertNull(VideoEmbed::url('<iframe src="https://youtu.be/dQw4w9WgXcQ">'));
    }
}
