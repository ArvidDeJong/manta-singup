# API Documentation

This document describes the API endpoints and programmatic usage of the Manta Signup Form package.

## Models

### Signup Model

The main model for signup form submissions.

```php
use Darvis\Mantasignup\Models\signup;

// Create a new signup
$signup = signup::create([
    'firstname' => 'John',
    'lastname' => 'Doe',
    'email' => 'john@example.com',
    'subject' => 'General Inquiry',
    'comment' => 'I would like more information...'
]);

// Find signups
$signup = signup::find(1);
$signups = signup::where('active', true)->get();
$recentSignups = signup::latest()->take(10)->get();

// Update signup
$signup->update([
    'comment_internal' => 'Follow up required'
]);

// Soft delete
$signup->delete();
```

## Available Methods

### Query Scopes

```php
// Active signups only
signup::active()->get();

// By company
signup::where('company_id', 1)->get();

// Recent submissions
signup::recent()->get();

// Search by email
signup::where('email', 'like', '%@example.com')->get();
```

### Relationships

```php
// Get signup with files (if using uploads)
$signup = signup::with('uploads')->find(1);

// Get signup creator
$signup = signup::with('creator')->find(1);
```

## REST API Endpoints

### Frontend API Routes

Create these routes in your application for frontend integration:

```php
// routes/api.php
use App\Http\Controllers\SignupController;

Route::post('/signup', [SignupController::class, 'store']);
Route::get('/signup-forms', [SignupController::class, 'forms']);
```

### Example Controller

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Darvis\Mantasignup\Models\signup;
use Illuminate\Http\JsonResponse;

class SignupController extends Controller
{
    /**
     * Store a new signup submission
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'comment' => 'required|string',
            'newsletters' => 'boolean',
        ]);

        // Add IP address and timestamp
        $validated['ip'] = $request->ip();
        $validated['active'] = true;

        $signup = signup::create($validated);

        return response()->json([
            'message' => 'Signup form submitted successfully',
            'id' => $signup->id
        ], 201);
    }

    /**
     * Get available signup forms
     */
    public function forms(): JsonResponse
    {
        $forms = signup::active()
            ->select('id', 'title', 'subtitle', 'content')
            ->get();

        return response()->json($forms);
    }

    /**
     * Get signup by ID
     */
    public function show(int $id): JsonResponse
    {
        $signup = signup::findOrFail($id);

        return response()->json($signup);
    }
}
```

## Validation Rules

### Standard Validation

```php
$rules = [
    'firstname' => 'required|string|max:255',
    'lastname' => 'required|string|max:255',
    'email' => 'required|email|max:255',
    'phone' => 'nullable|string|max:255',
    'company' => 'nullable|string|max:255',
    'subject' => 'required|string|max:255',
    'comment' => 'required|string|max:1000',
    'newsletters' => 'boolean',
];
```

### Extended Validation

```php
$rules = [
    // Basic fields
    'firstname' => 'required|string|max:255',
    'lastname' => 'required|string|max:255',
    'email' => 'required|email|max:255|unique:manta_signups,email',
    
    // Optional fields
    'phone' => 'nullable|string|max:255',
    'company' => 'nullable|string|max:255',
    'address' => 'nullable|string|max:255',
    'zipcode' => 'nullable|string|max:10',
    'city' => 'nullable|string|max:255',
    'country' => 'nullable|string|max:255',
    
    // Message fields
    'subject' => 'required|string|max:255',
    'comment' => 'required|string|max:2000',
    
    // Preferences
    'newsletters' => 'boolean',
    
    // Custom fields
    'option_1' => 'nullable|string|max:1000',
    'option_2' => 'nullable|string|max:1000',
];
```

## Events

### Model Events

```php
use Darvis\Mantasignup\Models\signup;

// Listen for signup creation
signup::created(function ($signup) {
    // Send notification email
    Mail::to(config('manta-signup.email.default_receivers'))
        ->send(new SignupSubmissionMail($signup));
});

// Listen for signup updates
signup::updated(function ($signup) {
    // Log the update
    Log::info('Signup updated', ['id' => $signup->id]);
});
```

## Custom Fields

### Using Option Fields

```php
// Store custom data in option fields
$signup = signup::create([
    'firstname' => 'John',
    'lastname' => 'Doe',
    'email' => 'john@example.com',
    'subject' => 'Product Inquiry',
    'comment' => 'I need more information',
    'option_1' => 'Product A',
    'option_2' => 'Urgent',
    'option_3' => json_encode(['source' => 'website', 'campaign' => 'summer2024'])
]);

// Retrieve custom data
$productInterest = $signup->option_1;
$priority = $signup->option_2;
$metadata = json_decode($signup->option_3, true);
```

### Using JSON Data Field

```php
// Store complex data in JSON field
$signup = signup::create([
    'firstname' => 'John',
    'lastname' => 'Doe',
    'email' => 'john@example.com',
    'subject' => 'Support Request',
    'comment' => 'I need help with...',
    'data' => json_encode([
        'source' => 'signup_form',
        'utm_campaign' => 'spring_promotion',
        'user_agent' => request()->userAgent(),
        'referrer' => request()->header('referer'),
        'custom_fields' => [
            'department' => 'sales',
            'priority' => 'high'
        ]
    ])
]);

// Query JSON data
$salesSignups = signup::whereJsonContains('data->custom_fields->department', 'sales')->get();
```

## Bulk Operations

### Bulk Insert

```php
$signups = [
    [
        'firstname' => 'John',
        'lastname' => 'Doe',
        'email' => 'john@example.com',
        'subject' => 'Inquiry 1',
        'comment' => 'Message 1',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'firstname' => 'Jane',
        'lastname' => 'Smith',
        'email' => 'jane@example.com',
        'subject' => 'Inquiry 2',
        'comment' => 'Message 2',
        'created_at' => now(),
        'updated_at' => now(),
    ]
];

signup::insert($signups);
```

### Bulk Update

```php
// Mark all signups from specific company as processed
signup::where('company', 'Example Corp')
    ->update(['comment_internal' => 'Processed by sales team']);
```

## Export Functions

### CSV Export

```php
use League\Csv\Writer;

public function exportSignups()
{
    $signups = signup::select([
        'firstname', 'lastname', 'email', 'phone', 
        'company', 'subject', 'comment', 'created_at'
    ])->get();

    $csv = Writer::createFromString('');
    $csv->insertOne([
        'First Name', 'Last Name', 'Email', 'Phone',
        'Company', 'Subject', 'Message', 'Date'
    ]);

    foreach ($signups as $signup) {
        $csv->insertOne([
            $signup->firstname,
            $signup->lastname,
            $signup->email,
            $signup->phone,
            $signup->company,
            $signup->subject,
            $signup->comment,
            $signup->created_at->format('Y-m-d H:i:s')
        ]);
    }

    return response($csv->toString())
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="signups.csv"');
}
```

## Security Considerations

### Rate Limiting

```php
// In routes/api.php
Route::middleware(['throttle:10,1'])->group(function () {
    Route::post('/signup', [SignupController::class, 'store']);
});
```

### Input Sanitization

```php
use Illuminate\Support\Str;

$validated['comment'] = Str::limit(strip_tags($validated['comment']), 2000);
$validated['subject'] = strip_tags($validated['subject']);
```

### CSRF Protection

```php
// For web forms
<form method="POST" action="/signup">
    @csrf
    <!-- form fields -->
</form>
```

## Next Steps

- [Learn about usage](usage.md)
- [Understand configuration](configuration.md)
- [View troubleshooting guide](troubleshooting.md)
