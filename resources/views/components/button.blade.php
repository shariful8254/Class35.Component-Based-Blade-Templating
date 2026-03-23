@props(['message' => 'Click Here..' , 'variant' => ' '])





   <div class="flex items-center justify-center">

  {{ $slot }}



  @if ($variant === 'primary')
    <button class="py-2 px-4 rounded-lg  text-2xl font-bold  border shadow bg-blue-200 text-gray-900 hover:bg-blue-300">
        {{ $message }}
    </button>

@elseif ($variant === 'secondary')
    <button class="py-2 px-4 rounded-lg  text-2xl font-bold  border shadow bg-green-200 text-gray-900 hover:bg-green-300">
        {{ $message }}
    </button>

@else
    <button class="py-2 px-4 rounded-lg  text-2xl font-bold  border shadow bg-gray-200 text-gray-900 hover:bg-gray-300">
        {{ $message }}
    </button>

  @endif



</div>








