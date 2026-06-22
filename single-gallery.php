<?php
get_header();

$theme_assets = get_template_directory_uri() . '/assets/images/';
?>

<div class="gallery-single-immersive bg-[#1a1a1a] min-h-screen pt-32 pb-40 relative flex items-center justify-center">

    <!-- Subtle Background Glow -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_rgba(222,69,84,0.08)_0%,_transparent_70%)] pointer-events-none"></div>

    <div class="container mx-auto px-4 relative z-10 text-center space-y-16">
        
        <!-- Action Nav -->
        <div class="flex justify-start">
            <a href="<?php echo esc_url(home_url('/gallery')); ?>" class="group flex items-center gap-4 text-white/40 hover:text-[#de4554] transition-all duration-300 uppercase tracking-[0.3em] text-xs font-black">
                <span class="w-12 h-[1px] bg-white/20 group-hover:bg-[#de4554] transition-all duration-300"></span>
                Back to Gallery
            </a>
        </div>

        <!-- Main Display -->
        <div class="max-w-6xl mx-auto space-y-12">
            <div class="relative group rounded-[4rem] overflow-hidden shadow-[0_50px_100px_-30px_rgba(0,0,0,0.8)] border border-white/5 bg-black">
                <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('full', ['class' => 'w-full h-auto max-h-[70vh] object-contain mx-auto transition-transform duration-[2s] group-hover:scale-105']); ?>
                <?php else: ?>
                    <div class="h-[60vh] flex items-center justify-center text-white/5 text-9xl">📷</div>
                <?php endif; ?>
                
                <!-- Overlay Info -->
                <div class="absolute inset-x-0 bottom-0 p-12 bg-gradient-to-t from-black via-black/40 to-transparent">
                    <div class="space-y-4">
                        <?php 
                        $terms = get_the_terms(get_the_ID(), 'gallery_category');
                        if ($terms): ?>
                            <span class="text-[#de4554] text-xs font-black uppercase tracking-[0.4em]">
                                <?php echo esc_html($terms[0]->name); ?>
                            </span>
                        <?php endif; ?>
                        <h1 class="text-4xl md:text-6xl font-serif text-white font-black italic tracking-tight">
                            <?php the_title(); ?>
                        </h1>
                    </div>
                </div>
            </div>

            <!-- Content / Story -->
            <?php if (get_the_content()): ?>
            <div class="max-w-2xl mx-auto text-white/60 font-light text-lg leading-relaxed italic border-l-2 border-[#de4554]/30 pl-8 py-4">
                <?php the_content(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php get_footer(); ?>
