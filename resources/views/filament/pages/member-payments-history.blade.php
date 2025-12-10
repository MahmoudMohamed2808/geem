<div class="p-6 space-y-6">
    {{-- Summary Section --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @php
            $payments = \App\Models\Payment::where('member_id', $memberId)->latest('payment_date')->get();
            $totalAmount = $payments->sum('amount');
            $activeSubscription = $payments->first(function ($p) {
                return $p->subscription_end_date && \Carbon\Carbon::parse($p->subscription_end_date)->endOfDay()->isFuture();
            });

            $remainingAmount = 0;
            if ($activeSubscription && $activeSubscription->membership) {
                $totalPaidForMembership = $payments
                    ->where('membership_id', $activeSubscription->membership_id)
                    ->sum('amount');
                $remainingAmount = max(0, $activeSubscription->membership->price - $totalPaidForMembership);
            }
        @endphp

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 dark:from-blue-600 dark:to-blue-700 rounded-lg p-5 shadow-md">
            <div class="text-sm text-blue-50 font-medium mb-2">إجمالي المدفوعات</div>
            <div class="text-3xl font-bold text-white">
                {{ number_format($totalAmount, 2) }} <span class="text-lg">ج.م</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg p-5 shadow-md border border-gray-200 dark:border-gray-700">
            <div class="text-sm text-gray-600 dark:text-gray-400 font-medium mb-2">عدد العمليات</div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white">
                {{ $payments->count() }}
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg p-5 shadow-md border border-gray-200 dark:border-gray-700">
            <div class="text-sm text-gray-600 dark:text-gray-400 font-medium mb-3">حالة العضوية</div>
            @if($activeSubscription)
                <span class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300">
                    نشط - ينتهي {{ \Carbon\Carbon::parse($activeSubscription->subscription_end_date)->format('d/m/Y') }}
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300">
                    غير نشط
                </span>
            @endif
        </div>
    </div>

    @if($activeSubscription && $remainingAmount > 0)
        <div class="bg-amber-50 dark:bg-amber-900/20 border-r-4 border-amber-400 rounded-lg p-4">
            <p class="text-sm text-amber-800 dark:text-amber-300">
                <strong>تنبيه:</strong> يوجد مبلغ متبقي قدره <strong>{{ number_format($remainingAmount, 2) }} ج.م</strong>
            </p>
        </div>
    @endif

    {{-- Transactions Table --}}
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">الباقة</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">الفترة</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">المبلغ المدفوع</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">المبلغ المتبقي</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">طريقة الدفع</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">التاريخ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                {{ $payment->membership->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                @if($payment->subscription_start_date)
                                    <div class="text-xs">
                                        <div>من: {{ $payment->subscription_start_date->format('d/m/Y') }}</div>
                                        <div>إلى: {{ $payment->subscription_end_date->format('d/m/Y') }}</div>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">
                                {{ number_format($payment->amount, 2) }} ج.م
                            </td>
                            <td class="px-6 py-4 font-semibold {{ $remainingAmount > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-900 dark:text-white' }}">
                                {{ number_format($remainingAmount, 2) }} ج.م
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium rounded-md bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600">
                                    {{ $payment->payment_method->getLabel() ?? $payment->payment_method }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                {{ $payment->payment_date->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="text-gray-500 dark:text-gray-400 font-medium">لا توجد مدفوعات سابقة</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>