<?php
/* Template Name: Menu Page */
/**
 * The template for displaying the Heritage Menu.
 * Redesigned with a vibrant, editorial bento-box style and structured list.
 */
get_header();

// Configuration & State
$show_prices  = get_theme_mod('menu_show_prices', true);
$upload_dir   = wp_upload_dir();
$base_upload  = $upload_dir['baseurl'] . '/2026/03/';
$theme_assets = get_template_directory_uri() . '/assets/images/';

// Fetch Categories
$categories = get_terms([
    'taxonomy'   => 'menu_category',
    'hide_empty' => true,
    'orderby'    => 'name',
]);

/**
 * Helper: Resolve Heritage Image based on plate name
 */
function get_heritage_fallback($title, $theme_assets, $base_upload) {
    $title_check = strtolower($title);
    $map = [
        'chatamari'   => $theme_assets . 'sig-chatamari.jpg',
        'sapu mhicha' => $theme_assets . 'sapu-mhicha.jpg',
        'sapumhicha'  => $theme_assets . 'sapu-mhicha.jpg',
        'fish'        => $theme_assets . 'heritage-fish-fry.jpg',
        'sukuti'      => $theme_assets . 'dried-sukuti.jpg',
        'chyang'      => $base_upload . 'chyang.jpg',
        'aila'        => $base_upload . 'chyang.jpg',
        'thwon'       => $base_upload . 'chyang.jpg',
        'yomari'      => $base_upload . 'yomari.jpeg',
        'choila'      => $base_upload . 'choila.jpeg',
        'wo'          => $base_upload . 'wo.jpeg',
        'baji'        => $theme_assets . 'samay-baji.jpg',
    ];

    foreach ($map as $key => $url) {
        if (strpos($title_check, $key) !== false) return $url;
    }
    return 'https://images.unsplash.com/photo-1555126634-323283e090fa?auto=format&fit=crop&q=80&w=1000';
}
?>

<div class="menu-editorial bg-[#fcf8f2] text-[#1a1a1a] selection:bg-[#9c341a] selection:text-[#fcf8f2]">

    <!-- Full-Width Banner Hero Section -->
    <header class="w-full bg-[#fcf8f2] mb-12 shadow-sm border-b border-black/5 overflow-hidden">
        <div class="relative h-[45vh] max-h-[450px] min-h-[350px] w-full bg-[#1a1a1a]">
            <!-- Background Image -->
            <img src="<?php echo esc_url($theme_assets . 'menu_banner_dark.png'); ?>" class="absolute inset-0 w-full h-full object-cover object-center" alt="The Menu - Newari Cuisine">
            
            <!-- Dark Overlay Gradient -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent"></div>
            
            <!-- Banner Content -->
            <div class="absolute bottom-0 w-full">
                <div class="max-w-5xl mx-auto px-4 md:px-8 pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
                    
               
                    
                </div>
            </div>
        </div>
        
        <!-- Breadcrumb Bar -->
        
        
        <!-- Timings & Action -->
        <div class="max-w-5xl mx-auto px-4 md:px-8 py-8 bg-white shadow-sm border border-black/5 mt-0">
            <div class="flex justify-around items-center mb-8 text-[#1a1a1a]">
                <div class="text-center">
                    <svg class="w-8 h-8 md:w-10 md:h-10 text-[#de4554] mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-xs text-gray-500 font-medium">Opening Time: 11:00 am</span>
                </div>
                <div class="text-center">
                    <svg class="w-8 h-8 md:w-10 md:h-10 text-[#de4554] mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-xs text-gray-500 font-medium">Closing Time: 21:00 pm</span>
                </div>
                
            </div>
            
            <hr class="border-t border-[#1a1a1a]/10 mb-9">
            
            <a href="https://www.google.com/maps/place/Chatamari+The+Newari+Restaurant/@27.6882421,85.24633,17z/data=!3m1!4b1!4m6!3m5!1s0x39eb230af69f40cd:0x74022aea838cd274!8m2!3d27.6882421!4d85.24633!16s%2Fg%2F11s7q1sj7n?entry=ttu" target="_blank" rel="noopener noreferrer" class="block w-full text-center bg-[#de4554] text-white font-bold tracking-widest text-sm uppercase py-4 rounded shadow-md hover:bg-[#c94151] transition-colors">
                VIEW ON MAP
            </a>
        </div>
    </header>

    <!-- Pill Navigation -->
    <nav class="sticky top-4 z-50 px-4 md:px-8 mb-16 pointer-events-none">
        <div class="max-w-5xl mx-auto flex justify-center">
            <div class="bg-white/90 backdrop-blur-xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] p-2 rounded-full border border-black/5 flex items-center gap-2 overflow-x-auto no-scrollbar pointer-events-auto">
                <a href="#all" class="nav-pill active shrink-0 px-6 py-3 rounded-full text-sm font-bold tracking-widest uppercase transition-all duration-300 bg-[#1a1a1a] text-[#fcf8f2]">
                    Entire Menu
                </a>
                <a href="#special-events" class="nav-pill shrink-0 px-6 py-3 rounded-full text-sm font-bold tracking-widest uppercase transition-all duration-300 text-[#1a1a1a]/60 hover:text-[#1a1a1a] hover:bg-black/5">
                    Special Events
                </a>
                <?php if (!empty($categories)): foreach ($categories as $cat): ?>
                    <a href="#<?php echo sanitize_title($cat->name); ?>" class="nav-pill shrink-0 px-6 py-3 rounded-full text-sm font-bold tracking-widest uppercase transition-all duration-300 text-[#1a1a1a]/60 hover:text-[#1a1a1a] hover:bg-black/5">
                        <?php echo esc_html($cat->name); ?>
                    </a>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </nav>

    <!-- Editorial Menu Layout -->
    <main class="max-w-5xl mx-auto px-4 md:px-8 pb-32 space-y-32">
        
        <?php
        // Fetch values from Theme Customizer
        $anni_items_string = get_theme_mod('anniversary_items', 'Sagun, Welcome Drinks (Tea/Coffee/Juice), Snacks (Egg Bara/Egg Chatamari), Main Dish (Buff/Chi./Duck Samayebaji), Dessert (Yomari/Dahi)');
        $anni_items = array_map('trim', explode(',', $anni_items_string));
        $anni_p_buff = get_theme_mod('anniversary_price_buff', '500');
        $anni_p_chicken = get_theme_mod('anniversary_price_chicken', '550');
        $anni_p_duck = get_theme_mod('anniversary_price_duck', '600');

        $birth_items_string = get_theme_mod('birthday_items', 'Sagun, Welcome Drinks (Tea/Coffee/Juice), Snacks (Egg Bara/Egg Chatamari), Main Course (Buff / Chicken Chatamari Set) (4 persons), Dessert (Yomari/Dahi)');
        $birth_items = array_map('trim', explode(',', $birth_items_string));
        $birth_p_buff = get_theme_mod('birthday_price_buff', '500');
        $birth_p_chicken = get_theme_mod('birthday_price_chicken', '550');
        ?>
        <!-- Special Event Course Section -->
        <section id="special-events" class="menu-category-block scroll-mt-40 pt-10">
            <div class="flex flex-col md:flex-row items-start md:items-center gap-6 md:gap-8 mb-10">
                <h2 class="text-4xl md:text-5xl font-black text-[#de4554] uppercase tracking-tighter shadow-sm">
                    Special Event Course
                </h2>
                <div class="hidden md:block flex-grow h-1.5 rounded-full bg-[#de4554]/10"></div>
                <span class="text-xs md:text-sm font-bold tracking-widest text-[#de4554] uppercase border-[3px] border-[#de4554]/20 px-5 py-2 rounded-full whitespace-nowrap bg-white">Birthday / Anniversary</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Anniversary Course -->
                <div class="border-[3px] border-[#de4554] rounded-3xl p-6 md:p-8 bg-white relative overflow-hidden group hover:shadow-[0_20px_50px_rgba(222,69,84,0.15)] hover:-translate-y-2 transition-all duration-500">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-[#de4554] rounded-full group-hover:scale-[3] transition-transform duration-[800ms] opacity-5"></div>
                    <div class="absolute right-0 top-0 w-24 h-24 bg-[url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23de4554\' stroke-width=\'1\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6\'/%3E%3C/svg%3E')] opacity-[0.03] rotate-12 scale-150"></div>
                    
                    <h3 class="text-2xl md:text-3xl font-black uppercase text-[#1a1a1a] mb-6 relative z-10 border-b-2 border-dashed border-[#de4554]/30 pb-4">
                        Anniversary Course
                    </h3>

                    <!-- Added image of the Anniversary Setup -->
                    <div class="mb-6 relative z-10 rounded-2xl overflow-hidden shadow-sm border border-[#de4554]/10">
                        <img src="<?php echo esc_url($theme_assets . 'anniversary-setup.jpg'); ?>" alt="Anniversary Configuration Setup" class="w-full h-48 sm:h-56 object-cover object-center group-hover:scale-105 transition-transform duration-700">
                    </div>
                    
                    <div class="space-y-4 mb-8 relative z-10">
                        <?php foreach($anni_items as $item): ?>
                            <p class="text-stone-700 font-bold text-sm md:text-base flex items-start"><span class="text-[#de4554] mr-3 font-serif mt-0.5">✦</span> <span><?php echo esc_html($item); ?></span></p>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="bg-[#fcf8f2] rounded-[1.5rem] p-6 relative z-10 border-[2px] border-[#de4554]/10 shadow-[inset_0_2px_10px_rgba(0,0,0,0.02)]">
                        <div class="flex justify-between items-center mb-4">
                            <span class="font-black text-[#1a1a1a] uppercase tracking-wide text-lg flex items-center leading-none">Buff</span>
                            <span class="font-black text-[#de4554] text-xl leading-none">Rs. <?php echo esc_html($anni_p_buff); ?> <span class="text-[10px] uppercase tracking-widest text-[#de4554]/70 ml-1">/person</span></span>
                        </div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="font-black text-[#1a1a1a] uppercase tracking-wide text-lg flex items-center leading-none">Chicken</span>
                            <span class="font-black text-[#de4554] text-xl leading-none">Rs. <?php echo esc_html($anni_p_chicken); ?> <span class="text-[10px] uppercase tracking-widest text-[#de4554]/70 ml-1">/person</span></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-black text-[#1a1a1a] uppercase tracking-wide text-lg flex items-center leading-none">Duck</span>
                            <span class="font-black text-[#de4554] text-xl leading-none">Rs. <?php echo esc_html($anni_p_duck); ?> <span class="text-[10px] uppercase tracking-widest text-[#de4554]/70 ml-1">/person</span></span>
                        </div>
                    </div>
                </div>

                <!-- Birthday Course -->
                <div class="border-[3px] border-[#de4554] rounded-3xl p-6 md:p-8 bg-white relative overflow-hidden group hover:shadow-[0_20px_50px_rgba(222,69,84,0.15)] hover:-translate-y-2 transition-all duration-500 flex flex-col">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-[#de4554] rounded-full group-hover:scale-[3] transition-transform duration-[800ms] opacity-5"></div>
                    <div class="absolute right-0 top-0 w-24 h-24 bg-[url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23de4554\' stroke-width=\'1\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\'/%3E%3Ccircle cx=\'12\' cy=\'7\' r=\'4\'/%3E%3C/svg%3E')] opacity-[0.03] rotate-[-12deg] scale-150"></div>
                    
                    <h3 class="text-2xl md:text-3xl font-black uppercase text-[#1a1a1a] mb-6 relative z-10 border-b-2 border-dashed border-[#de4554]/30 pb-4">
                        Birthday Course
                    </h3>
                    
                    <!-- Added image of the Birthday Setup -->
                    <div class="mb-6 relative z-10 rounded-2xl overflow-hidden shadow-sm border border-[#de4554]/10">
                        <img src="<?php echo esc_url($theme_assets . 'birthday-setup.jpg'); ?>" alt="Birthday Configuration Setup" class="w-full h-48 sm:h-56 object-cover object-center group-hover:scale-105 transition-transform duration-700">
                    </div>
                    
                    <div class="space-y-4 mb-8 relative z-10 flex-grow">
                        <?php foreach($birth_items as $item): ?>
                            <p class="text-stone-700 font-bold text-sm md:text-base flex items-start"><span class="text-[#de4554] mr-3 font-serif mt-0.5">✦</span> <span><?php echo esc_html($item); ?></span></p>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="bg-[#fcf8f2] rounded-[1.5rem] p-6 relative z-10 border-[2px] border-[#de4554]/10 shadow-[inset_0_2px_10px_rgba(0,0,0,0.02)] mt-auto">
                        <div class="flex justify-between items-center mb-4">
                            <span class="font-black text-[#1a1a1a] uppercase tracking-wide text-lg leading-none">Buff</span>
                            <span class="font-black text-[#de4554] text-xl leading-none">Rs. <?php echo esc_html($birth_p_buff); ?> <span class="text-[10px] uppercase tracking-widest text-[#de4554]/70 ml-1">/person</span></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-black text-[#1a1a1a] uppercase tracking-wide text-lg leading-none">Chicken</span>
                            <span class="font-black text-[#de4554] text-xl leading-none">Rs. <?php echo esc_html($birth_p_chicken); ?> <span class="text-[10px] uppercase tracking-widest text-[#de4554]/70 ml-1">/person</span></span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <?php if (!empty($categories)): foreach ($categories as $category): ?>
            <section id="<?php echo sanitize_title($category->name); ?>" class="menu-category-block scroll-mt-40">
                
                <!-- Category Title -->
                <div class="flex items-center gap-8 mb-10">
                    <h2 class="text-4xl md:text-4xl font-black text-[#1a1a1a] uppercase tracking-tighter">
                        <?php echo esc_html($category->name); ?>
                    </h2>
                    <div class="flex-grow h-px bg-[#1a1a1a]/10"></div>
                </div>

                <!-- Structured List Layout -->
                <div class="flex flex-col gap-6">
                    <?php
                    $query = new WP_Query([
                        'post_type'      => 'menu',
                        'posts_per_page' => -1,
                        'tax_query'      => [['taxonomy' => 'menu_category', 'field' => 'term_id', 'terms' => $category->term_id]],
                    ]);
                    if ($query->have_posts()): while ($query->have_posts()): $query->the_post();
                        $price = get_post_meta(get_the_ID(), '_menu_price', true);
                        $img_url = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'medium') : get_heritage_fallback(get_the_title(), $theme_assets, $base_upload);
                    ?>
                        <article class="group relative flex flex-col md:flex-row md:items-center justify-between p-6 md:p-8 rounded-3xl bg-white hover:bg-[#9c341a] hover:text-[#fcf8f2] transition-colors duration-300 shadow-[0_4px_20px_rgb(0,0,0,0.02)] hover:shadow-xl border border-black/5 hover:border-transparent">
                            
                            <!-- Hover Image Reveal (Desktop) -->
                            <div class="absolute -left-10 top-1/2 -translate-y-1/2 w-48 h-48 rounded-2xl overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.2)] opacity-0 scale-75 group-hover:opacity-100 group-hover:scale-100 group-hover:-translate-x-6 transition-all duration-500 pointer-events-none z-20 hidden lg:block border-4 border-white bg-white">
                                <img src="<?php echo esc_url($img_url); ?>" class="w-full h-full object-cover rounded-xl" alt="Dish Preview">
                            </div>

                            <div class="flex-grow max-w-2xl relative z-10">
                                <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tight mb-2 group-hover:text-[#fcf8f2]">
                                    <?php the_title(); ?>
                                </h3>
                                <p class="text-[#1a1a1a]/60 group-hover:text-[#fcf8f2]/80 text-sm font-medium leading-relaxed italic font-serif">
                                    <?php echo get_the_excerpt(); ?>
                                </p>
                            </div>
                            
                            <?php if ($show_prices): ?>
                                <div class="mt-4 md:mt-0 md:ml-8 shrink-0 relative z-10">
                                    <span class="text-2xl md:text-3xl font-black font-serif italic text-[#9c341a] group-hover:text-[#fcf8f2]">
                                        Rs. <?php echo ($price ? esc_html($price) : '250'); ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                        </article>
                    <?php endwhile; wp_reset_postdata(); endif; ?>
                </div>

            </section>
        <?php endforeach; endif; ?>
    </main>

    <!-- Simple Bold Footer CTA -->
    <section class="border-t border-[#1a1a1a]/10 bg-[#fcf8f2] py-32 text-center px-4">
        <div class="max-w-3xl mx-auto flex flex-col items-center">
            <h2 class="text-5xl md:text-6xl font-black uppercase tracking-tighter mb-10">
                Dine With Us.
            </h2>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="bg-[#1a1a1a] text-[#fcf8f2] px-10 py-5 rounded-full font-bold uppercase tracking-widest hover:bg-[#9c341a] hover:scale-105 transition-all duration-300 shadow-xl">
                Make a Reservation
            </a>
        </div>
    </section>

</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const navPills = document.querySelectorAll('.nav-pill');
        const sections = document.querySelectorAll('.menu-category-block');

        // Smooth Scroll & Navigation State
        navPills.forEach(pill => {
            pill.addEventListener('click', (e) => {
                const href = pill.getAttribute('href');
                if (href.startsWith('#') && href !== '#all') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        window.scrollTo({
                            top: target.offsetTop - 150,
                            behavior: 'smooth'
                        });
                    }
                }
                
                updateActivePill(pill);
            });
        });

        function updateActivePill(activePill) {
            navPills.forEach(p => {
                p.classList.remove('bg-[#1a1a1a]', 'text-[#fcf8f2]');
                p.classList.add('text-[#1a1a1a]/60', 'hover:text-[#1a1a1a]', 'hover:bg-black/5');
            });
            activePill.classList.add('bg-[#1a1a1a]', 'text-[#fcf8f2]');
            activePill.classList.remove('text-[#1a1a1a]/60', 'hover:text-[#1a1a1a]', 'hover:bg-black/5');
        }

        // Scroll Spy
        if (sections.length > 0) {
            window.addEventListener('scroll', () => {
                let current = "";
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    if (window.scrollY >= (sectionTop - 250)) {
                        current = section.getAttribute('id');
                    }
                });

                if(current) {
                    navPills.forEach(pill => {
                        if (pill.getAttribute('href').includes(current)) {
                            updateActivePill(pill);
                        }
                    });
                }
            }, { passive: true });
        }
    });
</script>

<style>
.font-serif { font-family: 'Playfair Display', serif; }

.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

html { scroll-behavior: smooth; }
</style>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&display=swap" rel="stylesheet">

<?php get_footer(); ?>
