# WordPress対応 - プレスリリース機能

## 概要
PRESS RELEASEセクションをWordPressで管理できるようにしました。

## 機能
- カスタム投稿タイプ「プレスリリース」の登録
- トップページに最大3件を表示
- 全プレスリリース一覧ページ（ページネーション対応）

## セットアップ方法

### 1. WordPressテーマとして使用する場合

1. このフォルダをWordPressの`wp-content/themes/photon-japan/`に配置
2. WordPress管理画面でテーマを有効化
3. 管理画面の「プレスリリース」メニューから投稿を追加

### 2. ファイル構成

```
photonjapan-hp/
├── functions.php                    # カスタム投稿タイプの登録
├── archive-press-release.php       # 全プレスリリース一覧ページ
├── template-parts/
│   └── press-release-section.php   # トップページ用テンプレート（最大3件）
├── index.html                       # 現在の静的HTML（参考用）
├── styles.css
└── script.js
```

## 使用方法

### プレスリリースの投稿方法

1. WordPress管理画面にログイン
2. 左メニューの「プレスリリース」をクリック
3. 「新規追加」をクリック
4. タイトルにプレスリリースの内容を入力
5. 投稿日を設定（日付が表示されます）
6. 「公開」をクリック

### トップページでの表示

トップページのテンプレート（`index.php`など）で以下のコードを追加：

```php
<?php get_template_part('template-parts/press-release-section'); ?>
```

### 全プレスリリース一覧ページ

`/press-release/` にアクセスすると、すべてのプレスリリースがページネーション付きで表示されます。

## カスタマイズ

### 表示件数の変更

`template-parts/press-release-section.php`の以下の行を変更：

```php
$press_query = get_press_releases(3); // 3を変更
```

### 日付フォーマットの変更

`template-parts/press-release-section.php`の以下の行を変更：

```php
echo get_the_date('Y年n月j日'); // フォーマットを変更
```

## 注意事項

- WordPressテーマとして使用する場合は、`header.php`と`footer.php`も必要です
- 現在の`index.html`は静的ファイルのままです。WordPressテーマとして使用する場合は、`index.php`に変換してください

