
<x-layout>

    <form class="container" method="POST" action="{{ route('todos.modify',$todo->id) }}">
        @csrf
          
        <h2>Update Task</h2>

        <label for="name">Name</label>
        <input type="text" value="{{ old('name') ?? $todo->name }}" id="name" name="name" required>

        <label for="description">Description</label>
        <textarea type="text" id="description" name="description" required> {{ $todo->description }}
        </textarea>

        <label for="priority_level">Level (1-5)</label>
        <input type="number" min="1" max="5" value="{{ old('priority_level') }}" id="priority_level" name="priority_level" required>

        <label for="dateline">Dateline </label>
        <input type="date" value="{{ old('dateline') }}" id="dateline" name="dateline" required>

        <label for="dateline">Dateline </label>

        <select name="is_completed" id="is_completed" required>
            <option value="" selected disabled>Choose a project</option>
            <option value={{1}}>Completed</option>
            <option value={{0}}>On going</option>
        </select>

        <label for="project_id">Project</label>
        <select name="project_id" id="project_id" required>
            <option selected disabled>Choose a project</option>
            @foreach($projects as $project)
                <option value="{{ $project -> id }}" {{ old('project_id') == $project->id? selected : null }}>
                    {{ $project -> name }}
                </option>
            @endforeach
        </select>


        <button type="submit" class="btn">Submit</button>

        @if ($errors->any())
            <ul class="bg-red-100 rounded-4 p-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

    </form>


</x-layout>