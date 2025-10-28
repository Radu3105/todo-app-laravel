<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
	<link rel="stylesheet" href="{{ asset('css/tasks.css') }}">
</head>
<body>
	<div class="container">
		<div class="card">
			<div class="header">
				<div>
					<div class="title">Your Tasks</div>
					<div class="muted">Track progress and keep things tidy</div>
				</div>
			</div>
			<div class="body">
				<form class="form" action="/tasks" method="POST">
					@csrf
					<input class="input" type="text" name="title" placeholder="Add a new task..." required />
					<button class="btn btn-primary" type="submit">Add Task</button>
				</form>

				<div class="list">
					@forelse ($tasks as $task)
						<div class="item">
							<div class="item-title {{ $task->is_done ? 'done' : '' }}">{{ $task->title }}</div>
							<div class="actions">
								<form action="/tasks/{{ $task->id }}" method="POST">
									@csrf
									@method("PUT")
									<button class="btn {{ $task->is_done ? 'btn-ghost' : 'btn-success' }}" type="submit">{{ $task->is_done ? "Undo" : "Mark Done" }}</button>
								</form>
								<form action="/tasks/{{ $task->id }}" method="POST">
									@csrf
									@method("DELETE")
									<button class="btn btn-danger" type="submit">Delete</button>
								</form>
							</div>
						</div>
					@empty
						<div class="empty">No tasks yet. Add your first task above.</div>
					@endforelse
				</div>
			</div>
		</div>
	</div>
</body>
</html>
