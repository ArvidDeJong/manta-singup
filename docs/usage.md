# Usage Guide

This guide explains how to use the Manta Signup Form package.

## Managing Signup Forms

The module provides full CRUD functionality for signup forms via the Manta CMS:

- **List**: Overview of all signup forms
- **Create**: Add new signup form
- **Edit**: Modify existing signup form
- **View**: View signup form details
- **Files**: Upload and manage attachments
- **Settings**: Module-specific configuration

## Managing Submissions

The same applies to signup form submissions:

- Complete signup details from visitors
- Form-specific information
- File management for attachments
- IP tracking for security
- Automatic email notifications

## Programmatic Usage

### Creating Signup Forms

```php
use Darvis\MantaSignup\Models\Signup;

// Create new signup form
$signupForm = Signup::create([
    'title' => 'General Signup Form',
    'subtitle' => 'Get in touch with us',
    'content' => 'Please fill out the form below...',
    'data' => ['required_fields' => ['name', 'email', 'message']]
]);
```

### Handling Submissions

```php
use Darvis\MantaSignup\Models\SignupSubmission;

// Add submission
$submission = SignupSubmission::create([
    'firstname' => 'John',
    'lastname' => 'Doe',
    'email' => 'john@example.com',
    'subject' => 'General Inquiry',
    'comment' => 'I would like more information about...'
]);
```

## Frontend Integration

For frontend signup forms, you can use the submission model directly:

```php
// In your controller
use Darvis\MantaSignup\Models\SignupSubmission;
use Illuminate\Http\Request;

public function store(Request $request)
{
    $validated = $request->validate([
        'firstname' => 'required|string|max:255',
        'lastname' => 'required|string|max:255',
        'email' => 'required|email',
        'subject' => 'required|string|max:255',
        'comment' => 'required|string',
    ]);

    SignupSubmission::create($validated);
    
    return response()->json(['message' => 'Message sent successfully']);
}
```

### Frontend Form Example

```html
<form action="/api/signup" method="POST">
    @csrf
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="firstname">First Name</label>
            <input type="text" name="firstname" id="firstname" required>
        </div>
        <div>
            <label for="lastname">Last Name</label>
            <input type="text" name="lastname" id="lastname" required>
        </div>
    </div>
    
    <div>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>
    </div>
    
    <div>
        <label for="subject">Subject</label>
        <input type="text" name="subject" id="subject" required>
    </div>
    
    <div>
        <label for="comment">Message</label>
        <textarea name="comment" id="comment" rows="5" required></textarea>
    </div>
    
    <button type="submit">Send Message</button>
</form>
```

## Admin Interface

### Accessing the Admin

1. Log in to your Manta CMS admin panel
2. Navigate to the Signup section
3. Use the interface to manage forms and submissions

### Available Routes

All admin routes are protected with staff middleware:

#### Signup Form Management Routes
- `GET /signup` - Signup forms overview
- `GET /signup/create` - Create new signup form
- `GET /signup/{id}` - View signup form details
- `GET /signup/{id}/edit` - Edit signup form
- `GET /signup/{id}/files` - File management
- `GET /signup/settings` - Module settings

## Email Notifications

The package automatically sends email notifications when new submissions are received. Configure email settings in the [configuration file](configuration.md).

## File Uploads

The package supports file uploads for signup form submissions. Files are managed through the Manta CMS file management system.

## Next Steps

- [Understand the database schema](database.md)
- [View troubleshooting guide](troubleshooting.md)
- [Learn about API endpoints](api.md)
