<?php
defined( 'ABSPATH' ) || exit;

class LetSDesign_Testimonials_Admin {

    public function __construct() {
        add_action( 'add_meta_boxes', [ $this, 'add_metaboxes' ] );
        add_action( 'save_post_ld_testimonial', [ $this, 'save' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
        add_filter( 'post_row_actions', [ $this, 'add_shortcode_row' ], 10, 2 );
    }

    public function enqueue_admin_assets( $hook ) {
        if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
            return;
        }
        global $post;
        if ( ! isset( $post ) || $post->post_type !== 'ld_testimonial' ) {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_script( 'jquery-ui-sortable' );
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );

        wp_enqueue_style(
            'letsdesign-testimonials-admin',
            LETSDESIGN_TESTI_URL . 'assets/css/admin.css',
            [],
            LETSDESIGN_TESTI_VERSION
        );
    }

    public function add_metaboxes() {
        add_meta_box( 'letsdesign_testi_settings', __( 'Carousel Settings', 'letsdesign-testimonials' ), [ $this, 'render_settings' ], 'ld_testimonial', 'normal', 'high' );
        add_meta_box( 'letsdesign_testi_shortcode', __( 'Shortcode', 'letsdesign-testimonials' ), [ $this, 'render_shortcode' ], 'ld_testimonial', 'side', 'high' );
        add_meta_box( 'letsdesign_testi_items', __( 'Testimonials', 'letsdesign-testimonials' ), [ $this, 'render_items' ], 'ld_testimonial', 'normal', 'high' );
    }

    public function render_shortcode( $post ) {
        if ( empty( $post->ID ) ) {
            echo '<p>' . esc_html__( 'Save first to generate the shortcode.', 'letsdesign-testimonials' ) . '</p>';
            return;
        }
        $shortcode = '[letsdesign_testimonials id="' . intval( $post->ID ) . '"]';
        ?>
        <div class="letsdesign-shortcode-box">
            <input type="text" class="letsdesign-shortcode-input" value="<?php echo esc_attr( $shortcode ); ?>" readonly>
            <button type="button" class="button button-primary" id="letsdesign-copy-shortcode"><?php esc_html_e( 'Copy', 'letsdesign-testimonials' ); ?></button>
        </div>
        <script>
        document.getElementById('letsdesign-copy-shortcode')?.addEventListener('click', function() {
            var input = document.querySelector('.letsdesign-shortcode-input');
            input.select();
            document.execCommand('copy');
            this.textContent = '<?php echo esc_js( __( 'Copied!', 'letsdesign-testimonials' ) ); ?>';
            setTimeout(() => this.textContent = '<?php echo esc_js( __( 'Copy', 'letsdesign-testimonials' ) ); ?>', 2000);
        });
        </script>
        <?php
    }

    public function render_settings( $post ) {
        wp_nonce_field( 'letsdesign_testi_nonce', 'letsdesign_testi_nonce' );
        $s = LetSDesign_Testimonials::get_settings( $post->ID );
        ?>
        <table class="form-table">
            <tr>
                <th scope="row"><label><?php esc_html_e( 'Accent Color', 'letsdesign-testimonials' ); ?></label></th>
                <td><input type="text" name="letsdesign_testi_color" value="<?php echo esc_attr( $s['color'] ); ?>" class="letsdesign-color-picker"></td>
            </tr>
            <tr>
                <th scope="row"><label><?php esc_html_e( 'Star Color', 'letsdesign-testimonials' ); ?></label></th>
                <td><input type="text" name="letsdesign_testi_star" value="<?php echo esc_attr( $s['star'] ); ?>" class="letsdesign-color-picker"></td>
            </tr>
            <tr>
                <th scope="row"><label><?php esc_html_e( 'Auto-play', 'letsdesign-testimonials' ); ?></label></th>
                <td><label><input type="checkbox" name="letsdesign_testi_autoplay" value="1" <?php checked( $s['autoplay'] ); ?>> <?php esc_html_e( 'Enable auto-play', 'letsdesign-testimonials' ); ?></label></td>
            </tr>
            <tr>
                <th scope="row"><label><?php esc_html_e( 'Auto-play Speed (ms)', 'letsdesign-testimonials' ); ?></label></th>
                <td><input type="number" name="letsdesign_testi_speed" value="<?php echo esc_attr( $s['speed'] ); ?>" min="1000" max="15000" step="500" style="width:150px;"></td>
            </tr>
        </table>
        <script>
        jQuery(function($){ $('.letsdesign-color-picker').wpColorPicker(); });
        </script>
        <?php
    }

    public function render_items( $post ) {
        wp_nonce_field( 'letsdesign_testi_items_nonce', 'letsdesign_testi_items_nonce' );
        $items = LetSDesign_Testimonials::get_items( $post->ID );
        ?>
        <div id="letsdesign-items-container">
            <?php
            if ( ! empty( $items ) ) {
                foreach ( $items as $idx => $item ) {
                    $this->render_item_row( $idx, $item );
                }
            }
            ?>
        </div>

        <button type="button" class="button button-primary" id="letsdesign-add-item"><?php esc_html_e( 'Add Testimonial', 'letsdesign-testimonials' ); ?></button>

        <script type="text/html" id="letsdesign-item-template">
            <?php $this->render_item_row( '__INDEX__', [] ); ?>
        </script>

        <script>
        jQuery(function($){
            var $container = $('#letsdesign-items-container');

            function reindex() {
                $container.find('.letsdesign-item').each(function(i){
                    $(this).attr('data-index', i);
                    $(this).find('.letsdesign-item-title').text('Testimonial ' + (i + 1));
                    $(this).find('[name]').each(function(){
                        var n = $(this).attr('name');
                        if (n) { $(this).attr('name', n.replace(/letsdesign_testi_items\[\d+\]|\[__INDEX__\]/, 'letsdesign_testi_items[' + i + ']')); }
                    });
                });
            }

            $('#letsdesign-add-item').on('click', function(e){
                e.preventDefault();
                var i = $container.find('.letsdesign-item').length;
                var html = $('#letsdesign-item-template').html().replace(/__INDEX__/g, i);
                $container.append(html);
                reindex();
            });

            $container.on('click', '.letsdesign-remove-item', function(e){
                e.preventDefault();
                if (confirm('<?php echo esc_js( __( 'Remove this testimonial?', 'letsdesign-testimonials' ) ); ?>')) {
                    $(this).closest('.letsdesign-item').remove();
                    reindex();
                }
            });

            $container.on('click', '.letsdesign-upload-btn', function(e){
                e.preventDefault();
                var $item = $(this).closest('.letsdesign-item');
                if (typeof wp === 'undefined' || !wp.media) { alert('Media library not available'); return; }
                var frame = wp.media({ title: 'Select Image', button: { text: 'Select' }, multiple: false, library: { type: 'image' } });
                frame.on('select', function(){
                    var att = frame.state().get('selection').first().toJSON();
                    $item.find('.letsdesign-image-input').val(att.url);
                    $item.find('.letsdesign-image-preview').html('<img src="' + att.url + '">');
                });
                frame.open();
            });

            $container.on('click', '.letsdesign-remove-image', function(e){
                e.preventDefault();
                var $item = $(this).closest('.letsdesign-item');
                $item.find('.letsdesign-image-input').val('');
                $item.find('.letsdesign-image-preview').empty();
            });

            $container.sortable({
                handle: '.letsdesign-item-title',
                placeholder: 'sortable-placeholder',
                update: reindex
            });
        });
        </script>
        <?php
    }

    protected function render_item_row( $idx, $item ) {
        $image        = $item['image']        ?? '';
        $product_name = $item['product_name'] ?? '';
        $product_link = $item['product_link'] ?? '';
        $title        = $item['title']        ?? '';
        $review       = $item['review']       ?? '';
        $disclaimer   = $item['disclaimer']   ?? '';
        $rating       = isset( $item['rating'] ) ? (int) $item['rating'] : 5;
        $customer     = $item['customer']     ?? '';
        $read_more    = $item['read_more']    ?? '';
        $name         = 'letsdesign_testi_items[' . $idx . ']';
        ?>
        <div class="letsdesign-item" data-index="<?php echo esc_attr( $idx ); ?>">
            <h4 class="letsdesign-item-title"><?php esc_html_e( 'Testimonial', 'letsdesign-testimonials' ); ?></h4>

            <div class="letsdesign-item-grid">
                <div class="letsdesign-item-col">
                    <div class="letsdesign-field">
                        <label><?php esc_html_e( 'Product Image', 'letsdesign-testimonials' ); ?></label>
                        <div class="letsdesign-image-preview"><?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>"><?php endif; ?></div>
                        <input type="hidden" class="letsdesign-image-input" name="<?php echo esc_attr( $name ); ?>[image]" value="<?php echo esc_attr( $image ); ?>">
                        <button type="button" class="button letsdesign-upload-btn"><?php esc_html_e( 'Upload', 'letsdesign-testimonials' ); ?></button>
                        <button type="button" class="button letsdesign-remove-image"><?php esc_html_e( 'Remove', 'letsdesign-testimonials' ); ?></button>
                    </div>
                    <div class="letsdesign-field">
                        <label><?php esc_html_e( 'Product Name', 'letsdesign-testimonials' ); ?></label>
                        <input type="text" name="<?php echo esc_attr( $name ); ?>[product_name]" value="<?php echo esc_attr( $product_name ); ?>" placeholder="PROBIOTIC 10">
                    </div>
                    <div class="letsdesign-field">
                        <label><?php esc_html_e( 'Product Link (optional)', 'letsdesign-testimonials' ); ?></label>
                        <input type="text" name="<?php echo esc_attr( $name ); ?>[product_link]" value="<?php echo esc_attr( $product_link ); ?>" placeholder="https://...">
                    </div>
                </div>

                <div class="letsdesign-item-col">
                    <div class="letsdesign-field">
                        <label><?php esc_html_e( 'Review Title', 'letsdesign-testimonials' ); ?></label>
                        <input type="text" name="<?php echo esc_attr( $name ); ?>[title]" value="<?php echo esc_attr( $title ); ?>" placeholder="Fabulous product!">
                    </div>
                    <div class="letsdesign-field">
                        <label><?php esc_html_e( 'Review Text', 'letsdesign-testimonials' ); ?></label>
                        <textarea name="<?php echo esc_attr( $name ); ?>[review]" rows="4" placeholder="<?php esc_attr_e( 'The customer review...', 'letsdesign-testimonials' ); ?>"><?php echo esc_textarea( $review ); ?></textarea>
                    </div>
                    <div class="letsdesign-field">
                        <label><?php esc_html_e( 'Disclaimer (optional)', 'letsdesign-testimonials' ); ?></label>
                        <input type="text" name="<?php echo esc_attr( $name ); ?>[disclaimer]" value="<?php echo esc_attr( $disclaimer ); ?>" placeholder="<?php esc_attr_e( 'This user received free product in exchange for their honest review.', 'letsdesign-testimonials' ); ?>">
                    </div>
                    <div class="letsdesign-field letsdesign-field--inline">
                        <div>
                            <label><?php esc_html_e( 'Rating', 'letsdesign-testimonials' ); ?></label>
                            <select name="<?php echo esc_attr( $name ); ?>[rating]">
                                <?php for ( $r = 5; $r >= 1; $r-- ) : ?>
                                    <option value="<?php echo esc_attr( $r ); ?>" <?php selected( $rating, $r ); ?>><?php echo esc_html( $r ); ?> ★</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label><?php esc_html_e( 'Customer Name', 'letsdesign-testimonials' ); ?></label>
                            <input type="text" name="<?php echo esc_attr( $name ); ?>[customer]" value="<?php echo esc_attr( $customer ); ?>" placeholder="donaldb9">
                        </div>
                    </div>
                    <div class="letsdesign-field">
                        <label><?php esc_html_e( 'Read More Link (optional)', 'letsdesign-testimonials' ); ?></label>
                        <input type="text" name="<?php echo esc_attr( $name ); ?>[read_more]" value="<?php echo esc_attr( $read_more ); ?>" placeholder="https://...">
                    </div>
                </div>
            </div>

            <button type="button" class="button letsdesign-remove-item"><?php esc_html_e( 'Remove Testimonial', 'letsdesign-testimonials' ); ?></button>
            <hr>
        </div>
        <?php
    }

    public function save( $post_id ) {
        if ( ! isset( $_POST['letsdesign_testi_nonce'] ) || ! wp_verify_nonce( $_POST['letsdesign_testi_nonce'], 'letsdesign_testi_nonce' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // Settings
        update_post_meta( $post_id, 'letsdesign_testi_autoplay', isset( $_POST['letsdesign_testi_autoplay'] ) ? 1 : 0 );
        update_post_meta( $post_id, 'letsdesign_testi_speed', absint( $_POST['letsdesign_testi_speed'] ?? 5000 ) );
        update_post_meta( $post_id, 'letsdesign_testi_color', sanitize_hex_color( $_POST['letsdesign_testi_color'] ?? '#7b5ea7' ) );
        update_post_meta( $post_id, 'letsdesign_testi_star', sanitize_hex_color( $_POST['letsdesign_testi_star'] ?? '#f5b301' ) );

        // Items
        if ( isset( $_POST['letsdesign_testi_items'] ) && is_array( $_POST['letsdesign_testi_items'] ) ) {
            $items = [];
            foreach ( wp_unslash( $_POST['letsdesign_testi_items'] ) as $raw ) {
                $image  = esc_url_raw( $raw['image'] ?? '' );
                $review = isset( $raw['review'] ) ? sanitize_textarea_field( $raw['review'] ) : '';
                $title  = sanitize_text_field( $raw['title'] ?? '' );

                // Skip completely empty rows.
                if ( empty( $image ) && empty( $review ) && empty( $title ) ) {
                    continue;
                }

                $items[] = [
                    'image'        => $image,
                    'product_name' => sanitize_text_field( $raw['product_name'] ?? '' ),
                    'product_link' => esc_url_raw( $raw['product_link'] ?? '' ),
                    'title'        => $title,
                    'review'       => $review,
                    'disclaimer'   => sanitize_text_field( $raw['disclaimer'] ?? '' ),
                    'rating'       => max( 1, min( 5, absint( $raw['rating'] ?? 5 ) ) ),
                    'customer'     => sanitize_text_field( $raw['customer'] ?? '' ),
                    'read_more'    => esc_url_raw( $raw['read_more'] ?? '' ),
                ];
            }
            LetSDesign_Testimonials::save_items( $post_id, $items );
        } else {
            LetSDesign_Testimonials::save_items( $post_id, [] );
        }
    }

    public function add_shortcode_row( $actions, $post ) {
        if ( $post->post_type === 'ld_testimonial' ) {
            $actions['shortcode'] = '<span>📋 [letsdesign_testimonials id="' . intval( $post->ID ) . '"]</span>';
        }
        return $actions;
    }
}
