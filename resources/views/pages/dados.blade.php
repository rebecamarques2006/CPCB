<head>
    <meta charset="UTF-8">
    <title>CPCB</title>
    <link rel="icon" href="/br.png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<header class="flex">

    <div class="flex gap-2 ml-auto bg-transparent rounded-xl p-1">

        <a href="/cpcb" title="Cadastrar dados"
           class="bg-cover bg-center bg-no-repeat bg-origin-content p-1 bg-[url(/public/cadastro_icon.png)]  w-6 h-6 bg-olive-100 rounded-md hover:bg-olive-400 shadow ring-1 ring-olive-300">
        </a>
        <a href="/dados" title="Visualizar dados"
           class="bg-cover bg-center bg-no-repeat bg-origin-content p-1 bg-[url(/public/registro_icon.png)] w-6 h-6 bg-olive-100 rounded-md hover:bg-olive-400 shadow ring-1 ring-olive-300">
        </a>

    </div>


</header>

<body>
<div class="max-w-7xl mx-auto bg-stone-100 rounded-xl shadow-xl mt-3 ">
    <h1 class = "text-center pt-3 text-6xl font-bold text-green-800">
        População Brasileira ao Longo dos Anos
    </h1>
<form method="GET" action="/dados">
    <div class="flex flex-row pl-20 mt-8 pb-5 gap-2">
        <label class="font-medium text-lg">Ano:</label>
        <select id="ano" name="ano" class="border rounded-md border-neutral-600 shadow-md">

            <option value="2025" @selected($ano == 2025)>2025</option>
            <option value="2024" @selected($ano == 2024)>2024</option>
            <option value="2023" @selected($ano == 2023)>2023</option>

        </select>
        <button type="submit" class="hover:bg-green-900 p-2 rounded-2xl bg-green-700 shadow ring ring-black/5 text-white font-bold">Visualizar</button>
    </div>

</form>



    <div class="pb-15 max-w-5xl mx-auto flex flex-col gap-3">

        @if($ano === '2025')

        <div>
        <div>
        <div class="pt-2 font-medium text-xl text-olive-800">São Paulo </div>
        <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold "  style="width: 80%;">8000000</div>
        </div>

        <div>
            <div class="pt-2 font-medium text-xl text-olive-800">Rio De Janeiro </div>
            <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold"  style="width: 50%;">5000000</div>
        </div>

        <div>
            <div class="pt-2 font-medium text-xl text-olive-800">Salvador</div>
            <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold"  style="width: 30%;">3000000</div>
        </div>

        </div>

        @elseif($ano === '2024')

        <div>
            <div>
                <div class="pt-2 font-medium text-xl text-olive-800">São Paulo </div>
                <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold "  style="width: 70%;">7000000</div>
            </div>

            <div>
                <div class="pt-2 font-medium text-xl text-olive-800">Rio De Janeiro </div>
                <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold"  style="width: 40%;">4000000</div>
            </div>

            <div>
                <div class="pt-2 font-medium text-xl text-olive-800">Salvador</div>
                <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold"  style="width: 20%;">2000000</div>
            </div>

        </div>

        @elseif($ano === '2023')

        <div id="2023">
            <div>
                <div class="pt-2 font-medium text-xl text-olive-800">São Paulo </div>
                <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold "  style="width: 60%;">6000000</div>
            </div>

            <div>
                <div class="pt-2 font-medium text-xl text-olive-800">Rio De Janeiro </div>
                <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold"  style="width: 30%;">3000000</div>
            </div>

            <div>
                <div class="pt-2 font-medium text-xl text-olive-800">Salvador</div>
                <div class="flex-1 rounded-2xl h-8 bg-sky-600 text-center text-white font-bold"  style="width: 10%;">1000000</div>
            </div>

        </div>

        @endif
    </div>
</div>


</body>

<footer class="fixed bottom-0 text-center w-full bg-rose-400 text-white p-1">
    <p> Beca<small> ©</small>
        <span class="bg-rose-100 px-0.5  pb-0.5 rounded-full">😎</span>
    </p>
</footer>
