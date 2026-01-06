<?php
/**
 * プロジェクト詳細ページテンプレート
 */
get_header(); ?>

<main id="main-content">
    <section class="section project-detail-section">
        <div class="container">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <div class="project-detail">
                        <!-- 戻るボタン -->
                        <div class="project-back">
                            <a href="<?php echo get_post_type_archive_link('project'); ?>" class="back-btn">← プロジェクト一覧に戻る</a>
                        </div>

                        <!-- プロジェクト画像 -->
                        <div class="project-detail-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('full', array('class' => 'project-main-image', 'alt' => get_the_title())); ?>
                            <?php else : ?>
                                <div class="project-main-image-placeholder" style="background: #e0e0e0; min-height: 400px; display: flex; align-items: center; justify-content: center; color: var(--text-color); font-size: 1.5rem;">
                                    <span>画像なし</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- プロジェクト情報 -->
                        <div class="project-detail-info">
                            <h1 class="project-detail-title"><?php the_title(); ?></h1>
                            
                            <div class="project-detail-meta">
                                <?php
                                $location = get_post_meta(get_the_ID(), 'project_location', true);
                                $start_date = get_post_meta(get_the_ID(), 'project_start_date', true);
                                $capacity = get_post_meta(get_the_ID(), 'project_capacity', true);
                                ?>
                                
                                <?php if ($location) : ?>
                                    <div class="project-meta-item">
                                        <span class="meta-label">所在地</span>
                                        <span class="meta-value"><?php echo esc_html($location); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($start_date) : ?>
                                    <div class="project-meta-item">
                                        <span class="meta-label">運転開始日</span>
                                        <span class="meta-value"><?php echo esc_html($start_date); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($capacity) : ?>
                                    <div class="project-meta-item">
                                        <span class="meta-label">設備容量</span>
                                        <span class="meta-value"><?php echo esc_html($capacity); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- プロジェクト説明 -->
                            <?php if (get_the_content()) : ?>
                                <div class="project-detail-content">
                                    <?php the_content(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>

