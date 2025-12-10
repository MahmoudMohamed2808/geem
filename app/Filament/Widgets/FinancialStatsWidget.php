<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class FinancialStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // الإيرادات اليومية
        $todayRevenue = Payment::whereDate('payment_date', today())
            ->sum('amount');

        // الإيرادات الشهرية (الشهر الحالي)
        $monthlyRevenue = Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        // الإيرادات السنوية (السنة الحالية)
        $yearlyRevenue = Payment::whereYear('payment_date', now()->year)
            ->sum('amount');

        // إيرادات الشهر الماضي للمقارنة
        $lastMonthRevenue = Payment::whereMonth('payment_date', now()->subMonth()->month)
            ->whereYear('payment_date', now()->subMonth()->year)
            ->sum('amount');

        // حساب نسبة التغيير الشهري
        $monthlyChange = 0;
        if ($lastMonthRevenue > 0) {
            $monthlyChange = (($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100;
        }

        // إيرادات الأمس للمقارنة
        $yesterdayRevenue = Payment::whereDate('payment_date', today()->subDay())
            ->sum('amount');

        // حساب نسبة التغيير اليومي
        $dailyChange = 0;
        if ($yesterdayRevenue > 0) {
            $dailyChange = (($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100;
        }

        // متوسط الإيرادات اليومية هذا الشهر
        $daysInMonth = now()->day;
        $averageDailyRevenue = $daysInMonth > 0 ? $monthlyRevenue / $daysInMonth : 0;

        return [
            Stat::make('الإيرادات اليومية', 'ج.م ' . number_format($todayRevenue, 2))
                ->description($yesterdayRevenue > 0 
                    ? 'الأمس: ج.م ' . number_format($yesterdayRevenue, 2)
                    : 'لا توجد إيرادات بالأمس')
                ->descriptionIcon($dailyChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down')
                ->color($dailyChange >= 0 ? 'success' : 'danger')
                ->chart($this->getDailyChart()),

            Stat::make('الإيرادات الشهرية', 'ج.م ' . number_format($monthlyRevenue, 2))
                ->description(
                    $monthlyChange > 0 
                        ? '+' . number_format($monthlyChange, 1) . '% عن الشهر الماضي'
                        : ($monthlyChange < 0 
                            ? number_format($monthlyChange, 1) . '% عن الشهر الماضي'
                            : 'نفس إيرادات الشهر الماضي')
                )
                ->descriptionIcon($monthlyChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down')
                ->color($monthlyChange >= 0 ? 'success' : 'danger')
                ->chart($this->getMonthlyChart()),

            Stat::make('الإيرادات السنوية', 'ج.م ' . number_format($yearlyRevenue, 2))
                ->description('متوسط يومي: ج.م ' . number_format($averageDailyRevenue, 2))
                ->descriptionIcon('heroicon-o-calendar')
                ->color('info')
                ->chart($this->getYearlyChart()),
        ];
    }

    /**
     * رسم بياني للإيرادات اليومية (آخر 7 أيام)
     */
    protected function getDailyChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $revenue = Payment::whereDate('payment_date', $date)->sum('amount');
            $data[] = (float) $revenue;
        }
        return $data;
    }

    /**
     * رسم بياني للإيرادات الشهرية (آخر 7 أيام من الشهر الحالي)
     */
    protected function getMonthlyChart(): array
    {
        $data = [];
        $startDay = max(1, now()->day - 6);
        
        for ($day = $startDay; $day <= now()->day; $day++) {
            $date = Carbon::create(now()->year, now()->month, $day);
            $revenue = Payment::whereDate('payment_date', $date)->sum('amount');
            $data[] = (float) $revenue;
        }
        
        return $data;
    }

    /**
     * رسم بياني للإيرادات السنوية (آخر 12 شهر)
     */
    protected function getYearlyChart(): array
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Payment::whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->sum('amount');
            $data[] = (float) $revenue;
        }
        return $data;
    }
}
