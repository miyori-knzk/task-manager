# COACHTECH タスク管理アプリ

タスクの作成、編集と削除ができます。
タスクのカテゴリー分けと優先度も設定することができます。

## 作成者

赤池美優

## 使用技術

- **言語**: PHP 8.4.1
- **フレームワーク**: Laravel Framework 10.50.2
- **データベース**: MySQL 8.4.10
- **フロントエンド**: Tailwinid CSS 3.4.19
- **ビルドツール**: Vite 5.4.21
- **開発環境**: Doocker Sail
- **バージョン管理**: Git 2.43.0
- **テストツール**: Postman for Windows 12.20.1

## ER図

```mermaid

erDiagram
    users {
        id  INTEGER "PK"
        name VERCHAR
        email VERCHAR
        email_verified_at TIMESTAMP
        password VERCHAR
        remember_token VERCHAR
        created_at TIMESTAMP
        updated_at TIMESTAMP
    }

    tasks {
        id INTEGER "PK"
        user_id INTEGER "FK"
        category_id INTEGER "FK"
        titke VERCHAR
        description TEXT
        priority INTEGER
        created_at TIMESTAMP
        updated_at TIMESTAMP
    }

    categories {
        id INTEGER "PK"
        name VERCHAR
        created_at TIMESTAMP
        updated_at TIMESTAMP
    }


    users ||--o{ tasks : "has many"
    categories ||--o{ tasks : "has many"


```

## 開発環境URL

http://localhost

## 動作環境

- **OS**: Ubuntu 24.04.1 LTS
- **PHP**: 8.4.1
- **Composer**: 2.8.3
- **Laravel**: 10.50.2
- **node**: 20.20.2
- **npm**: 10.8.2
- **MySQL**: 8.4.10
- **Docker**: 27.3.1
- **VSCode**: 1.130.0
- **Tailwinid CSS**: 3.4.19
- **Vite**: 5.4.21

## 環境構築手順

1. **リポジトリをクローン**

    ```
    git clone https://github.com/miyori-knzk/task-manager.git
    ```

2. **.envファイルの準備**

    .env.exsampleをコピーして.envを作成

    ```
    cp .env.exsample .env
    ```

    .envファイルを開き、データベース情報が以下と一致していることを確認

    ```
    DB_CONNECTION=mysql
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=laravel
    DB_USERNAME=sail
    DB_PASSWORD=password
    ```

3. **Composer依存パッケージのインストール**

    ```
    composer install
    ```

4. **Laravel Sailの起動**

    ```
    ./vendor/bin/sail up -d
    ```

5. **アプリケーションキーの生成**

    ```
    ./vendor/bin/sail artisan key:generate
    ```

6. **データベースのマイグレーションと初期データ投入**

    マイグレーションの実行

    ```
    ./vendor/bin/sail artisan migrate
    ```

    初期データ投入

    ```
    ./vendor/vin/sail artisan db:seed
    ```

7. **フロントエンドのビルド**

    ```
    ./vendor/bin/sail npm run build
    ```

8. **アプリケーションへのアクセス**

    ブラウザで<http://localhost>にアクセスしログインページが表示されるか確認
    テストユーザーでログインする
    メールアドレス：test@test
    パスワード：password
    ブラウザで<http://localhost:8080>にアクセスしphpMyAdminが表示されるか確認

## テスト実行

```
./vendor/bin/sail test
./vendor/bin/sail test --coverge
```

## 機能一覧

- ユーザー(新規ユーザー登録、ログイン、ログアウト)
- カテゴリー(カテゴリー作成、編集、削除)
- タスク(タスク作成、編集)

## APIエンドポイント一覧

| HTTPメソッド | URI               | 概要                     |
| ------------ | ----------------- | ------------------------ |
| GET          | /api/tasks        | タスク一覧をjsonで取得   |
| GET          | /api/tasks/{task} | 特定のタスクをjsonで取得 |
