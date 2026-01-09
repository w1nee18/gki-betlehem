# Routes and Controllers Documentation

This document provides an overview of all the web routes and controllers created for the GK Ibetlehem Church website.

## Controllers Created

### 1. **HomeController**
- **Location**: `app/Http/Controllers/HomeController.php`
- **Methods**:
  - `index()` - Displays the home page

### 2. **AboutController**
- **Location**: `app/Http/Controllers/AboutController.php`
- **Methods**:
  - `history()` - Displays the church history page
  - `mission()` - Displays the mission statement page
  - `vision()` - Displays the vision statement page
  - `staff()` - Displays the staff/team page

### 3. **InfoController**
- **Location**: `app/Http/Controllers/InfoController.php`
- **Methods**:
  - `index()` - Displays the information page

### 4. **ContactController**
- **Location**: `app/Http/Controllers/ContactController.php`
- **Methods**:
  - `index()` - Displays the contact form page
  - `store(Request $request)` - Handles contact form submission (with validation)

### 5. **DownloadsController**
- **Location**: `app/Http/Controllers/DownloadsController.php`
- **Methods**:
  - `index()` - Displays the downloads page

### 6. **GalleryController**
- **Location**: `app/Http/Controllers/GalleryController.php`
- **Methods**:
  - `index()` - Displays the gallery page

---

## Routes Overview

All routes are defined in `routes/web.php`

### Home Route
| Method | URI | Route Name | Controller | Action |
|--------|-----|------------|------------|--------|
| GET | `/` | `home` | HomeController | index |

### About Us Routes
All "About" routes are grouped under the `/about` prefix:

| Method | URI | Route Name | Controller | Action |
|--------|-----|------------|------------|--------|
| GET | `/about/history` | `about.history` | AboutController | history |
| GET | `/about/mission` | `about.mission` | AboutController | mission |
| GET | `/about/vision` | `about.vision` | AboutController | vision |
| GET | `/about/staff` | `about.staff` | AboutController | staff |

### Information Route
| Method | URI | Route Name | Controller | Action |
|--------|-----|------------|------------|--------|
| GET | `/information` | `info` | InfoController | index |

### Downloads Route
| Method | URI | Route Name | Controller | Action |
|--------|-----|------------|------------|--------|
| GET | `/downloads` | `downloads` | DownloadsController | index |

### Gallery Route
| Method | URI | Route Name | Controller | Action |
|--------|-----|------------|------------|--------|
| GET | `/gallery` | `gallery` | GalleryController | index |

### Contact Routes
| Method | URI | Route Name | Controller | Action |
|--------|-----|------------|------------|--------|
| GET | `/contact` | `contact.index` | ContactController | index |
| POST | `/contact` | `contact.store` | ContactController | store |

---

## Using Named Routes in Blade Templates

You can reference these routes in your Blade templates using the `route()` helper function:

```blade
{{-- Home --}}
<a href="{{ route('home') }}">Home</a>

{{-- About Us --}}
<a href="{{ route('about.history') }}">Our History</a>
<a href="{{ route('about.mission') }}">Mission</a>
<a href="{{ route('about.vision') }}">Vision</a>
<a href="{{ route('about.staff') }}">Our Staff</a>

{{-- Information --}}
<a href="{{ route('info') }}">Information</a>

{{-- Downloads --}}
<a href="{{ route('downloads') }}">Downloads</a>

{{-- Gallery --}}
<a href="{{ route('gallery') }}">Gallery</a>

{{-- Contact --}}
<a href="{{ route('contact.index') }}">Contact Us</a>

{{-- Contact Form --}}
<form action="{{ route('contact.store') }}" method="POST">
    @csrf
    <!-- form fields -->
</form>
```

---

## Contact Form Validation

The ContactController includes validation for the contact form with the following rules:

- **name**: Required, string, max 255 characters
- **email**: Required, valid email format, max 255 characters
- **subject**: Optional, string, max 255 characters
- **message**: Required, string

### Example Contact Form

```blade
<form action="{{ route('contact.store') }}" method="POST">
    @csrf
    
    <div>
        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        @error('name')
            <span>{{ $message }}</span>
        @enderror
    </div>
    
    <div>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required>
        @error('email')
            <span>{{ $message }}</span>
        @enderror
    </div>
    
    <div>
        <label for="subject">Subject</label>
        <input type="text" name="subject" id="subject" value="{{ old('subject') }}">
        @error('subject')
            <span>{{ $message }}</span>
        @enderror
    </div>
    
    <div>
        <label for="message">Message</label>
        <textarea name="message" id="message" required>{{ old('message') }}</textarea>
        @error('message')
            <span>{{ $message }}</span>
        @enderror
    </div>
    
    <button type="submit">Send Message</button>
</form>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
```

---

## Next Steps

1. **Update Navigation**: Update your navbar component (`resources/views/components/navbar.blade.php`) to use the named routes
2. **Contact Form**: Implement email sending or database storage in `ContactController@store`
3. **Add Middleware**: Add authentication middleware to routes that require login
4. **Add More Features**: Extend controllers with additional functionality as needed

---

## Verify Routes

To see all registered routes, run:
```bash
php artisan route:list --except-vendor
```

To clear route cache (if needed):
```bash
php artisan route:clear
```
