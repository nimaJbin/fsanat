-----------------------------------------------
-----------------------------------------------
docker compose up -d
docker compose up -d --build
-----------------------------------------------
لاگ ها
docker compose logs -f app
docker compose logs -f mysql
docker logs fsanat_mysql -f
-----------------------------------------------
docker compose exec app php artisan optimize:clear
docker compose exec app php artisan db:seed --class=AdminUserSeeder
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:status
docker compose exec app php artisan storage:link
-----------------------------------------------
Then open:
http://localhost:8080
-----------------------------------------------
docker compose down -v
-----------------------------------------------
The `frontend-build` service automatically runs `npm install` when Vite is not
installed and `npm run build` when `public/build/manifest.json` is missing.

npm install
npm run build

Optional Vite dev service, only if needed later:
docker compose --profile frontend up -d node
-----------------------------------------------
پاک کردن کل دیتابیس و سید کردن از فایل های جیسون
docker exec -it fsanat_app php artisan migrate:fresh --seed
