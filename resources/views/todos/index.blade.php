
<x-layout>
    
    <section class="flex flex-wrap gap-2 justify-between items-center">
        <h2>Todos</h2> 
        <p>Currently available tasks {{ $todos-> total()}}</p>
    </section>

    <ul>
        @foreach($todos as $todo )
            <li> 
                <x-card :todo="$todo" />
            </li>
        @endforeach
    </ul>

    {{ $todos -> links()}}

</x-layout>