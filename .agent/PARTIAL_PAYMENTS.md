# Partial Payment Tracking System

## Overview
The system now fully supports partial payments for memberships. Members can pay their subscription fees in multiple installments, and the system tracks:
- Total amount paid
- Remaining balance
- Payment history

## Database Structure

### Memberships Table
- `price` - Total subscription price
- Relationship with `payments` table

### Payments Table
- `member_id` - Foreign key to members
- `membership_id` - Foreign key to memberships (nullable)
- `amount` - Payment amount
- `payment_method` - cash, card, bank_transfer, other
- `payment_date` - Date of payment
- `notes` - Additional notes

## Model Features

### Membership Model
The `Membership` model includes these computed attributes:

1. **`total_paid`** - Calculates sum of all payments for this membership
   ```php
   $membership->total_paid
   ```

2. **`remaining_balance`** - Calculates how much is left to pay
   ```php
   $membership->remaining_balance
   ```

## Filament Interface

### Payment Form
When creating a payment:

1. **Select Member** - Choose the member making the payment
2. **Select Membership** - Dropdown shows:
   - Membership ID
   - Start date
   - Status (✓ نشط, ✗ منتهي, ⚠ ينتهي قريباً)
   - **Remaining balance** for each membership
   
3. **Membership Info Display** - Shows:
   - Total price (السعر الكلي)
   - Amount paid (المدفوع)
   - Remaining balance (المتبقي)

4. **Amount Field** - Shows helper text with remaining balance

### Payments Table
The payments table displays:

- Member name
- Membership ID
- Payment amount
- **Total paid** for the membership (with description showing total price)
- **Remaining balance** (color-coded badge):
  - Green: Fully paid (0 remaining)
  - Yellow/Warning: Partial payment (amount remaining)
- Payment method
- Payment date

## Usage Examples

### Scenario 1: Full Payment
- Membership price: 500 ج.م
- Payment 1: 500 ج.م
- Remaining: 0 ج.م ✓

### Scenario 2: Partial Payments
- Membership price: 500 ج.م
- Payment 1: 200 ج.م
- Remaining: 300 ج.م ⚠
- Payment 2: 150 ج.م
- Remaining: 150 ج.م ⚠
- Payment 3: 150 ج.م
- Remaining: 0 ج.م ✓

### Scenario 3: Overpayment
The system allows overpayment (negative remaining balance) which could represent:
- Credit for next month
- Additional services
- Refund needed

## Key Features

✅ **Real-time Balance Calculation** - Automatically calculates remaining balance
✅ **Multiple Payments** - Support for any number of partial payments
✅ **Visual Indicators** - Color-coded badges show payment status
✅ **Payment History** - All payments linked to membership
✅ **Flexible** - Can make payments without linking to specific membership
✅ **Arabic Interface** - Fully localized

## Technical Implementation

### Relationship
```php
// Membership has many payments
$membership->payments

// Payment belongs to membership
$payment->membership
```

### Computed Attributes
```php
// In Membership model
public function getTotalPaidAttribute(): float
{
    return $this->payments()->sum('amount');
}

public function getRemainingBalanceAttribute(): float
{
    return max(0, $this->price - $this->total_paid);
}
```

## Future Enhancements (Optional)

1. **Payment Reminders** - Notify members with outstanding balances
2. **Payment Plans** - Set up automatic payment schedules
3. **Payment Receipts** - Generate PDF receipts for each payment
4. **Payment Reports** - Analytics on payment patterns
5. **Late Payment Fees** - Automatic calculation of late fees
