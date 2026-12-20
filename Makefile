.DEFAULT_GOAL := all

COMPOSE := docker compose
TEST_COMPOSE := docker compose -p zveno-tests -f compose.test.yaml
ARTISAN := $(COMPOSE) exec -T api php artisan

.PHONY: all help env build up restart down ps logs dev shell artisan migrate seed db test

all: up help

help:
	@printf '\nЗвено · команды проекта\n  make              Собрать, запустить и вывести список команд\n  make help         Показать справку без запуска Docker\n'
	@awk 'BEGIN { FS = ":.*## " } \
		/^##@ / { printf "\n%s\n", substr($$0, 5) } \
		/^[a-z-]+:.*## / { printf "  make %-12s %s\n", $$1, $$2 }' $(MAKEFILE_LIST)

##@ Запуск и сборка
env: ## Создать .env, сохранив существующий файл
	@./docker/init-env.sh

up: env ## Собрать проект и запустить все сервисы
	$(COMPOSE) up -d --build --wait
	@$(COMPOSE) ps

build: env ## Собрать образы без запуска
	$(COMPOSE) build

restart: env ## Перезапустить API и веб-сервер без пересборки
	$(COMPOSE) restart api web

down: env ## Остановить проект с сохранением данных
	$(COMPOSE) down

##@ Разработка
dev: up ## Запустить Vite с обновлением при изменении файлов
	@test -x node_modules/.bin/vite || npm ci
	npm run dev

ps: env ## Показать состояние контейнеров
	@$(COMPOSE) ps

logs: env ## Смотреть логи всех сервисов или одного с SERVICE=api
	$(COMPOSE) logs -f --tail=100 $(SERVICE)

shell: env ## Открыть терминал в контейнере Laravel
	$(COMPOSE) exec api sh

##@ Laravel и MySQL
artisan: env ## Выполнить команду Laravel, например make artisan CMD="route:list"
	$(ARTISAN) $(CMD)

migrate: env ## Применить новые миграции
	$(ARTISAN) migrate --force --no-interaction

seed: env ## Обновить учебную заявку из JSON
	$(ARTISAN) db:seed --force --no-interaction

db: env ## Открыть консоль MySQL под пользователем приложения
	$(COMPOSE) exec mysql sh -c 'MYSQL_PWD="$$MYSQL_PASSWORD" exec mysql -u "$$MYSQL_USER" "$$MYSQL_DATABASE"'

##@ Проверки
test: ## Проверить API и PDF на отдельной тестовой базе
	@trap '$(TEST_COMPOSE) down' EXIT; \
	$(TEST_COMPOSE) up --build --exit-code-from tests --attach tests
