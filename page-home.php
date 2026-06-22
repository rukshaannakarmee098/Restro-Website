<?php
/* Template Name: Home Page */
get_header();
?>

<?php
$hero_heading = get_theme_mod('learnwp_hero_heading', 'Experience the flavor of Newari heritage.');
$hero_subtext = get_theme_mod('learnwp_hero_subtext', 'Experience the perfect blend of culinary artistry and refined hospitality in a stunning rooftop setting.');
$hero_image = get_theme_mod('learnwp_hero_image', get_template_directory_uri() . '/assets/images/hero-bg.png');
?>

<!-- Hero Section -->
<section id="hero" class="relative min-h-[90vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="<?php echo esc_url($hero_image); ?>" alt="Restaurant Interior" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-[1px]"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10 text-white pt-20">
        <div class="max-w-4xl mb-12 ml-auto">
            <h1 class="text-4xl md:text-7xl font-black mb-6 leading-tight tracking-tighter uppercase text-white drop-shadow-2xl text-right">
                        Experience the flavor of <br><span class="text-orange-600 italic font-serif">Newari Heritage</span>
            </h1>
            <p class="text-xl text-stone-200 leading-relaxed max-w-2xl font-bold drop-shadow-lg text-right ml-auto">
                <?php echo esc_html($hero_subtext); ?>
            </p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6 mt-20">
            <a href="<?php echo esc_url(home_url('/menu/')); ?>" class="w-full sm:w-auto px-10 py-5 bg-orange-600 rounded-full font-bold hover:bg-orange-700 transition-all text-center shadow-2xl shadow-orange-600/30 active:scale-95 text-lg">
                 Our Menu
            </a>
           
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section id="about" class="py-32 bg-white overflow-hidden relative">
    <!-- Subtle Background Pattern -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ea580c\" fill-opacity=\"1\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4v4H4V4H0V2h4V0h2v2h4v2H6zM36 4v4h-2V4h-4V2h4V0h2v2h4v2h-4z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
            <!-- Image Composition -->
            <div class="relative px-6">
                <div class="relative z-10 grid grid-cols-12 gap-6 items-center">
                    <div class="col-span-10">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/heritage-girl.jpg" alt="Newari Heritage - Traditional Attire" class="rounded-curved-1 shadow-2xl transform -rotate-3 hover:rotate-0 transition-all duration-700 hover:scale-[1.02]">
                    </div>
                    <div class="col-span-6 col-start-7 -mt-24">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/platter.jpg" alt="Authentic Newari Platter" class="rounded-curved-2 shadow-2xl transform rotate-6 hover:rotate-0 transition-all duration-700 hover:scale-[1.02]">
                    </div>
                </div>
                
                <!-- Experience Badge -->
                <div class="absolute -bottom-10 -left-10 bg-orange-600 p-10 rounded-[40px] shadow-2xl z-20 hidden lg:block border-4 border-white">
                    <p class="text-5xl font-black text-white mb-1 leading-none">15+</p>
                    <p class="text-orange-100 text-xs font-bold uppercase tracking-[0.2em]">Years of Craft</p>
                </div>
            </div>
            
            <!-- Content -->
            <div class="space-y-10">
                <div class="space-y-4">
                    <span class="inline-block px-5 py-2 bg-orange-50 text-orange-600 rounded-full font-bold uppercase tracking-widest text-xs border border-orange-100 italic">Since 2010</span>
                    <h2 class="text-5xl md:text-6xl font-black tracking-tighter text-stone-900 leading-none">
                        A Legacy of <br><span class="text-orange-600 italic font-serif">Newari Heritage</span>
                    </h2>
                </div>
                
                <p class="text-xl text-stone-600 leading-relaxed font-medium italic">
                   More than a meal, each Chatamari is a celebration of Newari culture, crafted with local ingredients and generations of culinary tradition.
                </p>
                
                <p class="text-stone-500 leading-relaxed font-bold">
                    Founded in 2010, Chatamari Newari Restuarant has been a cornerstone of the Balambu(देथली) culinary scene. We believe that great food starts with the best ingredients, which is why we partner with local farmers to bring you the freshest produce and authentic Newari spices.
                </p>

              

                <div class="pt-6">
                    <a href="<?php echo esc_url(home_url('/about/')); ?>" class="inline-flex items-center space-x-4 group">
                        <span class="w-16 h-16 bg-stone-900 text-white rounded-full flex items-center justify-center group-hover:bg-orange-600 transition-colors shadow-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 group-hover:translate-x-1 transition-transform">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </span>
                        <span class="text-lg font-black text-stone-900 uppercase tracking-tighter">Learn Our Full Story</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); 
