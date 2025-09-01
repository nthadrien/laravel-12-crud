@php
    // $datetime1 = date_create($todo->dateline);
    // $datetime2 = date_create($todo->project->dateline);
    // Creates DateTime objects
  $datetime1 = date_create('2016-06-01');
  $datetime2 = date_create('2018-09-21');
    // Calculates the difference between DateTime objects
    $interval = date_diff($datetime1, $datetime2)->format('%R%y years %m months %d days');
@endphp

<x-layout>

    <section class="container bg-gray-200">
        <h2>Todo: {{ $todo->name }}  </h2>

        <p>
            @if( $todo->is_completed ) 
                <small class="text-green-200">Completed</small>
            @else 
                <small class="text-red-400">Unfinished</small>
            @endif
        </p>

        <p>
            <b>Priority</b> : {{ $todo->priority_level}}
        </p>
        
        <p>
            <b>Description:</b> {{ $todo->description}}
        </p>

        <p class="text-sm font-semibold text-red-800">
            Remaining days:  {{ $interval }}
        </p>
    </section>

    

    <div class="container bg-white my-24">
        <div class="flex flex-wrap gap-2 justify-between">
            <strong>Project Information</strong>

            <p>
                @if( $todo-> project -> on_going ) 
                    <small class="btn bg-green-200">On going</small>
                @else 
                    <small class="btn bg-red-400">Ended</small>
                @endif
            </p>
        </div>
        <p>
            name : {{ $todo -> project -> name }}
        </p>

        <div>
            Description :
            <p>{{ $todo -> project -> description }}</p>

            <p>
                Dateline : {{ $todo -> project -> dateline }}
            </p>
        </div>



    </div>

    <section class="container my-6 py-4">

        <a class="btn" href="{{ route('todos.modify',$todo->id) }}">Modify</a>

        <form method="POST" action="{{ route('todos.remove', $todo->id) }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Delete</button>
        </form>

    </section>
    
</x-layout>