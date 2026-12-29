# Laravel 專案

[English](README.md)

一個可以直接開始開發的 [Laravel](https://laravel.com/) 小專案，包含示範頁面、示範 API 端點、健康檢查、測試與 Dockerfile。
建立後就能執行，不需要先填任何設定，也不需要準備資料庫。

## 執行

需要先安裝 [PHP](https://www.php.net/downloads.php) 8.4.1 以上與 [Composer](https://getcomposer.org/download/)，CI job 與容器
使用 PHP 8.6。

```bash
composer setup
composer dev
```

- <http://localhost:8000/>：示範頁面
- <http://localhost:8000/api/hello?name=Amy>：示範 API 端點
- <http://localhost:8000/up>：健康檢查

`composer setup` 會安裝套件，並建立 `.env`（含自動產生的金鑰）與 SQLite 資料庫。`.env` 不會提交到儲存庫。

## 開發

| 想做的事 | 做法 |
|---|---|
| 修改頁面 | 修改 `resources/views/home.blade.php` 與 `routes/web.php` |
| 新增 API 端點 | 修改 `routes/api.php`，`/api/hello` 只是示範 |
| 執行測試 | `composer test`。測試放在 `tests/Feature/` |
| 整理程式格式 | `vendor/bin/pint` |
| 新增套件 | `composer require <套件>`，並一起提交 `composer.lock` |
| 使用其他資料庫 | 修改 `.env` 裡 `DB_` 開頭的設定。容器還要在 `Dockerfile` 加上擴充套件，例如 `pdo_mysql` |

session 與快取預設存成檔案，佇列工作會立刻執行。要改存資料庫時，需要的資料表已經準備好，把 `SESSION_DRIVER`、`CACHE_STORE`
與 `QUEUE_CONNECTION` 設為 `database` 即可。

## 用容器執行

```bash
docker build -t laravel-app .
docker run --rm -p 8080:8080 laravel-app
```

接著開啟 <http://localhost:8080/>。容器使用 [FrankenPHP](https://frankenphp.dev/)，不以 root 執行。容器的健康檢查會呼叫
`/up`，要改這個端點的路徑時，請一起修改 `Dockerfile`。

- **正式使用時請設定 `APP_KEY`**，內容用 `php artisan key:generate --show` 產生。沒有設定時，容器每次啟動都會產生新的金鑰，
  原本的 session 會失效，多個容器之間也無法共用 session。
- **容器不會讀取 `.env`。** 請用環境變數設定，例如 `-e DB_HOST=…`。容器也不會自動執行 migration，請先設定
  資料庫，再到容器內執行 `php artisan migrate --force`。
- **要使用 SQLite 時**，請把 `DB_DATABASE` 設為 `/app/storage` 底下的檔案，例如 `/app/storage/database.sqlite`，並在
  `/app/storage` 掛載 volume。容器無法寫入 `/app/database`。
- **要保留上傳的檔案時**，請在 `/app/storage` 掛載 volume。
- **使用唯讀檔案系統（`--read-only`）時**，請加上 `--tmpfs /tmp --tmpfs /app/storage:uid=1000`。

## III DevOps 的 CI/CD

這個範本需要 III DevOps 0.5.0 以上。較舊的版本無法啟動 pipeline，請刪掉 `.gitlab-ci.yml` 裡有 `plugin-ci` 的那一行。

| 檔案 | 用途 |
|---|---|
| `.jobs/test.gitlab-ci.yml` | 每次推送時執行測試。自己的 job 也請放在 `.jobs/` |
| `.gitlab-ci.yml` | 引入平台與各項掃描的 job。使用「**重設 GitLab CI**」會還原成平台的版本 |
| `iiidevops/` | 由平台使用，請保留 |

SonarQube、Semgrep 等掃描請在平台的「**Pipeline 設定**」開啟，不用修改這些檔案。

測試和掃描同時開始，建置與部署的 job 在它們之後才執行。**測試失敗時，不會建置，也不會部署**。從 III DevOps 0.6.0
起，掃描出錯只會顯示警告；更早的版本，有些掃描出錯會讓 pipeline 停下來，不會建置，也不會部署。

SonarQube 掃描不會顯示覆蓋率，因為映像還無法安裝支援 PHP 8.6 的覆蓋率擴充套件。III DevOps 0.6.0 之前的版本會顯示 0%。

## 授權

範本採用 [MIT 授權](LICENSE)；您自己加上的程式要用什麼授權，由您決定。範本以 Laravel 官方的
[專案骨架](https://github.com/laravel/laravel)為基礎，它也採用 MIT 授權。
