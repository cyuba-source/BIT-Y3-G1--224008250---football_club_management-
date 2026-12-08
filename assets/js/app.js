document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('playerSearch');
    const tableBody = document.getElementById('playersTableBody');
    const message = document.getElementById('searchMessage');

    if (searchInput && tableBody && message) {
        let requestNumber = 0;

        searchInput.addEventListener('input', async () => {
            const query = searchInput.value.trim();
            if (query.length === 0) {
                window.location.href = 'players.php';
                return;
            }

            const thisRequest = ++requestNumber;
            message.textContent = 'Searching...';

            try {
                const response = await fetch(`api/players_search.php?q=${encodeURIComponent(query)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) throw new Error('Search request failed');
                const players = await response.json();
                if (thisRequest !== requestNumber) return;

                tableBody.replaceChildren();
                if (players.length === 0) {
                    message.textContent = 'No matching players found.';
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = 6;
                    cell.textContent = 'No players found.';
                    row.appendChild(cell);
                    tableBody.appendChild(row);
                    return;
                }

                message.textContent = `${players.length} matching player(s).`;
                players.forEach((player) => {
                    const row = document.createElement('tr');

                    const pictureCell = document.createElement('td');
                    const picture = document.createElement('img');
                    picture.className = 'avatar';
                    picture.src = `assets/images/players/${player.profile_picture || 'default.svg'}`;
                    picture.alt = `${player.full_name} profile picture`;
                    pictureCell.appendChild(picture);
                    row.appendChild(pictureCell);

                    [player.full_name, player.position, player.jersey_no].forEach((value) => {
                        const cell = document.createElement('td');
                        cell.textContent = String(value);
                        row.appendChild(cell);
                    });
                    const dobCell = document.createElement('td');
                    dobCell.textContent = 'Use Edit to view date';
                    row.appendChild(dobCell);

                    const actionCell = document.createElement('td');
                    const editLink = document.createElement('a');
                    editLink.href = `players.php?edit=${encodeURIComponent(player.player_id)}`;
                    editLink.textContent = 'Edit';
                    actionCell.appendChild(editLink);
                    row.appendChild(actionCell);
                    tableBody.appendChild(row);
                });
            } catch (error) {
                message.textContent = 'Could not search right now. Refresh the page and try again.';
            }
        });
    }
});
