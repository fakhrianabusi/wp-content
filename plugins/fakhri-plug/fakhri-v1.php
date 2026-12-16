<?php
/*
Plugin Name: fakhri Custom
Author: fakhri anabusi
*/

add_action('wp_footer', 'custom_footer');
function custom_footer()
{
    echo '<p>Powerd by fakhri custom';
}
add_filter('the_title', 'custom_title');
function custom_title($title)
{
    return $title . ' - Customized';
}
/*
Actions
wp_head
wp_footer
init
admin_menu
init_widgets
save_post
scripts_enqueue_wp
login_enqueue_scripts
admin_enqueue_scripts
post_publish
-------------------------------------

filters
title_the
content_the
post_thumbnail_html
wp_nav_menu_items
text_comment
widget_title
login_message
script_loader_tag
body_class

*/