<?php
/**
 * WooCommerce Product Changelog Shortcode
 *
 * Description: Displays a searchable WooCommerce product changelog table with versions, update status, pagination, and responsive layout.
 *
 * Version: 1.0.0
 * Author: Technical Himanshu
 * Website: https://technicalhimanshu.in
 * License: MIT
 */
 
function woocommerce_changelog_table() {

    $paged          = max( 1, get_query_var( 'paged', 1 ) );
    $posts_per_page = 50;

    // Get search term from URL
    $search_term = isset( $_GET['search'] ) ? sanitize_text_field( wp_unslash( $_GET['search'] ) ) : '';

    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $posts_per_page,
        'paged'          => $paged,
        'orderby'        => 'modified',
        'order'          => 'DESC',
        's'              => $search_term ? $search_term : '',
    );

    $query = new WP_Query( $args );

    ob_start();

    ?>
    <style>
        .changelog-table-wrapper { overflow-x: auto; width: 100%; }
        .changelog-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .changelog-table th, .changelog-table td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        .changelog-table thead { background-color: #1C61E7; }
        .changelog-table thead th { font-size: 13px; font-weight: 600; color: #f0f0f0; }
        .changelog-table thead th:first-child { border-top-left-radius: 8px; }
        .changelog-table thead th:last-child { border-top-right-radius: 8px; }
        .group-date { background-color: #333; color: #fff; font-weight: 800; height: 40px;
            border-top: 0px #fff; border-bottom: 0px #fff; border-top-left-radius: 8px; border-top-right-radius: 8px; padding: 0; }
        .group-date > div { display: flex; justify-content: center; align-items: center; height: 100%; width: 100%; }
        .group-date-spacing { height: 10px; display: table-row; }
        .status-badge { padding: 5px 10px; border-radius: 20px; color: white; font-weight: 600; display: inline-block; text-align: center; font-size: 12px; }
        .status-new { background-color: #D41113; }
        .status-updated { background-color: #1B61E7; }
        .pagination { text-align: center; margin-top: 20px; }
        .pagination a, .pagination span { padding: 8px 12px; margin: 0 4px; text-decoration: none; border-radius: 4px; }
        .pagination a { background-color: #ccc; color: black; }
        .pagination span.current { background-color: #1C61E7; color: white; }

        /* Hover Zoom */
        .zoom-container { position: relative; display: inline-block; }
        .zoom-preview {
            display: none;
            position: absolute;
            top: 50%;
            left: 110%;
            transform: translateY(-50%);
            z-index: 9999;
            border: 1px solid #ccc;
            background: white;
            padding: 5px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .zoom-preview img { max-width: 250px; max-height: 250px; object-fit: contain; }
        .zoom-container:hover .zoom-preview { display: block; }

        @media (max-width: 768px) {
            .col-image, .col-date { display: none; }
            .changelog-table { width: 100%; table-layout: auto; }
            .changelog-table th, .changelog-table td { padding: 8px; font-size: 13px; word-wrap: break-word; white-space: normal; vertical-align: top; }
            .col-name { max-width: 150px; }
            .col-name a { display: block; white-space: normal; word-break: break-word; line-height: 1.4; font-size: 14px; font-weight: 600; }
            .status-badge { font-size: 11px; padding: 4px 8px; }
            #changelogSearch, #changelogSearchButton { width: 100%; }
        }
    </style>

    <!-- Search form -->
    <form method="get" style="margin-bottom: 20px; display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
        <input type="text" name="search" id="changelogSearch"
               value="<?php echo esc_attr( $search_term ); ?>"
               placeholder="Search products..."
               style="flex: 1; padding: 10px; font-size: 14px; border: 1px solid #ccc; border-radius: 5px; min-width: 200px;">
        <button type="submit" id="changelogSearchButton"
                style="padding: 10px 20px; font-size: 14px; background-color: #1C61E7; color: white; border: none; cursor: pointer; border-radius: 5px;">
            Search
        </button>
    </form>

    <div class="changelog-table-wrapper">
        <table class="changelog-table">
            <thead>
                <tr>
                    <th class="col-image">Image</th>
                    <th class="col-name">Product Name</th>
                    <th class="col-version">Version</th>
                    <th class="col-status">Status</th>
                    <th class="col-date">Last Update</th>
                </tr>
            </thead>
            <tbody>
    <?php

    if ( $query->have_posts() ) {
        $grouped = [];

        while ( $query->have_posts() ) {
            $query->the_post();
            $product_id    = get_the_ID();
            $modified_date = get_the_modified_date( 'Y-m-d', $product_id );
            $grouped[ $modified_date ][] = $product_id;
        }

        foreach ( $grouped as $date => $product_ids ) {
            echo '<tr class="group-date-spacing"><td colspan="5"></td></tr>';
            echo '<tr><td colspan="5" class="group-date"><div>' . esc_html( date_i18n( 'F j, Y', strtotime( $date ) ) ) . '</div></td></tr>';

            foreach ( $product_ids as $product_id ) {
                $description = get_post_field( 'post_content', $product_id );

                preg_match( '/Product Version:\s*([^\s<]+)/i', $description, $matches );
                $version = isset( $matches[1] ) ? $matches[1] : '—';

                $published            = get_the_date( 'Y-m-d', $product_id );
                $days_since_published = ( strtotime( current_time( 'Y-m-d' ) ) - strtotime( $published ) ) / DAY_IN_SECONDS;
                $status               = ( $days_since_published <= 7 ) ? 'New' : 'Updated';
                $status_class         = strtolower( $status ) === 'new' ? 'status-new' : 'status-updated';

                preg_match( '/Product Last Updated\s*:\s*([^\r\n<]+)/i', $description, $update_matches );
                $custom_updated    = isset( $update_matches[1] ) ? $update_matches[1] : null;
                $final_update_date = $custom_updated ?: date_i18n( 'F j, Y', strtotime( $modified_date ) );

                $thumb_url = get_the_post_thumbnail_url( $product_id, 'thumbnail' );
                $full_url  = get_the_post_thumbnail_url( $product_id, 'large' );

                echo '<tr>';
                echo '<td class="col-image"><div class="zoom-container"><a href="' . esc_url( get_permalink( $product_id ) ) . '" target="_blank"><img src="' . esc_url( $thumb_url ) . '" width="50" height="50" style="object-fit:cover;"></a><div class="zoom-preview"><img src="' . esc_url( $full_url ) . '" alt=""></div></div></td>';
                echo '<td class="col-name"><a href="' . esc_url( get_permalink( $product_id ) ) . '" target="_blank" style="color:#1C61E7; text-decoration:none;">' . esc_html( get_the_title( $product_id ) ) . '</a></td>';
                echo '<td class="col-version">' . esc_html( $version ) . '</td>';
                echo '<td class="col-status"><span class="status-badge ' . esc_attr( $status_class ) . '">' . esc_html( $status ) . '</span></td>';
                echo '<td class="col-date">' . esc_html( $final_update_date ) . '</td>';
                echo '</tr>';
            }
        }

    } else {
        // Show empty row with message
        echo '<tr><td colspan="5" style="text-align:center; padding:20px; font-weight:600;">No products found.</td></tr>';
    }

    echo '</tbody></table></div>';

    // Pagination
    if ( $query->max_num_pages > 1 && $query->have_posts() ) {
        echo '<div class="pagination">';
        if ( $paged > 1 ) {
            echo '<a href="' . esc_url( add_query_arg( array( 'paged' => $paged - 1, 'search' => $search_term ) ) ) . '">&laquo; Previous</a>';
        }
        for ( $i = 1; $i <= $query->max_num_pages; $i++ ) {
            if ( $i === $paged ) {
                echo '<span class="current">' . esc_html( $i ) . '</span>';
            } else {
                echo '<a href="' . esc_url( add_query_arg( array( 'paged' => $i, 'search' => $search_term ) ) ) . '">' . esc_html( $i ) . '</a>';
            }
        }
        if ( $paged < $query->max_num_pages ) {
            echo '<a href="' . esc_url( add_query_arg( array( 'paged' => $paged + 1, 'search' => $search_term ) ) ) . '">Next &raquo;</a>';
        }
        echo '</div>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode( 'woocommerce_changelog', 'woocommerce_changelog_table' );