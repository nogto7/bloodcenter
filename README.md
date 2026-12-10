# bloodcenter.mn

Цус сэлбэлт судлалын үндэсний төвийн вэб сайт ба контент удирдлагын (admin) систем.

- **Framework:** Laravel 12 (PHP ^8.2), MySQL
- **Нэмэлт сангууд:** `spatie/laravel-permission` (эрх), `intervention/image` (зураг боловсруулалт)
- **Frontend:** Blade + `public/css`, `public/js` дахь статик файлууд; Vite (Tailwind) нь зөвхөн auth/профайл хуудсанд ашиглагдана
- **Production зам:** `/opt/sites/bloodcenter.mn`

## Бүтэц

| Хэсэг | Тайлбар |
|---|---|
| Нийтийн хуудас | Нүүр, мэдээ (`/news/{slug}`), файл (`/file/{id}`), хэлтэс (`/department/{id}`), бидний тухай, санал хүсэлт |
| Admin (`/admin`, `checkRole:admin`) | Мэдээ, цэс, файл ба фолдер, хэлтэс ба ажилтан, group ба group items, FAQ, slider, видео, санал хүсэлт, хэрэглэгч, сайтын тохиргоо |

## Локал орчин (XAMPP)

```bash
composer install
cp .env.example .env        # DB_* тохиргоог MySQL рүү тааруулна
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

Seeder нь role/permission үүсгэнэ. Харин `test@example.com` туршилтын хэрэглэгчийг зөвхөн `APP_ENV=local` үед үүсгэнэ.

## Deploy

`main` руу push хийхэд deploy автоматаар ажиллана. GitHub Actions-ийн [`.github/workflows/deploy.yml`](.github/workflows/deploy.yml) нь `https://bloodcenter.mn/deploy.php`-г `X-Deploy-Token` header-тэйгээр дуудна. Гараар ажиллуулах бол GitHub дээр **Actions → Deploy bloodcenter.mn → Run workflow** товчийг дарна.

`deploy.php` нь `git pull`, `composer install --no-dev`, cache цэвэрлэх, `migrate --force`, `config:cache`, `route:cache` алхмуудыг ажиллуулна. Лог нь `storage/logs/deploy.log` файлд бичигдэнэ.

### Token

- Нууц утга нь GitHub repo-гийн **Settings → Secrets and variables → Actions → `DEPLOY_SECRET`** дотор хадгалагдана.
- `public/deploy.php` дотор түүний зөвхөн SHA-256 hash (`DEPLOY_SECRET_SHA256`) бичигдсэн. Hash нь нууц биш.
- Серверийн `.env`-д 32+ тэмдэгттэй `DEPLOY_SECRET` байвал hash-ийн оронд түүнийг ашиглана.

Token солих дараалал:

```bash
php -r "echo bin2hex(random_bytes(24));"          # шинэ secret
printf %s '<шинэ secret>' | shasum -a 256         # hash
```

1. GitHub secret-ийг шинэ утгаар солино.
2. `deploy.php` дахь `DEPLOY_SECRET_SHA256`-г шинэ hash-аар солиод push хийнэ.

Шинэ `deploy.php` хуучин secret-ээр deploy хийгдэх тул GitHub secret-ийг deploy дууссаны **дараа** солино.

## Аюулгүй байдлын дүрэм

- `.env` болон түүний хуулбар (`env.exam`, `.env.*`) хэзээ ч commit хийхгүй. Зөвхөн `.env.example` нь repo-д орно.
- Production дээр `APP_ENV=production`, `APP_DEBUG=false` байна.
- Нууц үг, token-ийг кодонд шууд бичихгүй, `.env`-ээс уншина.
