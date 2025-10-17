# Images in WordPress Block Theme

## Current Images Available

Your theme has these images in `assets/images/`:

1. **Logo**: `logo.vt.white 2.png` → Renamed to `logo.png`
2. **Hero Image**: `shutterstock_2437554181 1.png` → Used on homepage
3. **IT Services**: `shutterstock_2360731135 1.png`
4. **Digital Marketing**: `shutterstock_2256482287 2.png`
5. **About Page**: `shutterstock_2256482287 3.png`
6. **Additional Images**: `Frame 5.png`, and other variations

## How Images Work in Block Themes

### Method 1: HTML Blocks (Current Approach)
```html
<!-- wp:html -->
<div class="rounded-2xl overflow-hidden h-96">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-image.png" 
         alt="Description" 
         class="w-full h-full object-cover">
</div>
<!-- /wp:html -->
```

### Method 2: WordPress Media Library (Recommended)
1. **Upload images to WordPress**:
   - Go to `Media → Add New`
   - Upload your images
   - Copy the image URL

2. **Use in templates**:
   ```html
   <!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
   <figure class="wp-block-image size-full">
       <img src="https://yoursite.com/wp-content/uploads/2025/01/hero-image.jpg" alt="Description"/>
   </figure>
   <!-- /wp:image -->
   ```

### Method 3: Custom Image Block (Advanced)
Create a custom ACF block for images with fields.

## Current Template Usage

### Homepage (`templates/page-home.html`)
- **Hero Image**: Uses `shutterstock_2437554181 1.png` in HTML block
- **Logo**: Referenced in header/footer template parts

### Header (`parts/header.html`)
- Uses `wp:site-logo` block (you can upload logo in WordPress admin)

### Footer (`parts/footer.html`)
- Uses `wp:site-logo` block

## Adding More Images

### Quick Method:
1. **Copy image to theme folder**:
   ```bash
   cp ~/Downloads/new-image.jpg assets/images/
   ```

2. **Add to template**:
   ```html
   <!-- wp:html -->
   <img src="<?php echo get_template_directory_uri(); ?>/assets/images/new-image.jpg" 
        alt="Description" class="w-full">
   <!-- /wp:html -->
   ```

### WordPress Method:
1. **Upload via admin**: `Media → Add New`
2. **Use in Site Editor**: `Appearance → Site Editor`
3. **Add image block** and select your uploaded image

## Image Optimization

### Recommended Sizes:
- **Hero Images**: 1920x1080px
- **Service Cards**: 800x600px  
- **Logos**: 400x200px
- **Icons**: 64x64px

### File Formats:
- **Photos**: `.jpg` or `.webp`
- **Logos**: `.png` (supports transparency)
- **Icons**: `.svg` (scalable)

## Troubleshooting

### Image not showing?
1. **Check file path** - Make sure filename is correct
2. **Check permissions** - File should be readable
3. **Clear cache** - Hard refresh browser
4. **Check console** - Look for 404 errors

### Images look wrong?
- Add proper CSS classes: `w-full h-auto object-cover`
- Use responsive classes: `h-96 lg:h-[500px]`
- Check container sizing

## Best Practices

1. **Use WordPress Media Library** for content images
2. **Use theme assets** for design elements (logos, backgrounds)
3. **Optimize images** before upload
4. **Add proper alt text** for accessibility
5. **Use responsive images** with `srcset`

## Next Steps

1. **Upload logo to WordPress**: Go to `Customizer → Site Identity → Logo`
2. **Upload hero image**: Go to `Media → Add New`
3. **Edit templates**: Go to `Appearance → Site Editor`
4. **Replace image paths** with uploaded media URLs

Your images are safe and ready to use! 🎉
