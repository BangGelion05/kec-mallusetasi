<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Complaint;
use App\Models\Faq;
use App\Models\LetterRequest;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Data ringkasan operasional untuk seluruh item sidebar Admin Dashboard
        View::composer('layouts.admin', function ($view) {
            try {
                $profile = Profile::first();
                $slidesCount = 3;
                if ($profile && isset($profile->hero_slides_data)) {
                    $slidesCount = count($profile->hero_slides_data);
                }

                $pendingLetters = LetterRequest::where('status', 'pending')->count();
                $totalLetters = LetterRequest::count();
                $unreadComplaints = Complaint::where('status', 'unread')->count();
                $totalComplaints = Complaint::count();
                $totalCitizens = User::where('role', 'masyarakat')->count();
                $totalNews = Post::count();
                $totalFaqs = Faq::count();
                $todayLogs = ActivityLog::whereDate('created_at', today())->count();
                $totalLogs = ActivityLog::count();
                $villagesCount = Village::count();

                $summary = [
                    'pending_letters' => $pendingLetters,
                    'total_letters' => $totalLetters,
                    'unread_complaints' => $unreadComplaints,
                    'total_complaints' => $totalComplaints,
                    'total_citizens' => $totalCitizens,
                    'total_news' => $totalNews,
                    'total_faqs' => $totalFaqs,
                    'today_logs' => $todayLogs,
                    'total_logs' => $totalLogs,
                    'slides_count' => $slidesCount,
                    'villages_count' => $villagesCount > 0 ? $villagesCount : 8,
                    'tte_active' => true,
                ];
            } catch (\Throwable $e) {
                $summary = [
                    'pending_letters' => 0,
                    'total_letters' => 0,
                    'unread_complaints' => 0,
                    'total_complaints' => 0,
                    'total_citizens' => 0,
                    'total_news' => 0,
                    'total_faqs' => 0,
                    'today_logs' => 0,
                    'total_logs' => 0,
                    'slides_count' => 3,
                    'villages_count' => 8,
                    'tte_active' => true,
                ];
            }

            $view->with('sidebarSummary', $summary);
        });

        // Bagikan data identitas profil ke seluruh halaman publik
        View::composer('layouts.public', function ($view) {
            try {
                $profile = Profile::first() ?? new Profile();
            } catch (\Throwable $e) {
                $profile = new Profile();
            }
            $view->with('sharedProfile', $profile);
        });
    }
}
