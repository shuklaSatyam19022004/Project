<?php
$imgFields  = ['image','logo','icon','banner_image'];
$skipFields = ['description','review','subtitle','overview','short_desc','why_choose_desc',
               'included_items','why_choose_points','answer','map_embed'];
$labelMap   = [
    'title'=>'Title','name'=>'Name','slug'=>'Slug','status'=>'Status',
    'category_id'=>'Category','category_name'=>'Category','sort_order'=>'Order',
    'designation'=>'Designation','rating'=>'Rating','step_number'=>'Step #',
    'url'=>'URL','category'=>'Category','date'=>'Date','question'=>'Question',
    'phone'=>'Phone','email'=>'Email','address'=>'Address',
    'btn_text'=>'Button','video_url'=>'Video URL','experience'=>'Experience',
    'why_choose_title'=>'Why Choose Title','type'=>'Type',
];
?>
<div class="row">
  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title mb-0"><?=esc($sectionLabel)?> Management</h4>
          <a href="<?=base_url("admin/sections/{$section}/create")?>" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add New
          </a>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?=session()->getFlashdata('success')?></div>
        <?php endif; ?>

        <?php if(empty($rows)): ?>
          <p class="text-muted">No records found.</p>
        <?php else: ?>
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="thead-dark">
              <tr>
                <th>#</th>
                <?php
                // Build display columns: skip JSON/long fields, replace category_id with category_name for services
                $displayFields = [];
                foreach($fields as $f){
                    if(in_array($f, $skipFields)) continue;
                    if($f === 'category_id' && $section === 'services'){ $displayFields[] = 'category_name'; continue; }
                    $displayFields[] = $f;
                }
                foreach($displayFields as $f): ?>
                <th><?=$labelMap[$f] ?? ucfirst(str_replace('_',' ',$f))?></th>
                <?php endforeach; ?>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($rows as $i => $row): ?>
              <tr>
                <td><?=$i+1?></td>
                <?php foreach($displayFields as $f): ?>
                <td>
                  <?php if(in_array($f, $imgFields) && !empty($row[$f])): ?>
                    <img src="<?=base_url($row[$f])?>" style="height:40px;width:auto;object-fit:cover;">
                  <?php elseif($f === 'status'): ?>
                    <a href="<?=base_url("admin/sections/{$section}/toggle/{$row['id']}")?>"
                       class="badge badge-<?=$row[$f]?'success':'danger'?>">
                      <?=$row[$f]?'Active':'Inactive'?>
                    </a>
                  <?php else: ?>
                    <?=esc(mb_strimwidth((string)($row[$f]??''), 0, 60, '…'))?>
                  <?php endif; ?>
                </td>
                <?php endforeach; ?>
                <td>
                  <a href="<?=base_url("admin/sections/{$section}/edit/{$row['id']}")?>"
                     class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>
                  <a href="<?=base_url("admin/sections/{$section}/delete/{$row['id']}")?>"
                     class="btn btn-danger btn-xs"
                     onclick="return confirm('Delete this record?')"><i class="fa fa-trash"></i> Delete</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
