<!DOCTYPE html>
<html>
<head>
    <title>Instrument Service Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #ff6ec4);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #4facfe;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        textarea {
            resize: none;
            height: 80px;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #4facfe, #ff6ec4);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.9;
        }

        .error {
            color: red;
            font-size: 12px;
        }

        .success {
            color: green;
            text-align: center;
        }

        ul {
            color: red;
            padding-left: 20px;
        }
    </style>
</head>
<body>

<div class="form-container">

    <h2>🎸 Instrument Service Form 🎸</h2>

    {{-- SUCCESS --}}
    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    {{-- ALL ERRORS --}}
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/instrument-form">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Instrument Type:</label>
        <select name="instrument">
            <option value="">Select Instrument</option>
            <option value="Guitar" {{ old('instrument')=='Guitar'?'selected':'' }}>Guitar</option>
            <option value="Piano" {{ old('instrument')=='Piano'?'selected':'' }}>Piano</option>
            <option value="Violin" {{ old('instrument')=='Violin'?'selected':'' }}>Violin</option>
            <option value="Drums" {{ old('instrument')=='Drums'?'selected':'' }}>Drums</option>
        </select>
        @error('instrument')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Brand / Model:</label>
        <input type="text" name="brand" value="{{ old('brand') }}">
        @error('brand')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Issue / Service Needed:</label>
        <textarea name="issue">{{ old('issue') }}</textarea>
        @error('issue')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Service Type:</label>
        <select name="service">
            <option value="">Select Service</option>
            <option value="Repair" {{ old('service')=='Repair'?'selected':'' }}>Repair</option>
            <option value="Tuning" {{ old('service')=='Tuning'?'selected':'' }}>Tuning</option>
            <option value="Cleaning" {{ old('service')=='Cleaning'?'selected':'' }}>Cleaning</option>
        </select>
        @error('service')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Preferred Schedule:</label>
        <input type="date" name="schedule" value="{{ old('schedule') }}">
        @error('schedule')
            <span class="error">{{ $message }}</span>
        @enderror

        <button type="submit">Submit Request</button>

    </form>

</div>

</body>
</html>