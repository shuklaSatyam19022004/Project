<?php
$isEdit    = !empty($row);
$imgFields = ['image','logo','icon'];
$textareas = ['description','review','subtitle'];
$labelMap  = [
    'title'=>'Title','subtitle'=>'Subtitle','description'=>'Description',
    'video_url'=>'Video URL','btn_text'=>'Button Text','btn_url'=>'Button URL',
    'status'=>'Status','image'=>'Image','experience'=>'Experience (Years)',
    'icon'=>'Icon / Image','sort_order'=>'Sort Order','name'=>'Name',
    'designation'=>'Designation','review'=>'Review','rating'=>'Rating (1-5)',
    'step_number'=>'Step Number','logo'=>'Logo','url'=>'URL','slug'=>'Slug',
    'category'=>'Category','date'=>'Date',
];
?>
<div class="row">
  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title mb-0">
            <?= $isEdit ? 'Edit' : 'Add' ?> <?= esc($sectionLabel) ?>
          </h4>
          <a href="<?= base_url("admin/sections/{$section}") ?>" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Back
          </a>
        </div>

        <form action="<?= base_url($isEdit ? "admin/sections/{$section}/update/{$row['id']}" : "admin/sections/{$section}/store") ?>"
              method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>

          <?php foreach ($fields as $field): ?>
          <div class="form-group">
            <label><?= $labelMap[$field] ?? ucfirst($field) ?></label>

            <?php if ($field === 'status'): ?>
              <select name="status" class="form-control">
                <option value="1" <?= ($row['status'] ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= ($row['status'] ?? 1) == 0 ? 'selected' : '' ?>>Inactive</option>
              </select>

            <?php elseif (in_array($field, $imgFields)): ?>
              <?php if ($isEdit && !empty($row[$field])): ?>
                <div class="mb-1">
                  <img src="<?= base_url($row[$field]) ?>" style="height:60px;width:auto;object-fit:cover;">
                </div>
              <?php endif; ?>
              <input type="file" name="<?= $field ?>" class="form-control-file">

            <?php elseif (in_array($field, $textareas)): ?>
              <textarea name="<?= $field ?>" class="form-control" rows="4"><?= esc($row[$field] ?? '') ?></textarea>

            <?php elseif ($field === 'date'): ?>
              <input type="date" name="<?= $field ?>" class="form-control"
                     value="<?= esc($row[$field] ?? date('Y-m-d')) ?>">

            <?php elseif ($field === 'rating'): ?>
              <input type="number" name="<?= $field ?>" class="form-control" min="1" max="5"
                     value="<?= esc($row[$field] ?? 5) ?>">

            <?php elseif (in_array($field, ['sort_order','experience'])): ?>
              <input type="number" name="<?= $field ?>" class="form-control"
                     value="<?= esc($row[$field] ?? 0) ?>">

            <?php else: ?>
              <input type="text" name="<?= $field ?>" class="form-control"
                     value="<?= esc($row[$field] ?? '') ?>">
            <?php endif; ?>
          </div>
          <?php endforeach; ?>

          <button type="submit" class="btn btn-primary">
            <i class="fa fa-save"></i> <?= $isEdit ? 'Update' : 'Save' ?>
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
