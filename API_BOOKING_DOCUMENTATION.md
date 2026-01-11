# All-in-One Service Booking API Documentation

## Overview
This API supports the complete booking flow for multiple services with customizable options, photo uploads, and booking management.

---

## API Endpoints

### 1️⃣ Get Services with Options
**Endpoint:** `GET /api/booking/services`  
**Auth:** Not required  
**Description:** Returns all active services grouped by category with their available options.

**Response Example:**
```json
[
  {
    "category": "Auto Detailing",
    "services": [
      {
        "id": 1,
        "name": "Car Interior Cleaning",
        "description": "...",
        "base_price": 50.00,
        "base_duration": "01:00:00",
        "photo": "car_cleaning.jpg",
        "options": [
          {
            "name": "Type",
            "values": [
              {
                "id": 1,
                "value": "Interior Only",
                "price_modifier": 0,
                "duration_modifier": 0
              },
              {
                "id": 2,
                "value": "Full (Interior + Exterior)",
                "price_modifier": 20,
                "duration_modifier": 30
              }
            ]
          },
          {
            "name": "Add-ons",
            "values": [
              {
                "id": 4,
                "value": "Stain Removal",
                "price_modifier": 15,
                "duration_modifier": 20
              }
            ]
          }
        ]
      }
    ]
  }
]
```

---

### 2️⃣ Upload Service Photos
**Endpoint:** `POST /api/booking/photos`  
**Auth:** Required (Sanctum)  
**Description:** Upload photos to help estimate service requirements.

**Request:**
```
Content-Type: multipart/form-data

photos[]: [file]
photos[]: [file]
```

**Response:**
```json
{
  "success": true,
  "photos": [
    "img/ServiceEstimates/1234567890_abc123.jpg",
    "img/ServiceEstimates/1234567891_def456.jpg"
  ]
}
```

---

### 3️⃣ Calculate Price Estimate
**Endpoint:** `POST /api/booking/calculate`  
**Auth:** Not required  
**Description:** Calculate total price and duration based on selected services and options.

**Request:**
```json
{
  "services": [
    {
      "service_id": 1,
      "options": [1, 4]  // Option IDs
    },
    {
      "service_id": 5,
      "options": [15, 18]
    }
  ],
  "address": "Iserlohn-Hennen, Germany"
}
```

**Response:**
```json
{
  "services": [
    {
      "service_name": "Car Interior Cleaning",
      "price": 65.00,
      "duration_minutes": 80
    },
    {
      "service_name": "Window Cleaning",
      "price": 45.00,
      "duration_minutes": 60
    }
  ],
  "subtotal": 110.00,
  "travel_fee": 5.00,
  "total_amount": 115.00,
  "estimated_duration_minutes": 140,
  "estimated_duration_formatted": "2 hours 20 minutes"
}
```

---

### 4️⃣ Create Booking
**Endpoint:** `POST /api/booking/create`  
**Auth:** Required (Sanctum)  
**Description:** Create a complete booking with all details.

**Request:**
```json
{
  "services": [
    {
      "service_id": 1,
      "options": [1, 4]
    }
  ],
  "booking_date": "2026-01-15",
  "preferred_time_slot": "Morning",
  "address": "Hauptstraße 123, 58640 Iserlohn",
  "floor_level": "2nd Floor",
  "parking_available": "Yes",
  "frequency": "One-time",
  "name": "John Doe",
  "phone": "+49 123 456 7890",
  "email": "john@example.com",
  "payment_method": "Card",
  "coupon_code": "SAVE10",
  "emergency_level": "Normal",
  "service_notes": "Please call before arrival",
  "service_photos": [
    "img/ServiceEstimates/1234567890_abc123.jpg"
  ],
  "user_id": 1,
  "staff_id": 2
}
```

**Response:**
```json
{
  "success": true,
  "booking_number": "BK-A7F3K9L2",
  "reservation_id": 42,
  "total_amount": 115.00,
  "message": "Booking created successfully"
}
```

---

### 5️⃣ Get Booking Details
**Endpoint:** `GET /api/booking/{bookingNumber}`  
**Auth:** Required (Sanctum)  
**Description:** Retrieve complete booking information.

**Response:**
```json
{
  "booking_number": "BK-A7F3K9L2",
  "status": "verification",
  "booking_date": "2026-01-15",
  "time_slot": "Morning",
  "start_time": "08:00:00",
  "end_time": "10:20:00",
  "services": [
    {
      "name": "Car Interior Cleaning",
      "price": 65.00,
      "duration": 80,
      "options": [
        {
          "option_name": "Type",
          "option_value": "Interior Only"
        },
        {
          "option_name": "Add-ons",
          "option_value": "Stain Removal"
        }
      ]
    }
  ],
  "customer": {
    "name": "John Doe",
    "phone": "+49 123 456 7890",
    "email": "john@example.com"
  },
  "location": {
    "address": "Hauptstraße 123, 58640 Iserlohn",
    "floor_level": "2nd Floor",
    "parking": "Yes"
  },
  "payment": {
    "method": "Card",
    "subtotal": 110.00,
    "travel_fee": 5.00,
    "total": 115.00
  },
  "can_cancel": true,
  "can_reschedule": true
}
```

---

### 6️⃣ Cancel Booking
**Endpoint:** `PUT /api/booking/{bookingNumber}/cancel`  
**Auth:** Required (Sanctum)  
**Description:** Cancel a booking (only if status is 'verification' or 'upcoming').

**Response:**
```json
{
  "message": "Booking cancelled successfully"
}
```

---

### 7️⃣ Reschedule Booking
**Endpoint:** `PUT /api/booking/{bookingNumber}/reschedule`  
**Auth:** Required (Sanctum)  
**Description:** Reschedule a booking to a new date/time.

**Request:**
```json
{
  "new_date": "2026-01-20",
  "new_time_slot": "Evening"
}
```

**Response:**
```json
{
  "message": "Booking rescheduled successfully"
}
```

---

## Time Slots
- **Morning**: 08:00 - 12:00
- **Mid-day**: 12:00 - 16:00
- **Evening**: 16:00 - 20:00

## Frequency Options
- One-time
- Weekly
- Monthly

## Emergency Levels (for Hausmeister services)
- Normal
- Urgent
- Emergency

## Payment Methods
- Cash
- Card
- Online

## Booking Status Flow
1. **verification** - Awaiting payment confirmation
2. **upcoming** - Confirmed and scheduled
3. **processing** - Service in progress
4. **completed** - Service finished
5. **canceled** - Booking cancelled

---

## Database Schema Changes

### New Tables:
1. **service_options** - Stores customizable options for each service
2. **reservation_services** - Pivot table for multiple services per booking

### Updated Tables:
- **reservations** - Added: booking_number, service_photos, travel_fee, total_amount, emergency_level, service_notes, rescheduled_at, rescheduled_from
- **services** - Added: category field

---

## Admin Panel Updates Needed

To fully support this in the admin panel, you should:

1. **Service Options Management**
   - Add CRUD interface for service options
   - Allow admins to add/edit/delete options per service

2. **Booking View Enhancements**
   - Display booking number prominently
   - Show all selected services and their options
   - Display service photos if uploaded
   - Show travel fee breakdown

3. **Category Management**
   - Already implemented via `/services/category` routes

---

## Example App Flow

### Step 1: Browse Services
```javascript
const response = await fetch('/api/booking/services');
const services = await response.json();
// Display services grouped by category
```

### Step 2: Select Services & Options
```javascript
const selectedServices = [
  { service_id: 1, options: [1, 4] },
  { service_id: 5, options: [15] }
];
```

### Step 3: Upload Photos (Optional)
```javascript
const formData = new FormData();
formData.append('photos[]', photoFile1);
formData.append('photos[]', photoFile2);

const uploadResponse = await fetch('/api/booking/photos', {
  method: 'POST',
  headers: { 'Authorization': 'Bearer ' + token },
  body: formData
});
```

### Step 4: Get Price Estimate
```javascript
const estimate = await fetch('/api/booking/calculate', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    services: selectedServices,
    address: userAddress
  })
});
```

### Step 5: Complete Booking
```javascript
const booking = await fetch('/api/booking/create', {
  method: 'POST',
  headers: {
    'Authorization': 'Bearer ' + token,
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    services: selectedServices,
    booking_date: '2026-01-15',
    preferred_time_slot: 'Morning',
    address: '...',
    name: '...',
    phone: '...',
    payment_method: 'Card',
    // ... other fields
  })
});

const { booking_number } = await booking.json();
// Show confirmation screen with booking_number
```

### Step 6: View/Manage Booking
```javascript
// Get booking details
const details = await fetch(`/api/booking/${booking_number}`, {
  headers: { 'Authorization': 'Bearer ' + token }
});

// Cancel if needed
await fetch(`/api/booking/${booking_number}/cancel`, {
  method: 'PUT',
  headers: { 'Authorization': 'Bearer ' + token }
});

// Reschedule if needed
await fetch(`/api/booking/${booking_number}/reschedule`, {
  method: 'PUT',
  headers: {
    'Authorization': 'Bearer ' + token,
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    new_date: '2026-01-20',
    new_time_slot: 'Evening'
  })
});
```

---

## Notes

- All prices are in EUR (€)
- Durations are in minutes
- Photos are stored in `public/img/ServiceEstimates/`
- Booking numbers are unique and use format: `BK-XXXXXXXX`
- Travel fee calculation can be customized in `BookingController::calculateTravelFee()`
