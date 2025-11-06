<?php require_once APP_PATH . '/views/layouts/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Agenda & Event</h1>

    <div class="d-flex justify-content-between mb-3">
        <h3><?= date('F Y', mktime(0, 0, 0, $calendarData['month'], 1, $calendarData['year'])) ?></h3>
        <div>
            <a href="<?= url('events?year=' . $calendarData['prev_year'] . '&month=' . $calendarData['prev_month']) ?>" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-chevron-left"></i> Prev
            </a>
            <a href="<?= url('events?year=' . $calendarData['next_year'] . '&month=' . $calendarData['next_month']) ?>" class="btn btn-sm btn-outline-primary">
                Next <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <div class="calendar">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Min</th>
                    <th>Sen</th>
                    <th>Sel</th>
                    <th>Rab</th>
                    <th>Kam</th>
                    <th>Jum</th>
                    <th>Sab</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($calendarData['calendar'] as $week): ?>
                <tr>
                    <?php foreach ($week as $day): ?>
                    <td class="<?= !empty($day['events']) ? 'has-event' : '' ?> <?= isset($day['date']) && $day['date'] == date('Y-m-d') ? 'today' : '' ?>">
                        <?= $day['day'] ?>
                        <?php if (!empty($day['events'])): ?>
                            <div class="small mt-1">
                                <?php foreach ($day['events'] as $event): ?>
                                    <a href="<?= url('events/' . $event['id']) ?>" class="badge bg-info text-decoration-none d-block mb-1">
                                        <?= e(truncate($event['title'], 20)) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <h4>Event Mendatang</h4>
        <?php 
        $upcomingEvents = array_filter($events, function($e) {
            return strtotime($e['start_at']) >= time();
        });
        ?>
        <?php if (empty($upcomingEvents)): ?>
            <p class="text-muted">Tidak ada event mendatang.</p>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($upcomingEvents as $event): ?>
                <a href="<?= url('events/' . $event['id']) ?>" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1"><?= e($event['title']) ?></h6>
                        <small><?= formatDate($event['start_at'], 'd M Y') ?></small>
                    </div>
                    <?php if ($event['location']): ?>
                        <small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?= e($event['location']) ?></small>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
