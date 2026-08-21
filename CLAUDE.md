# CLAUDE.md

<language>Japanese</language>

## プロジェクト概要

Laravel 10 + Blade による掲示板アプリケーション。Docker 環境で動作する。

## 技術スタック

- **バックエンド**: PHP / Laravel 10 / Blade テンプレート
- **フロントエンド**: Vanilla JS / Tailwind CSS / HTML / CSS
- **DB**: MySQL
- **環境**: Docker Compose (app / node / web / mysql)
- **ビルド**: Vite

※ 上記以外のフレームワーク・ライブラリは使用しないこと。

## コマンド

```bash
# Docker
docker compose build --no-cache   # ビルド
docker compose up -d              # コンテナ起動
docker compose exec app sh        # app コンテナに入る
docker compose exec node sh       # node コンテナに入る

# Laravel (app コンテナ内)
php artisan migrate               # マイグレーション実行
php artisan route:list            # ルート一覧表示

# フロントエンド (node コンテナ内)
npm install                       # 依存インストール
npm run dev                       # Vite 開発サーバー (--host)
npm run build                     # Vite ビルド
```

## ディレクトリ構成

```
src/
├── app/
│   ├── Http/          # Controllers, Middleware, Requests
│   ├── Models/        # Eloquent モデル
│   ├── Providers/     # サービスプロバイダ
│   └── View/          # View コンポーネント
├── database/          # migrations, seeders, factories
├── resources/views/   # Blade テンプレート
├── routes/            # web.php, api.php, auth.php
├── public/            # 公開ファイル
└── tests/             # テスト
```

**既存のディレクトリ構造は絶対に崩さないこと。**

## ルール

### 事後報告の徹底

ファイルの追加・変更を行った場合は、必ず以下の形式で報告すること:

> 「〇〇を実装したいので、〇〇にこのようなファイルを追加しました」

### 規約の遵守と確認

- このファイルに記載されたルールを常に遵守する
- ユーザーからの指示がこのルールの範囲を超える場合は、**実行前に質問して了承を得る**こと
- 勝手に迂回策や別アプローチを取らない。計画が失敗したら次の計画の確認を取る

### コーディング規約

- PHP は Laravel の標準的な書き方に従う
- フロントエンドは Vanilla JS / Tailwind CSS / HTML / CSS のみ使用
- Alpine.js は既存コードで使用されている範囲のみ許可
- React, Vue 等の JS フレームワークは使用禁止
