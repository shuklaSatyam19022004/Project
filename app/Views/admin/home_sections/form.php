<?php
$isEdit    = !empty($row);
$imgFields = ['image','logo','icon','banner_image'];
$textareas = ['description','review','subtitle','overview','short_desc','why_choose_desc',
              'included_items','answer','cta_paragraph','meta_description'];
$labelMap  = [
    'title'=>'Title','subtitle'=>'Subtitle','description'=>'Description',
    'video_url'=>'Video URL','btn_text'=>'Button Text','btn_url'=>'Button URL',
    'status'=>'Status','image'=>'Image','experience'=>'Experience (Years)',
    'icon'=>'Icon / Image','sort_order'=>'Sort Order','name'=>'Name',
    'designation'=>'Designation','review'=>'Review','rating'=>'Rating (1-5)',
    'step_number'=>'Step Number','logo'=>'Logo','url'=>'URL','slug'=>'Slug',
    'category'=>'Category','date'=>'Date','category_id'=>'Service Category',
    'banner_image'=>'Banner Image','short_desc'=>'Short Description',
    'overview'=>'Overview','included_items'=>"What's Included (one item per line)",
    'why_choose_title'=>'Why Choose Title','why_choose_desc'=>'Why Choose Description',
    'why_choose_points'=>'Why Choose Points','question'=>'Question','answer'=>'Answer',
    'type'=>'Type','phone'=>'Phone','email'=>'Email','address'=>'Address',
    'map_embed'=>'Map Embed URL','how_we_work'=>'How We Work Steps',
    'benefits'=>'Benefits / Results (one per line)',
    'faq_items'=>'FAQ Items','cta_headline'=>'CTA Headline',
    'cta_paragraph'=>'CTA Paragraph','cta_button'=>'CTA Button Text',
    'meta_title'=>'SEO Meta Title','meta_description'=>'SEO Meta Description',
    'content'=>'Page Content',
];

// Parse JSON fields
$whyPoints = [];
if(!empty($row['why_choose_points'])){
    $d = json_decode($row['why_choose_points'],true);
    if(is_array($d)) $whyPoints = $d;
}
if(empty($whyPoints)) $whyPoints = [['title'=>'','desc'=>''],['title'=>'','desc'=>'']];

$howSteps = [];
if(!empty($row['how_we_work'])){
    $d = json_decode($row['how_we_work'],true);
    if(is_array($d)) $howSteps = $d;
}
if(empty($howSteps)) $howSteps = [['step'=>'01','title'=>'','desc'=>'']];

$faqItems = [];
if(!empty($row['faq_items'])){
    $d = json_decode($row['faq_items'],true);
    if(is_array($d)) $faqItems = $d;
}
if(empty($faqItems)) $faqItems = [['q'=>'','a'=>'']];

// Benefits: stored as JSON array, display as textarea (one per line)
$benefitsText = '';
if(!empty($row['benefits'])){
    $d = json_decode($row['benefits'],true);
    if(is_array($d)) $benefitsText = implode("\n",$d);
}
?>
<div class="row">
  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title mb-0"><?=$isEdit?'Edit':'Add'?> <?=esc($sectionLabel)?></h4>
          <a href="<?=base_url("admin/sections/{$section}")?>" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Back
          </a>
        </div>

<form action="<?= base_url($isEdit ? "admin/sections/{$section}/update/{$row['id']}" : "admin/sections/{$section}/store") ?>"
      method="POST" enctype="multipart/form-data">

    <?= csrf_field() ?>

    <?php foreach($fields as $field): ?>

    <div class="form-group mb-3">

        <label>
            <strong>
                <?= $labelMap[$field] ?? ucfirst(str_replace('_',' ',$field)) ?>
            </strong>
        </label>

        <!-- LEGAL PAGE TYPE -->
        <?php if($field === 'type' && $section === 'legal_pages'): ?>

            <select name="type" class="form-control">
                <option value="terms" <?= ($row['type'] ?? '') === 'terms' ? 'selected' : '' ?>>
                    Terms & Conditions
                </option>

                <option value="privacy" <?= ($row['type'] ?? '') === 'privacy' ? 'selected' : '' ?>>
                    Privacy Policy
                </option>
            </select>

        <!-- CONTENT -->
        <?php elseif($field === 'content'): ?>

            <textarea name="content"
                      class="form-control"
                      rows="20"><?= esc($row['content'] ?? '') ?></textarea>

            <small class="text-muted">
                You can use HTML tags for formatting.
            </small>

        <!-- STATUS -->
        <?php elseif($field === 'status'): ?>

            <select name="status" class="form-control">

                <option value="1"
                    <?= ($row['status'] ?? 1) == 1 ? 'selected' : '' ?>>
                    Active
                </option>

                <option value="0"
                    <?= ($row['status'] ?? 1) == 0 ? 'selected' : '' ?>>
                    Inactive
                </option>

            </select>

        <!-- CATEGORY -->
        <?php elseif($field === 'category_id'): ?>

            <select name="category_id" class="form-control">

                <option value="">-- Select Category --</option>

                <?php foreach($categories as $cat): ?>

                    <option value="<?= $cat['id'] ?>"
                        <?= ($row['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>

                        <?= esc($cat['name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        <!-- WHY CHOOSE POINTS -->
        <?php elseif($field === 'why_choose_points'): ?>

            <div id="why-points-wrapper">

                <?php foreach($whyPoints as $pt): ?>

                <div class="why-point-row d-flex mb-2 align-items-start" style="gap:8px">

                    <div class="flex-grow-1">

                        <input type="text"
                               class="form-control mb-1"
                               placeholder="Point Title"
                               name="wp_title[]"
                               value="<?= esc($pt['title'] ?? '') ?>">

                        <input type="text"
                               class="form-control"
                               placeholder="Point Description"
                               name="wp_desc[]"
                               value="<?= esc($pt['desc'] ?? '') ?>">

                    </div>

                    <button type="button"
                            class="btn btn-danger btn-sm mt-1 remove-row">
                        ✕
                    </button>

                </div>

                <?php endforeach; ?>

            </div>

            <button type="button"
                    class="btn btn-secondary btn-sm mt-1"
                    data-add="why-points-wrapper"
                    data-tpl='<div class="why-point-row d-flex mb-2 align-items-start" style="gap:8px"><div class="flex-grow-1"><input type="text" class="form-control mb-1" placeholder="Point Title" name="wp_title[]"><input type="text" class="form-control" placeholder="Point Description" name="wp_desc[]"></div><button type="button" class="btn btn-danger btn-sm mt-1 remove-row">✕</button></div>'>

                + Add Point

            </button>

            <input type="hidden"
                   name="why_choose_points"
                   id="why_choose_points_input">

        <!-- HOW WE WORK -->
        <?php elseif($field === 'how_we_work'): ?>

            <div id="how-steps-wrapper">

                <?php foreach($howSteps as $st): ?>

                <div class="how-step-row border rounded p-2 mb-2">

                    <div class="d-flex mb-1" style="gap:8px">

                        <input type="text"
                               class="form-control"
                               style="width:80px"
                               placeholder="Step e.g. 01"
                               name="hw_step[]"
                               value="<?= esc($st['step'] ?? '') ?>">

                        <input type="text"
                               class="form-control"
                               placeholder="Step Title"
                               name="hw_title[]"
                               value="<?= esc($st['title'] ?? '') ?>">

                        <button type="button"
                                class="btn btn-danger btn-sm remove-row">
                            ✕
                        </button>

                    </div>

                    <textarea class="form-control"
                              rows="2"
                              placeholder="Step Description"
                              name="hw_desc[]"><?= esc($st['desc'] ?? '') ?></textarea>

                </div>

                <?php endforeach; ?>

            </div>

            <button type="button"
                    class="btn btn-secondary btn-sm mt-1"
                    data-add="how-steps-wrapper"
                    data-tpl='<div class="how-step-row border rounded p-2 mb-2"><div class="d-flex mb-1" style="gap:8px"><input type="text" class="form-control" style="width:80px" placeholder="Step e.g. 01" name="hw_step[]"><input type="text" class="form-control" placeholder="Step Title" name="hw_title[]"><button type="button" class="btn btn-danger btn-sm remove-row">✕</button></div><textarea class="form-control" rows="2" placeholder="Step Description" name="hw_desc[]"></textarea></div>'>

                + Add Step

            </button>

            <input type="hidden"
                   name="how_we_work"
                   id="how_we_work_input">

        <!-- BENEFITS -->
        <?php elseif($field === 'benefits'): ?>

            <textarea name="benefits_text"
                      class="form-control"
                      rows="5"
                      placeholder="One benefit per line"><?= esc($benefitsText) ?></textarea>

            <small class="text-muted">
                Enter one benefit per line.
            </small>

            <input type="hidden"
                   name="benefits"
                   id="benefits_input">

        <!-- FAQ -->
        <?php elseif($field === 'faq_items'): ?>

            <div id="faq-items-wrapper">

                <?php foreach($faqItems as $fq): ?>

                <div class="faq-item-row border rounded p-2 mb-2">

                    <div class="d-flex mb-1" style="gap:8px">

                        <input type="text"
                               class="form-control"
                               placeholder="Question"
                               name="faq_q[]"
                               value="<?= esc($fq['q'] ?? '') ?>">

                        <button type="button"
                                class="btn btn-danger btn-sm remove-row">
                            ✕
                        </button>

                    </div>

                    <textarea class="form-control"
                              rows="2"
                              placeholder="Answer"
                              name="faq_a[]"><?= esc($fq['a'] ?? '') ?></textarea>

                </div>

                <?php endforeach; ?>

            </div>

            <button type="button"
                    class="btn btn-secondary btn-sm mt-1"
                    data-add="faq-items-wrapper"
                    data-tpl='<div class="faq-item-row border rounded p-2 mb-2"><div class="d-flex mb-1" style="gap:8px"><input type="text" class="form-control" placeholder="Question" name="faq_q[]"><button type="button" class="btn btn-danger btn-sm remove-row">✕</button></div><textarea class="form-control" rows="2" placeholder="Answer" name="faq_a[]"></textarea></div>'>

                + Add FAQ

            </button>

            <input type="hidden"
                   name="faq_items"
                   id="faq_items_input">

        <!-- IMAGE FIELDS -->
        <?php elseif(in_array($field, $imgFields)): ?>

            <?php if($isEdit && !empty($row[$field])): ?>

                <div class="mb-1">
                    <img src="<?= base_url($row[$field]) ?>"
                         style="height:60px;width:auto;object-fit:cover;">
                </div>

            <?php endif; ?>

            <input type="file"
                   name="<?= $field ?>"
                   class="form-control-file">

        <!-- TEXTAREAS -->
        <?php elseif(in_array($field, $textareas)): ?>

            <textarea name="<?= $field ?>"
                      class="form-control"
                      rows="<?= in_array($field,['overview','included_items']) ? 6 : 3 ?>"><?= esc($row[$field] ?? '') ?></textarea>

            <?php if($field === 'included_items'): ?>

                <small class="text-muted">
                    One item per line → renders as bullet list.
                </small>

            <?php endif; ?>

        <!-- DATE -->
        <?php elseif($field === 'date'): ?>

            <input type="date"
                   name="<?= $field ?>"
                   class="form-control"
                   value="<?= esc($row[$field] ?? date('Y-m-d')) ?>">

        <!-- RATING -->
        <?php elseif($field === 'rating'): ?>

            <input type="number"
                   name="<?= $field ?>"
                   class="form-control"
                   min="1"
                   max="5"
                   value="<?= esc($row[$field] ?? 5) ?>">

        <!-- SORT ORDER / EXPERIENCE -->
        <?php elseif(in_array($field,['sort_order','experience'])): ?>

            <input type="number"
                   name="<?= $field ?>"
                   class="form-control"
                   value="<?= esc($row[$field] ?? 0) ?>">

        <!-- DEFAULT INPUT -->
        <?php else: ?>

            <input type="text"
                   name="<?= $field ?>"
                   class="form-control"
                   value="<?= esc($row[$field] ?? '') ?>">

        <?php endif; ?>

    </div>

    <?php endforeach; ?>

    <button type="submit" class="btn btn-primary">
        <i class="fa fa-save"></i>
        <?= $isEdit ? 'Update' : 'Save' ?>
    </button>

</form>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(){
    // why_choose_points
    var wpTitles = document.querySelectorAll('input[name="wp_title[]"]');
    var wpDescs  = document.querySelectorAll('input[name="wp_desc[]"]');
    var wpPoints = [];
    wpTitles.forEach(function(t,i){ if(t.value.trim()) wpPoints.push({title:t.value.trim(),desc:wpDescs[i].value.trim()}); });
    var wpInp = document.getElementById('why_choose_points_input');
    if(wpInp) wpInp.value = JSON.stringify(wpPoints);

    // how_we_work
    var hwSteps  = document.querySelectorAll('input[name="hw_step[]"]');
    var hwTitles = document.querySelectorAll('input[name="hw_title[]"]');
    var hwDescs  = document.querySelectorAll('textarea[name="hw_desc[]"]');
    var hwArr = [];
    hwSteps.forEach(function(s,i){ if(hwTitles[i].value.trim()) hwArr.push({step:s.value.trim(),title:hwTitles[i].value.trim(),desc:hwDescs[i].value.trim()}); });
    var hwInp = document.getElementById('how_we_work_input');
    if(hwInp) hwInp.value = JSON.stringify(hwArr);

    // benefits
    var bTxt = document.querySelector('textarea[name="benefits_text"]');
    var bInp = document.getElementById('benefits_input');
    if(bTxt && bInp){
        var lines = bTxt.value.split('\n').map(function(l){return l.trim();}).filter(function(l){return l!=='';});
        bInp.value = JSON.stringify(lines);
    }

    // faq_items
    var fqQs = document.querySelectorAll('input[name="faq_q[]"]');
    var fqAs = document.querySelectorAll('textarea[name="faq_a[]"]');
    var fqArr = [];
    fqQs.forEach(function(q,i){ if(q.value.trim()) fqArr.push({q:q.value.trim(),a:fqAs[i].value.trim()}); });
    var fqInp = document.getElementById('faq_items_input');
    if(fqInp) fqInp.value = JSON.stringify(fqArr);
});

// Generic add row
document.querySelectorAll('[data-add]').forEach(function(btn){
    btn.addEventListener('click', function(){
        var wrapper = document.getElementById(this.dataset.add);
        var div = document.createElement('div');
        div.innerHTML = this.dataset.tpl;
        wrapper.appendChild(div.firstChild);
    });
});

// Generic remove row
document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove-row')) e.target.closest('[class*="-row"]').remove();
});

// Auto slug
var titleInp = document.querySelector('input[name="title"]');
var slugInp  = document.querySelector('input[name="slug"]');
if(titleInp && slugInp){
    titleInp.addEventListener('input', function(){
        if(!slugInp.dataset.manual) slugInp.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
    });
    slugInp.addEventListener('input', function(){ this.dataset.manual='1'; });
}
</script>
