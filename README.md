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

1. `main` branch руу push хийнэ.
2. Сервер дээр `public/deploy.php`-г дуудна:
   ```bash
   curl -H "X-Deploy-Token: $DEPLOY_SECRET" https://bloodcenter.mn/deploy.php
   ```
   Энэ нь `git pull`, `composer install --no-dev`, cache цэвэрлэх, `migrate --force`, `config:cache`, `route:cache` алхмуудыг ажиллуулна. Лог нь `storage/logs/deploy.log` файлд бичигдэнэ.

`DEPLOY_SECRET`-ийг **зөвхөн серверийн `.env` файлд** хадгална. Хамгийн багадаа 32 тэмдэгт байх ёстой, эс бөгөөс deploy идэвхгүй болно:

```bash
php -r "echo bin2hex(random_bytes(24));"
```

## Аюулгүй байдлын дүрэм

- `.env` болон түүний хуулбар (`env.exam`, `.env.*`) хэзээ ч commit хийхгүй. Зөвхөн `.env.example` нь repo-д орно.
- Production дээр `APP_ENV=production`, `APP_DEBUG=false` байна.
- Нууц үг, token-ийг кодонд шууд бичихгүй, `.env`-ээс уншина.
