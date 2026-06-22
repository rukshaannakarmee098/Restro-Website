</main><!-- #main -->

<footer class="bg-[#1c1c1c] text-[#f1f1f1] pt-16 pb-6">
	<div class="container mx-auto px-4 max-w-7xl">
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16 mb-12 text-center lg:text-left">
            
            <!-- Column 1: Brand Info -->
			<div class="space-y-4">
				<h2 class="text-3xl font-serif text-[#ffffff] mb-4">
					<?php bloginfo('name'); ?>
				</h2>
				<p class="text-[#a1a1a1] text-[14px] leading-7 font-light">
					Founded in 2010, Chatamari brings the authentic flavors of Balambu (देथली) to your table. Experience our signature Chatamari and heritage recipes in a warm, welcoming atmosphere.
				</p>
			</div>

            <!-- Column 2: Open Hours -->
			<div>
				<h4 class="text-lg font-bold mb-6 uppercase tracking-[0.2em] text-white">Open Hours</h4>
				<ul class="space-y-3 text-[#a1a1a1] text-[14px] font-light">
					<li class="flex justify-center lg:justify-start items-center space-x-3">
                        <svg class="w-4 h-4 text-[#de4554] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Mon - Fri: 10:00 AM - 10:00 PM</span>
                    </li>
					<li class="flex justify-center lg:justify-start items-center space-x-3">
                        <svg class="w-4 h-4 text-[#de4554] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Sat - Sun: 09:00 AM - 11:00 PM</span>
                    </li>
				</ul>
			</div>

            <!-- Column 3: Contact Info -->
			<div>
				<h4 class="text-lg font-bold mb-6 uppercase tracking-[0.2em] text-white">Contact Us</h4>
				<ul class="space-y-3 text-[#a1a1a1] text-[14px] font-light">
					<li class="flex justify-center lg:justify-start items-start space-x-3 group">
						<span class="mt-0.5 text-[#de4554] transition-transform group-hover:scale-110">📍</span>
						<span><?php echo esc_html(get_theme_mod('learnwp_contact_address', 'Balambu (देथली), Kathmandu, Nepal')); ?></span>
					</li>
					<li class="flex justify-center lg:justify-start items-start space-x-3 group">
						<span class="mt-0.5 text-[#de4554] transition-transform group-hover:scale-110">📞</span>
						<?php $phone = get_theme_mod('learnwp_contact_phone', '+977 9767244442'); ?>
						<a href="tel:<?php echo esc_attr(str_replace(' ', '', $phone)); ?>" class="hover:text-white transition-colors"><?php echo esc_html($phone); ?></a>
					</li>
				</ul>
			</div>

            <!-- Column 4: Follow Us -->
			<div>
				<h4 class="text-lg font-bold mb-6 uppercase tracking-[0.2em] text-white">Follow Us</h4>
				<ul class="space-y-3 text-[#a1a1a1] text-[14px] font-light">
					<li>
                        <a href="https://www.facebook.com/chatamari.the.newari.restaurant/" target="_blank" rel="noopener noreferrer" class="flex justify-center lg:justify-start items-center space-x-3 hover:text-white transition-colors group">
                            <span class="text-[#de4554] transition-transform group-hover:scale-110">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"></path></svg>
                            </span>
                            <span>Facebook</span>
                        </a>
                    </li>
					<li>
                        <a href="https://www.instagram.com/chatamarithenewarirestaurant/" target="_blank" rel="noopener noreferrer" class="flex justify-center lg:justify-start items-center space-x-3 hover:text-white transition-colors group">
                            <span class="text-[#de4554] transition-transform group-hover:scale-110">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.344 3.608 1.32.977.978 1.258 2.245 1.32 3.61.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.062 1.365-.343 2.632-1.32 3.609-.976.977-2.244 1.258-3.608 1.32-1.266.058-1.645.07-4.85.07-3.204 0-3.584-.012-4.849-.07-1.365-.062-2.633-.343-3.609-1.32-.977-.977-1.258-2.244-1.32-3.609-.059-1.265-.07-1.644-.07-4.849 0-3.204.011-3.584.07-4.849.062-1.365.343-2.633 1.32-3.609.977-.976 2.244-1.258 3.609-1.32 1.265-.058 1.644-.07 4.849-.07zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.28-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.28.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path></svg>
                            </span>
                            <span>Instagram</span>
                        </a>
                    </li>
					<li>
                        <a href="https://www.tiktok.com/@chatamarirestaurant" target="_blank" rel="noopener noreferrer" class="flex justify-center lg:justify-start items-center space-x-3 hover:text-white transition-colors group">
                            <span class="text-[#de4554] transition-transform group-hover:scale-110">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512"><path d="M448 209.91a210.06 210.06 0 0 1-122.77-39.25V349.38A162.55 162.55 0 1 1 185 188.31v89.89a74.62 74.62 0 1 0 52.23 71.18V0l88 0a121.18 121.18 0 0 0 1.86 22.17h0A122.18 122.18 0 0 0 381 102.39a121.43 121.43 0 0 0 67 20.14Z"/></svg>
                            </span>
                            <span>TikTok</span>
                        </a>
                    </li>
				</ul>
			</div>
		</div>

		<div class="border-t border-[#333] pt-4 pb-2 text-center">
			<p class="text-[#777] text-[12px] tracking-wide">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Managed by Chatamari. All rights reserved.
            </p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
