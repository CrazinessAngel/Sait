<?php 
session_start();
include "db_conn.php";

$stmt = $conn->query("SELECT * FROM regulations ORDER BY id DESC");
$regulations = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

function get_type_badge($type) {
    if (stripos($type, 'СанПиН') !== false) return '<span class="badge bg-danger">СанПиН</span>';
    if (stripos($type, 'ГОСТ') !== false) return '<span class="badge bg-primary">ГОСТ</span>';
    if (stripos($type, 'ФЗ') !== false) return '<span class="badge bg-warning text-dark">ФЗ</span>';
    return '<span class="badge bg-secondary">' . htmlspecialchars($type ?? 'Документ') . '</span>';
}

include 'header.php';
?>

<div class="mb-4">
    <h2>Нормативная база</h2>
    <p class="text-muted">Сборник актуальных ГОСТов, СанПиНов и методических рекомендаций для кондитеров.</p>
</div>

<?php if ($regulations == 0) { ?>
    <div class="alert alert-info text-center p-5"><h4>В базе пока нет документов</h4></div>
<?php } else { ?>
    <div class="row">
        <?php foreach ($regulations as $doc) { ?>
            <div class="col-md-12 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-2"><?=get_type_badge($doc['type'])?> <?=htmlspecialchars($doc['title'])?></h5>
                                <p class="card-text text-muted mb-0"><?=nl2br(htmlspecialchars($doc['description']))?></p>
                            </div>
                            <div class="ms-3">
                                <?php if (!empty($doc['link'])) { ?>
                                    <a href="<?=htmlspecialchars($doc['link'])?>" target="_blank" class="btn btn-outline-primary">Открыть документ</a>
                                <?php } else { ?>
                                    <span class="badge bg-secondary">Ссылка недоступна</span>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php include 'footer.php'; ?>