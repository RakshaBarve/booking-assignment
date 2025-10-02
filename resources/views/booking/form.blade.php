<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Form</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f4f6f8; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0;}
        .booking-container { background:#fff; padding:30px 40px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); width:100%; max-width:500px;}
        h2 { text-align:center; margin-bottom:25px; color:#333;}
        label { display:block; margin-top:15px; font-weight:600; color:#555;}
        input, select, button { width:100%; padding:12px; margin-top:5px; font-size:15px; border-radius:6px; border:1px solid #ccc; transition:0.3s;}
        input:focus, select:focus { border-color:#007bff; outline:none; box-shadow:0 0 5px rgba(0,123,255,0.3);}
        button { background:#007bff; color:#fff; border:none; margin-top:20px; cursor:pointer; font-weight:600;}
        button:hover { background:#0056b3;}
        .success { color:green; text-align:center; margin-bottom:15px; font-weight:bold;}
        .error { color:red; font-size:13px; margin-top:3px; display:block;}
        .time-slot-group { display:flex; gap:10px;}
        .time-slot-group input { flex:1;}
    </style>
</head>
<body>

<div class="booking-container">
    <h2>Booking Form</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('booking.submit') }}">
        @csrf

        <label for="customer_name">Customer Name</label>
        <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" placeholder="Enter your name">

        <label for="customer_email">Customer Email</label>
        <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email') }}" placeholder="Enter your email">

        <label for="booking_date">Booking Date</label>
        <input type="date" name="booking_date" id="booking_date" value="{{ old('booking_date') }}">

        <label for="booking_type">Booking Type</label>
        <select name="booking_type" id="booking_type">
            <option value="Full Day" {{ old('booking_type')=='Full Day'?'selected':'' }}>Full Day</option>
            <option value="Half Day" {{ old('booking_type')=='Half Day'?'selected':'' }}>Half Day</option>
            <option value="Custom" {{ old('booking_type')=='Custom'?'selected':'' }}>Custom</option>
        </select>

        <div id="slot-container">
            <label for="booking_slot">Booking Slot</label>
            <select name="booking_slot" id="booking_slot">
                <option value="First Half" {{ old('booking_slot')=='First Half'?'selected':'' }}>First Half</option>
                <option value="Second Half" {{ old('booking_slot')=='Second Half'?'selected':'' }}>Second Half</option>
            </select>
        </div>

        <div id="time-container" class="time-slot-group">
            <div>
                <label for="from_time">From Time</label>
                <input type="time" name="from_time" id="from_time" value="{{ old('from_time') }}">
            </div>
            <div>
                <label for="to_time">To Time</label>
                <input type="time" name="to_time" id="to_time" value="{{ old('to_time') }}">
            </div>
        </div>

        <button type="submit">Book</button>
    </form>
</div>

<script>
const typeSelect = document.getElementById('booking_type');
const slotContainer = document.getElementById('slot-container');
const timeContainer = document.getElementById('time-container');

function toggleFields() {
    if(typeSelect.value === 'Full Day') {
        slotContainer.style.display = 'none';
        timeContainer.style.display = 'none';
    } else if(typeSelect.value === 'Half Day') {
        slotContainer.style.display = 'block';
        timeContainer.style.display = 'none';
    } else {
        slotContainer.style.display = 'none';
        timeContainer.style.display = 'flex';
    }
}

typeSelect.addEventListener('change', toggleFields);
toggleFields();
</script>

</body>
</html>
