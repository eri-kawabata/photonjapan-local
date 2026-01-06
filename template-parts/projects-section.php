<?php
/**
 * プロジェクトセクション（トップページ用）
 * 最大3件を表示
 */
$projects_query = get_projects(3);
?>

<section id="projects" class="section projects-section">
    <div class="container">
        <h2 class="section-title">PROJECTS</h2>
        <p class="section-subtitle">運営管理サイト</p>
            <div class="projects-grid">
                <?php if ($projects_query->have_posts()) : ?>
                    <?php 
                    $post_index = 0;
                    while ($projects_query->have_posts()) : $projects_query->the_post(); 
                        $post_index++;
                        // カスタムフィールドを取得
                        $location = get_post_meta(get_the_ID(), 'project_location', true);
                        $start_date = get_post_meta(get_the_ID(), 'project_start_date', true);
                        $capacity = get_post_meta(get_the_ID(), 'project_capacity', true);
                        
                        // 画像のスタイルを取得
                        $image_style = '';
                        if (has_post_thumbnail()) {
                            $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
                            $image_style = 'background-image: url(' . esc_url($thumbnail_url) . '); background-size: cover; background-position: center;';
                        } else {
                            $image_style = 'background: #e0e0e0;';
                        }
                    ?>
                        <div class="project-card-link" 
                             data-capacity="<?php echo esc_attr($capacity ?: ''); ?>"
                             data-title="<?php echo esc_attr(get_the_title()); ?>"
                             data-location="<?php echo esc_attr($location ?: ''); ?>"
                             data-start-date="<?php echo esc_attr($start_date ?: ''); ?>"
                             data-image-style="<?php echo esc_attr($image_style); ?>">
                            <div class="project-card">
                                <?php if ($post_index === 1) : ?>
                                    <span class="project-new-badge">NEW</span>
                                <?php endif; ?>
                                <div class="project-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('large', array('class' => 'project-img', 'alt' => get_the_title())); ?>
                                    <?php else : ?>
                                        <div class="project-img" style="background: #e0e0e0; display: flex; align-items: center; justify-content: center; color: var(--text-color);">
                                            <span><?php the_title(); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="project-overlay">
                                        <h3 class="project-title"><?php the_title(); ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <div class="project-card">
                        <div class="project-image">
                            <div class="project-img" style="background-color: var(--bg-light); display: flex; align-items: center; justify-content: center; color: var(--text-light);">
                                <span>プロジェクトはまだありません</span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <div class="projects-more">
            <a href="/work" class="projects-list-btn">プロジェクト一覧へ</a>
        </div>
    </div>
</section>

