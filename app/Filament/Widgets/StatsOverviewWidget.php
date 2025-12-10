<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use App\Models\Subscription;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected function getStats(): array
    {
        $totalMembers = Member::count();
        $activeMembers = Member::active()->count();
        $expiringSoon = Member::expiringSoon()->count();
        $expiredMemberships = Member::expired()->count();
        
        $monthlyRevenue = Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');
        $totalRevenue = Payment::sum('amount');

        return [
            Stat::make('إجمالي الأعضاء', $totalMembers)
                ->description('جميع الأعضاء المسجلين')
                ->descriptionIcon('heroicon-o-users')
                ->color('primary'),
                
            Stat::make('الأعضاء النشطين', $activeMembers)
                ->description('الأعضاء ذوي الاشتراكات النشطة')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
                
            // Stat::make('اشتراكات تنتهي قريباً', $expiringSoon)
            //     ->description('خلال 7 أيام')
            //     ->descriptionIcon('heroicon-o-exclamation-triangle')
            //     ->color('warning'),
                
            Stat::make('اشتراكات منتهية', $expiredMemberships)
                ->description('اشتراكات انتهت')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
                
            Stat::make('إيرادات هذا الشهر', 'ج.م ' . number_format($monthlyRevenue, 2))
                ->description('إجمالي الإيرادات: ج.م ' . number_format($totalRevenue, 2))
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('success'),
        ];
    }
}
