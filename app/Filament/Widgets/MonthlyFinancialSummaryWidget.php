<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use App\Models\Membership;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MonthlyFinancialSummaryWidget extends BaseWidget
{
    protected static ?int $sort = 4;
    
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Get payments for this month
        $paymentsThisMonth = Payment::with('membership')
            ->whereMonth('payment_date', $currentMonth)
            ->whereYear('payment_date', $currentYear)
            ->get();

        // إجمالي المدفوعات هذا الشهر (التي تم تحصيلها فعلياً)
        $totalPaid = $paymentsThisMonth->sum('amount');

        // إجمالي قيمة الاشتراكات المباعة هذا الشهر (المبلغ المستحق كلياً)
        // We assume each payment record represents a subscription/renewal event
        $totalSalesValue = $paymentsThisMonth->sum(function ($payment) {
            return $payment->membership ? $payment->membership->price : $payment->amount;
        });

        // المبالغ المتبقية (الاشتراكات - المدفوعات)
        $outstanding = max(0, $totalSalesValue - $totalPaid);

        // عدد المدفوعات (العمليات)
        $paymentsCount = $paymentsThisMonth->count();

        // متوسط قيمة الدفعة الحالية
        $averagePayment = $paymentsCount > 0 ? $totalPaid / $paymentsCount : 0;

        // عدد الاشتراكات/التجديدات الجديدة
        $newSubscriptionsCount = $paymentsThisMonth->count();

        return [
            Stat::make('المتحصلات الفعلية (الشهر)', 'ج.م ' . number_format($totalPaid, 2))
                ->description($paymentsCount . ' عملية دفع')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success'),

            Stat::make('قيمة المبيعات المتوقعة', 'ج.م ' . number_format($totalSalesValue, 2))
                ->description($newSubscriptionsCount . ' اشتراك/تجديد')
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->color('info'),

            Stat::make('إجمالي المديونيات', 'ج.م ' . number_format($outstanding, 2))
                ->description($outstanding > 0 ? 'مبالغ لم يتم تحصيلها' : 'لا توجد مديونيات')
                ->descriptionIcon($outstanding > 0 ? 'heroicon-o-exclamation-circle' : 'heroicon-o-check-circle')
                ->color($outstanding > 0 ? 'warning' : 'success'),

            Stat::make('متوسط قيمة العملية', 'ج.م ' . number_format($averagePayment, 2))
                ->description('لهذا الشهر')
                ->descriptionIcon('heroicon-o-calculator')
                ->color('primary'),
        ];
    }
}
