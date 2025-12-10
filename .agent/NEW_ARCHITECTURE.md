# New Architecture: Memberships as Plans

## Overview
The system has been restructured to separate **membership plans** from **member subscriptions**:

- **Memberships** = Plans/Packages (e.g., "Monthly Plan - 500 ج.م", "Quarterly Plan - 1200 ج.م")
- **Subscriptions** = Individual member subscriptions to those plans
- **Payments** = Payments made for subscriptions

## Database Structure

### 1. Memberships Table (Plans)
```php
- id
- name                  // e.g., "اشتراك شهري", "اشتراك ربع سنوي"
- description           // وصف الباقة
- price                 // سعر الباقة
- membership_type       // monthly, quarterly, semi_annual, yearly
- duration_months       // مدة الاشتراك بالأشهر
- features              // JSON - مميزات الباقة
- is_active             // هل الباقة متاحة للاشتراك
- timestamps
```

### 2. Subscriptions Table (Member Subscriptions)
```php
- id
- member_id             // FK to members
- membership_id         // FK to memberships (the plan)
- start_date
- end_date
- price                 // السعر المدفوع (may differ from plan price due to discounts)
- discount              // قيمة الخصم
- status                // active, expired, expiring_soon, cancelled
- notes
- timestamps
```

### 3. Payments Table
```php
- id
- member_id             // FK to members
- subscription_id       // FK to subscriptions (nullable)
- amount
- payment_method
- payment_date
- notes
- timestamps
```

## Models

### Membership Model (Plan)
```php
// Relationships
$membership->subscriptions()      // All subscriptions using this plan
$membership->activeSubscriptions() // Active subscriptions only

// Attributes
$membership->formatted_duration    // "3 أشهر"
$membership->type_in_arabic        // "ربع سنوي"

// Scopes
Membership::active()               // Active plans only
```

### Subscription Model
```php
// Relationships
$subscription->member()
$subscription->membership()        // The plan
$subscription->payments()

// Computed Attributes
$subscription->total_paid          // Sum of all payments
$subscription->remaining_balance   // How much left to pay
$subscription->is_fully_paid       // Boolean
$subscription->days_until_expiry
$subscription->final_price         // price - discount

// Methods
$subscription->updateStatus()      // Auto-update based on dates
$subscription->renew($months)      // Create renewal subscription

// Scopes
Subscription::active()
Subscription::expired()
Subscription::expiringSoon()
```

### Member Model
```php
// Relationships
$member->subscriptions()           // All subscriptions
$member->currentSubscription()     // Active subscription

// Attributes
$member->remaining_balance         // Total across all subscriptions
$member->subscription_status       // Current status

// Scopes
Member::active()                   // Has active subscription
Member::expired()                  // No active subscription
```

### Payment Model
```php
// Relationships
$payment->member()
$payment->subscription()           // The subscription being paid for

// Scopes
Payment::byMethod($method)
Payment::betweenDates($start, $end)
Payment::thisMonth()
Payment::today()
```

## Workflow Examples

### Creating a New Subscription
```php
// 1. Admin creates membership plans (one-time setup)
$monthlyPlan = Membership::create([
    'name' => 'اشتراك شهري',
    'description' => 'اشتراك لمدة شهر واحد',
    'price' => 500,
    'membership_type' => 'monthly',
    'duration_months' => 1,
    'is_active' => true,
]);

// 2. Member subscribes to a plan
$subscription = Subscription::create([
    'member_id' => $member->id,
    'membership_id' => $monthlyPlan->id,
    'start_date' => now(),
    'end_date' => now()->addMonth(),
    'price' => 500,
    'discount' => 0,
    'status' => 'active',
]);

// 3. Member makes payments
Payment::create([
    'member_id' => $member->id,
    'subscription_id' => $subscription->id,
    'amount' => 200,
    'payment_method' => 'cash',
    'payment_date' => now(),
]);

// Check remaining balance
$remaining = $subscription->remaining_balance; // 300 ج.م
```

### Partial Payments
```php
// Subscription price: 500 ج.م
$subscription->price;              // 500

// Payment 1
Payment::create(['amount' => 200, 'subscription_id' => $subscription->id]);
$subscription->total_paid;         // 200
$subscription->remaining_balance;  // 300

// Payment 2
Payment::create(['amount' => 150, 'subscription_id' => $subscription->id]);
$subscription->total_paid;         // 350
$subscription->remaining_balance;  // 150

// Payment 3
Payment::create(['amount' => 150, 'subscription_id' => $subscription->id]);
$subscription->total_paid;         // 500
$subscription->remaining_balance;  // 0
$subscription->is_fully_paid;      // true
```

### Renewal
```php
// Auto-renew with same plan duration
$newSubscription = $subscription->renew();

// Or specify custom duration
$newSubscription = $subscription->renew(3); // 3 months
```

## Filament Interface

### Payment Form
1. Select Member
2. Select Subscription (shows plan name, status, remaining balance)
3. View subscription info (plan, total price, paid, remaining)
4. Enter payment amount (shows remaining balance as helper text)
5. Select payment method and date

### Payments Table
- Member name
- Subscription ID
- Plan name
- Payment amount
- Total paid for subscription
- Remaining balance (color-coded badge)
- Payment method
- Payment date

## Migration Steps

To apply these changes:

```bash
# 1. Fresh migration (WARNING: This will delete all data)
php artisan migrate:fresh

# 2. Seed with sample membership plans
# Create a seeder or manually add plans via Filament

# 3. Test the flow:
#    - Create membership plans
#    - Create member subscriptions
#    - Make payments
```

## Benefits of New Architecture

✅ **Separation of Concerns** - Plans vs. Subscriptions
✅ **Reusable Plans** - Create plans once, use many times
✅ **Flexible Pricing** - Discounts per subscription
✅ **Better Reporting** - Track which plans are popular
✅ **Easier Management** - Update plan prices without affecting existing subscriptions
✅ **Partial Payments** - Still fully supported
✅ **Plan Features** - Store features as JSON for display

## Next Steps

1. ✅ Update migrations
2. ✅ Create/Update models
3. ✅ Update Payment form and table
4. ⏳ Create Membership (Plans) Resource
5. ⏳ Create Subscriptions Resource
6. ⏳ Update dashboard widgets
7. ⏳ Run migrations
8. ⏳ Seed sample plans
