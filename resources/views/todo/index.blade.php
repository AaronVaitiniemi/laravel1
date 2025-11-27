<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ToDo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <a href="{{ route('todo.create') }}" class="m-3 p-3 bg black text-white rouded hover:bg-green-500">Lisää uusi</a>
                
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <td>nimi</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($todos as $todo)
                        <tr>
                            <td>

                                <a href="{{ route('todo.show', [$todo->id]) }}"><img src="images/eyeicon1.jpg" alt="katso" width="25"></a>
                                <a href="{{ route('todo.edit', [$todo->id])}}"><img src="images/editicon1.jpg" alt="muokkaa" width="15"></a>
                                <form action="{{ route('todo.destroy', [$todo->id]) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onClick="return confirm('Oletko tosissasi?')"><img src="images/deleteicon1.jpg" alt="poista" width="25"></button>
                                </form>
                            </td>
                            <td>
                                
                                
                                {{ $todo->nimi}}

                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</x-app-layout>