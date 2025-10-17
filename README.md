# VentureTech WordPress Theme

A modern, responsive WordPress theme built for VentureTech Solutions using Tailwind CSS and Gutenberg blocks.

## Features

- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Custom Page Templates**: Homepage, About, Services, and Contact pages
- **Gutenberg Block Support**: Built with WordPress block editor in mind
- **Modern Typography**: IBM Plex Sans and Cabin fonts
- **Dark Theme**: Professional dark blue-black color scheme
- **Font Awesome Icons**: Integrated icon system
- **SEO Optimized**: Clean, semantic HTML structure

## Theme Structure

```
vt-custom-theme/
├── assets/
│   ├── css/
│   │   └── style.css (compiled CSS)
│   ├── js/
│   │   └── main.js (custom JavaScript)
│   └── images/
├── src/
│   ├── css/
│   │   └── tailwind.css (Tailwind source)
│   └── js/
│       └── main.js (JavaScript source)
├── template-parts/
│   ├── header.php
│   └── footer.php
├── functions.php
├── style.css
├── index.php
├── header.php
├── footer.php
├── page-home.php
├── page-about.php
├── page-services.php
├── page-contact.php
├── tailwind.config.js
├── package.json
└── README.md
```

## Installation

### Local Development (Using Local by Flywheel)

1. **Download Local by Flywheel**: Visit [https://hub.localwp.com/](https://hub.localwp.com/) and download Local
2. **Create New Site**: 
   - Open Local
   - Click "Create a new site"
   - Choose a site name (e.g., "venturetech")
   - Select PHP version 8.0+ and MySQL
3. **Upload Theme**:
   - Navigate to your Local site's `wp-content/themes/` directory
   - Copy the `vt-custom-theme` folder to this location
4. **Activate Theme**:
   - Open your Local site in browser
   - Go to WordPress Admin → Appearance → Themes
   - Activate "VentureTech Custom Theme"

### Production Deployment

#### Upload via SFTP

1. **Connect to Server**:
   ```bash
   sftp -P 50987 matt@35.224.70.159
   ```

2. **Navigate to Themes Directory**:
   ```bash
   cd /path/to/wordpress/wp-content/themes/
   ```

3. **Upload Theme**:
   ```bash
   put -r vt-custom-theme/
   ```

4. **Activate in WordPress Admin**:
   - Login to [https://cc2026.kinsta.cloud/](https://cc2026.kinsta.cloud/)
   - Username: matt
   - Password: ji4GFx7Ika%g4oJk!SA4G2iz
   - Go to Appearance → Themes
   - Activate "VentureTech Custom Theme"

#### Create Pages

1. **Create Homepage**:
   - Go to Pages → Add New
   - Title: "Home"
   - Select "Homepage" template
   - Publish

2. **Create Other Pages**:
   - About (use "About" template)
   - Services (use "Services" template)  
   - Contact (use "Contact" template)

3. **Set Homepage**:
   - Go to Settings → Reading
   - Set "Homepage displays" to "A static page"
   - Select "Home" as homepage

## Development

### Building CSS

The theme uses Tailwind CSS. To rebuild the CSS:

```bash
cd vt-custom-theme
npm install
npm run build
```

### Customization

- **Colors**: Edit `tailwind.config.js` to modify the color scheme
- **Fonts**: Update font imports in `functions.php`
- **Layout**: Modify template files in the root directory
- **Styling**: Edit `src/css/tailwind.css` for custom styles

## Page Templates

### Homepage (`page-home.php`)
- Hero section with company messaging
- Statistics cards (100+ sites, 145% leads, 30 years)
- Services preview with 3 main service cards

### Services (`page-services.php`)
- Detailed service descriptions
- IT Specialties section
- Digital Marketing section
- Career Opportunities section

### About (`page-about.php`)
- Company story and history
- Team member profiles
- Company values and statistics

### Contact (`page-contact.php`)
- Contact form with service selection
- Company information and hours
- Call-to-action sections

## Customization Options

### Header Navigation
Edit `header.php` to modify:
- Logo and branding
- Navigation menu items
- Mobile menu behavior

### Footer
Edit `footer.php` to update:
- Contact information
- Legal links
- Copyright information

### Styling
- Primary colors defined in `tailwind.config.js`
- Custom components in `src/css/tailwind.css`
- Responsive breakpoints configured for mobile, tablet, desktop

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance

- Optimized CSS with Tailwind's utility classes
- Minimal JavaScript for enhanced functionality
- Font loading optimization with preconnect
- Responsive images and lazy loading ready

## Security

- All output properly escaped using WordPress functions
- No direct file access vulnerabilities
- Follows WordPress coding standards
- Sanitized user inputs in forms

## Support

For questions or issues with this theme, please contact the development team.

## License

This theme is proprietary to VentureTech Solutions, LLC.

---

**Server Credentials Reference:**
- WordPress Admin: https://cc2026.kinsta.cloud/
- SFTP: sftp -P 50987 matt@35.224.70.159
- PHPMyAdmin: https://mysqleditor-cc2026.kinsta.cloud/
