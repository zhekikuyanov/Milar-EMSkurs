# Выкладка проекта на https://github.com/zhekikuyanov/Milar-EMSkurs

Репозиторий уже указан в настройках: **origin → https://github.com/zhekikuyanov/Milar-EMSkurs.git**

## Команды (выполнять в корне проекта, лучше в Git Bash)

```bash
cd ~/Desktop/curs
```
или, если проект в другой папке:
```bash
cd "/c/Users/ПК/Desktop/curs"
```

Проверить remote:
```bash
git remote -v
```
Должно быть: `origin  https://github.com/zhekikuyanov/Milar-EMSkurs.git`

Добавить все файлы, закоммитить и отправить:
```bash
git add .
git status
git commit -m "Milar MES: Laravel, API, веб-интерфейс, миграции"
git push -u origin main
```

Если в репозитории на GitHub уже есть другая история и нужно её заменить вашим проектом:
```bash
git push -u origin main --force
```

После пуша код будет на https://github.com/zhekikuyanov/Milar-EMSkurs

## Как открыть как сайт

- **Локально:** `php artisan serve` → сайт по http://localhost:8000
- **В интернете:** развернуть на хостинге с PHP и MySQL (Beget, Timeweb, Render, Railway и т.п.). GitHub Pages не поддерживает PHP и для Laravel не подходит. Подробнее — в README.md, раздел «Как открыть проект как сайт».
