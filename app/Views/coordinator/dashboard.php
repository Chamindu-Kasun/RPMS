<?php 
$title = 'Coordinator Dashboard';
$activePage = 'dashboard';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 
?>

    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow">Coordinator</p>
        <h1>Programme Overview</h1>
        <p class="lede">Monitor the progress of all research projects.</p>
      </div>
    </div>

    <!-- Stats Row -->
    <div class="stats mt-4 mb-5">
        <div class="stat stat--warn">
            <span class="stat__label">Students without Supervisor</span>
            <span class="stat__value"><?= $studentsWithoutSupervisor ?></span>
        </div>
        <div class="stat stat--info">
            <span class="stat__label">Total Projects</span>
            <span class="stat__value"><?= $totalProjects ?></span>
        </div>
        <div class="stat stat--success">
            <span class="stat__label">Completed Projects</span>
            <span class="stat__value"><?= $completedProjects ?></span>
        </div>
    </div>

    <!-- All Projects List -->
    <section class="card">
        <div class="card__head">
            <h2>All Research Projects</h2>
            <a href="<?= BASE_URL ?>/coordinator/projects" class="small">View all & filter</a>
        </div>
        
        <div class="table-wrap">
            <table class="table table--wide">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Supervisor</th>
                        <th>Project Title</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allProjects as $p): ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($p['student_name']) ?></th>
                            <td><?= htmlspecialchars($p['supervisor_name'] ?? 'None') ?></td>
                            <td><?= htmlspecialchars($p['title']) ?></td>
                            <td><span class="badge badge--info"><?= htmlspecialchars(str_replace('_', ' ', $p['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>