# How to Add Images to VentureTech Theme

## Current Images in Use

The theme currently uses these images:

1. **Logo**: `logo.vt.white 2.png` - Used in header and footer
2. **Homepage Hero**: `shutterstock_2437554181 1.png` - Main hero image
3. **Services - IT**: `shutterstock_2360731135 1.png` - IT Specialties section
4. **Services - Marketing**: `shutterstock_2256482287 2.png` - Digital Marketing section
5. **About Page**: `shutterstock_2256482287 3.png` - Company story section

## How to Add New Images

### Method 1: Via File System (Recommended for Development)

1. **Navigate to the images directory:**
   ```bash
   cd /Users/mattvogelsang/Local Sites/venturetech-demo/app/public/wp-content/themes/vt-custom-theme/assets/images/
   ```

2. **Copy your image files to this directory:**
   ```bash
   cp /path/to/your/image.png .
   ```

3. **Use the image in your template:**
   ```php
   <img src="<?php echo get_template_directory_uri(); ?>/assets/images/your-image.png" 
        alt="Descriptive alt text" 
        class="w-full h-auto">
   ```

### Method 2: Via WordPress Media Library (For Content Images)

If you want to use WordPress's built-in media library:

1. **Upload via WordPress Admin:**
   - Go to `Media → Add New`
   - Upload your images
   - Copy the image URL

2. **Use in template or content:**
   ```php
   <img src="<?php echo wp_get_attachment_url(IMAGE_ID); ?>" 
        alt="Description">
   ```

## Image Optimization Best Practices

### Recommended Image Sizes

- **Logo**: 200px wide, transparent PNG
- **Hero Images**: 1920x1080px (16:9 ratio)
- **Section Images**: 800x600px (4:3 ratio)
- **Icons/Small Graphics**: 400x400px

### File Formats

- **Photos**: Use `.jpg` or `.webp` (better compression)
- **Logos/Graphics**: Use `.png` (supports transparency)
- **Icons**: Use `.svg` (scalable, small file size)

### Optimize Before Upload

Use tools to compress images:
- [TinyPNG](https://tinypng.com/) - For PNG/JPG
- [SVGOMG](https://jakearchibald.github.io/svgomg/) - For SVG
- [Squoosh](https://squoosh.app/) - For modern formats like WebP

## Adding Images to Specific Template Files

### Homepage (`page-home.php`)

```php
<!-- Hero Section Image -->
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-image.png" 
     alt="Hero description" 
     class="w-full h-full object-cover">

<!-- Service Card Background -->
<div class="card" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/service-bg.jpg');">
    <!-- Card content -->
</div>
```

### Services Page (`page-services.php`)

```php
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/it-services.jpg" 
     alt="IT Services" 
     class="rounded-2xl w-full h-auto">
```

### About Page (`page-about.php`)

```php
<!-- Team member photo -->
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/team-member.jpg" 
     alt="Team Member Name" 
     class="w-24 h-24 rounded-full object-cover">
```

### Contact Page (`page-contact.php`)

```php
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/office.jpg" 
     alt="Our Office" 
     class="w-full rounded-lg">
```

## Responsive Images

For better performance on mobile devices, use the `srcset` attribute:

```php
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/image-large.jpg"
     srcset="<?php echo get_template_directory_uri(); ?>/assets/images/image-small.jpg 480w,
             <?php echo get_template_directory_uri(); ?>/assets/images/image-medium.jpg 800w,
             <?php echo get_template_directory_uri(); ?>/assets/images/image-large.jpg 1200w"
     sizes="(max-width: 480px) 480px, (max-width: 800px) 800px, 1200px"
     alt="Responsive image"
     class="w-full h-auto">
```

## Using Background Images with Tailwind

```html
<div class="bg-cover bg-center h-96" 
     style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/background.jpg');">
    <!-- Content here -->
</div>
```

## Lazy Loading (Performance)

Add `loading="lazy"` to images below the fold:

```php
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/image.jpg" 
     alt="Description"
     loading="lazy"
     class="w-full">
```

## Common Tailwind Classes for Images

- `w-full` - Full width
- `h-auto` - Maintain aspect ratio
- `object-cover` - Cover container while maintaining aspect ratio
- `object-contain` - Fit within container
- `rounded-lg` - Rounded corners
- `rounded-full` - Circle (for avatars)
- `shadow-lg` - Drop shadow
- `hover:scale-105 transition-transform` - Zoom on hover

## Example: Adding a New Hero Image

1. **Add the image file:**
   ```bash
   cp ~/Downloads/new-hero.jpg assets/images/
   ```

2. **Update `page-home.php`:**
   ```php
   <div class="rounded-2xl overflow-hidden h-96 lg:h-[500px]">
       <img src="<?php echo get_template_directory_uri(); ?>/assets/images/new-hero.jpg" 
            alt="New hero description" 
            class="w-full h-full object-cover"
            loading="eager">
   </div>
   ```

3. **Commit to git:**
   ```bash
   git add assets/images/new-hero.jpg
   git commit -m "Add new hero image"
   ```

## Troubleshooting

### Image not showing?

1. **Check the file path** - Make sure the filename matches exactly (case-sensitive)
2. **Check file permissions** - File should be readable
3. **Clear browser cache** - Hard refresh with `Cmd + Shift + R`
4. **Check console** - Open browser DevTools and look for 404 errors

### Image looks stretched or distorted?

- Use `object-cover` for images that should fill a container
- Use `object-contain` for images that should fit within bounds
- Set specific width/height in your container div

### Images loading slowly?

- Optimize/compress images before upload
- Use WebP format for better compression
- Add `loading="lazy"` for below-the-fold images
- Consider using a CDN

## Need Help?

Check the [WordPress Image Documentation](https://developer.wordpress.org/themes/functionality/media/)

