<?php

$title = 'Milestones';
$activePage = 'milestones';

require_once __DIR__ . '/../layouts/coordinator-header.php';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

?>

<?php if ($successMsg): ?>
  <div class="alert alert--success mb-4">
    <div class="alert__body">
      <p><?= htmlspecialchars($successMsg, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
  </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
  <div class="alert alert--danger mb-4">
    <div class="alert__body">
      <p><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
  </div>
<?php endif; ?>


<!-- PAGE HEADER -->
<div class="page-head">

  <div class="page-head__text">

    <p class="eyebrow">
      <?= htmlspecialchars(
        $activePeriod['name'] ?? 'No active period',
        ENT_QUOTES,
        'UTF-8'
      ) ?>
    </p>

    <h1>Milestones</h1>

  </div>


  <div class="page-head__actions">

    <?php if (!empty($activePeriod)): ?>

      <!-- Automatically generate standard milestones -->
      <form method="POST" action="<?= BASE_URL ?>/coordinator/milestones" data-confirm
        data-confirm-title="Generate standard milestones"
        data-confirm-message="Generate all missing standard milestones for the active research period? Existing milestones will not be duplicated."
        data-confirm-button="Generate">

        <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

        <input type="hidden" name="action" value="generate">

        <button type="submit" class="btn btn--secondary">
          ↻ Generate standard milestones
        </button>

      </form>


      <!-- Manually create a milestone -->
      <a class="btn btn--primary" href="#milestone-form" onclick="resetMilestoneForm();">

        + New milestone

      </a>

    <?php endif; ?>

  </div>


</div>


<!-- RESEARCH MILESTONES TABLE -->
<section class="card section-gap">

  <div class="card__head">

    <h2>Research milestones</h2>

    <span class="badge badge--neutral">
      <?= count($milestones) ?> milestones
    </span>

  </div>


  <?php if (empty($activePeriod)): ?>

    <div class="empty-state">

      <p>No active research period is currently available.</p>

      <p class="small">
        Set an active research period before managing milestones.
      </p>

    </div>


  <?php elseif (empty($milestones)): ?>

    <div class="empty-state">

      <p>No milestones have been added for this research period yet.</p>

      <p class="small">
        Use the New milestone button to create your first milestone.
      </p>

    </div>


  <?php else: ?>

    <div class="table-wrap">

      <table class="table table--wide">

        <thead>

          <tr>
            <th scope="col">Milestone</th>
            <th scope="col">Description</th>
            <th scope="col">Due date</th>
            <th scope="col">Evaluator</th>
            <th scope="col">Requirement</th>
            <th scope="col">Progress</th>
            <th scope="col">Visibility</th>
            <th scope="col">Actions</th>
          </tr>

        </thead>


        <tbody>

          <?php foreach ($milestones as $m): ?>

            <?php

            $completed = (int) ($m['completed_count'] ?? 0);
            $total = (int) ($m['total_projects'] ?? 0);

            $progress = $total > 0
              ? (int) round(($completed / $total) * 100)
              : 0;

            $milestoneJson = htmlspecialchars(
              json_encode(
                $m,
                JSON_HEX_APOS |
                JSON_HEX_QUOT |
                JSON_HEX_TAG |
                JSON_HEX_AMP
              ),
              ENT_QUOTES,
              'UTF-8'
            );

            ?>

            <tr>

              <!-- MILESTONE -->
              <th scope="row">

                <?= htmlspecialchars(
                  $m['title'],
                  ENT_QUOTES,
                  'UTF-8'
                ) ?>

              </th>


              <!-- DESCRIPTION -->
              <td>

                <?= htmlspecialchars(
                  $m['description'] ?? '—',
                  ENT_QUOTES,
                  'UTF-8'
                ) ?>

              </td>


              <!-- DUE DATE -->
              <td class="nowrap">

                <time datetime="<?= htmlspecialchars(
                  $m['due_date'],
                  ENT_QUOTES,
                  'UTF-8'
                ) ?>">

                  <?= date(
                    'd M Y',
                    strtotime($m['due_date'])
                  ) ?>

                </time>

              </td>


              <!-- EVALUATOR -->
              <td>

                <?= htmlspecialchars(
                  ucfirst(
                    strtolower(
                      $m['evaluator'] ?? 'SUPERVISOR'
                    )
                  ),
                  ENT_QUOTES,
                  'UTF-8'
                ) ?>

              </td>


              <!-- REQUIREMENT -->
              <td>

                <?php if (!empty($m['is_mandatory'])): ?>

                  <span class="badge badge--warn">
                    Mandatory
                  </span>

                <?php else: ?>

                  <span class="badge badge--neutral">
                    Optional
                  </span>

                <?php endif; ?>

              </td>


              <!-- PROGRESS -->
              <td>

                <strong>
                  <?= $completed ?> / <?= $total ?>
                </strong>

                <div class="small muted">
                  <?= $progress ?>% completed
                </div>

              </td>


              <!-- VISIBILITY -->
              <td>

                <?php

                $status = $m['status'] ?? 'PUBLISHED';

                ?>

                <span class="badge badge--<?= $status === 'PUBLISHED'
                  ? 'success'
                  : 'neutral' ?>">

                  <?= htmlspecialchars(
                    ucfirst(strtolower($status)),
                    ENT_QUOTES,
                    'UTF-8'
                  ) ?>

                </span>

              </td>


              <!-- ACTIONS -->
              <td>

                <div class="cell-actions">

                  <!-- EDIT -->
                  <a class="btn btn--ghost btn--sm" href="#milestone-form" data-milestone="<?= $milestoneJson ?>" onclick="
                                           event.preventDefault();
                                           loadMilestoneForEdit(
                                               JSON.parse(this.dataset.milestone)
                                           );
                                       ">

                    Edit

                  </a>


                  <!-- DELETE -->
                  <form method="POST" action="<?= BASE_URL ?>/coordinator/milestones" data-confirm
                    data-confirm-title="Delete milestone"
                    data-confirm-message="Are you sure you want to delete this milestone? This action cannot be undone."
                    data-confirm-button="Delete">

                    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

                    <input type="hidden" name="action" value="delete">

                    <input type="hidden" name="milestone_id" value="<?= (int) $m['milestone_id'] ?>">

                    <button type="submit" class="btn btn--danger btn--sm">

                      Delete

                    </button>

                  </form>

                </div>

              </td>

            </tr>

          <?php endforeach; ?>

        </tbody>

      </table>

    </div>

  <?php endif; ?>

</section>



<!-- ADD / EDIT MILESTONE FORM -->
<section class="card section-gap" id="milestone-form" aria-labelledby="form-heading">

  <h2 id="form-heading">New milestone</h2>


  <?php if (empty($activePeriod)): ?>

    <div class="alert alert--info">

      <div class="alert__body">

        <p>
          Please activate a research period before adding milestones.
        </p>

      </div>

    </div>

  <?php else: ?>


    <form class="form-grid form-grid--2" id="milestone-form-inner" method="POST"
      action="<?= BASE_URL ?>/coordinator/milestones">


      <!-- CSRF -->
      <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">


      <!-- ACTION -->
      <input type="hidden" name="action" value="create" id="milestone-action">


      <!-- MILESTONE ID -->
      <input type="hidden" name="milestone_id" value="" id="milestone-id">


      <!-- MILESTONE TITLE -->
      <div class="field span-2">

        <label for="title">

          Milestone <span class="req">*</span>

        </label>


        <input class="input" type="text" id="title" name="title" list="standard-milestone-options" maxlength="150"
          placeholder="Enter or select a milestone" autocomplete="off" required>


        <!-- Standard milestone suggestions -->
        <datalist id="standard-milestone-options">

          <?php foreach ($standardMilestones as $std): ?>

            <option value="<?= htmlspecialchars(
              $std['title'],
              ENT_QUOTES,
              'UTF-8'
            ) ?>" data-description="<?= htmlspecialchars(
               $std['description'] ?? '',
               ENT_QUOTES,
               'UTF-8'
             ) ?>">

            <?php endforeach; ?>

        </datalist>


        <p class="hint" id="title-hint">

          You can select a standard milestone or enter a custom milestone.

        </p>

      </div>



      <!-- DUE DATE -->
      <div class="field">

        <label for="due_date">

          Due date <span class="req">*</span>

        </label>

        <input class="input" type="date" id="due_date" name="due_date" min="<?= htmlspecialchars(
          $activePeriod['start_date'] ?? '',
          ENT_QUOTES,
          'UTF-8'
        ) ?>" max="<?= htmlspecialchars(
           $activePeriod['end_date'] ?? '',
           ENT_QUOTES,
           'UTF-8'
         ) ?>" required>

        <p class="hint">
          Select a date within the active research period.
        </p>

      </div>



      <!-- EVALUATOR -->
      <div class="field">

        <label for="evaluator">

          Evaluator <span class="req">*</span>

        </label>

        <select class="select" id="evaluator" name="evaluator" required>

          <option value="SUPERVISOR">
            Supervisor
          </option>

          <option value="PANEL">
            Panel
          </option>

        </select>

        <p class="hint">
          Select who is responsible for evaluating this milestone.
        </p>

      </div>



      <!-- DESCRIPTION -->
      <div class="field span-2">

        <label for="description">
          Description
        </label>

        <textarea class="textarea" id="description" name="description" maxlength="1000" rows="4"
          placeholder="Enter milestone description..."></textarea>

      </div>



      <!-- MANDATORY -->
      <fieldset class="choice-group span-2">

        <legend>Requirement</legend>

        <div class="choice-list">

          <label class="choice">

            <input type="checkbox" name="is_mandatory" id="is_mandatory" value="1" checked>

            <span>

              <strong>Mandatory milestone</strong>

              <span class="small muted">
                Students are required to complete this milestone.
              </span>

            </span>

          </label>

        </div>

      </fieldset>



      <!-- FORM ACTIONS -->
      <div class="form-actions span-2">

        <button class="btn btn--primary" type="submit" id="submit-btn">

          Save milestone

        </button>


        <button class="btn btn--secondary" type="button" onclick="resetMilestoneForm()">

          Cancel

        </button>

      </div>


    </form>

  <?php endif; ?>

</section>


<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>


<script>

  document.addEventListener('DOMContentLoaded', function () {

    const titleInput = document.getElementById('title');

    const descriptionInput = document.getElementById('description');

    const standardOptions = document.querySelectorAll(
      '#standard-milestone-options option'
    );


    if (titleInput && descriptionInput) {

      titleInput.addEventListener('change', function () {

        const selectedTitle = this.value.trim();

        standardOptions.forEach(function (option) {

          if (option.value === selectedTitle) {

            descriptionInput.value =
              option.dataset.description || '';

          }

        });

      });

    }

  });


  /**
   * Load an existing milestone into the form for editing.
   */
  function loadMilestoneForEdit(m) {

    const form = document.getElementById('milestone-form-inner');

    if (!form) {
      return;
    }

    form.style.display = '';


    document.getElementById('form-heading').textContent =
      'Edit milestone: ' + m.title;


    document.getElementById('milestone-action').value = 'edit';

    document.getElementById('milestone-id').value =
      m.milestone_id;


    document.getElementById('title').value =
      m.title || '';


    document.getElementById('due_date').value =
      m.due_date || '';


    document.getElementById('description').value =
      m.description || '';


    document.getElementById('evaluator').value =
      m.evaluator || 'SUPERVISOR';


    document.getElementById('is_mandatory').checked =
      Number(m.is_mandatory) === 1;


    document.getElementById('submit-btn').textContent =
      'Update milestone';


    document.getElementById('milestone-form').scrollIntoView({
      behavior: 'smooth',
      block: 'start'
    });

  }


  /**
   * Reset the form for creating a new milestone.
   */
  function resetMilestoneForm() {

    const form = document.getElementById('milestone-form-inner');

    if (!form) {
      return;
    }

    form.reset();

    document.getElementById('form-heading').textContent =
      'New milestone';


    document.getElementById('milestone-action').value =
      'create';


    document.getElementById('milestone-id').value = '';


    document.getElementById('evaluator').value =
      'SUPERVISOR';


    document.getElementById('is_mandatory').checked = true;


    document.getElementById('submit-btn').textContent =
      'Save milestone';


    form.style.display = '';

  }


  /**
   * Confirm milestone deletion.
   */
  function confirmDeleteMilestone(title) {

    return confirm(
      'Are you sure you want to delete the milestone "' +
      title +
      '"?\n\nThis action cannot be undone.'
    );

  }

</script>