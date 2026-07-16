<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Exception;

class NationalNewsController extends Controller
{
    /**
     * Fetch national news from Antara News RSS Feed, scrape full descriptions for top items, and return as JSON.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $refresh = $request->query('refresh') === 'true';

            // Return cached data if available and not requesting a refresh
            if (!$refresh) {
                $cachedData = Cache::get('national_news_feed');
                if ($cachedData) {
                    return response()->json([
                        'status' => 'success',
                        'data' => $cachedData
                    ]);
                }
            }

            // Fetch the RSS feed
            $response = Http::timeout(8)->get('https://www.antaranews.com/rss/top-news');

            if ($response->failed()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal mengambil data dari Antara News RSS.'
                ], 502);
            }

            $xmlContent = $response->body();
            
            // Suppress errors and load XML safely using SimpleXML
            $xml = @simplexml_load_string($xmlContent, 'SimpleXMLElement', LIBXML_NOCDATA);

            if (!$xml) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Format XML dari RSS feed tidak valid.'
                ], 422);
            }

            $items = [];
            $namespaces = $xml->getNamespaces(true);
            $dcNamespace = $namespaces['dc'] ?? 'http://purl.org/dc/elements/1.1/';
            
            $feedItems = $xml->channel->item;
            $maxArticlesToScrape = 6; // Scrape full description text for the top 6 articles
            $count = 0;

            foreach ($feedItems as $item) {
                $title = (string) $item->title;
                $link = (string) $item->link;
                $description = (string) $item->description;
                $pubDate = (string) $item->pubDate;
                
                // Get creator if exists in dc namespace, fallback to empty
                $creator = '';
                if (isset($namespaces['dc'])) {
                    $creator = (string) $item->children($namespaces['dc'])->creator;
                }
                
                if (empty($creator)) {
                    $creator = (string) $item->children($dcNamespace)->creator;
                }

                // Extract image URL from enclosure, media:content, or img tag
                $image = '';
                if (isset($item->enclosure) && isset($item->enclosure['url'])) {
                    $image = (string) $item->enclosure['url'];
                }

                if (empty($image) && isset($namespaces['media'])) {
                    $mediaContent = $item->children($namespaces['media'])->content;
                    if (isset($mediaContent) && isset($mediaContent->attributes()->url)) {
                        $image = (string) $mediaContent->attributes()->url;
                    }
                }

                if (empty($image)) {
                    preg_match('/<img[^>]+src="([^">]+)"/', $description, $matches);
                    if (!empty($matches[1])) {
                        $image = $matches[1];
                    }
                }

                // Clean the feed description (brief summary)
                $cleanFeedDesc = html_entity_decode(strip_tags($description));
                $cleanFeedDesc = trim(preg_replace('/\s+/', ' ', $cleanFeedDesc));

                $fullContent = '';

                // Dynamically fetch and scrape the full text description of the article for the top items
                if ($count < $maxArticlesToScrape) {
                    try {
                        // Using a tight timeout to prevent slow response times
                        $articleResponse = Http::timeout(2)->get($link);
                        if ($articleResponse->successful()) {
                            $html = $articleResponse->body();
                            
                            // Match the main article content container
                            if (preg_match('/<div[^>]+class=["\']wrap__article-detail-content post-content["\'][^>]*>(.*?)<\/div>/is', $html, $matches)) {
                                $contentHtml = $matches[1];
                                
                                // Remove scripts and styles
                                $contentHtml = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $contentHtml);
                                $contentHtml = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $contentHtml);
                                
                                // Strip tags and normalize white spaces
                                $scrapedText = html_entity_decode(strip_tags($contentHtml));
                                $scrapedText = trim(preg_replace('/\s+/', ' ', $scrapedText));
                                
                                // Remove adsense placeholders
                                $scrapedText = preg_replace('/\(adsbygoogle.*?\);/', '', $scrapedText);
                                
                                // Remove 'Baca juga:' list links that might be scraped
                                $scrapedText = preg_replace('/Baca juga:\s*\[.*?\]/is', '', $scrapedText);
                                
                                if (!empty($scrapedText)) {
                                    $fullContent = $scrapedText;
                                }
                            }
                        }
                    } catch (Exception $e) {
                        Log::warning("Gagal men-scrape full content untuk artikel: $link. Error: " . $e->getMessage());
                    }
                }

                // Use the scraped long description if available; fallback to feed description
                $finalDescription = !empty($fullContent) ? $fullContent : $cleanFeedDesc;
                
                // Truncate description for the card summary display (180 characters)
                $summary = mb_strlen($finalDescription) > 180 
                    ? mb_substr($finalDescription, 0, 180) . '...' 
                    : $finalDescription;

                $items[] = [
                    'title' => trim($title),
                    'link' => trim($link),
                    'description' => $finalDescription, // Contains the full scraped article content!
                    'summary' => $summary,
                    'pubDate' => trim($pubDate),
                    'creator' => trim($creator) ?: 'Antara News',
                    'image' => $image ?: null
                ];

                $count++;
            }

            // Cache the results for 15 minutes
            Cache::put('national_news_feed', $items, now()->addMinutes(15));

            return response()->json([
                'status' => 'success',
                'data' => $items
            ]);

        } catch (Exception $e) {
            Log::error('National News Fetch/Scrape Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan internal server: ' . $e->getMessage()
            ], 500);
        }
    }
}
