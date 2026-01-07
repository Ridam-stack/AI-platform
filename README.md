# AI Platform - Complete AI-Powered Web Application

A modern, production-ready AI platform that provides generation-based features including code generation, image generation, text/idea generation, app blueprints, and prompt engineering with a complete authentication, credit system, and admin panel.

## 🚀 Features

### AI Generation Tools
- **AI Code Generator** - Generate clean, production-ready code in multiple languages
- **AI Image Generator** - Create stunning images from text descriptions
- **AI Text/Idea Generator** - Generate creative content, business ideas, and marketing copy
- **AI App Blueprint Generator** - Create detailed app blueprints with tech stack recommendations
- **AI Prompt Generator** - Create optimized prompts for AI tools

### Core Features
- **User Authentication** - Secure login, registration, and JWT-based sessions
- **Credit System** - Flexible credit-based pricing with real-time tracking
- **Pricing Plans** - Multiple tiers (Free, Pro, Master, Godly) with different features
- **Admin Panel** - Complete admin dashboard for user and system management
- **Responsive Design** - Modern, mobile-first UI with dark theme
- **Payment Integration** - Ready for Stripe/PayPal integration

## 🛠️ Tech Stack

### Backend
- **PHP 7.4+** - Core backend logic
- **MySQL** - Database with relational design
- **JWT** - Secure authentication tokens
- **REST API** - Clean API structure

### Frontend
- **HTML5/CSS3** - Modern semantic markup
- **JavaScript ES6+** - Interactive features
- **Font Awesome** - Icon library
- **Responsive Grid** - Mobile-first design

### Design
- **Dark Theme** - Modern dark UI with gradients
- **Animations** - Smooth transitions and micro-interactions
- **Component-based** - Reusable UI components
- **SaaS Style** - Professional B2B design

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled
- PHP extensions: mysqli, json, openssl

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd ai-platform
```

### 2. Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE ai_platform;

# Import database schema
mysql -u root -p ai_platform < database.sql
```

### 3. Configuration
```bash
# Copy and edit configuration
cp config.php.example config.php
```

Edit `config.php` with your database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ai_platform');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 4. Set Permissions
```bash
# Set appropriate permissions
chmod 755 -R .
chmod 644 config.php
```

### 5. Configure Web Server

#### Apache (.htaccess already included)
Ensure mod_rewrite is enabled:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx
Add to your server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 6. Access the Application
Open your browser and navigate to:
```
http://localhost/ai-platform/
```

## 👤 Default Admin Account

- **Email:** admin@aiplatform.com
- **Password:** admin123

⚠️ **Important:** Change the default admin password immediately after installation!

## 📁 Project Structure

```
ai-platform/
├── config.php                 # Main configuration file
├── database.sql              # Database schema
├── index.php                 # Landing page
├── login.php                 # User login
├── register.php              # User registration
├── dashboard.php             # User dashboard
├── pricing.php               # Pricing plans
├── code-generator.php        # AI code generator
├── image-generator.php       # AI image generator
├── text-generator.php        # AI text generator
├── blueprint-generator.php   # AI blueprint generator
├── prompt-generator.php      # AI prompt generator
├── logout.php                # User logout
├── admin/                    # Admin panel
│   └── index.php            # Admin dashboard
├── includes/                 # Reusable components
│   ├── header.php            # Page header
│   └── footer.php            # Page footer
├── assets/                   # Static assets
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   └── js/
│       ├── main.js           # Main JavaScript
│       ├── dashboard.js      # Dashboard functionality
│       ├── generators.js     # Generator tools
│       └── admin.js          # Admin panel
└── api/                      # API endpoints
    ├── get-credits.php       # Get user credits
    ├── get-generation.php    # Get generation details
    └── get-user-stats.php   # User statistics
```

## 💳 Credit System

### Credit Costs
- **Code Generation:** 5 credits
- **Image Generation:** 10 credits
- **Blueprint Generation:** 15 credits
- **Text Generation:** 3 credits
- **Prompt Generation:** 2 credits

### Plan Credits
- **Free:** 100 credits/month
- **Pro:** 2,000 credits/month
- **Master:** 10,000 credits/month
- **Godly:** 50,000 credits/month

## 🔐 Security Features

- **Password Hashing** - Secure password storage with bcrypt
- **JWT Authentication** - Token-based authentication
- **SQL Injection Protection** - Prepared statements and sanitization
- **XSS Protection** - Input sanitization and output encoding
- **CSRF Protection** - Token-based CSRF protection
- **Session Security** - Secure session configuration

## 🎨 Customization

### Branding
Update the following in `config.php`:
```php
define('SITE_NAME', 'Your Platform Name');
define('SITE_URL', 'https://yourdomain.com');
```

### Colors
Modify CSS variables in `assets/css/style.css`:
```css
:root {
    --primary-color: #6366f1;
    --secondary-color: #22d3ee;
    --accent-color: #f59e0b;
    /* ... */
}
```

### AI API Integration
Replace mock functions with real AI API calls:
```php
// Example: OpenAI integration
function generateCode($prompt) {
    $response = openai_api_call($prompt);
    return $response['choices'][0]['text'];
}
```

## 📊 Admin Panel Features

- **User Management** - View, edit, ban/unban users
- **Credit Management** - Add/remove credits manually
- **Plan Management** - Modify pricing and features
- **Generation Logs** - View all AI generations
- **Revenue Analytics** - Track payments and usage
- **System Statistics** - Platform overview metrics

## 🔧 API Integration

### OpenAI Setup
```php
// In config.php
define('OPENAI_API_KEY', 'your-openai-api-key');
```

### Image Generation
```php
// In config.php
define('STABILITY_API_KEY', 'your-stability-api-key');
```

## 📱 Mobile Responsiveness

The platform is fully responsive and works on:
- Desktop (1920px+)
- Laptop (1024px - 1920px)
- Tablet (768px - 1024px)
- Mobile (320px - 768px)

## 🚀 Performance Optimization

- **Database Indexing** - Optimized queries with proper indexes
- **Image Optimization** - Lazy loading and compression
- **CSS Minification** - Optimized stylesheets
- **JavaScript Bundling** - Minified scripts
- **Caching** - Browser and server caching

## 🧪 Testing

### Manual Testing Checklist
- [ ] User registration and login
- [ ] Credit deduction on generation
- [ ] Plan upgrade functionality
- [ ] Admin panel access
- [ ] Responsive design on mobile
- [ ] Form validation
- [ ] Error handling

## 📈 Scaling Considerations

### Database Optimization
- Implement read replicas for high traffic
- Use Redis for session storage
- Implement database connection pooling

### CDN Integration
- Serve static assets via CDN
- Implement image optimization
- Use HTTP/2 for better performance

### Load Balancing
- Horizontal scaling with multiple app servers
- Database sharding for large datasets
- Implement queue system for AI generations

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

For support and questions:
- Email: support@aiplatform.com
- Documentation: Check the `/docs` folder
- Issues: Create an issue on GitHub

## 🔄 Updates

### Version 1.0.0
- Initial release with all core features
- Complete authentication system
- Credit system implementation
- Admin panel
- All 5 AI generation tools
- Responsive design

### Planned Features
- [ ] Real AI API integration
- [ ] WebSocket for real-time updates
- [ ] Advanced analytics dashboard
- [ ] Multi-language support
- [ ] Mobile apps (iOS/Android)
- [ ] Team collaboration features
- [ ] API rate limiting
- [ ] Advanced security features

## 🏆 Acknowledgments

- OpenAI for AI capabilities
- Font Awesome for icons
- Modern CSS techniques
- PHP community
- Open source contributors

---

**Built with ❤️ using PHP, MySQL, and modern web technologies**
