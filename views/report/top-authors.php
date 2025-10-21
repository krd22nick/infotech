<?php
use yii\helpers\Html;

/** @var string $year */
/** @var array $topAuthors */

$this->title = 'Top 10 Authors for ' . $year;
?>
<div class="report">
    <h1><?= Html::encode($this->title) ?></h1>
    <form method="get">
        <label>Year:</label>
        <input type="number" name="year" value="<?= $year ?>">
        <button type="submit">Filter</button>
    </form>
    <table class="table">
        <thead>
        <tr>
            <th>Author</th>
            <th>Book Count</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($topAuthors as $author): ?>
            <tr>
                <td><?= $author['full_name'] ?></td>
                <td><?= $author['book_count'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>