<?php
require_once 'online.php';

$app = new OnlinePlayers();
$players = $app->getOnlineList();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Online Status</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>

    <div class="container">
        <div class="header-row">
            <div class="total-online">
                Total Online: <?= count($players) ?>
            </div>
            <h1>Online Players</h1>
            <div class="search-container">
                <input type="text" id="searchInput" class="search-input" placeholder="Search players...">
            </div>
        </div>

        <?php if (empty($players)): ?>
            <p style="text-align: center;">No players are currently online.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Faction</th>
                        <th>Name</th>
                        <th>Race</th>
                        <th>Class</th>
                        <th>Level</th>
                        <th>Zone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($players as $player): ?>
                        <tr>
                            <td>
                                <?php
                                $faction = $app->getFaction($player['race']);
                                $banner = ($faction === 'Alliance') ? 'alliance_banner.jpg' : (($faction === 'Horde') ? 'horde_banner.jpg' : '');
                                ?>
                                <?php if ($banner): ?>
                                    <img src="resources/faction/<?= htmlspecialchars($banner, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($faction, ENT_QUOTES, 'UTF-8') ?>"
                                        style="width: 50px; height: auto;">
                                <?php else: ?>
                                    <?= htmlspecialchars($faction, ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($player['name']) ?>
                            </td>
                            <td>
                                <!-- Race Icon -->
                                <?php
                                $raceImg = $app->getRaceImage($player['race'], $player['gender']);
                                $raceName = $app->getRaceName($player['race']);
                                ?>
                                <?php if ($raceImg): ?>
                                    <img src="<?= htmlspecialchars($raceImg, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($raceName, ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($raceName, ENT_QUOTES, 'UTF-8') ?>" class="race-icon"
                                        style="width: 20px; height: auto;">
                                <?php else: ?>
                                    <?= htmlspecialchars($raceName, ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Class Icon -->
                                <?php
                                $classImg = $app->getClassImage($player['class']);
                                $className = $app->getClassName($player['class']);
                                ?>
                                <?php if ($classImg): ?>
                                    <img src="<?= htmlspecialchars($classImg, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($className, ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($className, ENT_QUOTES, 'UTF-8') ?>" class="class-icon"
                                        style="width: 20px; height: auto;">
                                <?php else: ?>
                                    <?= htmlspecialchars($className, ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $player['level'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($app->getZoneName($player['zone']), ENT_QUOTES, 'UTF-8') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>



        <?php endif; ?>

        <div id="pagination" class="pagination">
            <!-- Pagination buttons injected by JS -->
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tableBody = document.querySelector('tbody');
            const rows = Array.from(tableBody.querySelectorAll('tr'));
            const searchInput = document.getElementById('searchInput');
            const paginationContainer = document.getElementById('pagination');

            const rowsPerPage = 15;
            let currentPage = 1;
            let filteredRows = rows;

            function filterRows() {
                const query = searchInput.value.toLowerCase();
                filteredRows = rows.filter(row => {
                    const text = row.textContent.toLowerCase();
                    return text.includes(query);
                });
                currentPage = 1;
                renderTable();
            }

            function renderTable() {
                // Hide all rows first
                rows.forEach(row => row.classList.add('hidden'));

                const start = (currentPage - 1) * rowsPerPage;
                const end = start + rowsPerPage;
                const pageRows = filteredRows.slice(start, end);

                pageRows.forEach(row => {
                    row.classList.remove('hidden');
                    // Ensure the row is physically present in the table body in correct order (optional, but CSS hidden is easier)
                    // The CSS .hidden { display: none; } handles visibility.
                });

                renderPagination();
            }

            function renderPagination() {
                paginationContainer.innerHTML = '';
                const totalPages = Math.ceil(filteredRows.length / rowsPerPage);

                if (totalPages <= 1) return;

                const prevBtn = document.createElement('button');
                prevBtn.textContent = 'Previous';
                prevBtn.disabled = currentPage === 1;
                prevBtn.addEventListener('click', () => {
                    if (currentPage > 1) {
                        currentPage--;
                        renderTable();
                    }
                });
                paginationContainer.appendChild(prevBtn);

                const span = document.createElement('span');
                span.textContent = ` Page ${currentPage} of ${totalPages} `;
                span.style.color = '#fff';
                span.style.alignSelf = 'center';
                paginationContainer.appendChild(span);

                const nextBtn = document.createElement('button');
                nextBtn.textContent = 'Next';
                nextBtn.disabled = currentPage === totalPages;
                nextBtn.addEventListener('click', () => {
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderTable();
                    }
                });
                paginationContainer.appendChild(nextBtn);
            }

            searchInput.addEventListener('input', filterRows);

            // Initial render
            renderTable();
        });
    </script>
</body>

</html>