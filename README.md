# Candy Bar Veto Versia 2

Вторая версия сайта мастерской десертов CandyBar на WordPress + WooCommerce. Контент тот же, что в [версии 1](https://github.com/jokerfrombali/candy-bar-veto-versia-1), а интерфейс переработан по юзабилити лидеров ниши. Есть **три варианта дизайна** и новая, более информативная карточка товара.

**Живой сайт:** https://jokerfrombali.github.io/candy-bar-veto-versia-2/

- A · Маркет: https://jokerfrombali.github.io/candy-bar-veto-versia-2/a/
- B · Бутик: https://jokerfrombali.github.io/candy-bar-veto-versia-2/b/
- C · Праздник: https://jokerfrombali.github.io/candy-bar-veto-versia-2/c/

Что изучалось и что изменилось — в [UX-AUDIT.md](UX-AUDIT.md).

## Состав репозитория

| Путь | Что это |
|---|---|
| `theme/` | тема WordPress `candybar2`: шаблоны, `assets/css/base.css` + `skin-a/b/c.css`, `assets/js/app.js` |
| `theme/inc/variant.php` | выбор варианта: `?v=a\|b\|c`, запоминается в cookie `cbv` |
| `theme/inc/cart.php` | корзина-шторка, синхронизация с корзиной WooCommerce |
| `mu/cb2.php`, `docker-compose.yml` | второй WordPress на порту 8091 с темой `candybar2` (та же база, что у v1) |
| `tools/export_static.py` | статическая копия всех вариантов для GitHub Pages |
| `db/candybar.sql.gz` | дамп базы данных |
| ветка `gh-pages` | собранный статический сайт |

## Запуск локально

Фото (1,8 ГБ) и скрипты импорта лежат в репозитории версии 1. Версия 2 использует ту же базу и папку загрузок.

```bash
git clone git@github.com:jokerfrombali/candy-bar-veto-versia-1.git candybar && cd candybar && ./restore.sh
git clone git@github.com:jokerfrombali/candy-bar-veto-versia-2.git v2 && cd v2 && docker compose up -d
```

- v1: http://localhost:8090
- v2: http://localhost:8091, где варианты переключаются через `?v=b`, `?v=c` или ссылками в подвале.

Админка — `/wp-admin`, логин и пароль `admin` / `admin`, **только для локального запуска**. Перед любым публичным размещением смените пароль.

## Статическая версия

```bash
python3 -I v2/tools/export_static.py   # → v2/site
```

В статике работают каталог, фильтры, поиск, корзина и избранное (в браузере). Заявки и оформление заказа работают только в WordPress-версии, а в статике показывают демо-сообщение.
