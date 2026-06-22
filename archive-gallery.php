<?php
/* Template Name: Gallery Page */
get_header();

$theme_assets = get_template_directory_uri() . '/assets/images/';
?>

<div class="gallery-wall bg-white min-h-screen pb-32">

    <!-- Cinematic Hero Section - Matched to reference -->
    <section class="relative h-[55vh] min-h-[450px] flex items-center justify-center overflow-hidden bg-[#1a1a1a]">
        <img src="<?php echo esc_url($theme_assets . 'gallery_hero_custom.jpg'); ?>" class="absolute inset-0 w-full h-full object-cover object-center" alt="Gallery Hero">
        <div class="absolute inset-0 bg-transparent"></div>
        
     
    </section>

    <div class="container mx-auto px-4 max-w-6xl mt-32">
        
        <?php
        $sections = [
            ['title' => 'Flavours', 'slug' => 'flavors'],
            ['title' => 'Interiors', 'slug' => 'interiors'],
            ['title' => 'Events', 'slug' => 'events']
        ];

        foreach ($sections as $section):
        ?>
            <!-- Section: <?php echo esc_html($section['title']); ?> -->
            <div class="mb-40">
                <div class="text-center mb-20">
                    <?php if ($section['slug'] === 'flavors'): ?>
                        <span class="text-[#de4554] font-serif italic text-2xl uppercase mb-3 block">Chatamari The Newari Restuarant</span>
                    <?php endif; ?>
                    <h2 class="text-5xl md:text-7xl font-serif text-[#1a1a1a] font-black tracking-tight leading-none">
                        <?php echo esc_html($section['title']); ?>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-x-12 md:gap-y-20">
                    <?php
                    $args = array(
                        'post_type' => 'gallery',
                        'posts_per_page' => -1,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'gallery_category',
                                'field'    => 'slug',
                                'terms'    => $section['slug'],
                            ),
                        ),
                    );
                    $query = new WP_Query($args);
                    
                    if ($query->have_posts()):
                        while ($query->have_posts()):
                            $query->the_post();
                    ?>
                        <div class="flex flex-col items-center">
                            <div class="w-full aspect-square overflow-hidden bg-stone-100 mb-6 drop-shadow-sm transition-all duration-700 hover:drop-shadow-xl hover:-translate-y-1">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover grayscale-[0.2] hover:grayscale-0 transition-all duration-[1.5s] hover:scale-110']); ?>
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-stone-300 text-5xl">📷</div>
                                <?php endif; ?>
                            </div>
                            <h4 class="text-stone-500 text-xs font-sans uppercase tracking-[0.1em]"><?php the_title(); ?></h4>
                        </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else:
                        // Fallbacks with exact image matching from assets
                        $fallbacks = [
                            'flavors' => [
                                ['title' => 'Newari Khaja Set', 'img' => 'sig-chatamari.jpg'],
                                ['title' => 'Samay Baji', 'img' => 'samay-baji.jpg'],
                                ['title' => 'Buff Chhoila', 'img' => 'sapu-mhicha.jpg'],
                                ['title' => 'Heritage Fish Fry', 'img' => 'heritage-fish-fry.jpg'],
                                ['title' => 'Dried Sukuti', 'img' => 'dried-sukuti.jpg'],
                                ['title' => 'Authentic Bara', 'img' => 'platter.jpg']
                            ],
                            'interiors' => [
                                ['title' => 'Heritage Wall', 'img' => 'interior.jpg'],
                                ['title' => 'Traditional Service', 'img' => 'heritage-girl.jpg'],
                                ['title' => 'Chef Specialty', 'img' => 'about-chef.jpg'],
                                ['title' => 'Kitchen Glimpse', 'img' => 'cooking-lady.jpg']
                            ],
                            'events' => [
                                ['title' => 'Cultural Dance Event', 'img' => 'heritage-dance.jpg'],
                                ['title' => 'Special Anniversary', 'img' => 'anniversary-setup.jpg'],
                                ['title' => 'Birthday Course', 'img' => 'birthday-setup.jpg']
                            ]
                        ];
                        
                        foreach ($fallbacks[$section['slug']] as $item):
                    ?>
                        <div class="flex flex-col items-center">
                            <div class="w-full aspect-square overflow-hidden bg-stone-100 mb-6 drop-shadow-sm transition-all duration-700 hover:drop-shadow-xl hover:-translate-y-1">
                                <img src="<?php echo esc_url($theme_assets . $item['img']); ?>" class="w-full h-full object-cover grayscale-[0.1] hover:grayscale-0 transition-all duration-[1.5s] hover:scale-110" alt="<?php echo esc_attr($item['title']); ?>">
                            </div>
                            <h4 class="text-stone-500 text-xs font-sans uppercase tracking-[0.1em]"><?php echo esc_html($item['title']); ?></h4>
                        </div>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<?php get_footer(); ?>
