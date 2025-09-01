@props(['todo'])

<div @class(["card","finished"=>$todo -> is_completed])>
    <div class="max-w-[560px]">
        <h3>{{$todo -> name }}</h3>
        <small>{{$todo -> project -> name }}</small>
    </div>
    <a class="btn" href="{{ route('todos.details' , $todo->id) }}">View Details</a>
</div>