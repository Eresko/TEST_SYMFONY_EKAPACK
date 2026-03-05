# EKAPACK Symfony Project

<section style="display: flex; flex-direction: row; align-items: center; justify-content: center;">
  <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" height="48" width="48" viewBox="0 0 64.9 64.9">
    <path fill="currentColor" d="M32.5 0A32.5 32.5 0 0 0 0 32.5a32.5 32.5 0 0 0 32.5 32.4 32.5 32.5 0 0 0 32.4-32.4A32.5 32.5 0 0 0 32.5 0Zm14.1 12c3.3-.1 5.8 1.4 6 3.8 0 1-.6 3-2.6 3-1.5 0-2.6-.9-2.6-2.2 0-.5 0-1 .4-1.5.4-.6.4-.7.4-1 0-.9-1.3-.9-1.7-.9-4.8.2-6.1 6.8-7.2 12.1l-.5 2.8c2.8.4 4.8 0 6-.8 1.5-1-.5-2-.2-3.2a2.3 2.3 0 0 1 2.1-1.8c1.2 0 2 1.2 2 2.5 0 2-2.7 5-8.2 4.8l-2-.1-1 5.7c-.9 4.3-2.1 10.3-6.5 15.4a13.4 13.4 0 0 1-9.4 5.3c-3.2.1-5.4-1.6-5.4-3.9-.1-2.2 1.9-3.4 3.1-3.5 1.8 0 3 1.2 3 2.6 0 1.3-.6 1.6-1 1.9-.3.2-.7.4-.7 1 0 .1.2.6 1 .6 1.3 0 2.2-.7 2.9-1.2 3.1-2.6 4.3-7.1 5.9-15.4l.3-2c.6-2.8 1.2-5.8 2-8.8-2.1-1.6-3.5-3.7-6.4-4.5-2-.6-3.3-.1-4.2 1a3 3 0 0 0 .3 4l1.7 1.9c2 2.3 3.1 4.1 2.7 6.6-.7 3.9-5.3 6.9-10.9 5.2-4.7-1.4-5.6-4.8-5-6.6.5-1.6 1.8-2 3-1.6 1.4.5 2 2 1.5 3.3 0 .2 0 .4-.2.7l-.6 1c-.3 1 1 1.7 2 2 2.1.7 4.2-.4 4.7-2.1.5-1.6-.5-2.7-1-3.1l-2-2.1c-.8-1-2.8-3.9-1.9-7a6.8 6.8 0 0 1 2.4-3.5c2.4-1.8 5-2 7.6-1.3 3.2.9 4.8 3 6.8 4.7a28 28 0 0 1 5.1-9.3c2.2-2.6 5-4.4 8.3-4.5z"></path>
  </svg>                
  <h1 style="padding-left: 10px"><span translate="no" class="notranslate">Symfony</span> 8</h1>
</section>

## Описание

EKAPACK — это тестовое задание на Symfony 8, обеспечивающее работу с проектом через Docker и Docker Compose.  
Используем Docker для быстрого развертывания.

---

## Структура Docker

Файл `docker-compose.yml` содержит основные сервисы:

1. **symfony_php** – PHP-контейнер с Symfony.
2. **symfony_nginx** – Nginx для отдачи запросов.
3. **symfony_db** – база данных (например, MySQL или PostgreSQL).
4. **symfony_worker** – обработчик очередей, если нужен.

---

## Быстрый старт (Docker)

Вот все команды, чтобы быстро запустить проект:

```bash
# 1. Клонируем проект
git clone <ваш_репозиторий>
cd <имя_проекта>

# 2. Собираем контейнеры
docker-compose build

# 3. Запускаем контейнеры
docker-compose up -d

# 4. Устанавливаем зависимости
docker exec -it symfony_php composer install

# 5. Настройка окружения
docker exec -it symfony_php cp .env.example .env

# 6. Миграции базы данных
docker exec -it symfony_php php bin/console doctrine:migrations:migrate

# 7. Загрузка фикстур (опционально)
docker exec -it symfony_php php bin/console doctrine:fixtures:load

# 8. Запуск обработчика очередей (при необходимости)
docker exec -it symfony_worker php bin/console messenger:consume redis_transport -vv

# 9. Готово! Проект доступен по адресу:
# http://localhost:8090