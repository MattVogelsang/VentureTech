<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="bg-slate-900 border-b border-slate-700 sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center space-x-3">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.vt.white 2.png" 
                         alt="VentureTech Solutions Logo" 
                         class="h-10 w-auto">
                    <span class="text-white font-bold text-lg hidden sm:inline">VENTURETECH SOLUTIONS</span>
                </a>
            </div>
            
            <!-- Navigation -->
            <nav class="hidden md:flex items-center space-x-8">
                <a href="#it-specialties" class="text-white hover:text-blue-400 transition-colors">IT Specialties</a>
                <span class="text-slate-400">|</span>
                <a href="#digital-marketing" class="text-white hover:text-blue-400 transition-colors">Digital Marketing</a>
                <span class="text-slate-400">|</span>
                <a href="#career-opportunities" class="text-white hover:text-blue-400 transition-colors">Career Opportunities</a>
            </nav>
            
            <!-- Mobile menu button -->
            <button class="md:hidden text-white" id="mobile-menu-button">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
        
        <!-- Mobile menu -->
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-slate-800">
                <a href="#it-specialties" class="block px-3 py-2 text-white hover:text-blue-400">IT Specialties</a>
                <a href="#digital-marketing" class="block px-3 py-2 text-white hover:text-blue-400">Digital Marketing</a>
                <a href="#career-opportunities" class="block px-3 py-2 text-white hover:text-blue-400">Career Opportunities</a>
            </div>
        </div>
    </div>
</header>
