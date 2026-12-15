## Title
**Kalakalan** is a Laravel-based web application for a neighbor to neighbor marketplace where people can post materials they no longer need and others can claim them before they become waste. It's designed to promote community reuse and reduce landfill waste by connecting neighbors who have usable materials with those who need them.

## Members
Name: **Jave Gajelloma**
Name: **Jefferson Bugaling**

### Backend 
The main application is built with Laravel 12, following modern PHP development practices.

### Frontend 
Built with modern JavaScript and Alpine.js for interactive UI components, using Tailwind CSS for styling.

## Key Features

### 1. Material Marketplace
- **Categories**: Paper, Plastic, Metal, Glass, Textiles, Furniture, Electronics, Books, Other
- **Conditions**: Like new, Good, Fair/worn, For parts/scrap
- **Units**: kg, pcs, sack(s), box(es)
- **Offer Type**: each listing is a free donation or a sale with a total asking price
- **Search & Filter**: Browse by category, status, offer type, and keywords

### 2. User Roles & Permissions
- **Resident**: Can post, claim, and manage own listings
- **Junk Shop**: Can claim listings and mark as completed (diversion tracking)
- **School/NGO**: Can claim materials for educational/community use
- **Admin**: Full access to moderate listings and users, export data

### 3. Material Flow Process
1. **Post** - List materials (photo, description, location, contact), as a donation or with a price
2. **Request** - Others propose pickup times, or agree to the listed price
3. **Confirm** - Poster accepts request (contact details revealed)
4. **Coordinate** - Arrange pickup in public locations
5. **Complete** - Poster confirms pickup (tracks diversion metrics)

### 4. Waste Diversion Tracking
- Tracks completed kg-denominated listings for environmental impact reporting
- Admin dashboard shows total diverted materials
- CSV exports available for reporting



## Technical Implementation

### Database Schema
The system uses a comprehensive database with the following key tables:

#### `listings` table:
- Core material information (title, category, condition, quantity)
- Offer type (`donation` or `sale`) with an optional total asking price
- Status tracking (available, requested, claimed, completed)
- Foreign keys to `users` for poster andclaimer
- Timestamps for claims and completions

#### `users` table:
- Standard Laravel authentication fields
- Role-based access (resident, junk_shop, school_ngo, admin)
- Verification status for email and admin approval

### Authentication & Security
- **Email Verification** required for non-admin users
- **Rate Limiting** on login, register, and claim endpoints
- **Middleware**: `EnsureVerifiedUnlessAdmin` for verification enforcement

### Search & Discovery
- **Laravel Scout** integration with SQLite-backed keyword search
- Custom search scope in `Listing` model for title, description, category, location
- Category-based filtering with custom labels and accent colors

### Notifications
- **Laravel Notifications** system with email and database channels
- Queued notifications for async delivery
- Unread notification counting in UI
- Batch marking as read functionality

### Progressive Web App (PWA)
- Service worker for offline functionality
- Manifest file for home screen installation
- Update notifications for version changes

## Analytics & Reporting
- **Admin dashboard** with live statistics
- Category breakdown visualizations
- Export functionality (CSV) for listings and users
- Diversion metrics (kg of materials kept out of landfill)

## Security Features
- **Input validation** with Laravel's request validation
- **Authorization policies** for all CRUD operations
- **Rate limiting** on authentication endpoints
- **Email verification** for account security
- **Session management** with CSRF protection
- **File upload validation** (size, type, storage path)

## Mobile & Responsive Design
- **Mobile-first** approach with responsive breakpoints
- **Touch-friendly** UI elements
- **Offline support** via Service Worker
- **Adaptive layout** for different screen sizes
- **Form validation** with native mobile input types

## Community Features
- **Poster contact details** revealed only after a request is accepted
- **Cash on pickup** for sale listings; the app records the agreed price but never handles the money
- **Public meeting spots** recommended for pickups
- **Safety guidelines** for in-person exchanges
- **Verification badges** for trusted users

## Performance Optimization
- **Validated image uploads** (JPEG, PNG, WebP; 4 MB limit)
- **CSS/JS bundling** with Vite
- **Database indexing** for performance
- **Query optimization** with eager loading
- **Caching** for frequently accessed data

