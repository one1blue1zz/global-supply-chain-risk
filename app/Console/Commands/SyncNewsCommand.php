<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\NewsCache;
use App\Models\Country;
use App\Services\NewsService;
use Carbon\Carbon;

class SyncNewsCommand extends Command
{
    protected $signature = 'news:sync';
    protected $description = 'Sync news from GNews API';

    public function handle(NewsService $newsService)
    {
        $this->info('Syncing news...');

        // Ambil berita dari berbagai kategori
        $categories = [
            'logistics' => 'logistics shipping supply chain',
            'economy' => 'economy trade business finance',
            'trade' => 'trade import export tariffs',
            'technology' => 'technology supply chain digital',
        ];

        $allNews = [];

        foreach ($categories as $category => $query) {
            $this->info("Fetching {$category} news...");
            $articles = $newsService->getNews($query, null, 10);

            foreach ($articles as $article) {
                // Parse publishedAt dari GNews API
                $publishedAt = null;

                if (isset($article['publishedAt'])) {
                    try {
                        $publishedAt = Carbon::parse($article['publishedAt']);
                    } catch (\Exception $e) {
                        // Jika parsing gagal, gunakan now() - random days
                        $publishedAt = Carbon::now()->subDays(rand(1, 14));
                    }
                } else {
                    // Jika tidak ada publishedAt, buat random
                    $publishedAt = Carbon::now()->subDays(rand(1, 14));
                }

                // Cari country_id berdasarkan source atau content
                $countryId = null;
                $countryCode = $this->detectCountryCode($article['title'] ?? '', $article['description'] ?? '');
                if ($countryCode) {
                    $country = Country::where('code', $countryCode)->first();
                    if ($country) {
                        $countryId = $country->id;
                    }
                }

                // Simpan dengan published_at yang benar
                NewsCache::updateOrCreate(
                    ['url' => $article['url'] ?? $article['title']],
                    [
                        'title' => $article['title'] ?? 'No title',
                        'description' => $article['description'] ?? null,
                        'content' => $article['content'] ?? null,
                        'url' => $article['url'] ?? null,
                        'source' => $article['source']['name'] ?? ($article['source'] ?? 'Unknown'),
                        'image_url' => $article['image'] ?? ($article['imageUrl'] ?? null),
                        'category' => $category,
                        'country_id' => $countryId,
                        'sentiment_data' => null,
                        'sentiment_result' => $this->detectSentiment($article['title'] ?? '', $article['description'] ?? ''),
                        'published_at' => $publishedAt,
                    ]
                );
            }
        }

        $this->info('News synced successfully!');
        return 0;
    }

    protected function detectCountryCode(string $title, string $description)
    {
        $countryMap = [
            'US' => ['United States', 'America', 'US', 'USA', 'Washington'],
            'ID' => ['Indonesia', 'Jakarta', 'Indonesian'],
            'CN' => ['China', 'Beijing', 'Chinese'],
            'DE' => ['Germany', 'Berlin', 'German'],
            'GB' => ['United Kingdom', 'UK', 'London', 'British', 'England'],
            'AU' => ['Australia', 'Sydney', 'Melbourne'],
            'JP' => ['Japan', 'Tokyo', 'Japanese'],
            'BR' => ['Brazil', 'Brasilia', 'Sao Paulo'],
            'IN' => ['India', 'New Delhi', 'Mumbai'],
            'SG' => ['Singapore', 'Singaporean'],
        ];

        $text = $title . ' ' . $description;
        $text = strtolower($text);

        foreach ($countryMap as $code => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($text, strtolower($keyword)) !== false) {
                    return $code;
                }
            }
        }

        return null;
    }

    protected function detectSentiment(string $title, string $description)
    {
        $text = $title . ' ' . $description;
        $text = strtolower($text);

        $positive = ['good', 'great', 'growth', 'increase', 'success', 'positive', 'boost', 'rise', 'gain', 'surge'];
        $negative = ['bad', 'crisis', 'decline', 'drop', 'failure', 'negative', 'risk', 'fall', 'loss', 'slump'];

        $posCount = 0;
        $negCount = 0;

        foreach ($positive as $word) {
            if (strpos($text, $word) !== false) $posCount++;
        }

        foreach ($negative as $word) {
            if (strpos($text, $word) !== false) $negCount++;
        }

        if ($posCount > $negCount) return 'Positive';
        if ($negCount > $posCount) return 'Negative';
        return 'Neutral';
    }
}
