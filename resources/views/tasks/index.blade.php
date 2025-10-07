<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Todo • Your Tasks</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin:0;
            padding:0;
            background-color:#1a1a1a;
            color:#eeeeee;
            font-family: 'Oswald', sans-serif;
        }
        header {
            background: #000000 url('/path/to/hero-image.jpg') center/cover no-repeat;
            padding: 80px 20px;
            text-align: center;
            position: relative;
        }
        header h1 {
            color: #f44336;
            font-size: 3rem;
            margin:0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
        .task-card {
            background: #2b2b2b;
            border: 1px solid #444444;
            border-radius: 8px;
            margin-bottom: 15px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .task-title {
            font-size: 1.25rem;
            color: #ffffff;
        }
        .task-done {
            text-decoration: line-through;
            color: #888888;
        }
        .task-actions button, .task-actions a {
            background: transparent;
            border: none;
            color: #f44336;
            margin-left: 10px;
            cursor:pointer;
            font-size: 0.95rem;
        }
        .task-actions a {
            text-decoration: none;
            border: 1px solid #f44336;
            padding: 5px 10px;
            border-radius:4px;
        }
        .btn-add {
            background: #f44336;
            color: #ffffff;
            padding: 10px 20px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing:1px;
        }
        .btn-add:hover {
            background: #e53935;
        }
        .alert-success {
            background: #388e3c;
            color: #fff;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    <h1>Your Tasks</h1>
</header>

<div class="container">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div style="text-align:right; margin-bottom:20px;">
        <a href="{{ route('tasks.create') }}" class="btn-add">+ Add New Task</a>
    </div>

    @forelse($tasks as $task)
        <div class="task-card">
            <!-- ✅ Added conditional class to strike-through completed tasks -->
            <div class="task-title {{ $task->is_done ? 'task-done' : '' }}">
                {{ $task->title }}
            </div>
            <div class="task-actions">
                <!-- ✅ Added Mark as Done / Undo button -->
               <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('PATCH')
    <button type="submit">
        {{ $task->is_done ? 'Undo' : 'Mark as Done' }}
    </button>
</form>


                <a href="{{ route('tasks.edit', $task->id) }}">Edit</a>
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this?')">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p style="color:#999999; text-align:center; margin-top:40px;">No tasks yet. Start by adding one!</p>
    @endforelse

</div>

</body>
</html>
