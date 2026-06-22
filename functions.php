<?php
/**
 * LearnWP Restaurant Theme functions and definitions
 *
 * @package learnwp-theme
 */

if ( ! function_exists( 'learnwp_theme_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function learnwp_theme_setup() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'menu-1' => esc_html__( 'Primary', 'learnwp-theme' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add support for custom logo.
		add_theme_support( 'custom-logo', array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		) );
	}
endif;
add_action( 'after_setup_theme', 'learnwp_theme_setup' );

/**
 * Register Custom Post Types
 */
function create_menu_post_type() {

    register_post_type('menu',
        array(
            'labels' => array(
                'name' => 'Menu Items',
                'singular_name' => 'Menu Item',
                'add_new' => 'Add New',
                'add_new_item' => 'Add New Menu Item',
                'edit_item' => 'Edit Menu Item',
                'new_item' => 'New Menu Item',
                'view_item' => 'View Menu Item',
                'search_items' => 'Search Menu Items',
                'not_found' => 'No menu items found',
                'not_found_in_trash' => 'No menu items found in trash',
                'parent_item_colon' => '',
                'all_items' => 'All Menu Items',
                'archives' => 'Menu Archives',
                'insert_into_item' => 'Insert into menu item',
                'uploaded_to_this_item' => 'Uploaded to this menu item',
                'filter_items_list' => 'Filter menu items list',
                'items_list_navigation' => 'Menu items list navigation',
                'items_list' => 'Menu items list',
                'menu_name' => 'Menu Items',
                'name_admin_bar' => 'Menu Item',
            ),
            'public' => true,
            'has_archive' => 'menu-archive',
            'menu_icon' => 'dashicons-carrot',
            'supports' => array('title','editor','thumbnail','excerpt'),
            'show_in_rest' => true,
        )
    );

}
add_action('init','create_menu_post_type');

/**
 * Register Menu Categories Taxonomy
 */
function create_menu_taxonomies() {
    register_taxonomy(
        'menu_category',
        'menu',
        array(
            'labels' => array(
                'name' => 'Menu Categories',
                'singular_name' => 'Menu Category',
                'search_items' => 'Search Menu Categories',
                'all_items' => 'All Menu Categories',
                'parent_item' => 'Parent Menu Category',
                'parent_item_colon' => 'Parent Menu Category:',
                'edit_item' => 'Edit Menu Category',
                'update_item' => 'Update Menu Category',
                'add_new_item' => 'Add New Menu Category',
                'new_item_name' => 'New Menu Category Name',
                'menu_name' => 'Menu Categories',
            ),
            'hierarchical' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'query_var' => true,
            'show_in_rest' => true,
            'rewrite' => array( 'slug' => 'menu-category' ),
        )
    );
}
add_action( 'init', 'create_menu_taxonomies' );

// Add Meta Box for Menu Price
function add_menu_price_meta_box() {
    add_meta_box(
        'menu_price_meta_box',
        'Menu Item Details',
        'menu_price_meta_box_callback',
        'menu',
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'add_menu_price_meta_box' );

function menu_price_meta_box_callback( $post ) {
    wp_nonce_field( 'menu_price_meta_box', 'menu_price_meta_box_nonce' );
    $price = get_post_meta( $post->ID, '_menu_price', true );
    echo '<label for="menu_price">Price:</label>';
    echo '<input type="text" id="menu_price" name="menu_price" value="' . esc_attr( $price ) . '" style="width:100%;" />';
}

function save_menu_price_meta_box_data( $post_id ) {
    if ( ! isset( $_POST['menu_price_meta_box_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( $_POST['menu_price_meta_box_nonce'], 'menu_price_meta_box' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    if ( ! isset( $_POST['menu_price'] ) ) {
        return;
    }
    $price = sanitize_text_field( $_POST['menu_price'] );
    update_post_meta( $post_id, '_menu_price', $price );
}
add_action( 'save_post', 'save_menu_price_meta_box_data' );

// Create contact messages table on theme activation
function create_contact_messages_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_messages';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name tinytext NOT NULL,
        email text NOT NULL,
        subject text NOT NULL,
        message text NOT NULL,
        submitted_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );
}
add_action( 'after_setup_theme', 'create_contact_messages_table' );

// Add admin menu for contact messages
function add_contact_messages_menu() {
    add_menu_page(
        'Contact Messages',
        'Contact Messages',
        'manage_options',
        'contact-messages',
        'display_contact_messages',
        'dashicons-email',
        20
    );
}
add_action( 'admin_menu', 'add_contact_messages_menu' );

function display_contact_messages() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_messages';
    $messages = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY submitted_at DESC" );

    echo '<div class="wrap">';
    echo '<h1>Contact Messages</h1>';
    echo '<table class="wp-list-table widefat fixed striped">';
    echo '<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead>';
    echo '<tbody>';
    foreach ( $messages as $message ) {
        echo '<tr>';
        echo '<td>' . esc_html( $message->id ) . '</td>';
        echo '<td>' . esc_html( $message->name ) . '</td>';
        echo '<td><a href="mailto:' . esc_attr( $message->email ) . '">' . esc_html( $message->email ) . '</a></td>';
        echo '<td>' . esc_html( $message->subject ) . '</td>';
        echo '<td>' . esc_html( wp_trim_words( $message->message, 20 ) ) . '</td>';
        echo '<td>' . esc_html( $message->submitted_at ) . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    echo '</div>';
}

// Add custom columns to menu post type
function set_custom_menu_columns( $columns ) {
    $columns['menu_category'] = 'Category';
    $columns['menu_price'] = 'Price';
    return $columns;
}
add_filter( 'manage_menu_posts_columns', 'set_custom_menu_columns' );

function custom_menu_column( $column, $post_id ) {
    switch ( $column ) {
        case 'menu_category':
            $terms = get_the_terms( $post_id, 'menu_category' );
            if ( $terms && ! is_wp_error( $terms ) ) {
                $term_names = array();
                foreach ( $terms as $term ) {
                    $term_names[] = $term->name;
                }
                echo implode( ', ', $term_names );
            } else {
                echo '—';
            }
            break;
        case 'menu_price':
            $price = get_post_meta( $post_id, '_menu_price', true );
            echo $price ? esc_html( $price ) : '—';
            break;
    }
}
add_action( 'manage_menu_posts_custom_column', 'custom_menu_column', 10, 2 );

// Register Projects and Gallery Custom Post Types
function learnwp_register_custom_post_types() {
    // Projects CPT
    register_post_type( 'projects',
        array(
            'labels'      => array(
                'name'          => __( 'Projects', 'learnwp-theme' ),
                'singular_name' => __( 'Project', 'learnwp-theme' ),
                'add_new'       => __( 'Add New', 'learnwp-theme' ),
                'add_new_item'  => __( 'Add New Project', 'learnwp-theme' ),
                'edit_item'     => __( 'Edit Project', 'learnwp-theme' ),
                'new_item'      => __( 'New Project', 'learnwp-theme' ),
                'view_item'     => __( 'View Project', 'learnwp-theme' ),
                'search_items'  => __( 'Search Projects', 'learnwp-theme' ),
                'not_found'     => __( 'No projects found', 'learnwp-theme' ),
                'not_found_in_trash' => __( 'No projects found in trash', 'learnwp-theme' ),
                'all_items'     => __( 'All Projects', 'learnwp-theme' ),
                'archives'      => __( 'Project Archives', 'learnwp-theme' ),
            ),
            'public'      => true,
            'has_archive' => true,
            'menu_icon'   => 'dashicons-portfolio',
            'supports'    => array( 'title', 'editor', 'thumbnail' ),
            'show_in_rest' => true,
        )
    );

    // Gallery CPT
    register_post_type( 'gallery',
        array(
            'labels'      => array(
                'name'          => __( 'Gallery', 'learnwp-theme' ),
                'singular_name' => __( 'Gallery Item', 'learnwp-theme' ),
                'add_new'       => __( 'Add New', 'learnwp-theme' ),
                'add_new_item'  => __( 'Add New Gallery Item', 'learnwp-theme' ),
                'edit_item'     => __( 'Edit Gallery Item', 'learnwp-theme' ),
                'new_item'      => __( 'New Gallery Item', 'learnwp-theme' ),
                'view_item'     => __( 'View Gallery Item', 'learnwp-theme' ),
                'search_items'  => __( 'Search Gallery Items', 'learnwp-theme' ),
                'not_found'     => __( 'No gallery items found', 'learnwp-theme' ),
                'not_found_in_trash' => __( 'No gallery items found in trash', 'learnwp-theme' ),
                'all_items'     => __( 'All Gallery Items', 'learnwp-theme' ),
                'archives'      => __( 'Gallery Archives', 'learnwp-theme' ),
            ),
            'public'      => true,
            'has_archive' => true,
            'menu_icon'   => 'dashicons-format-image',
            'supports'    => array( 'title', 'thumbnail' ),
            'taxonomies'  => array( 'gallery_category' ),
            'show_in_rest' => true,
        )
    );

    // Gallery Category Taxonomy
    register_taxonomy(
        'gallery_category',
        'gallery',
        array(
            'labels' => array(
                'name' => 'Gallery Categories',
                'singular_name' => 'Gallery Category',
                'search_items' => 'Search Categories',
                'all_items' => 'All Categories',
                'edit_item' => 'Edit Category',
                'update_item' => 'Update Category',
                'add_new_item' => 'Add New Category',
                'new_item_name' => 'New Category Name',
                'menu_name' => 'Categories',
            ),
            'hierarchical' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'query_var' => true,
            'show_in_rest' => true,
            'rewrite' => array( 'slug' => 'gallery-category' ),
        )
    );
}
add_action( 'init', 'learnwp_register_custom_post_types' );
flush_rewrite_rules(); // Temporary refresh

/**
 * Add Customizer Settings
 */
function learnwp_customize_register( $wp_customize ) {
    // 1. Heritage Design Section
    $wp_customize->add_section( 'learnwp_heritage_design', array(
        'title'    => __( 'Heritage UI Design', 'learnwp-theme' ),
        'priority' => 30,
    ) );

    // Heritage Orange Color
    $wp_customize->add_setting( 'heritage_primary_color', array(
        'default'           => '#ea580c',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'heritage_primary_color', array(
        'label'    => __( 'Primary Heritage Color', 'learnwp-theme' ),
        'section'  => 'learnwp_heritage_design',
    ) ) );

    // Secondary Color
    $wp_customize->add_setting( 'heritage_secondary_color', array(
        'default'           => '#f59e0b',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'heritage_secondary_color', array(
        'label'    => __( 'Secondary Color (Amber)', 'learnwp-theme' ),
        'section'  => 'learnwp_heritage_design',
    ) ) );

    // Font Selection
    $wp_customize->add_setting( 'heritage_font_style', array(
        'default'           => 'serif',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'heritage_font_style', array(
        'label'    => __( 'Accent Font Style', 'learnwp-theme' ),
        'section'  => 'learnwp_heritage_design',
        'type'     => 'select',
        'choices'  => array(
            'serif' => 'Heritage Serif',
            'sans'  => 'Modern Sans',
        ),
    ) );

    // 2. Hero Section Settings
    $wp_customize->add_section( 'learnwp_hero_section', array(
        'title'    => __( 'Hero Section', 'learnwp-theme' ),
        'priority' => 40,
    ) );

    $wp_customize->add_setting( 'learnwp_hero_heading', array(
        'default'           => 'Taste the Heritage',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'learnwp_hero_heading', array(
        'label'    => __( 'Hero Heading', 'learnwp-theme' ),
        'section'  => 'learnwp_hero_section',
    ) );

    $wp_customize->add_setting( 'learnwp_hero_subtext', array(
        'default'           => 'Experience the ritualized flavors of Balambu.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'learnwp_hero_subtext', array(
        'label'    => __( 'Hero Subtext', 'learnwp-theme' ),
        'section'  => 'learnwp_hero_section',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'learnwp_hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'learnwp_hero_image', array(
        'label'    => __( 'Hero Background Image', 'learnwp-theme' ),
        'section'  => 'learnwp_hero_section',
    ) ) );

    // 3. Contact Info Section
    $wp_customize->add_section( 'learnwp_contact_info', array(
        'title'    => __( 'Contact Information', 'learnwp-theme' ),
        'priority' => 50,
    ) );

    $wp_customize->add_setting( 'learnwp_contact_address', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'learnwp_contact_address', array( 'label' => 'Address', 'section' => 'learnwp_contact_info' ) );

    $wp_customize->add_setting( 'learnwp_contact_phone', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'learnwp_contact_phone', array( 'label' => 'Phone', 'section' => 'learnwp_contact_info' ) );

    $wp_customize->add_setting( 'learnwp_contact_email', array( 'default' => '', 'sanitize_callback' => 'sanitize_email' ) );
    $wp_customize->add_control( 'learnwp_contact_email', array( 'label' => 'Email', 'section' => 'learnwp_contact_info' ) );

    // 4. Menu Page Settings
    $wp_customize->add_section( 'learnwp_menu_settings', array(
        'title'    => __( 'Menu Page Design', 'learnwp-theme' ),
        'priority' => 60,
    ) );

    $wp_customize->add_setting( 'menu_layout_style', array(
        'default'           => 'grid',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'menu_layout_style', array(
        'label'    => __( 'Menu Layout Style', 'learnwp-theme' ),
        'section'  => 'learnwp_menu_settings',
        'type'     => 'select',
        'choices'  => array(
            'grid' => 'Polished Grid',
            'list' => 'Classic Heritage List',
        ),
    ) );

    $wp_customize->add_setting( 'menu_show_prices', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ) );
    $wp_customize->add_control( 'menu_show_prices', array(
        'label'    => __( 'Show Prices', 'learnwp-theme' ),
        'section'  => 'learnwp_menu_settings',
        'type'     => 'checkbox',
    ) );

    // 5. Special Events Settings
    $wp_customize->add_section( 'learnwp_special_events', array(
        'title'    => __( 'Special Events Courses', 'learnwp-theme' ),
        'priority' => 70,
    ) );

    // Anniversary Items
    $wp_customize->add_setting( 'anniversary_items', array(
        'default'           => 'Sagun, Welcome Drinks (Tea/Coffee/Juice), Snacks (Egg Bara/Egg Chatamari), Main Dish (Buff/Chi./Duck Samayebaji), Dessert (Yomari/Dahi)',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'anniversary_items', array(
        'label'    => __( 'Anniversary Items (comma separated)', 'learnwp-theme' ),
        'section'  => 'learnwp_special_events',
        'type'     => 'textarea',
    ) );
    
    // Anniversary Prices
    $wp_customize->add_setting( 'anniversary_price_buff', array('default' => '500', 'sanitize_callback' => 'sanitize_text_field') );
    $wp_customize->add_control( 'anniversary_price_buff', array('label' => 'Anniversary Buff Price', 'section' => 'learnwp_special_events') );
    $wp_customize->add_setting( 'anniversary_price_chicken', array('default' => '550', 'sanitize_callback' => 'sanitize_text_field') );
    $wp_customize->add_control( 'anniversary_price_chicken', array('label' => 'Anniversary Chicken Price', 'section' => 'learnwp_special_events') );
    $wp_customize->add_setting( 'anniversary_price_duck', array('default' => '600', 'sanitize_callback' => 'sanitize_text_field') );
    $wp_customize->add_control( 'anniversary_price_duck', array('label' => 'Anniversary Duck Price', 'section' => 'learnwp_special_events') );

    // Birthday Items
    $wp_customize->add_setting( 'birthday_items', array(
        'default'           => 'Sagun, Welcome Drinks (Tea/Coffee/Juice), Snacks (Egg Bara/Egg Chatamari), Main Course (Buff / Chicken Chatamari Set) (4 persons), Dessert (Yomari/Dahi)',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'birthday_items', array(
        'label'    => __( 'Birthday Items (comma separated)', 'learnwp-theme' ),
        'section'  => 'learnwp_special_events',
        'type'     => 'textarea',
    ) );

    // Birthday Prices
    $wp_customize->add_setting( 'birthday_price_buff', array('default' => '500', 'sanitize_callback' => 'sanitize_text_field') );
    $wp_customize->add_control( 'birthday_price_buff', array('label' => 'Birthday Buff Price', 'section' => 'learnwp_special_events') );
    $wp_customize->add_setting( 'birthday_price_chicken', array('default' => '550', 'sanitize_callback' => 'sanitize_text_field') );
    $wp_customize->add_control( 'birthday_price_chicken', array('label' => 'Birthday Chicken Price', 'section' => 'learnwp_special_events') );
}
add_action( 'customize_register', 'learnwp_customize_register' );


/**
 * Output Customizer CSS
 */
function learnwp_customize_css() {
    $primary = get_theme_mod( 'heritage_primary_color', '#ea580c' );
    $secondary = get_theme_mod( 'heritage_secondary_color', '#f59e0b' );
    $font_style = get_theme_mod( 'heritage_font_style', 'serif' );
    ?>
    <style type="text/css">
        :root {
            --heritage-primary: <?php echo esc_attr( $primary ); ?>;
            --heritage-secondary: <?php echo esc_attr( $secondary ); ?>;
            --heritage-font: <?php echo ($font_style === 'serif') ? '"Playfair Display", serif' : 'ui-sans-serif, system-ui'; ?>;
        }
        .text-orange-600 { color: var(--heritage-primary) !important; }
        .bg-orange-600 { background-color: var(--heritage-primary) !important; }
        .border-orange-600 { border-color: var(--heritage-primary) !important; }
        .from-orange-600 { --tw-gradient-from: var(--heritage-primary) !important; }
        .to-amber-500 { --tw-gradient-to: var(--heritage-secondary) !important; }
        .font-serif { font-family: var(--heritage-font) !important; }
        
        /* Custom UI Management Glitters */
        .heritage-card {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .heritage-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
            border-color: var(--heritage-primary);
        }
    </style>
    <?php
}
add_action( 'wp_head', 'learnwp_customize_css' );

/**
 * Enqueue scripts and styles.
 */
function learnwp_theme_scripts() {
    wp_enqueue_style( 'learnwp-theme-style', get_stylesheet_uri(), array(), '1.0.0' );
    wp_enqueue_style( 'learnwp-theme-tailwind', get_template_directory_uri() . '/src/output.css', array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'learnwp_theme_scripts' );

/**
 * Seed Heritage Menu Items from the provided images
 */
function seed_heritage_menu_items() {
    // Run only if no menu items exist or if explicitly requested via URL
    $count = wp_count_posts('menu')->publish;
    if ($count > 0 && !isset($_GET['seed_menu'])) return;

    $items = [
        // Main Dishes
        ['title' => 'Samay Baji', 'excerpt' => 'Traditional platter with beaten rice, choila, egg, black soybeans, pickles, and fried fish.', 'price' => '450', 'category' => 'Main Dishes'],
        ['title' => 'Chatamari', 'excerpt' => 'Rice flour crepe topped with egg, minced meat, vegetables, or cheese.', 'price' => '250', 'category' => 'Main Dishes'],
        ['title' => 'Bara (Wo)', 'excerpt' => 'Fried black-lentil pancake, served plain or with egg/meat.', 'price' => '150', 'category' => 'Main Dishes'],
        ['title' => 'Kwati', 'excerpt' => 'Nutritious soup made from nine types of sprouted beans.', 'price' => '200', 'category' => 'Main Dishes'],
        ['title' => 'Choila', 'excerpt' => 'Spicy grilled buffalo or chicken mixed with garlic, ginger, and mustard oil.', 'price' => '300', 'category' => 'Main Dishes'],
        
        // Meat Specials
        ['title' => 'Buff Choila', 'excerpt' => 'Grilled buffalo meat with spices.', 'price' => '350', 'category' => 'Meat Specials'],
        ['title' => 'Chicken Choila', 'excerpt' => 'Spicy grilled chicken pieces.', 'price' => '320', 'category' => 'Meat Specials'],
        ['title' => 'Sapu Mhicha', 'excerpt' => 'Buffalo tripe stuffed with bone marrow and spices.', 'price' => '400', 'category' => 'Meat Specials'],
        ['title' => 'Sekuwa', 'excerpt' => 'Fire-grilled marinated meat skewers.', 'price' => '380', 'category' => 'Meat Specials'],

        // Snacks & Side Dishes
        ['title' => 'Chiura (Beaten Rice)', 'excerpt' => 'Traditional beaten rice.', 'price' => '50', 'category' => 'Snacks & Side Dishes'],
        ['title' => 'Fried Black Soybeans (Bhatmas)', 'excerpt' => 'Crunchy fried black soybeans (Bhatmas).', 'price' => '80', 'category' => 'Snacks & Side Dishes'],
        ['title' => 'Aloo Achaar (Spicy Potato Pickle)', 'excerpt' => 'Spicy potato pickle with sesame and spices.', 'price' => '100', 'category' => 'Snacks & Side Dishes'],
        ['title' => 'Mixed Newari Pickles', 'excerpt' => 'Assorted house-made traditional pickles.', 'price' => '120', 'category' => 'Snacks & Side Dishes'],

        // Desserts
        ['title' => 'Yomari', 'excerpt' => 'Steamed rice dumpling filled with molasses and sesame or khoya.', 'price' => '180', 'category' => 'Desserts'],
        ['title' => 'Lakhamari', 'excerpt' => 'Traditional deep-fried sweet bread.', 'price' => '150', 'category' => 'Desserts'],

        // Traditional Drinks
        ['title' => 'Chyang', 'excerpt' => 'Mild fermented drink made from rice or millet.', 'price' => '200', 'category' => 'Traditional Drinks'],
        ['title' => 'Thwon', 'excerpt' => 'Traditional Newari alcoholic beverage.', 'price' => '220', 'category' => 'Traditional Drinks'],
        ['title' => 'Aila', 'excerpt' => 'Strong traditional distilled liquor.', 'price' => '300', 'category' => 'Traditional Drinks'],
    ];

    foreach ($items as $item) {
        $post_id = wp_insert_post([
            'post_title'    => $item['title'],
            'post_excerpt'  => $item['excerpt'],
            'post_status'   => 'publish',
            'post_type'     => 'menu'
        ]);

        if ($post_id) {
            update_post_meta($post_id, '_menu_price', $item['price']);
            
            $term = term_exists($item['category'], 'menu_category');
            if (!$term) {
                $term = wp_insert_term($item['category'], 'menu_category');
            }
            
            if (!is_wp_error($term)) {
                $term_id = is_array($term) ? $term['term_id'] : $term;
                wp_set_post_terms($post_id, [$term_id], 'menu_category');
            }
        }
    }
}
add_action('init', 'seed_heritage_menu_items');

/**
 * Seed Gallery Items
 */
function seed_gallery_items() {
    // Create Categories
    $cats = ['Flavors', 'Hospitality', 'Events'];
    foreach ($cats as $cat) {
        if (!term_exists($cat, 'gallery_category')) {
            wp_insert_term($cat, 'gallery_category');
        }
    }
}
add_action('init', 'seed_gallery_items');
