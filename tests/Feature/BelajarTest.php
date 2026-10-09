<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BelajarTest extends TestCase
{
    use RefreshDatabase;

    public static function topics(): array
    {
        $topics = (require __DIR__.'/../../config/belajar.php')['topics'];

        return collect(array_keys($topics))->mapWithKeys(fn ($slug) => [$slug => [$slug]])->all();
    }

    public function test_page_renders_with_belajar_menu_active_and_all_tabs(): void
    {
        $html = $this->get('/belajar')
            ->assertOk()
            ->assertSee('<title>Belajar · Laboratorium Information Retrieval</title>', false)
            ->assertSee('<meta name="description" content="'.e(config('belajar.meta.description')).'">', false)
            ->assertSee('Belajar Teknik Pengumpulan Data')
            ->assertSee('role="tablist"', false)
            ->getContent();

        $header = substr($html, strpos($html, '<header'), strpos($html, '</header>') - strpos($html, '<header'));
        preg_match_all('/aria-current="page"[^>]*>\s*([^<]+?)\s*</', $header, $matches);
        $this->assertSame(['Belajar', 'Belajar'], $matches[1]);

        foreach (['web-scraping' => 'Web Scraping', 'web-crawling' => 'Web Crawling', 'api' => 'API', 'data-ingestion' => 'Data Ingestion'] as $slug => $label) {
            $this->assertStringContainsString('id="'.$slug.'"', $html, "Anchor #{$slug} untuk tautan footer");
            $this->assertStringContainsString('id="tab-'.$slug.'"', $html);
            $this->assertStringContainsString('id="panel-'.$slug.'"', $html);
            $this->assertStringContainsString('aria-controls="panel-'.$slug.'"', $html);
            $this->assertStringContainsString($label, $html);
        }
    }

    public function test_footer_links_open_the_matching_tab_hash(): void
    {
        $this->get('/')
            ->assertSee('href="'.route('belajar').'#web-scraping"', false)
            ->assertSee('href="'.route('belajar').'#web-crawling"', false)
            ->assertSee('href="'.route('belajar').'#api"', false)
            ->assertSee('href="'.route('belajar').'#data-ingestion"', false);
    }

    #[DataProvider('topics')]
    public function test_topic_config_structure_is_valid(string $slug): void
    {
        $topic = config("belajar.topics.{$slug}");

        $this->assertNotEmpty($topic['label']);
        $this->assertNotEmpty($topic['video']['title']);
        $this->assertNotEmpty($topic['video']['description']);
        $this->assertArrayHasKey('mp4', $topic['video']);
        $this->assertArrayHasKey('youtube', $topic['video']);

        // Quiz dan kode boleh null (topik video saja); kalau ada, strukturnya harus lengkap.
        if ($topic['quiz'] === null) {
            $this->assertNull($topic['code'], "{$slug}: topik tanpa quiz juga tanpa kode");

            return;
        }

        $this->assertCount(3, $topic['quiz'], "{$slug}: harus tepat 3 soal");
        foreach ($topic['quiz'] as $i => $question) {
            $this->assertNotEmpty($question['question'], "{$slug} soal {$i}");
            $this->assertCount(3, $question['options'], "{$slug} soal {$i}: harus 3 pilihan");
            $this->assertIsInt($question['answer']);
            $this->assertArrayHasKey($question['answer'], $question['options'], "{$slug} soal {$i}: indeks jawaban tidak valid");
            $this->assertNotEmpty($question['explanation'], "{$slug} soal {$i}: penjelasan kosong");
        }

        $this->assertMatchesRegularExpression('/^\w+\.py$/', $topic['code']['filename']);
        $this->assertNotSame('', trim($topic['code']['source']));
    }

    #[DataProvider('topics')]
    public function test_sample_code_does_not_access_the_internet(string $slug): void
    {
        $source = config("belajar.topics.{$slug}.code.source") ?? '';

        foreach (['requests', 'urllib', 'pyfetch', 'http.client', 'socket'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $source, "{$slug}: kode contoh memakai {$forbidden}");
        }
    }

    public function test_video_placeholder_shown_when_source_is_null(): void
    {
        foreach (array_keys(config('belajar.topics')) as $slug) {
            config(["belajar.topics.{$slug}.video.mp4" => null, "belajar.topics.{$slug}.video.youtube" => null]);
        }

        $html = $this->get('/belajar')->getContent();

        $this->assertSame(count(config('belajar.topics')), substr_count($html, 'Video segera hadir'));
        $this->assertStringNotContainsString('<video', $html);
        $this->assertStringNotContainsString('youtube-nocookie', $html);
    }

    public function test_mp4_and_youtube_sources_render_players(): void
    {
        config([
            'belajar.topics.web-scraping.video.mp4' => 'videos/web-scraping.mp4',
            'belajar.topics.api.video.mp4' => null,
            'belajar.topics.api.video.youtube' => 'abc123XYZ_-',
        ]);

        $html = $this->get('/belajar')->getContent();

        $this->assertStringContainsString('<video controls preload="none"', $html);
        $this->assertStringContainsString(asset('videos/web-scraping.mp4'), $html);
        // iframe YouTube hanya disiapkan di <template>, baru dipasang setelah tombol play diklik.
        $this->assertMatchesRegularExpression('/<template x-if="playing">\s*<iframe src="https:\/\/www\.youtube-nocookie\.com\/embed\/abc123XYZ_-/', $html);
        $withoutVideo = array_filter(config('belajar.topics'), fn ($topic) => ! $topic['video']['mp4'] && ! $topic['video']['youtube']);
        $this->assertSame(count($withoutVideo), substr_count($html, 'Video segera hadir'));
    }

    public function test_sample_code_and_quiz_are_passed_to_the_page(): void
    {
        $response = $this->get('/belajar');

        foreach (array_filter(config('belajar.topics'), fn ($topic) => $topic['code']) as $slug => $topic) {
            $response->assertSee($topic['code']['filename'])
                ->assertSee('id="editor-'.$slug.'"', false);
        }

        // Kode awal juga ada di textarea (tetap terlihat tanpa JavaScript).
        $response->assertSee('from bs4 import BeautifulSoup');
    }

    public function test_thumbnail_files_exist(): void
    {
        foreach (config('belajar.topics') as $topic) {
            if ($topic['video']['thumbnail']) {
                $this->assertFileExists(public_path($topic['video']['thumbnail']));
            }
        }
    }

    public function test_video_only_topic_has_no_quiz_or_editor(): void
    {
        $html = $this->get('/belajar')->assertOk()->getContent();
        $panel = substr($html, strpos($html, 'id="panel-data-ingestion"'));
        $panel = substr($panel, 0, strpos($panel, '</section>'));

        $this->assertStringContainsString(config('belajar.topics.data-ingestion.video.title'), $panel);
        $this->assertStringNotContainsString('Latihan Singkat', $panel);
        $this->assertStringNotContainsString('id="quiz-data-ingestion"', $panel);
        $this->assertStringNotContainsString('id="editor-data-ingestion"', $panel);
    }

    public function test_dashboard_is_shown_under_every_topic(): void
    {
        $dashboard = config('belajar.dashboard');
        $html = $this->get('/belajar')->assertOk()->getContent();

        $this->assertSame(count(config('belajar.topics')), substr_count($html, e($dashboard['title'])));
        $this->assertStringContainsString('src="'.asset($dashboard['image']).'"', $html);
        $this->assertFileExists(public_path($dashboard['image']));
        foreach ($dashboard['description'] as $paragraph) {
            $this->assertStringContainsString(e($paragraph), $html);
        }

        // Di topik dengan kode, dashboard berada setelah panel Output.
        $panel = substr($html, strpos($html, 'id="panel-web-scraping"'));
        $this->assertGreaterThan(strpos($panel, 'role="log"'), strpos($panel, e($dashboard['title'])));
    }

    public function test_every_editor_has_a_copy_button(): void
    {
        $html = $this->get('/belajar')->assertOk()->getContent();
        $withCode = array_keys(array_filter(config('belajar.topics'), fn ($topic) => $topic['code']));

        $this->assertSame(count($withCode), substr_count($html, 'aria-label="Salin kode"'));
        foreach ($withCode as $slug) {
            $this->assertStringContainsString("@click=\"copy('{$slug}')\"", $html);
        }
    }

    #[DataProvider('topics')]
    public function test_mp4_video_files_exist_and_are_faststart(string $slug): void
    {
        $video = config("belajar.topics.{$slug}.video");
        if (! $video['mp4']) {
            $this->markTestSkipped("{$slug}: belum ada video MP4");
        }

        $this->assertFileExists(public_path($video['mp4']));

        // Indeks MP4 (moov) harus di depan data (mdat) supaya video bisa mulai diputar sebelum terunduh penuh.
        $head = file_get_contents(public_path($video['mp4']), false, null, 0, 4096);
        $moov = strpos($head, 'moov');
        $this->assertNotFalse($moov, "{$slug}: MP4 belum faststart, box moov tidak ada di awal file");
        $this->assertLessThan(strpos($head, 'mdat') ?: PHP_INT_MAX, $moov);

        $this->get('/belajar')->assertSee('<source src="'.asset($video['mp4']).'" type="video/mp4">', false)
            ->assertSee('poster="'.asset($video['thumbnail']).'"', false);
    }

    public function test_quiz_and_editor_explain_what_to_do(): void
    {
        $html = $this->get('/belajar')->assertOk()->getContent();

        foreach (array_filter(config('belajar.topics'), fn ($topic) => $topic['code']) as $slug => $topic) {
            $panel = substr($html, strpos($html, 'id="panel-'.$slug.'"'));
            $panel = substr($panel, 0, strpos($panel, '</section>'));

            $this->assertNotEmpty($topic['quiz_intro'], "{$slug}: ringkasan materi quiz kosong");
            $this->assertStringContainsString(e($topic['quiz_intro']), $panel);

            // Judul & petunjuk tampil sebelum editor.
            foreach (['tagline', 'intro'] as $key) {
                $this->assertNotEmpty($topic['code'][$key], "{$slug}: code.{$key} kosong");
                $this->assertLessThan(strpos($panel, 'data-editor'), strpos($panel, e($topic['code'][$key])), "{$slug}: code.{$key} harus di atas editor");
            }
        }
    }
}
