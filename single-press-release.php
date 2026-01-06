<?php
/**
 * プレスリリース詳細ページテンプレート
 */
get_header(); ?>

<main id="main-content">
    <section class="section press-detail-section">
        <div class="container">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article class="press-detail">
                        <!-- 戻るボタン -->
                        <div class="press-back">
                            <a href="<?php echo get_post_type_archive_link('press_release'); ?>" class="back-btn">← プレスリリース一覧に戻る</a>
                        </div>

                        <!-- 日付 -->
                        <div class="press-detail-dates-top">
                            <span class="press-date-value"><?php echo get_the_date('Y.m.d'); ?></span>
                            <?php if (get_the_modified_date('Ymd') !== get_the_date('Ymd')) : ?>
                                <span class="press-date-value"><?php echo get_the_modified_date('Y.m.d'); ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- タイトル -->
                        <h1 class="press-detail-title"><?php the_title(); ?></h1>

                        <!-- メイン画像とタグ -->
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="press-detail-image-wrapper">
                                <span class="press-release-tag press-release-tag-on-image">プレスリリース</span>
                                <div class="press-detail-image">
                                    <?php the_post_thumbnail('full', array('class' => 'press-main-image', 'alt' => get_the_title())); ?>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class="press-detail-image-wrapper">
                                <span class="press-release-tag press-release-tag-on-image">プレスリリース</span>
                                <div class="press-detail-image">
                                    <div class="press-main-image" style="background: #e0e0e0; min-height: 400px; border-radius: 8px;">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- 本文 -->
                        <div class="press-detail-content">
                            <?php the_content(); ?>
                        </div>

                        <!-- シェアボタン -->
                        <div class="press-share-buttons">
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
                               class="press-share-btn press-share-x" 
                               target="_blank" 
                               rel="noopener noreferrer">
                                <svg class="share-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                                <span class="share-text">Share</span>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
                               class="press-share-btn press-share-facebook" 
                               target="_blank" 
                               rel="noopener noreferrer">
                                <svg class="share-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                <span class="share-text">Share</span>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>

