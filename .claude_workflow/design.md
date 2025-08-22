# 設計書

## 1. システムアーキテクチャ

### 1.1 全体構成
- バックエンド: Laravel (RESTful API)
- フロントエンド: Vue.js (SPA)
- データベース: SQLite
- スタイリング: Tailwind CSS

### 1.2 ディレクトリ構造
```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── BookController.php
│   ├── Requests/
│   │   └── BookRequest.php
│   └── Resources/
│       └── BookResource.php
├── Models/
│   └── Book.php
database/
├── migrations/
│   └── 2023_08_22_000000_create_books_table.php
├── factories/
│   └── BookFactory.php
└── seeders/
    └── BookSeeder.php
resources/
├── js/
│   ├── components/
│   │   ├── books/
│   │   │   ├── BookList.vue
│   │   │   ├── BookDetail.vue
│   │   │   ├── BookForm.vue
│   │   │   └── BookSearch.vue
│   │   └── shared/
│   │       ├── Pagination.vue
│   │       └── Alert.vue
│   ├── composables/
│   │   └── useBooks.js
│   └── App.vue
└── views/
    └── app.blade.php
```

## 2. データベース設計

### 2.1 booksテーブル
```sql
CREATE TABLE books (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title VARCHAR(255) NOT NULL,
    title_transcription VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    publisher VARCHAR(255) NOT NULL,
    published_at DATE NOT NULL,
    pages INTEGER NULL,
    acceptance_type VARCHAR(50) NOT NULL,
    acceptance_date DATE NOT NULL,
    acceptance_source VARCHAR(255) NOT NULL,
    price INTEGER NULL,
    isbn VARCHAR(13) NOT NULL UNIQUE,
    ndc VARCHAR(10) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### 2.2 インデックス
- books_isbn_unique (UNIQUE)
- books_title_index
- books_author_index
- books_ndc_index

## 3. APIエンドポイント設計

### 3.1 書籍管理API
```
GET    /api/books              - 書籍一覧取得
GET    /api/books/{id}        - 書籍詳細取得
POST   /api/books             - 書籍新規登録
PUT    /api/books/{id}        - 書籍更新
DELETE /api/books/{id}        - 書籍削除
GET    /api/books/search      - 書籍検索
```

### 3.2 レスポンス形式
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "書籍タイトル",
        "title_transcription": "ショセキタイトル",
        "author": "著者名",
        "publisher": "出版社名",
        "published_at": "2023-08-22",
        "pages": 200,
        "acceptance_type": "購入",
        "acceptance_date": "2023-08-22",
        "acceptance_source": "書店名",
        "price": 2000,
        "isbn": "9784123456789",
        "ndc": "000",
        "created_at": "2023-08-22T00:00:00+09:00",
        "updated_at": "2023-08-22T00:00:00+09:00"
    },
    "message": null
}
```

## 4. コンポーネント設計

### 4.1 共通コンポーネント
- Pagination.vue: ページネーション
- Alert.vue: メッセージ表示

### 4.2 書籍関連コンポーネント
- BookList.vue: 書籍一覧表示
- BookDetail.vue: 書籍詳細表示
- BookForm.vue: 書籍登録・編集フォーム
- BookSearch.vue: 検索フォーム

### 4.3 状態管理
- Composable (useBooks.js) による状態管理
- API通信処理の共通化

## 5. セキュリティ対策

### 5.1 XSS対策
- Vue.jsのテンプレートエスケープ機能の活用
- 入力値のサニタイズ処理

### 5.2 CSRF対策
- LaravelのCSRF保護の活用
- APIトークンの利用

### 5.3 SQLインジェクション対策
- Eloquentクエリビルダの使用
- プリペアドステートメントの使用

## 6. パフォーマンス最適化

### 6.1 データベース
- 適切なインデックス設定
- N+1問題の回避

### 6.2 フロントエンド
- コンポーネントの遅延読み込み
- 画像の最適化
- キャッシュの活用

## 7. テスト計画

### 7.1 バックエンドテスト
- 単体テスト（Model, Controller）
- 機能テスト（API）
- バリデーションテスト

### 7.2 フロントエンドテスト
- コンポーネントテスト
- E2Eテスト
