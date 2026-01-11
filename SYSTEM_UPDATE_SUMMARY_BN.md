# সিস্টেম আপডেট সারাংশ - All-in-One Booking System

## আপনার এপ ফরম্যাটের জন্য সিস্টেম এখন সম্পূর্ণ প্রস্তুত! ✅

### যা যা যোগ করা হয়েছে:

## ১. একাধিক সার্ভিস সিলেকশন
- এখন একটি বুকিংয়ে একাধিক সার্ভিস নেওয়া যাবে
- নতুন `reservation_services` টেবিল তৈরি হয়েছে
- প্রতিটি সার্ভিসের আলাদা দাম ও সময় ট্র্যাক করা হবে

## ২. সার্ভিস অপশন সিস্টেম
প্রতিটি সার্ভিসের জন্য কাস্টমাইজেবল অপশন:

### 🚗 Auto Detailing:
- Type: Interior Only / Exterior Only / Full
- Add-ons: Stain Removal / Pet Hair / Polishing

### 🪟 Window Cleaning:
- Coverage: Inside + Outside / Outside Only
- Special: Special Stains / High Reach Required

### 🧼 Carpet & Upholstery:
- Item Type: Carpet / Sofa / Mattress
- Size: Small / Medium / Large
- Condition: Heavy Stains / Pet Damage

### 🛠 Hausmeister Service:
- Repair Type: Electrical / Plumbing / Door / Furniture Assembly
- Emergency Level: Normal / Urgent / Emergency

### 🌿 Garden Maintenance:
- Garden Size: Small / Medium / Large
- Additional: Waste Disposal

### 🏠 Household Cleaning:
- Size: Small (1-2 rooms) / Medium (3-4 rooms) / Large (5+ rooms)

## ৩. ফটো আপলোড
- সার্ভিস এস্টিমেশনের জন্য ফটো আপলোড করা যাবে
- `service_photos` ফিল্ড যোগ করা হয়েছে
- `/api/booking/photos` এন্ডপয়েন্ট তৈরি হয়েছে

## ৪. বুকিং নাম্বার সিস্টেম
- প্রতিটি বুকিংয়ের জন্য ইউনিক নাম্বার: `BK-XXXXXXXX`
- এই নাম্বার দিয়ে সহজে বুকিং ট্র্যাক করা যাবে

## ৫. ট্রাভেল ফি
- `travel_fee` এবং `total_amount` ফিল্ড যোগ করা হয়েছে
- এড্রেস অনুযায়ী ট্রাভেল ফি ক্যালকুলেট হবে

## ৬. রিশিডিউল সিস্টেম
- বুকিং রিশিডিউল করা যাবে
- `rescheduled_at` এবং `rescheduled_from` ফিল্ড যোগ করা হয়েছে
- `/api/booking/{bookingNumber}/reschedule` এন্ডপয়েন্ট

## ৭. ক্যান্সেল সিস্টেম
- বুকিং ক্যান্সেল করা যাবে
- শুধুমাত্র 'verification' বা 'upcoming' স্ট্যাটাসে ক্যান্সেল করা যাবে

## ৮. ইমার্জেন্সি লেভেল
- Hausmeister সার্ভিসের জন্য: Normal / Urgent / Emergency
- `emergency_level` ফিল্ড যোগ করা হয়েছে

## ৯. সার্ভিস নোটস
- অতিরিক্ত নির্দেশনার জন্য `service_notes` ফিল্ড

---

## নতুন API এন্ডপয়েন্টস:

### 1. সার্ভিস লিস্ট (অপশন সহ)
```
GET /api/booking/services
```
সব সার্ভিস ক্যাটাগরি অনুযায়ী গ্রুপ করে দেখাবে, প্রতিটির অপশন সহ।

### 2. ফটো আপলোড
```
POST /api/booking/photos
```
সার্ভিস এস্টিমেশনের জন্য ফটো আপলোড।

### 3. প্রাইস ক্যালকুলেট
```
POST /api/booking/calculate
```
সিলেক্টেড সার্ভিস ও অপশন অনুযায়ী দাম ও সময় ক্যালকুলেট।

### 4. বুকিং তৈরি
```
POST /api/booking/create
```
সম্পূর্ণ বুকিং তৈরি করা।

### 5. বুকিং ডিটেইলস
```
GET /api/booking/{bookingNumber}
```
বুকিং নাম্বার দিয়ে সব তথ্য দেখা।

### 6. বুকিং ক্যান্সেল
```
PUT /api/booking/{bookingNumber}/cancel
```

### 7. বুকিং রিশিডিউল
```
PUT /api/booking/{bookingNumber}/reschedule
```

---

## ডাটাবেস পরিবর্তন:

### নতুন টেবিল:
1. **service_options** - সার্ভিস অপশন স্টোর করে
2. **reservation_services** - একাধিক সার্ভিস ম্যানেজ করে

### আপডেট করা টেবিল:
**reservations** টেবিলে নতুন ফিল্ড:
- `booking_number` - ইউনিক বুকিং নাম্বার
- `service_photos` - আপলোড করা ফটো (JSON)
- `travel_fee` - ট্রাভেল চার্জ
- `total_amount` - মোট টাকা
- `emergency_level` - ইমার্জেন্সি লেভেল
- `service_notes` - অতিরিক্ত নোট
- `rescheduled_at` - রিশিডিউল করার সময়
- `rescheduled_from` - আগের বুকিং ID

---

## এডমিন প্যানেলে যা যোগ করা হয়েছে:

### ✅ ক্যাটাগরি ম্যানেজমেন্ট
- `/services/category` রুট দিয়ে ক্যাটাগরি যোগ/এডিট/ডিলিট করা যাবে
- সাইডবারে "Service Categories" লিংক যোগ করা হয়েছে

### ✅ সার্ভিস ফর্মে ক্যাটাগরি
- সার্ভিস যোগ/এডিট করার সময় ক্যাটাগরি সিলেক্ট করা যাবে
- ডাটাবেস থেকে ক্যাটাগরি লোড হবে

---

## যা এখনও করতে হবে (ঐচ্ছিক):

### 1. Service Options CRUD (এডমিন প্যানেলে)
এখন সার্ভিস অপশন শুধু সিডার দিয়ে যোগ করা হয়েছে। এডমিন প্যানেলে UI তৈরি করতে হবে:
- Service Options যোগ করার ফর্ম
- প্রতিটি সার্ভিসের অপশন দেখা/এডিট করা

### 2. বুকিং ভিউ আপডেট (এডমিন প্যানেলে)
বর্তমান রিজার্ভেশন ভিউতে নতুন ফিল্ড দেখানো:
- Booking Number
- Multiple Services
- Selected Options
- Service Photos
- Travel Fee breakdown

### 3. ট্রাভেল ফি ক্যালকুলেশন
`BookingController::calculateTravelFee()` মেথডে আপনার লজিক যোগ করুন:
- দূরত্ব অনুযায়ী
- জোন অনুযায়ী
- অথবা ফ্ল্যাট রেট

---

## টেস্ট করার জন্য:

### API টেস্ট (Postman/Insomnia):

1. **সার্ভিস লিস্ট দেখুন:**
```
GET http://localhost/api/booking/services
```

2. **প্রাইস ক্যালকুলেট করুন:**
```
POST http://localhost/api/booking/calculate
Content-Type: application/json

{
  "services": [
    {
      "service_id": 1,
      "options": [1, 4]
    }
  ],
  "address": "Iserlohn-Hennen, Germany"
}
```

3. **বুকিং তৈরি করুন:**
```
POST http://localhost/api/booking/create
Authorization: Bearer {your_token}
Content-Type: application/json

{
  "services": [{"service_id": 1, "options": [1, 4]}],
  "booking_date": "2026-01-15",
  "preferred_time_slot": "Morning",
  "address": "Test Address",
  "name": "Test User",
  "phone": "+49 123 456",
  "payment_method": "Cash"
}
```

---

## সারাংশ:

আপনার এপ ফরম্যাট অনুযায়ী সম্পূর্ণ সিস্টেম তৈরি হয়ে গেছে! 🎉

### ✅ সম্পন্ন:
- একাধিক সার্ভিস সিলেকশন
- সার্ভিস অপশন সিস্টেম (সব ক্যাটাগরির জন্য)
- ফটো আপলোড
- বুকিং নাম্বার
- ট্রাভেল ফি
- ক্যান্সেল/রিশিডিউল
- সম্পূর্ণ API
- ডকুমেন্টেশন

### 📱 এপ ডেভেলপমেন্টের জন্য:
- `API_BOOKING_DOCUMENTATION.md` ফাইলে সব API ডিটেইলস আছে
- প্রতিটি স্টেপের জন্য উদাহরণ কোড দেওয়া আছে
- JSON রেসপন্স ফরম্যাট দেখানো আছে

### 🎯 পরবর্তী ধাপ:
1. এডমিন প্যানেলে Service Options CRUD UI যোগ করুন (ঐচ্ছিক)
2. বুকিং ভিউতে নতুন ফিল্ড দেখান
3. আপনার এপে API ইন্টিগ্রেট করুন

সব কিছু রেডি! 🚀
