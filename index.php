<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
<div class="bg-white">
        <h1 class="text-6xl text-lime-700 ">web tech week 02</h1>
    </div>
    <div class="w-10/12 mx-auto border-solid border-2 flex flex-row flex-wrap"
        x-data="{gunplas : [
    {name : 'Infinite Justice Gundam', img_path : 'images/cover01.jpg' },
    {name : 'V Gundam Ver.KA', img_path : 'images/cover02.jpg'},
    {name : 'Wing Gundam Ver.KA', img_path : 'images/cover03.jpg'},
    {name : 'Wing Gundam Ver.KA', img_path : 'images/cover04.jpg'},
    {name : 'Wing Gundam Ver.KA', img_path : 'images/cover05.jpg'},
    {name : 'Wing Gundam Ver.KA', img_path : 'images/cover06.jpg'},
    {name : 'Wing Gundam Ver.KA', img_path : 'images/cover07.jpg'},
    {name : 'Wing Gundam Ver.KA', img_path : 'images/cover08.jpg'},
    {name : 'Wing Gundam Ver.KA', img_path : 'images/cover09.jpg'},
    ]}">
        <template x-for="gunpla in gunplas">
            <div class="w-1/4 page-2">
                <h1 x-text="gunpla.name"></h1>
                <img x-blind: src="gunpla.image.path"
                x-bind:alt="gunpla.name">
            </div>
        </template>
    </div>
</body>
</html>


