## INSTALLATION for PRODUCTION

- Clone project and cd to project directory
- Run `cp .env.example .env`
- Config database connection in file `.env`
- enable PHP Extension `intl`
- Run `composer install`
- Run `php artisan jwt:secret`
- Run `php artisan key:generate`
- Run `php artisan migrate`
- Run `php artisan db:seed`
- Run `php artisan vietnamzone:download`
- Run `php artisan storage:link`
- Run `npm install` and `npm run dev` or `npm run watch`
- Run `php artisan serve`

### For Local development

- Install software in guide `local/README`
- Start Development server by running command `php artisan serve`
- Stop server by command `ctrl + c`
- Project path (in development server) is `/resuorces`
- Seed example data by command `php artisan db:seed`
- Build assets (js/css) by command `npm run dev`
- Watching assets change by command `npm run watch`
- helper by command `php artisan`
