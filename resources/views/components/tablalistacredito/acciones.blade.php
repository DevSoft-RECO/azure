<div class="flex justify-center space-x-3">
    <a href="{{ route('listaCredito.edit', $item->id) }}" 
        class="text-blue-600 hover:text-blue-800 font-semibold">
        Editar
    </a>

    <form action="{{ route('listaCredito.destroy', $item->id) }}"
          method="POST"
          onsubmit="return confirm('¿Seguro que deseas eliminar este registro?')"
          class="inline-block">
        @csrf
        @method('DELETE')

        <button type="submit"
            class="text-red-600 hover:text-red-800 font-semibold">
            Eliminar
        </button>
    </form>
</div>
