<?php
/**
 * プレスリリースセクション（トップページ用）
 * 最大3件を表示
 */
$press_query = get_press_releases(3);
?>

<section id="press" class="section press-section">
    <div class="container">
        <h2 class="section-title">PRESS RELEASE</h2>
        <p class="section-subtitle">プレスリリース</p>
        <div class="press-list">
            <?php if ($press_query->have_posts()) : ?>
                <?php while ($press_query->have_posts()) : $press_query->the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="press-item-link">
                        <div class="press-item">
                            <div class="press-date"><?php echo get_the_date('Y年n月j日'); ?></div>
                            <div class="press-content">
                                <p><?php the_title(); ?></p>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="press-item">
                    <div class="press-content">
                        <p>プレスリリースはまだありません。</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- もっと見るリンク -->
        <?php if ($press_query->found_posts > 3) : ?>
            <div class="press-more">
                <a href="<?php echo get_post_type_archive_link('press_release'); ?>" class="see-more-btn">すべてのプレスリリースを見る</a>
            </div>
        <?php endif; ?>
    </div>
</section>

