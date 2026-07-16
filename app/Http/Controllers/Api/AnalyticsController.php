<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;

class AnalyticsController extends Controller
{
    /**
     * Get analytics for the authenticated Author/Jurnalis.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function authorAnalytics(Request $request)
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthenticated.'
                ], 419);
            }

            // Security check - role check
            if (!$user->hasRole('Author') && !$user->hasRole('Jurnalis')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized. Hanya Author atau Jurnalis yang memiliki akses ke halaman ini.'
                ], 403);
            }

            // 1. Total articles written by this user
            $totalArticles = Article::where('user_id', $user->id)->count();

            // 2. Total draft articles written by this user
            $totalDrafts = Article::where('user_id', $user->id)->where('status', 'draft')->count();

            // 3. Total views for all articles of this user
            $totalViews = (int) Article::where('user_id', $user->id)->sum('views_count');

            // 4. Total likes for all articles of this user
            $totalLikes = (int) Article::where('user_id', $user->id)->sum('likes_count');

            // 5. Monthly views trend (last 12 months)
            $trendData = Article::where('user_id', $user->id)
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_raw, SUM(views_count) as views")
                ->groupBy('month_raw')
                ->orderBy('month_raw', 'asc')
                ->get()
                ->map(function ($item) {
                    $parts = explode('-', $item->month_raw);
                    $year = $parts[0];
                    $monthNum = $parts[1] ?? '01';
                    
                    $months = [
                        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
                        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Ags',
                        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
                    ];
                    
                    $monthName = $months[$monthNum] ?? 'Jan';
                    
                    return [
                        'month' => "$monthName $year",
                        'views' => (int) $item->views
                    ];
                });

            return response()->json([
                'status' => 'success',
                'data' => [
                    'summary' => [
                        'total_articles' => $totalArticles,
                        'total_drafts' => $totalDrafts,
                        'total_views' => $totalViews,
                        'total_likes' => $totalLikes,
                    ],
                    'trend' => $trendData
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get global analytics for the Admin dashboard.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function adminAnalytics(Request $request)
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthenticated.'
                ], 419);
            }

            // Security check - role check
            if (!$user->hasRole('Admin')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized. Hanya Admin yang memiliki akses ke halaman ini.'
                ], 403);
            }

            // 1. Accumulation of views and likes
            $totalViews = (int) Article::sum('views_count');
            $totalLikes = (int) Article::sum('likes_count');

            // 2. Total articles and users
            $totalArticles = Article::count();
            $totalUsers = User::count();

            // 3. Category comparison (performance of category based on views and article counts)
            $categoryBreakdown = Category::withCount('articles')
                ->get()
                ->map(function ($category) {
                    $views = (int) Article::where('category_id', $category->id)->sum('views_count');
                    return [
                        'name' => $category->name,
                        'article_count' => $category->articles_count,
                        'views' => $views
                    ];
                });

            // 4. Global views trend per month
            $globalTrend = Article::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_raw, SUM(views_count) as views")
                ->groupBy('month_raw')
                ->orderBy('month_raw', 'asc')
                ->get()
                ->map(function ($item) {
                    $parts = explode('-', $item->month_raw);
                    $year = $parts[0];
                    $monthNum = $parts[1] ?? '01';
                    
                    $months = [
                        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
                        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Ags',
                        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
                    ];
                    
                    $monthName = $months[$monthNum] ?? 'Jan';
                    
                    return [
                        'month' => "$monthName $year",
                        'views' => (int) $item->views
                    ];
                });

            return response()->json([
                'status' => 'success',
                'data' => [
                    'summary' => [
                        'total_views' => $totalViews,
                        'total_likes' => $totalLikes,
                        'total_users' => $totalUsers,
                        'total_articles' => $totalArticles
                    ],
                    'categories' => $categoryBreakdown,
                    'trend' => $globalTrend
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }
}
