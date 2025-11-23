<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Laravel App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div style="background-color: #110f00; padding-bottom: 1%">
    <div class="container text-white custom-sticky" style="padding-top: 1%">
        <div class="row">
            <div class="col-sm">
                <button type="button" class="btn btn-outline-light">Docs</button>
            </div>
            <div class="col"></div>
            <div class="col-sm">
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Кнопка выпадающего списка
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><a class="dropdown-item" href="#">Действие</a></li>
                        <li><a class="dropdown-item" href="#">Другое действие</a></li>
                        <li><a class="dropdown-item" href="#">Что-то еще здесь</a></li>
                    </ul>
                </div>
            </div>
            <div class="col"></div>
            <div class="col-sm">
                <button type="button" class="btn btn-outline-light">Account</button>
            </div>
        </div>
    </div>
</div>
@yield('base')

<footer>
        <div class="container custom-bottom-block">
            <div class="row">
                <div class="col-5"></div>
                <div class="col shadow border-top bg-light bg-gradient text-center rounded-2">
                    <p class="fs-3">Что такое генератор случайных фильмов?</p>
                    <p class="fs-4 text-start">С таким огромным выбором фильмов, как сейчас, найти идеальный фильм для просмотра стало непростой задачей. Загляните на Random Movie Selector — платформу, призванную помочь вам с выбором фильма и сделать его максимально приятным! Этот инструмент — настоящая находка для всех киноманов, стремящихся исследовать бескрайние просторы кинематографа.</p>
                    <p class="fs-4 text-start">Хотите ли вы трогательных романтических историй, драм или захватывающих боевиков, Randomeower поможет вам найти фильм, который обязательно стоит посмотреть.</p>
                </div>
            </div>
        </div>
</footer>
</body>
</html>