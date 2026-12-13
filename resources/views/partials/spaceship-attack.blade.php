
<div class="scoreboard" data-player="{{ $player }}">
    <h1>Hi-Score</h1>

    <ol id="scores">
        @foreach ($scores as $id => $score)
            <li data-player="{{ $id }}" data-score="{{ $score }}" @class(['you' => $id === $player])>
                <span class="name">{{ $id }}@if ($id === $player)<span class="tag">you</span>@endif</span>
                <span class="score">{{ $score }}</span>
            </li>
        @endforeach
    </ol>
</div>

<div class="sprite-container" data-columns="25">
    @foreach ($ships as $id => $column)
        <div class="spaceship" id="{{ $id }}" data-player="{{ $id }}" data-column="{{ $column }}" style="grid-column: {{ (int) $column }}"></div>
    @endforeach
</div>

<script type="module">
    const board = document.querySelector('.scoreboard');
    const list = document.getElementById('scores');
    const you = board.dataset.player;

    function place(player, score) {
        let row = list.querySelector(`[data-player="${CSS.escape(player)}"]`);

        if (! row) {
            row = document.createElement('li');
            row.dataset.player = player;

            const name = document.createElement('span');
            name.className = 'name';
            name.textContent = player;

            const value = document.createElement('span');
            value.className = 'score';

            row.append(name, value);
            list.append(row);
        }

        row.dataset.score = String(score);
        row.classList.toggle('you', player === you);
        row.querySelector('.score').textContent = String(score);

        const name = row.querySelector('.name');
        name.textContent = player;

        if (player === you) {
            const tag = document.createElement('span');
            tag.className = 'tag';
            tag.textContent = 'you';
            name.append(tag);
        }

        [...list.children]
            .sort((a, b) => Number(b.dataset.score) - Number(a.dataset.score))
            .forEach((row) => list.append(row));
    }

    window.Echo.channel('scoreboard')
        .listen('ScoreAssigned', (event) => {
            place(event.player, event.score);
        })
        .listen('ScoreboardFlushed', () => {
            list.replaceChildren();
        });

    const container = document.querySelector('.sprite-container');
    const columns = Number(container.dataset.columns);
    const token = document.querySelector('input[name="_token"]').value;

    function shipFor(player) {
        let ship = container.querySelector(`[data-player="${CSS.escape(player)}"]`);

        if (! ship) {
            ship = document.createElement('div');
            ship.className = 'spaceship';
            ship.id = player;
            ship.dataset.player = player;
            container.append(ship);
        }

        return ship;
    }

    function placeShip(player, column) {
        const ship = shipFor(player);
        ship.dataset.column = String(column);
        ship.style.gridColumn = String(column);
    }

    const mine = shipFor(you);
    let column = Number(mine.dataset.column);

    const typing = (event) => event.target instanceof HTMLInputElement || event.target instanceof HTMLTextAreaElement;

    document.addEventListener('keydown', (event) => {
        if (typing(event) || (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight')) {
            return;
        }

        event.preventDefault();
    });

    document.addEventListener('keyup', (event) => {
        if (typing(event)) {
            return;
        }

        const next = event.key === 'ArrowLeft'
            ? Math.max(1, column - 1)
            : event.key === 'ArrowRight'
                ? Math.min(columns, column + 1)
                : column;

        if (next === column) {
            return;
        }

        column = next;
        placeShip(you, column);

        fetch(@json(route('spaceship.move')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ column }),
        });
    });

    window.Echo.channel('game')
        .listen('SpaceshipMoved', (event) => {
            if (event.player === you) {
                return;
            }

            placeShip(event.player, Number(event.column));
        });

    window.Echo.channel('scoreboard')
        .listen('ScoreboardFlushed', () => {
            container.replaceChildren();
            column = 1;
            placeShip(you, 1);
        });
</script>

