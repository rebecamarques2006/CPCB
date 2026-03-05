
<head>
    <meta charset="UTF-8">
    <title>CPCB</title>
    <link rel="icon" href="/br.png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<header class="bg-[url(/public/ssa.jpg)] bg-cover bg-position-[center_50%] h-75 flex ">

    <div class="flex gap-2 ml-auto bg-transparent rounded-xl p-1 shadow">

        <a href="/cpcb" title="Cadastrar dados"
           class="bg-cover bg-center bg-no-repeat bg-origin-content p-1 bg-[url(/public/cadastro_icon.png)]  w-8 h-8 bg-gray-100/40 rounded-md hover:bg-gray-200">
        </a>
        <a href="/dados" title="Visualizar dados"
           class="bg-cover bg-center bg-no-repeat bg-origin-content p-1 bg-[url(/public/registro_icon.png)] w-8 h-8 bg-gray-100/40 rounded-md hover:bg-gray-200">
        </a>

    </div>





</header>

<body class="bg-white">

<div class="max-w-6xl mx-auto bg-stone-100 rounded-xl shadow-xl p-5 -mt-20 ">

<h1 class = " text-center  pt-3 text-5xl font-bold text-green-800">
Cadastro Populacional de Cidades Brasileiras
</h1>

<div class="bg-neutral-50 max-w-4xl mx-auto rounded-lg shadow-lg ring-2 ring-stone-200 text-center pb-5 pt-5 mt-10">

<form class="m-3 text-2xl font-normal">

   <div class="flex">
    <label class="pr-2">Cidade:</label>
    <input type="text" placeholder="Ex.:Salvador" name="Cidade" class="w-1/2 border-2 rounded-md border-neutral-600 shadow-md caret-green-300 focus:border-green-700 focus:ring-2 focus:ring-green-500"/>
        <label class="pl-5 pr-2">Estado:</label>
    <select
           class="w-1/3 border-2 rounded-md border-neutral-600 shadow-md caret-green-300 focus:border-green-700 focus:ring-2 focus:ring-green-500">

            <option value="AC">Acre</option>
            <option value="AL">Alagoas</option>
            <option value="AP">Amapá</option>
            <option value="AM">Amazonas</option>
            <option value="BA">Bahia</option>
            <option value="CE">Ceará</option>
            <option value="DF">Distrito Federal</option>
            <option value="ES">Espírito Santo</option>
            <option value="GO">Goiás</option>
            <option value="MA">Maranhão</option>
            <option value="MT">Mato Grosso</option>
            <option value="MS">Mato Grosso do Sul</option>
            <option value="MG">Minas Gerais</option>
            <option value="PA">Pará</option>
            <option value="PB">Paraíba</option>
            <option value="PR">Paraná</option>
            <option value="PE">Pernambuco</option>
            <option value="PI">Piauí</option>
            <option value="RJ">Rio de Janeiro</option>
            <option value="RN">Rio Grande do Norte</option>
            <option value="RS">Rio Grande do Sul</option>
            <option value="RO">Rondônia</option>
            <option value="RR">Roraima</option>
            <option value="SC">Santa Catarina</option>
            <option value="SP">São Paulo</option>
            <option value="SE">Sergipe</option>
            <option value="TO">Tocantins</option>
    </select>
   </div>

<div class="flex pt-6">
    <label  class="pr-2">População:</label>
    <input type= "number" name="População" placeholder="Ex.:2000000" class="w-1/3 border-2 rounded-md border-neutral-600 shadow-md caret-green-300 focus:border-green-700 focus:ring-2 focus:ring-green-500" />



    <label class="pl-25 pr-2">Ano:</label>
    <input type= "number" name="População" placeholder="Ex.:2025" class="w-1/5 border-2 rounded-md border-neutral-600 shadow-md caret-green-300 focus:border-green-700 focus:ring-2 focus:ring-green-500" />
    </div>





</form>

</div>
<div class="text-center pt-5">
<button class="text-white font-medium px-4 py-2.5 bg-green-500 hover:bg-green-700 focus:ring-2 rounded-full focus:ring-neutral-800 transition delay-50 duration-300 ease-in-out hover:-translate-y-1" >Salvar</button>
</div>
</div>
</body>

<footer class="fixed bottom-0 text-center w-full bg-rose-400 text-white p-1">
    <p> Beca<small> ©</small>
        <span class="bg-rose-100 px-0.5  pb-0.5 rounded-full">😎</span>
    </p>
</footer>
