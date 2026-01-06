<?php
/**
 * プレスリリース一覧ページテンプレート
 */
get_header(); ?>

<main id="main-content">
    <section class="section press-section">
        <div class="container">
            <h2 class="section-title">PRESS RELEASE</h2>
            <p class="section-subtitle">プレスリリース</p>
            
            <div class="press-list">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="press-item-link">
                            <div class="press-item">
                                <div class="press-date"><?php echo get_the_date('Y年n月j日'); ?></div>
                                <div class="press-content">
                                    <p><?php the_title(); ?></p>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else : ?>
                    <p>プレスリリースはまだありません。</p>
                <?php endif; ?>
            </div>

            <!-- ページネーション -->
            <div class="press-pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => '◀',
                    'next_text' => '▶',
                    'first_page_text' => '◀◀',
                    'last_page_text' => '▶▶',
                ));
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>

