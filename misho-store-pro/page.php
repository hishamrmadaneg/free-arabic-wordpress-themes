<?php
/**
 * Single page
 *
 * @package Misho_Store_Pro
 */

get_header();
?>
<div class="container content-area">
    <div class="main-content">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="page-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                <h1><?php the_title(); ?></h1>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
                <?php endif; ?>
                <div class="entry-content"><?php the_content(); ?></div>
                <?php if ( is_page( 'contact' ) || is_page_template() ) : ?>
                    <?php // Contact-page extras are shown below via the content itself. ?>
                <?php endif; ?>
            </article>
            <?php
            if ( is_page( 'contact' ) ) :
                ?>
                <div class="contact-info-box">
                    <h2><?php esc_html_e( 'معلومات التواصل والدفع', 'misho-store-pro' ); ?></h2>
                    <p><?php esc_html_e( 'الدفع عند الاستلام متاح لكل الطلبات — ادفع فقط عندما يصلك طلبك.', 'misho-store-pro' ); ?></p>
                    <p><?php esc_html_e( 'الشحن بسعر ثابت 50 جنيه، والتوصيل خلال 2–3 أيام عمل.', 'misho-store-pro' ); ?></p>
                    <p>
                        <?php esc_html_e( 'واتساب:', 'misho-store-pro' ); ?> <a href="https://wa.me/201002204213" target="_blank" rel="noopener">https://wa.me/201002204213</a><br>
                        <?php esc_html_e( 'البريد:', 'misho-store-pro' ); ?> <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a>
                    </p>
                </div>
                <form class="contact-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>">
                    <p>
                        <label for="contact-name"><?php esc_html_e( 'الاسم', 'misho-store-pro' ); ?></label>
                        <input type="text" id="contact-name" name="contact_name" required>
                    </p>
                    <p>
                        <label for="contact-email"><?php esc_html_e( 'البريد الإلكتروني', 'misho-store-pro' ); ?></label>
                        <input type="email" id="contact-email" name="contact_email" required>
                    </p>
                    <p>
                        <label for="contact-message"><?php esc_html_e( 'رسالتك', 'misho-store-pro' ); ?></label>
                        <textarea id="contact-message" name="contact_message" rows="6" required></textarea>
                    </p>
                    <p><button type="submit" class="btn"><?php esc_html_e( 'إرسال الرسالة', 'misho-store-pro' ); ?></button></p>
                </form>
            <?php endif; ?>
            <?php
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
        endwhile;
        ?>
    </div>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
