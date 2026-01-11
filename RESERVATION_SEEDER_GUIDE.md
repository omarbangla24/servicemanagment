# Reservation Seeder - Complete Documentation

## ✅ Updated Reservation Seeder

### 📊 Seeded Data Overview

The ReservationSeeder now creates **15 realistic reservations** with all new fields populated.

---

## 🎯 Fields Included

### **Basic Information:**
- ✅ `booking_number` - Unique format: `BK-XXXXXXXX`
- ✅ `name` - Customer name (max 20 chars)
- ✅ `booking_date` - Random dates (-5 to +10 days from today)
- ✅ `start_time` - Between 08:00 and 17:00
- ✅ `end_time` - Calculated from service duration
- ✅ `cost` - Service base price
- ✅ `travel_fee` - Random 0-15 EUR
- ✅ `total_amount` - cost + travel_fee

### **Location Details:**
- ✅ `address` - Real Iserlohn addresses:
  - Hauptstraße 123, 58640 Iserlohn
  - Bahnhofstraße 45, 58640 Iserlohn
  - Wermingser Str. 12, 58640 Iserlohn-Hennen
  - Mendener Str. 89, 58636 Iserlohn
  - Poth 56, 58640 Iserlohn
- ✅ `floor_level` - Ground/1st/2nd/3rd Floor or null
- ✅ `parking_available` - Yes/No

### **Appointment Details:**
- ✅ `preferred_time_slot` - Morning/Mid-day/Evening
- ✅ `frequency` - One-time/Weekly/Monthly

### **Customer Information:**
- ✅ `phone` - Faker generated phone
- ✅ `email` - 70% have email (optional)

### **Payment Details:**
- ✅ `payment_method` - Cash/Card/Online
- ✅ `payment_status` - pending/paid
  - Completed bookings = always paid
  - Others = random
- ✅ `payment_transaction_id` - Format: `TXN-XXXXXXXXXXXX` (if paid)
- ✅ `payment_completed_at` - Timestamp (if paid)
- ✅ `coupon_code` - 20% have coupons (e.g., `SAVE10`)

### **Additional Details:**
- ✅ `emergency_level` - Normal/Urgent/Emergency (for Hausmeister)
- ✅ `service_notes` - 50% have notes
- ✅ `service_photos` - 30% have photos (sample paths)

### **Status & Timestamps:**
- ✅ `status` - verification/upcoming/processing/completed/canceled
- ✅ `cancelled_at` - Set if status is canceled
- ✅ `created_at` - Random within last 7 days
- ✅ `updated_at` - Now

### **Multiple Services (30% chance):**
- ✅ Some reservations have additional services via `reservation_services` pivot table
- ✅ Includes selected options in JSON format

---

## 📈 Statistics

After seeding, you'll have:
- **Total Reservations:** 25 (10 old + 15 new)
- **With Booking Numbers:** 15 (new ones)
- **Paid Status:** ~12 reservations
- **Pending Status:** ~13 reservations
- **Various Statuses:** Mix of verification, upcoming, processing, completed, canceled

---

## 🎲 Randomization

### **Realistic Data:**
- Time slots are realistic (15-minute intervals)
- Addresses are real Iserlohn locations
- Payment status matches booking status logic
- Transaction IDs only for paid bookings
- Emergency levels only for Hausmeister service
- Dates range from past to future

### **Probability Distribution:**
- 70% have email
- 20% have coupon codes
- 50% have service notes
- 30% have service photos
- 30% have multiple services
- Completed bookings = 100% paid
- Others = random payment status

---

## 🔄 Running the Seeder

### **Seed Only Reservations:**
```bash
php artisan db:seed --class=ReservationSeeder
```

### **Seed Everything:**
```bash
php artisan migrate:refresh --seed
```

### **Clear and Re-seed:**
```bash
php artisan migrate:fresh --seed
```

---

## 🧪 Testing Data

### **Check Seeded Data:**
```bash
php artisan tinker
```

```php
// Count total reservations
\App\Models\Reservation::count();

// Count with booking numbers
\App\Models\Reservation::whereNotNull('booking_number')->count();

// Count by payment status
\App\Models\Reservation::where('payment_status', 'paid')->count();
\App\Models\Reservation::where('payment_status', 'pending')->count();

// View latest reservation with all fields
\App\Models\Reservation::latest()->first();

// View reservations with multiple services
\App\Models\Reservation::has('services')->get();
```

---

## 📋 Sample Output

### **Example Reservation:**
```php
[
  'id' => 11,
  'booking_number' => 'BK-A7F3K9L2',
  'name' => 'John Doe',
  'booking_date' => '2026-01-05',
  'start_time' => '10:00:00',
  'end_time' => '11:30:00',
  'cost' => 50.00,
  'travel_fee' => 5.00,
  'total_amount' => 55.00,
  'status' => 'upcoming',
  'payment_status' => 'paid',
  'payment_method' => 'Card',
  'payment_transaction_id' => 'TXN-ABC123XYZ456',
  'payment_completed_at' => '2026-01-02 14:30:00',
  'address' => 'Hauptstraße 123, 58640 Iserlohn',
  'floor_level' => '2nd Floor',
  'parking_available' => 'Yes',
  'preferred_time_slot' => 'Morning',
  'frequency' => 'One-time',
  'phone' => '+49 123 456 7890',
  'email' => 'john@example.com',
  'coupon_code' => 'SAVE10',
  'emergency_level' => 'Normal',
  'service_notes' => 'Please call before arrival',
]
```

---

## 🎯 Use Cases

### **For Testing Admin Panel:**
- View all reservations with different statuses
- Test payment marking functionality
- Check detail modal with all fields
- Test filtering by date
- Verify payment status badges

### **For Testing API:**
- Test booking retrieval by booking_number
- Test payment status updates
- Test cancellation flow
- Test reschedule functionality

### **For Demo:**
- Show realistic booking data
- Demonstrate payment tracking
- Show location details
- Display multiple services

---

## 🔧 Customization

### **Change Number of Reservations:**
```php
// In ReservationSeeder.php, line 32
foreach (range(1, 15) as $index) {
// Change 15 to desired number
```

### **Change Date Range:**
```php
// Line 75
'booking_date' => now()->addDays(rand(-5, 10))->toDateString(),
// Change -5 to 10 to your desired range
```

### **Add More Addresses:**
```php
// Lines 40-46
$addresses = [
    'Your Address 1',
    'Your Address 2',
    // Add more...
];
```

---

## ✅ Verification Checklist

After seeding, verify:
- [ ] All reservations have booking numbers
- [ ] Payment statuses are logical (completed = paid)
- [ ] Transaction IDs exist for paid bookings
- [ ] Addresses are realistic
- [ ] Time slots are valid
- [ ] Total amount = cost + travel_fee
- [ ] Some have multiple services
- [ ] Admin panel displays all fields correctly

---

## 🚀 Ready!

The reservation seeder is now complete with:
- ✅ All new fields populated
- ✅ Realistic test data
- ✅ Multiple services support
- ✅ Payment tracking
- ✅ Location details
- ✅ Proper randomization

Perfect for testing and demonstration! 🎉
