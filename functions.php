<?php

function student_portfolio_setup_site() {

    if ( get_option( 'student_portfolio_initialized' ) ) {
        return;
    }

    $home_id = wp_insert_post(
        array(
            'post_title'   => 'Home',
            'post_name'    => 'home',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '<!-- wp:pattern {"slug":"student-portfolio/home"} /-->',
        )
    );

    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', $home_id );

    update_option( 'student_portfolio_initialized', true );
}

add_action(
    'after_switch_theme',
    'student_portfolio_setup_site'
);

add_action(
    'init',
    function() {

        register_block_pattern_category(
            'student-portfolio',
            array(
                'label' => 'Student Portfolio'
            )
        );

    }
);