<?php 

// Enqueue parent theme styles
function twentytwentyfour_child_enqueue_styles() {
    wp_enqueue_style('twentytwentyfour-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('twentytwentyfour-child-style', get_stylesheet_directory_uri() . '/style.css', ['twentytwentyfour-style']);
}

add_action('wp_enqueue_scripts', 'twentytwentyfour_child_enqueue_styles');

function twentytwentyfour_child_youtube_video_download() {
    $submission = WPCF7_Submission::get_instance();
    if ($submission) {
        $data = $submission->get_posted_data();
        $url = $data['url-439'];

        // Validate the URL
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            // Use yt-dlp to get the download link
            $output = shell_exec('yt-dlp -gf mp4 ' . escapeshellarg($url));
            if ($output) {
                $download_link = trim($output);

               
                echo '<script type="text/javascript">
                    alert("Download link retrieved successfully!"); 
                    window.location.href = "' . esc_url($download_link) . '"; 
                    </script>';
                exit;
            } else {
                echo '<script type="text/javascript">
                    alert("Failed to fetch video link.");
                    </script>';
            }
        } else {
            echo '<script type="text/javascript">
                    alert("Invalid URL.");
                </script>';
        }
    }
}

add_action('wpcf7_before_send_mail', 'twentytwentyfour_child_youtube_video_download');