<?php
/* Template Name: About Page */
get_header();
?>

<!-- Hero section -->
<?php $hero_img = get_theme_mod('learnwp_hero_image', get_template_directory_uri() . '/assets/images/hero-bg.png'); ?>
<section class="relative py-24 bg-stone-900 overflow-hidden">
    <div class="absolute inset-0 opacity-40">
        <img src="<?php $upload_dir = wp_upload_dir(); echo esc_url($upload_dir['baseurl'] . '/2026/03/ruks.jpg'); ?>" alt="About Hero" class="w-full h-full object-cover">
        <div class="absolute inset-0 'bg-gradient-to-b' from-stone-900 via-stone-900/80 to-stone-900"></div>
    </div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 uppercase tracking-tighter">
            Our <span class="text-orange-600 italic font-serif">Story</span>
        </h1>
        <div class="flex items-center justify-center space-x-2 text-orange-200 font-bold uppercase tracking-widest text-sm">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">About Us</span>
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section id="about" class="py-32 bg-white overflow-hidden relative">
    <!-- Subtle Background Pattern -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ea580c\" fill-opacity=\"1\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4v4H4V4H0V2h4V0h2v2h4v2H6zM36 4v4h-2V4h-4V2h4V0h2v2h4v2h-4z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
            <!-- Image Composition: Row-based Enhanced Layout -->
            <div class="relative space-y-10">
                <div class="flex flex-col gap-6">
                    <!-- Main Atmosphere Image: Wider display -->
                    <div class="rounded-curved-2 shadow-xl overflow-hidden transform hover:scale-[1.01] transition-all duration-700">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/interior.jpg" alt="Restaurant Interior" class="w-full 'h-[320px]' object-cover object-center">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Culinary Art -->
                        <div class="rounded-curved-1 shadow-2xl overflow-hidden transform hover:-translate-y-2 transition-all duration-700 border-2 border-white">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/samay-baji.jpg" alt="Authentic Newari Samay Baji Platter" class="w-full 'h-[280px]' object-cover object-center">
                        </div>
                        
                        <!-- Heritage Culture -->
                        <div class="rounded-curved-1 shadow-2xl overflow-hidden transform hover:-translate-y-2 transition-all duration-700 border-2 border-white">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/heritage-dance.jpg" alt="Newari Cultural Heritage" class="w-full 'h-[280px]' object-cover object-center">
                        </div>
                    </div>
                </div>

                <!-- Experience Badge: Separated and non-collapsing -->
                <div class="bg-stone-900 border-l-8 border-orange-600 p-8 rounded-2xl shadow-xl inline-block w-full sm:w-auto transform hover:scale-[1.02] transition-all duration-500">
                    <div class="flex items-center space-x-6">
                        <div>
                            <p class="text-4xl font-black text-white leading-none italic font-serif">15+</p>
                            <p class="text-orange-500 text-[10px] font-bold uppercase tracking-widest">Years Experience</p>
                        </div>
                        <div class="h-10 'w-[1px]' bg-stone-700"></div>
                        <p class="text-stone-400 text-xs font-medium 'max-w-[200px]'>Preserving the authentic culinary arts of the Newari culture in Balambu (देथली).</p>
                    </div>
                </div>
            </div>
            
                <div class="space-y-10">
                <div class="space-y-4">
                    <span class="inline-block px-5 py-2 bg-orange-50 text-orange-600 rounded-full font-bold uppercase tracking-widest text-xs border border-orange-100 italic">Est. 2010 • Balambu (देथली)</span>
                    <h2 class="text-5xl md:text-6xl font-black tracking-tighter text-stone-900 leading-none">
                        A Journey Into <br><span class="text-orange-600 italic font-serif">Newari Culinary Soul</span>
                    </h2>
                </div>
                
                <p class="text-xl text-stone-600 leading-relaxed font-medium italic">
                    Newari cuisine is not just food; it's a vibrant tapestry of culture, communal harmony, and ancient spice-craft. At Chatamari, we bring the deep-rooted flavors of the Kathmandu Valley to your table.
                </p>
                
                <div class="space-y-6 text-stone-500 leading-relaxed font-bold">
                    <p>
                        Our story begins in the heart of Balambu (देथली), where every meal is a celebration. Newari food is renowned for its diverse array of flavors—from the delicate, rice-based <span class="text-stone-900">Chatamari</span> (often called the 'Newari Pizza') to the robust, spicy kick of <span class="text-stone-900">Chhoyila</span> (marinated buffalo meat). We pride ourselves on preserving the communal spirit of <span class="text-stone-900">Samay Baji</span>, a ritualized set of dishes featuring beaten rice, black soy beans, ginger, and garlic, which represents the balance of life.
                    </p>
                    <p>
                        Beyond the main courses, our menu features treasures like <span class="text-stone-900">Sapu Mhicha (Stuffed Buffalo Tripe) – Traditional Newari delicacy made with minced buffalo meat stuffed inside buffalo tripe, wrapped in leaf and deep fried with aromatic spices.</span> (bamboo shoot and potato soup) with its distinct sour aroma, and <span class="text-stone-900">Bara</span> (lentil patties) that are crispy on the outside and soft within. Each ingredient is chosen with intent—mustard oil for its pungent warmth, turmeric for its healing properties, and the unique Newari 'Szechuan' pepper (Timmur) for its tingling citrus notes.
                    </p>
                    <p>
                        In our kitchen, traditional methods are sacred. Our restaurant is a tribute to the "Bhoj" culture—the Newari tradition of long, joyful feasts shared with family and friends. When you dine with us, you aren't just a customer; you're a guest in a Newari home, experiencing the warmth of a culture that has perfected the art of hospitality over centuries.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 py-4">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 'flex-shrink-0' bg-stone-900 text-white rounded-2xl flex items-center justify-center font-bold text-xl">01</div>
                        <div>
                            <h4 class="font-black text-stone-900 text-lg uppercase tracking-tight">Authentic Spices</h4>
                            <p class="text-sm text-stone-500 font-bold">Hand-ground spices for true flavor.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 'flex-shrink-0' bg-orange-600 text-white rounded-2xl flex items-center justify-center font-bold text-xl">02</div>
                        <div>
                            <h4 class="font-black text-stone-900 text-lg uppercase tracking-tight">Master Chefs</h4>
                            <p class="text-sm text-stone-500 font-bold">Years of heritage in every dish.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Culinary Master Section -->
<section class="py-32 bg-white overflow-hidden relative">
    <!-- Decorative background elements -->
    <div class="absolute top-0 left-0 w-1/3 h-full bg-orange-50/50 skew-x-12 transform origin-top-left"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <!-- Content Side -->
            <div class="space-y-12 order-2 lg:order-1">
                <div class="space-y-6">
                    <h3 class="text-orange-600 font-black uppercase tracking-widest text-sm flex items-center">
                        <span class="w-12 'h-[2px]' bg-orange-600 mr-4"></span>
                        Our Culinary Master
                    </h3>
                    <h2 class="text-5xl md:text-6xl font-black text-stone-900 leading-tight tracking-tighter">
                        Crafting Memories, <br><span class="text-orange-600 italic font-serif underline decoration-stone-200">One Dish at a Time</span>
                    </h2>
                </div>

                <div class="space-y-8 text-lg text-stone-600 leading-relaxed font-medium">
                    <p>
                        With over two decades of culinary expertise, our Head Chef brings the secrets of the Balambu kitchens to your table. Her philosophy is simple: honor the tradition, source local, and never compromise on the harmony of spices.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-10 py-6 border-y border-stone-100">
                        <div class="space-y-2">
                            <p class="text-3xl font-black text-stone-900">10+</p>
                            <p class="text-xs font-bold uppercase tracking-widest text-stone-400">Years Exp.</p>
                        </div>
                        <div class="space-y-2">
                            <p class="text-3xl font-black text-orange-600">20+</p>
                            <p class="text-xs font-bold uppercase tracking-widest text-stone-400">Recipes Refined</p>
                        </div>
                    </div>

                 
                </div>
            </div>

            <!-- Image Side -->
            <div class="relative order-1 lg:order-2">
                <div class="relative group">
                    <div class="absolute -inset-4 'bg-gradient-to-r' from-orange-600/20 to-amber-500/20 'rounded-[2rem]' blur-2xl group-hover:blur-3xl transition-all duration-700 opacity-0 group-hover:opacity-100"></div>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-chef.jpg" alt="Master Chef" class="relative w-full h-auto rounded-3xl shadow-2xl transform hover:scale-[1.02] transition-all duration-1000 z-10">
                </div>
                <!-- Decorative Badge -->
                <div class="absolute -bottom-12 -left-12 bg-stone-900 text-white p-12 rounded-full shadow-2xl z-20 hidden xl:block">
                    <p class="text-sm font-bold uppercase tracking-[0.3em] mb-1">Executive Chef</p>
                    <p class="text-3xl font-black italic font-serif text-orange-500">Master of Heritage</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Experience Section -->

<!-- Facilities & Amenities Section -->
<section class="py-24 bg-white relative border-t border-stone-100">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-stone-900 uppercase tracking-tighter">
                Available <span class="text-orange-600 italic font-serif">Facilities</span>
            </h2>
            <p class="text-stone-500 font-bold mt-4 max-w-2xl mx-auto">Everything we offer to ensure you have the most comfortable, enjoyable, and authentic dining experience.</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start">
            <div class="w-full lg:w-[55%] xl:w-[60%]">
                <div class="columns-1 md:columns-2 lg:columns-2 xl:columns-2 gap-6 space-y-6">
                    <?php
                    $facilities = [
                        'Service options' => ['No-contact delivery', 'Delivery', 'Takeaway', 'Dine-in'],
                        'Highlights' => ['Fireplace', 'Great coffee', 'Great dessert', 'Great tea selection', 'Live music', 'Sport'],
                        'Popular for' => ['Lunch', 'Dinner', 'Solo dining'],
                        'Offerings' => ['Alcohol', 'All you can eat', 'Beer', 'Coffee', 'Private dining room', 'Quick bite', 'Small plates', 'Spirits', 'Vegan options', 'Vegetarian options', 'Wine'],
                        'Dining options' => ['Brunch', 'Lunch', 'Dinner', 'Counter service', 'Dessert', 'Seating', 'Table service'],
                        'Amenities' => ['Bar on site', 'Gender-neutral toilets', 'Toilet', 'Free Wi-Fi'],
                        'Atmosphere' => ['Casual', 'Cosy', 'Quiet', 'Trendy'],
                        'Crowd' => ['Family friendly', 'Groups', 'LGBTQ+ friendly', 'Transgender safe space'],
                        'Planning' => ['Dinner reservations recommended', 'Accepts reservations'],
                        'Payments' => ['Cheques', 'Credit cards', 'Debit cards', 'NFC mobile payments'],
                        'Children' => ['Good for kids'],
                        'Parking' => ['Free of charge street parking', 'Free parking lot', 'Plenty of parking'],
                        'Pets' => ['Dogs allowed']
                    ];

                    foreach($facilities as $category => $items):
                    ?>
                    <div class="bg-stone-50 rounded-3xl p-6 xl:p-8 border border-stone-100 shadow-sm hover:shadow-md transition-shadow break-inside-avoid relative overflow-hidden group">
                        <!-- Subtle Accent -->
                        <div class="absolute -right-4 -top-4 w-16 h-16 bg-orange-600/5 rounded-full group-hover:scale-[2.5] transition-transform duration-700 pointer-events-none"></div>
                        
                        <h3 class="text-lg font-black text-stone-900 uppercase tracking-tight mb-5 flex items-center relative z-10">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-600 mr-3"></span>
                            <?php echo esc_html($category); ?>
                        </h3>
                        <ul class="space-y-3 relative z-10">
                            <?php foreach($items as $item): ?>
                            <li class="flex items-start text-stone-600 font-bold text-sm leading-snug">
                                <svg class="w-4 h-4 text-orange-500 mr-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                <?php echo esc_html($item); ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="w-full lg:w-[45%] xl:w-[40%] sticky top-12 mt-8 lg:mt-0 z-20">
                <div class="relative 'rounded-[2rem]' overflow-hidden shadow-2xl group border-[6px] border-white transform hover:-translate-y-2 transition-transform duration-700 bg-stone-100 p-1">
                    <img src="<?php $upload_dir = wp_upload_dir(); echo esc_url($upload_dir['baseurl'] . '/2026/03/facilities-corner.jpg'); ?>" alt="Traditional Dining Area" class="w-full 'h-[500px]' 'lg:h-[800px]' object-cover object-center rounded-[1.6rem] group-hover:scale-105 transition-transform duration-1000">
                    <div class="absolute inset-x-1 bottom-1 h-1/2 'bg-gradient-to-t' from-stone-900/90 via-stone-900/40 to-transparent opacity-80 rounded-b-[1.8rem]"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <span class="text-white/80 text-xs font-bold uppercase tracking-widest mb-1 block drop-shadow-md">Seating</span>
                        <p class="text-white font-black text-2xl leading-tight font-serif drop-shadow-md">Traditional Floor Cushions</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-24 bg-stone-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Mission -->
            <div class="bg-white p-10 rounded-[40px] shadow-sm border border-stone-100 hover:shadow-xl transition-all duration-500 group">
                <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-orange-600 group-hover:text-white transition-colors duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                    </svg>
                </div>
                <h3 class="text-2xl font-black text-stone-900 mb-4 uppercase tracking-tight">Our Mission</h3>
                <p class="text-stone-500 leading-relaxed font-bold">
                    To preserve and share the authentic flavors of Newari cuisine while providing an exceptional dining experience that celebrates our rich cultural heritage.
                </p>
            </div>

            <!-- Quality -->
            <div class="bg-white p-10 rounded-[40px] shadow-sm border border-stone-100 hover:shadow-xl transition-all duration-500 group">
                <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-orange-600 group-hover:text-white transition-colors duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-black text-stone-900 mb-4 uppercase tracking-tight">Pure Quality</h3>
                <p class="text-stone-500 leading-relaxed font-bold">
                    We source only the finest local ingredients and traditional spices, ensuring every Chatamari served is a masterpiece of quality and taste.
                </p>
            </div>

            <!-- Hospitality -->
            <div class="bg-white p-10 rounded-[40px] shadow-sm border border-stone-100 hover:shadow-xl transition-all duration-500 group">
                <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-orange-600 group-hover:text-white transition-colors duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-black text-stone-900 mb-4 uppercase tracking-tight">Warm Hospitality</h3>
                <p class="text-stone-500 leading-relaxed font-bold">
                    Our restaurant is more than a place to eat—it's a home where every guest is treated like family with the warmth of Newari hospitality.
                </p>
            </div>
        </div>
    </div>
</section>


<?php get_footer(); ?>