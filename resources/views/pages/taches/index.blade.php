<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/taches.css') }}">
</head>
<body>
    <header>
        <ul>
            <li>logout</li>
        </ul>
    </header>
    <main>
        <div>
            <label for="newTache">add a new task</label>
            <button type="button" id="create_model_button">create +</button>
        </div>
        <div class="model" id="task_modal" aria-hidden="true">
            <button type="button" id="close_model_button">close</button>
            <div>test test</div>
        </div>
    </main>
    <script>
        const modal = document.getElementById('task_modal');
        const openBtn = document.getElementById('create_model_button');
        const closeBtn = document.getElementById('close_model_button');

        openBtn.addEventListener('click', () => {
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
        });

        closeBtn.addEventListener('click', () => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        });
    </script>
</body>
</html>
