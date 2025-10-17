<?php
/**
 * Template Name: Services
 */

get_header(); ?>

<main class="min-h-screen bg-slate-900 text-white">
    <!-- Hero Section -->
    <section class="hero-gradient py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl lg:text-7xl font-bold mb-8">Our Services</h1>
            <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                Comprehensive recruitment solutions tailored to your industry needs
            </p>
        </div>
    </section>
    
    <!-- IT Specialties Section -->
    <section class="py-20" id="it-specialties">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold mb-6">IT Specialties</h2>
                    <p class="text-lg text-slate-300 mb-8">
                        We specialize in placing top-tier IT professionals across all technology sectors. 
                        From entry-level developers to C-level executives, we have the expertise to 
                        find the perfect match for your technical needs.
                    </p>
                    <ul class="space-y-4 text-slate-300">
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            Software Development & Engineering
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            Cybersecurity & Information Security
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            Cloud Architecture & DevOps
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            Data Science & Analytics
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            IT Management & Leadership
                        </li>
                    </ul>
                </div>
                <div class="bg-vt-card rounded-2xl p-8">
                    <div class="text-center">
                        <i class="fas fa-microchip text-6xl text-blue-400 mb-6"></i>
                        <h3 class="text-2xl font-bold mb-4">Ready to Connect?</h3>
                        <p class="text-slate-300 mb-6">Let us help you find your next IT professional</p>
                        <a href="#" class="btn-primary">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Digital Marketing Section -->
    <section class="py-20 bg-slate-800" id="digital-marketing">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <div class="bg-vt-card rounded-2xl p-8">
                        <div class="text-center">
                            <i class="fas fa-chart-line text-6xl text-blue-400 mb-6"></i>
                            <h3 class="text-2xl font-bold mb-4">Grow Your Business</h3>
                            <p class="text-slate-300 mb-6">Find the marketing talent to drive your growth</p>
                            <a href="#" class="btn-primary">Get Started</a>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="text-4xl font-bold mb-6">Digital Marketing</h2>
                    <p class="text-lg text-slate-300 mb-8">
                        In today's digital landscape, having the right marketing talent is crucial. 
                        We connect you with skilled digital marketing professionals who can 
                        elevate your brand and drive measurable results.
                    </p>
                    <ul class="space-y-4 text-slate-300">
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            Social Media Marketing & Management
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            SEO & Content Marketing
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            PPC & Paid Advertising
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            Marketing Analytics & Data
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-3"></i>
                            Brand Strategy & Creative Direction
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Career Opportunities Section -->
    <section class="py-20" id="career-opportunities">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-6">Career Opportunities</h2>
                <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                    Whether you're looking for your next career move or seeking to fill a key position, 
                    we have the network and expertise to make the perfect match.
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="card text-center">
                    <i class="fas fa-user-tie text-4xl text-blue-400 mb-4"></i>
                    <h3 class="text-xl font-bold mb-4">For Job Seekers</h3>
                    <p class="text-slate-300 mb-6">
                        Access exclusive opportunities with top companies and get personalized 
                        career guidance from our expert recruiters.
                    </p>
                    <a href="#" class="text-blue-400 hover:text-blue-300">Explore Jobs →</a>
                </div>
                
                <div class="card text-center">
                    <i class="fas fa-building text-4xl text-blue-400 mb-4"></i>
                    <h3 class="text-xl font-bold mb-4">For Employers</h3>
                    <p class="text-slate-300 mb-6">
                        Find the right talent quickly with our streamlined recruitment process 
                        and extensive candidate database.
                    </p>
                    <a href="#" class="text-blue-400 hover:text-blue-300">Post a Job →</a>
                </div>
                
                <div class="card text-center">
                    <i class="fas fa-handshake text-4xl text-blue-400 mb-4"></i>
                    <h3 class="text-xl font-bold mb-4">Partnership</h3>
                    <p class="text-slate-300 mb-6">
                        Build long-term relationships with our team to ensure ongoing 
                        recruitment success for your organization.
                    </p>
                    <a href="#" class="text-blue-400 hover:text-blue-300">Partner With Us →</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
