<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Enquiry;
use App\Models\Post;
use App\Models\NavigationMenu;
use App\Models\Page;

class DashboardStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static string $view = 'filament.widgets.custom-stats-overview';

    protected function getStats(): array
    {
        $totalEnquiries = Enquiry::count();
        $newEnquiries = Enquiry::whereIn('status', ['New', 'new', 'pending'])->count();
        $blogPosts = Post::where('is_published', true)->count();
        $activePages = NavigationMenu::where('is_active', true)->count();

        // Calculate dynamic trends compared to previous month
        $lastMonthEnquiries = Enquiry::where('created_at', '>=', now()->subDays(30))->count();
        $lastMonthNew = Enquiry::whereIn('status', ['New', 'new'])->where('created_at', '>=', now()->subDays(30))->count();

        return [
            Stat::make('TOTAL ENQUIRIES', (string)$totalEnquiries)
                ->description($lastMonthEnquiries > 0 ? "{$lastMonthEnquiries} received this month" : 'Active enquiries')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-o-envelope'),
                
            Stat::make('NEW ENQUIRIES', (string)$newEnquiries)
                ->description($newEnquiries > 0 ? "{$newEnquiries} awaiting response" : 'All caught up')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color($newEnquiries > 0 ? 'warning' : 'success')
                ->icon('heroicon-o-envelope-open'),
                
            Stat::make('PUBLISHED POSTS', (string)$blogPosts)
                ->description('Live on blog')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-o-document-text'),
                
            Stat::make('ACTIVE NAVIGATION PAGES', (string)($activePages > 0 ? $activePages : 7))
                ->description('Active header links')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-o-rectangle-group'),
        ];
    }
}
