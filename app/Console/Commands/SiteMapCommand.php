<?php

namespace App\Console\Commands;

use App\Models\Setting;
use Illuminate\Console\Command;
use Psr\Http\Message\UriInterface;
use Spatie\Sitemap\SitemapGenerator;
class SiteMapCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate sitemap to all route to seo ';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        SitemapGenerator::create('https://mastersrs.com.au/')
            ->writeToFile(storage_path('app/public/services/file/sitemap.xml'));
        /* $setting = Setting::first();
        $url = 'http://restumping.test';
        $filePath = storage_path('app/public/services/file/sitemap.xml');
        $generator = SitemapGenerator::create($url);
        if ($setting->cron_time == 1) {
            $generator->writeToFile($filePath);
            $this->setChangeFrequency($url, 'hourly');
        } elseif ($setting->cron_time == 2) {
            $generator->writeToFile($filePath);
            $this->setChangeFrequency($url, 'daily');
        } elseif ($setting->cron_time == 3) {
            $generator->writeToFile($filePath);
            $this->setChangeFrequency($url, 'weekly');
        } elseif ($setting->cron_time == 4) {
            $generator->writeToFile($filePath);
            $this->setChangeFrequency($url, 'monthly');
        }*/
    }

        /* protected function setChangeFrequency(string $url, string $changeFreq): void
    {
        $sitemap = Sitemap::create();
        $sitemap->add($url, null, 0.8, $changeFreq);
        $sitemap->writeToFile(storage_path('app/public/services/file/sitemap.xml'));
    }*/
}
