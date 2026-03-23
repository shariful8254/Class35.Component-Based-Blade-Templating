<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Document</title>
</head>
<body>
<h1>Home</h1>

<x-button >
<form>
    <input type="text" name="name" placeholder="Enter Your Name" class="py-1 px-1 rounded-lg  text-1xl font-bold  border shadow bg-gray-200 text-gray-900 hover:bg-gray-300">
</form>
</x-button><br>

<x-button message="Category Item"  variant="primary">
    <form>
        <input type="text" name="name" placeholder="Enter Your Name" class="py-1 px-1 rounded-lg  text-1xl font-bold  border shadow bg-gray-200 text-gray-900 hover:bg-gray-300">
    </form>
    </x-button><br>

<x-button message="Footer..."  variant="secondary"/>


</div>


<div class="bg-white">
  <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
    <h2 class="sr-only">Products</h2>

    <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-x-8">



      <x-category-item  />


        <x-category-item />
        <x-category-item />
        <x-category-item />

    </div>
  </div>
</div>

</body>
</html>
