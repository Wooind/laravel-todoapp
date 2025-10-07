<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task • My Todo</title>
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
            background: #000 url('/path/to/hero-image.jpg') center/cover no-repeat;
            padding: 60px 20px;
            text-align: center;
        }
        header h1 {
            color: #f44336;
            font-size: 2.5rem;
            text-transform: uppercase;
            margin:0;
            letter-spacing: 2px;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #2b2b2b;
            border: 1px solid #444;
            border-radius: 8px;
            padding: 30px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #f5f5f5;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: none;
            margin-bottom: 20px;
            background: #1f1f1f;
            color: #fff;
        }
        .btn-update {
            background: #f44336;
            border: none;
            color: #fff;
            padding: 10px 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            border-radius: 4px;
        }
        .btn-update:hover {
            background: #e53935;
        }
        .back-link {
            color: #f44336;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<header>
    <h1>Edit Task</h1>
</header>

<div class="container">
    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Task Title</label>
        <input type="text" id="title" name="title" value="{{ $task->title }}" required>

        <label for="description">Description (optional)</label>
        <textarea id="description" name="description" rows="3">{{ $task->description }}</textarea>

        <button type="submit" class="btn-update">Update Task</button>
    </form>

    <a href="{{ route('tasks.index') }}" class="back-link">← Back to Tasks</a>
</div>

</body>
</html>
