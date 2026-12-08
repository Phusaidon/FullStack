<?php

// Formats a number of weeks, e.g. "1 week" or "6 weeks"
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Prints one course card using the Week 1 card design
function renderCourseCard($course) {
    $wide = $course["wide"] ?? false;
    ?>
          <article class="card resource<?= $wide ? ' card-wide' : '' ?>">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p class="meta"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></p>
              <p><?= htmlspecialchars($course["description"]) ?></p>
<?php if (!empty($course["highlights"])): ?>
              <ul>
<?php foreach ($course["highlights"] as $highlight): ?>
                <li><?= htmlspecialchars($highlight) ?></li>
<?php endforeach; ?>
              </ul>
<?php endif; ?>
              <a href="<?= htmlspecialchars($course["link"]) ?>"<?= str_starts_with($course["link"], "http") ? ' target="_blank" rel="noopener"' : '' ?>><?= htmlspecialchars($course["linkText"]) ?> &rarr;</a>
            </div>
          </article>
    <?php
}
