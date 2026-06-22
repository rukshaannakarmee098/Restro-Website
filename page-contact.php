<?php
/* Template Name: Contact Page */
get_header();

// PHP Form Processing
global $wpdb;

$success_message = '';
if (isset($_POST['submit_contact'])) {
    $name = sanitize_text_field($_POST['contact_name']);
    $email = sanitize_email($_POST['contact_email']);
    $subject = sanitize_text_field($_POST['contact_subject']);
    $message = sanitize_textarea_field($_POST['contact_message']);

    $table = $wpdb->prefix . 'contact_messages';

    $wpdb->insert($table, array(
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message
    ));

    $success_message = "Message Sent Successfully!";
}

$theme_assets = get_template_directory_uri() . '/assets/images/';
?>

<div class="min-h-screen bg-[#fbfaf7] text-[#333] pt-32 pb-40 overflow-hidden relative">

    <!-- Subtle Decorative Food Elements - Adjusted for sample shape -->
    <div class="absolute -bottom-24 -left-32 w-[450px] h-[450px] pointer-events-none z-0">
        <img src="<?php echo esc_url($theme_assets . 'platter.jpg'); ?>" class="w-full h-full object-cover rounded-full rotate-[15deg] shadow-2xl">
    </div>
    <div class="absolute -bottom-24 -right-32 w-[450px] h-[450px] pointer-events-none z-0">
        <img src="<?php echo esc_url($theme_assets . 'samay-baji.jpg'); ?>" class="w-full h-full object-cover rounded-full -rotate-[15deg] shadow-2xl">
    </div>

    <div class="container mx-auto px-4 md:px-8 relative z-10">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
            
            <!-- Left Content: Brand Info & Contact Pills -->
            <div class="lg:w-1/2 space-y-12">
                <div class="space-y-6">
                    <h1 class="text-5xl md:text-6xl font-serif text-[#1a1a1a] leading-tight font-black">
                        Reserve Your Table <br>or Ask Anything
                    </h1>
                    <p class="text-lg md:text-xl text-stone-600 leading-relaxed font-light max-w-xl">
                        Experience authentic Newari flavors at Chatamari The Newari Restaurant. Whether you're planning a cozy dinner, a family gathering, or a special celebration — we're here to make it memorable.
                    </p>
                </div>

                <div class="space-y-10">
                    <!-- Visit Info Pill -->
                    <div class="flex items-center gap-6 group">
                        <div class="w-16 h-16 shrink-0 rounded-3xl bg-white shadow-[0_10px_30px_-5px_rgba(0,0,0,0.06)] border border-stone-100/50 flex items-center justify-center text-[#de4554] text-2xl group-hover:scale-110 transition-all duration-300">
                            📍
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1a1a1a] text-xl">Visit Us</h4>
                            <p class="text-stone-500 font-light text-base italic"><?php echo esc_html(get_theme_mod('learnwp_contact_address', 'Balambu (देथली), Kathmandu, Nepal')); ?></p>
                        </div>
                    </div>

                    <!-- Call Info Pill -->
                    <div class="flex items-center gap-6 group">
                        <div class="w-16 h-16 shrink-0 rounded-3xl bg-white shadow-[0_10px_30px_-5px_rgba(0,0,0,0.06)] border border-stone-100/50 flex items-center justify-center text-[#de4554] text-2xl group-hover:scale-110 transition-all duration-300">
                            📞
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1a1a1a] text-xl">Call Us</h4>
                            <?php $phone = get_theme_mod('learnwp_contact_phone', '+977 9767244442'); ?>
                            <p class="text-stone-500 font-light text-base italic">
                                <a href="tel:<?php echo esc_attr(str_replace(' ', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                            </p>
                        </div>
                    </div>

                    <!-- Email Info Pill -->
                    <div class="flex items-center gap-6 group">
                        <div class="w-16 h-16 shrink-0 rounded-3xl bg-white shadow-[0_10px_30px_-5px_rgba(0,0,0,0.06)] border border-stone-100/50 flex items-center justify-center text-[#de4554] text-2xl group-hover:scale-110 transition-all duration-300">
                            ✉️
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1a1a1a] text-xl">Email Us</h4>
                            <?php $email = get_theme_mod('learnwp_contact_email', 'info@chatamarinewari.com'); ?>
                            <p class="text-stone-600 font-light text-base italic">
                                <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content: Floating Form Card -->
            <div class="lg:w-1/2 w-full">
                <div class="bg-white p-6 md:p-14 rounded-[80px] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.06)] border border-stone-200/40 relative">
                    
                    <h3 class="text-3xl font-bold text-stone-900 mb-10 tracking-tight">Contact Us</h3>
                    
                    <?php if (!empty($success_message)) : ?>
                        <div class="mb-8 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl text-center font-bold">
                            ✨ <?php echo esc_html($success_message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="contact_name" class="text-xs font-black text-stone-800 uppercase tracking-widest pl-1">Full Name</label>
                                <input type="text" id="contact_name" name="contact_name" required 
                                    class="w-full px-6 py-4 bg-[#f8f8f8] border border-stone-100 rounded-2xl focus:bg-white focus:ring-2 focus:ring-[#de4554]/20 focus:border-[#de4554] outline-none transition-all placeholder:text-stone-300" 
                                    placeholder="John Doe">
                            </div>
                            <div class="space-y-2">
                                <label for="contact_email" class="text-xs font-black text-stone-800 uppercase tracking-widest pl-1">Email Address</label>
                                <input type="email" id="contact_email" name="contact_email" required 
                                    class="w-full px-6 py-4 bg-[#f8f8f8] border border-stone-100 rounded-2xl focus:bg-white focus:ring-2 focus:ring-[#de4554]/20 focus:border-[#de4554] outline-none transition-all placeholder:text-stone-300" 
                                    placeholder="john@example.com">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="contact_subject" class="text-xs font-black text-stone-800 uppercase tracking-widest pl-1">Reservation / Inquiry</label>
                            <input type="text" id="contact_subject" name="contact_subject" required 
                                class="w-full px-6 py-4 bg-[#f8f8f8] border border-stone-100 rounded-2xl focus:bg-white focus:ring-2 focus:ring-[#de4554]/20 focus:border-[#de4554] outline-none transition-all placeholder:text-stone-300" 
                                placeholder="Dinner Reservation">
                        </div>

                        <div class="space-y-2">
                            <label for="contact_message" class="text-xs font-black text-stone-800 uppercase tracking-widest pl-1">Tell us your request</label>
                            <textarea id="contact_message" name="contact_message" rows="4" required 
                                class="w-full px-6 py-4 bg-[#f8f8f8] border border-stone-100 rounded-2xl focus:bg-white focus:ring-2 focus:ring-[#de4554]/20 focus:border-[#de4554] outline-none transition-all resize-none placeholder:text-stone-300" 
                                placeholder="Tell us your request (date, time, guests...)"></textarea>
                        </div>

                        <button type="submit" name="submit_contact" 
                            class="w-full py-5 bg-[#2c2b29] text-white rounded-2xl font-black text-lg hover:bg-black hover:-translate-y-1 transition-all active:scale-[0.98] shadow-lg shadow-black/10">
                            Book Now / Send Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>