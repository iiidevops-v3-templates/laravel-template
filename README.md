# Laravel project

[繁體中文](README.zh-TW.md)

A small [Laravel](https://laravel.com/) project to start from. It has an example page, an example API endpoint, a health
check, tests and a Dockerfile. It runs as it is: there is nothing to fill in first, and no database to set up.

## Run it

You need [PHP](https://www.php.net/downloads.php) 8.4.1 or newer and [Composer](https://getcomposer.org/download/); the CI
job and the container use PHP 8.6.

```bash
composer setup
composer dev
```

- <http://localhost:8000/>: the example page
- <http://localhost:8000/api/hello?name=Amy>: the example API endpoint
- <http://localhost:8000/up>: the health check

`composer setup` installs the packages and makes `.env`, with a key of its own, and an SQLite database. `.env` is not
committed.

## Develop

| To | Do |
|---|---|
| Change the page | Edit `resources/views/home.blade.php` and `routes/web.php` |
| Add an API endpoint | Edit `routes/api.php`; `/api/hello` is only an example |
| Run the tests | `composer test`. They are in `tests/Feature/` |
| Format the code | `vendor/bin/pint` |
| Add a package | `composer require <package>`, and commit `composer.lock` too |
| Use another database | Set the `DB_` lines in `.env`. For the container, also add the extension, such as `pdo_mysql`, in the `Dockerfile` |

Sessions and the cache are files, and queued jobs run at once. The tables to keep them in the database are there already:
set `SESSION_DRIVER`, `CACHE_STORE` and `QUEUE_CONNECTION` to `database`.

## Run it in a container

```bash
docker build -t laravel-app .
docker run --rm -p 8080:8080 laravel-app
```

Then open <http://localhost:8080/>. The container runs [FrankenPHP](https://frankenphp.dev/), not as root. Its health check
calls `/up`, so change the `Dockerfile` if you move that endpoint.

- **Set `APP_KEY` where people use it**, to what `php artisan key:generate --show` prints. Without it the container makes a
  new key every time it starts, which ends the sessions, and several containers cannot share them.
- **It does not read `.env`.** Give it settings as environment variables, such as `-e DB_HOST=…`. It does not run the
  migrations either: set up the database first, then run `php artisan migrate --force` in it.
- **To use SQLite**, set `DB_DATABASE` to a file in `/app/storage`, such as `/app/storage/database.sqlite`, and mount a
  volume there. The container cannot write to `/app/database`.
- **Mount a volume at `/app/storage`** to keep uploaded files.
- **With a read-only file system** (`--read-only`), add `--tmpfs /tmp --tmpfs /app/storage:uid=1000`.

## CI/CD on III DevOps

This template needs III DevOps 0.5.0 or newer. On an older one the pipeline cannot start: remove the line with
`plugin-ci` from `.gitlab-ci.yml`.

| File | What it is for |
|---|---|
| `.jobs/test.gitlab-ci.yml` | Runs the tests on every push. Add your own jobs in `.jobs/` too |
| `.gitlab-ci.yml` | Brings in the jobs of the platform and its scans. **Reset GitLab CI** puts it back to the platform's version |
| `iiidevops/` | Belongs to the platform; leave it in place |

Scans such as SonarQube and Semgrep are switched on under **Pipeline Settings** on the platform, not in these
files.

The tests start together with the scans, and your build and deploy jobs come after them. **When a test fails, nothing is
built or deployed.** From III DevOps 0.6.0 on, a scan that goes wrong is only a warning. In earlier versions some of
them stop the pipeline, and nothing is built or deployed.

The SonarQube scan does not show coverage: PHP 8.6 has no extension yet that the image can install to measure it. Before
III DevOps 0.6.0 it shows 0%.

## License

The template is under the [MIT License](LICENSE); how to license the code you add is up to you. It is based on the
[Laravel application skeleton](https://github.com/laravel/laravel), which is under the MIT License too.
