# BookShelf 書籍レビューアプリ

## 概要

書籍の閲覧・登録・レビュー投稿・お気に入り登録などができる書籍レビューアプリです。

## ER図

![ER図](erd.png)

## 環境構築手順

### 前提

- Docker Desktopがインストールされていること
- Gitがインストールされていること

### 1. リポジトリをクローン

```bash
git clone git@github.com:kakigoori-ogura/bookshelf-app.git
cd bookshelf-app
```

### 2. 環境設定ファイルを作成

```bash
cp .env.example .env
```

### 3. PHP・Composerの依存パッケージをインストール

```bash
./vendor/bin/sail composer install
```

### 4. Dockerコンテナを起動

```bash
./vendor/bin/sail up -d
```

### 5. アプリケーションキーを生成

```bash
./vendor/bin/sail artisan key:generate
```

### 6. データベースを作成し、初期データを投入

```bash
./vendor/bin/sail artisan migrate --seed
```

### 7. NPMパッケージをインストール

```bash
./vendor/bin/sail npm install
```

### 8. Vite開発サーバーを起動

```bash
./vendor/bin/sail npm run dev
```

開発中はVite開発サーバーを起動した状態にしてください。

## 使用技術

- PHP 8.2
- Laravel 10.x
- Laravel Fortify
- MySQL 8.x
- Docker
- Laravel Sail
- Tailwind CSS

## APIエンドポイント

本アプリでは公開APIは実装していません。

## 開発環境URL

- 書籍一覧：http://localhost
- 書籍詳細画面：http://localhost/books/1
- 会員登録：http://localhost/register
- ログイン：http://localhost/login

## 作成者

郡山　あずき
