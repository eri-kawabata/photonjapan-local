// ページローディング制御
window.addEventListener('load', function() {
    const pageLoader = document.getElementById('page-loader');
    if (pageLoader) {
        // 少し遅延させてからフェードアウト（スムーズな表示のため）
        setTimeout(function() {
            pageLoader.classList.add('hidden');
            // フェードアウト後に完全に非表示にする
            setTimeout(function() {
                pageLoader.style.display = 'none';
            }, 500);
        }, 300);
    }
});

// ページ遷移時のローディング表示
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('a[href]');
    links.forEach(function(link) {
        // 外部リンクやアンカーリンクは除外
        const href = link.getAttribute('href');
        if (href && !href.startsWith('#') && !href.startsWith('http') && !href.startsWith('mailto:') && !href.startsWith('tel:')) {
            link.addEventListener('click', function(e) {
                // 同じページ内のリンクは通常の動作
                if (href === window.location.pathname || href === window.location.href) {
                    return;
                }
                
                const pageLoader = document.getElementById('page-loader');
                if (pageLoader) {
                    pageLoader.style.display = 'flex';
                    pageLoader.classList.remove('hidden');
                }
            });
        }
    });
});

// モバイルメニューのトグル
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            menuToggle.setAttribute('aria-expanded', navMenu.classList.contains('active'));
        });

        // メニューリンクをクリックしたらメニューを閉じる
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });

        // ウィンドウリサイズ時にメニューを閉じる
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                navMenu.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // スムーススクロール
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;

            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = target.offsetTop - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // スクロール時のヘッダー効果
    let lastScroll = 0;
    const header = document.querySelector('.header');
    
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            header.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.1)';
        } else {
            header.style.boxShadow = '0 2px 4px rgba(0, 0, 0, 0.05)';
        }
        
        lastScroll = currentScroll;
    });

    // セクションのフェードインアニメーション（控えめに）
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, observerOptions);

    const sections = document.querySelectorAll('.section');
    sections.forEach(section => {
        observer.observe(section);
    });

    // セクションタイトルとサブタイトルのアニメーション
    const titleObserverOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -30px 0px'
    };

    const titleObserver = new IntersectionObserver(function(entries) {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('animated');
                }, index * 100);
            }
        });
    }, titleObserverOptions);

    const sectionTitles = document.querySelectorAll('.section-title, .section-subtitle, .about-title, .about-subtitle, .service-title, .service-subtitle');
    sectionTitles.forEach(title => {
        title.classList.add('fade-in-up');
        titleObserver.observe(title);
    });

    // テキスト要素のアニメーション（控えめに）
    const textObserverOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -40px 0px'
    };

    const textObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
            }
        });
    }, textObserverOptions);

    const textElements = document.querySelectorAll('.about-content p, .service-intro, .contact-info p, .access-info-item, .info-table');
    textElements.forEach(element => {
        element.classList.add('fade-in-up');
        textObserver.observe(element);
    });

    // ヒーローセクションのタイトルアニメーション（ページ読み込み時）
    const heroTitle = document.querySelector('.hero-title');
    const heroTagline = document.querySelector('.hero-tagline');
    if (heroTitle && heroTagline) {
        setTimeout(() => {
            heroTitle.classList.add('fade-in-up', 'animated');
        }, 300);
        setTimeout(() => {
            heroTagline.classList.add('fade-in-up', 'animated');
        }, 500);
    }

    // SERVICEアイテムのアニメーション
    const serviceObserverOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -100px 0px'
    };

    const serviceObserver = new IntersectionObserver(function(entries) {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                // アニメーションが既に適用されている場合はスキップ
                if (!entry.target.classList.contains('animate')) {
                    setTimeout(() => {
                        entry.target.classList.add('animate');
                    }, index * 150); // 各アイテムを順番にアニメーション
                }
            } else {
                // ビューポートから出た時にアニメーションクラスを削除（再アニメーション可能にする）
                entry.target.classList.remove('animate');
            }
        });
    }, serviceObserverOptions);

    const serviceItems = document.querySelectorAll('.service-item');
    serviceItems.forEach(item => {
        serviceObserver.observe(item);
    });

    // See More ボタンの機能（必要に応じて拡張可能）
    const seeMoreBtn = document.querySelector('.see-more-btn');
    if (seeMoreBtn) {
        seeMoreBtn.addEventListener('click', function() {
            // ここに追加のプロジェクトを表示する機能を実装できます
            alert('追加のプロジェクト情報を表示する機能は今後実装予定です。');
        });
    }

    // TOPボタンの機能
    const topBtn = document.querySelector('.footer-top-btn');
    if (topBtn) {
        topBtn.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // プレスリリースアーカイブページのページネーション（サンプル用）
    const pressPagination = document.getElementById('press-pagination');
    if (pressPagination) {
        let currentPage = 1;
        const totalPages = 3;

        function showPage(page) {
            // すべてのページを非表示
            document.querySelectorAll('.press-page').forEach(p => {
                p.style.display = 'none';
            });
            
            // 選択されたページを表示
            const targetPage = document.querySelector(`.press-page[data-page="${page}"]`);
            if (targetPage) {
                targetPage.style.display = 'block';
            }

            // ページネーションボタンの更新
            pressPagination.querySelectorAll('.page-numbers').forEach(btn => {
                btn.classList.remove('current');
                if (btn.dataset.page == page) {
                    btn.classList.add('current');
                }
            });

            // 前へ/次へボタンの表示/非表示
            const prevBtn = pressPagination.querySelector('.prev');
            const nextBtn = pressPagination.querySelector('.next');
            if (prevBtn) {
                prevBtn.style.display = page > 1 ? 'inline-block' : 'none';
            }
            if (nextBtn) {
                nextBtn.style.display = page < totalPages ? 'inline-block' : 'none';
            }

            // 最初へ/最後へボタンの表示/非表示
            const firstBtn = pressPagination.querySelector('.first');
            const lastBtn = pressPagination.querySelector('.last');
            if (firstBtn) {
                firstBtn.style.display = page > 1 ? 'inline-block' : 'none';
            }
            if (lastBtn) {
                // 最後へボタンは常に表示（最初のページでも最後のページに飛べるように）
                lastBtn.style.display = 'inline-block';
            }

            currentPage = page;
        }

        pressPagination.addEventListener('click', function(e) {
            e.preventDefault();
            const target = e.target.closest('.page-numbers');
            if (!target) return;

            const page = target.dataset.page;
            if (page === 'first') {
                showPage(1);
            } else if (page === 'last') {
                showPage(totalPages);
            } else if (page === 'prev' && currentPage > 1) {
                showPage(currentPage - 1);
            } else if (page === 'next' && currentPage < totalPages) {
                showPage(currentPage + 1);
            } else if (page && !isNaN(page)) {
                showPage(parseInt(page));
            }

            // セクションまでスクロール
            const section = document.querySelector('.press-archive-sample');
            if (section) {
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    // 言語切り替え機能
    const langLinks = document.querySelectorAll('.lang-link');
    
    function switchLanguage(targetLang) {
        // アクティブ状態を更新
        langLinks.forEach(l => {
            if (l.getAttribute('data-lang') === targetLang) {
                l.classList.add('active');
            } else {
                l.classList.remove('active');
            }
        });
        
        // 言語コードを取得
        const langCode = targetLang === 'en' ? 'en' : 'ja';
        
        // Google Translateのセレクトボックスを操作
        function doTranslate() {
            const selectElement = document.querySelector('.goog-te-combo');
            if (selectElement) {
                // 値を設定
                selectElement.value = langCode;
                
                // 複数の方法でイベントを発火
                if (selectElement.fireEvent && typeof selectElement.fireEvent === 'function') {
                    selectElement.fireEvent('onchange');
                } else {
                    // 標準的な方法
                    const event = document.createEvent('HTMLEvents');
                    event.initEvent('change', true, false);
                    selectElement.dispatchEvent(event);
                    
                    // モダンブラウザ用
                    selectElement.dispatchEvent(new Event('change', { bubbles: true }));
                }
                
                // onchangeハンドラーが設定されている場合
                if (typeof selectElement.onchange === 'function') {
                    selectElement.onchange();
                }
                
                return true;
            }
            return false;
        }
        
        // 即座に試行
        if (doTranslate()) {
            return;
        }
        
        // Google Translateが読み込まれるのを待つ
        let attempts = 0;
        const maxAttempts = 50;
        const checkInterval = setInterval(function() {
            attempts++;
            if (doTranslate() || attempts >= maxAttempts) {
                clearInterval(checkInterval);
                
                // それでも動作しない場合は、URLハッシュを使用
                if (attempts >= maxAttempts && !doTranslate()) {
                    const hash = langCode === 'ja' ? '' : '#googtrans(ja|' + langCode + ')';
                    if (window.location.hash !== hash) {
                        window.location.hash = hash;
                        // ハッシュ変更後にリロード（Google Translateが自動的に処理する場合がある）
                        setTimeout(() => {
                            if (!document.querySelector('.goog-te-combo') || 
                                document.querySelector('.goog-te-combo').value !== langCode) {
                                window.location.reload();
                            }
                        }, 500);
                    }
                }
            }
        }, 100);
    }
    
    langLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetLang = this.getAttribute('data-lang');
            switchLanguage(targetLang);
        });
    });

    // ページ読み込み時にハッシュから言語を復元
    window.addEventListener('load', function() {
        if (window.location.hash.includes('googtrans')) {
            const match = window.location.hash.match(/googtrans\(ja\|(\w+)\)/);
            if (match && match[1]) {
                const lang = match[1] === 'en' ? 'en' : 'ja';
                langLinks.forEach(l => {
                    if (l.getAttribute('data-lang') === lang) {
                        l.classList.add('active');
                    } else {
                        l.classList.remove('active');
                    }
                });
            }
        } else {
            // デフォルトで日本語をアクティブに
            langLinks.forEach(l => {
                if (l.getAttribute('data-lang') === 'ja') {
                    l.classList.add('active');
                } else {
                    l.classList.remove('active');
                }
            });
        }
    });

    // ヒーロー画像スライダー
    const heroSlides = document.querySelectorAll('.hero-slide');
    if (heroSlides.length > 0) {
        let currentSlide = 0;
        const slideInterval = 5000; // 5秒ごとに切り替え
        
        function showNextSlide() {
            // 現在のスライドを非表示
            heroSlides[currentSlide].classList.remove('active');
            
            // 次のスライドに移動
            currentSlide = (currentSlide + 1) % heroSlides.length;
            
            // 次のスライドを表示
            heroSlides[currentSlide].classList.add('active');
        }
        
        // 自動切り替えを開始
        setInterval(showNextSlide, slideInterval);
    }

    // パララックス効果（missionセクションの背景画像）
    const missionBackground = document.querySelector('.mission-background');
    if (missionBackground) {
        let ticking = false;
        
        function updateParallax() {
            const missionSection = document.querySelector('.mission-section');
            if (!missionSection || !missionBackground) return;
            
            const rect = missionSection.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            const sectionHeight = missionSection.offsetHeight;
            
            // セクションがビューポート内にある場合のみパララックス効果を適用
            if (rect.bottom > 0 && rect.top < windowHeight) {
                // セクションの位置を基準にパララックス効果を計算
                // セクションが上にある時（rect.top > 0）は画像の上部を表示
                // セクションが下にスクロールするにつれて、画像を上方向に移動
                
                // セクションの上端がビューポートの上端に来た時を基準点とする
                const sectionTop = rect.top;
                
                // セクションがビューポートに入った時点からのスクロール量を計算
                // sectionTopが正の値（まだ上にある）の時は0、負の値（通過中）の時はスクロール量
                const scrollProgress = Math.max(0, windowHeight - sectionTop);
                
                 // 画像を上方向に移動（スクロール量に応じて）
                 // 背景画像の高さが180%なので、最大でセクション高さの100%以上移動可能（画像の下部まで）
                 const maxOffset = sectionHeight * 1.2;
                 
                 // 最初はゆっくり、後から動きを強くするイージング関数
                 // スクロール進行度を0〜1に正規化
                 const totalScrollRange = windowHeight + sectionHeight;
                 const normalizedProgress = Math.min(1, scrollProgress / totalScrollRange);
                 
                 // 最初の3%は非常にゆっくり、3%以降は急激に動き始める
                 let easedProgress;
                 if (normalizedProgress < 0.03) {
                     // 最初の3%は非常にゆっくり（3乗関数でさらに緩やかに）
                     easedProgress = Math.pow(normalizedProgress / 0.03, 3) * 0.02;
                 } else {
                     // 3%以降は急激に動き始める（線形に近い動きでより速く）
                     const remaining = (normalizedProgress - 0.03) / 0.97;
                     // 2乗ではなく、より線形に近い動きで速く動く
                     easedProgress = 0.02 + remaining * 0.98;
                 }
                 
                 // パララックス速度を調整（イージング適用後）
                 const offset = maxOffset * easedProgress;
                
                missionBackground.style.transform = `translateY(-${offset}px)`;
            } else if (rect.top >= windowHeight) {
                // セクションがまだ表示されていない時は初期位置（画像の上部）
                missionBackground.style.transform = 'translateY(0)';
            } else if (rect.bottom <= 0) {
                // セクションが完全に通過した時は最大位置（画像の下部）
                const maxOffset = sectionHeight * 1.2;
                missionBackground.style.transform = `translateY(-${maxOffset}px)`;
            }
            
            ticking = false;
        }
        
        function requestTick() {
            if (!ticking) {
                window.requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }
        
        window.addEventListener('scroll', requestTick, { passive: true });
        window.addEventListener('resize', requestTick);
        
        // 初期化
        updateParallax();
    }

    // 設備容量の合計を計算（work.html用）
    const totalCapacityElement = document.getElementById('total-capacity');
    if (totalCapacityElement) {
        const projectCards = document.querySelectorAll('.project-card-link[data-capacity]');
        let totalCapacityMW = 0;

        projectCards.forEach(card => {
            const capacity = card.getAttribute('data-capacity');
            if (capacity) {
                // 数値と単位を抽出（例: "1.5MW", "1500kW", "1,500kW"など）
                const match = capacity.match(/([\d,\.]+)\s*(MW|kW|kw)/i);
                if (match) {
                    let value = parseFloat(match[1].replace(/,/g, ''));
                    const unit = match[2].toUpperCase();
                    // kWの場合はMWに変換
                    if (unit === 'KW' || unit === 'kW') {
                        value = value / 1000;
                    }
                    totalCapacityMW += value;
                }
            }
        });

        if (totalCapacityMW > 0) {
            totalCapacityElement.innerHTML = '<p class="total-capacity-text">合計 <strong>' + totalCapacityMW.toFixed(2) + 'MW</strong></p>';
        }
    }

    // プロジェクトモーダルウィンドウ（work.html用）
    const projectModal = document.getElementById('project-modal');
    if (projectModal) {
        const projectCards = document.querySelectorAll('.project-card-link');
        const modalClose = document.querySelector('.modal-close');
        const modalOverlay = document.querySelector('.modal-overlay');
        const modalTitle = document.getElementById('modal-project-title');
        const modalLocation = document.getElementById('modal-project-location');
        const modalStartDate = document.getElementById('modal-project-start-date');
        const modalCapacity = document.getElementById('modal-project-capacity');
        const modalImage = document.getElementById('modal-project-image');

        function openModal(card) {
            const title = card.getAttribute('data-title') || '';
            const location = card.getAttribute('data-location') || '';
            const startDate = card.getAttribute('data-start-date') || '';
            const capacity = card.getAttribute('data-capacity') || '';
            const imageStyle = card.getAttribute('data-image-style') || '';

            modalTitle.textContent = title;
            modalLocation.textContent = location || '未設定';
            modalStartDate.textContent = startDate || '未設定';
            modalCapacity.textContent = capacity || '未設定';
            
            if (imageStyle) {
                // 背景画像がある場合は画像を表示、ない場合はグラデーション
                if (imageStyle.includes('background-image')) {
                    modalImage.setAttribute('style', imageStyle + '; min-height: 300px;');
                    modalImage.textContent = ''; // 画像がある場合はテキストを非表示
                } else {
                    modalImage.setAttribute('style', imageStyle + '; min-height: 300px; display: flex; align-items: center; justify-content: center; color: var(--text-color); font-size: 1.5rem; font-weight: bold;');
                    modalImage.textContent = title;
                }
            } else {
                // デフォルトスタイル
                modalImage.setAttribute('style', 'background: #e0e0e0; min-height: 300px; display: flex; align-items: center; justify-content: center; color: var(--text-color); font-size: 1.5rem; font-weight: bold;');
                modalImage.textContent = title;
            }

            projectModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            projectModal.classList.remove('active');
            document.body.style.overflow = '';
        }

        projectCards.forEach(card => {
            card.addEventListener('click', function(e) {
                e.preventDefault();
                openModal(card);
            });
        });

        if (modalClose) {
            modalClose.addEventListener('click', closeModal);
        }

        if (modalOverlay) {
            modalOverlay.addEventListener('click', closeModal);
        }

        // ESCキーでモーダルを閉じる
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && projectModal.classList.contains('active')) {
                closeModal();
            }
        });
    }
});

