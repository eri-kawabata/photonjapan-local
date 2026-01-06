<?php
/**
 * プロジェクト一覧ページテンプレート
 */
get_header(); ?>

<main id="main-content">
    <section class="section projects-section">
        <div class="container">
            <!-- ホームに戻るボタン -->
            <div class="project-back">
                <a href="<?php echo home_url(); ?>" class="back-btn">← ホームに戻る</a>
            </div>
            <h2 class="section-title">PROJECTS</h2>
            <p class="section-subtitle">運営管理サイト</p>
            
            <div class="projects-grid">
                <?php 
                $total_capacity_mw = 0;
                if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); 
                        // カスタムフィールドを取得
                        $location = get_post_meta(get_the_ID(), 'project_location', true);
                        $start_date = get_post_meta(get_the_ID(), 'project_start_date', true);
                        $capacity = get_post_meta(get_the_ID(), 'project_capacity', true);
                        
                        // 設備容量を取得して合計に加算
                        if ($capacity) {
                            // 数値と単位を抽出（例: "1.5MW", "1500kW", "1,500kW"など）
                            preg_match('/([\d,\.]+)\s*(MW|kW|kw)/i', $capacity, $matches);
                            if (!empty($matches)) {
                                $value = floatval(str_replace(',', '', $matches[1]));
                                $unit = strtoupper($matches[2]);
                                // kWの場合はMWに変換
                                if ($unit === 'KW' || $unit === 'kW') {
                                    $value = $value / 1000;
                                }
                                $total_capacity_mw += $value;
                            }
                        }
                        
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
                <?php else : ?>
                    <p>プロジェクトはまだありません。</p>
                <?php endif; ?>
            </div>
            
            <?php if ($total_capacity_mw > 0) : ?>
                <div class="projects-total-capacity">
                    <p class="total-capacity-text">合計 <strong><?php echo number_format($total_capacity_mw, 2); ?>MW</strong></p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- プロジェクト詳細モーダル -->
<div id="project-modal" class="project-modal">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <button class="modal-close" aria-label="閉じる">&times;</button>
        <div class="modal-project-image" id="modal-project-image"></div>
        <div class="modal-project-info">
            <h2 class="modal-project-title" id="modal-project-title"></h2>
            <div class="modal-project-meta">
                <div class="modal-meta-item">
                    <span class="modal-meta-label">所在地</span>
                    <span class="modal-meta-value" id="modal-project-location"></span>
                </div>
                <div class="modal-meta-item">
                    <span class="modal-meta-label">運転開始日</span>
                    <span class="modal-meta-value" id="modal-project-start-date"></span>
                </div>
                <div class="modal-meta-item">
                    <span class="modal-meta-label">設備容量</span>
                    <span class="modal-meta-value" id="modal-project-capacity"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>

