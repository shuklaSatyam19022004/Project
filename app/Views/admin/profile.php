<div class="page-header">
    <h3 class="page-title">Update Profile</h3>
      <button type="button" onclick="history.back();" class="btn btn-primary">Back</button>
</div>
<div class="row">
    <div class="col-12 grid-margin">
        <div class="card">
            <span id="msgsuccess"></span>
            <div class="card-body">
                <form class="form-sample">
                    <input type="hidden" name="id" id="id" value="<?= isset($profile['id']) ? $profile['id'] : '' ?>">
                    <fieldset>
                        <legend>Profile</legend>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" id="email" class="form-control"  value="<?=$profile['email']?>"/>
                                    <span class="message" id="msgemail"></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-2">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" id="password" class="form-control" />
                                    <span class="message" id="msgpassword"></span>
                                </div>
                            </div>
                    </fieldset>


                    <button type="button" id="authenticateUpdateProfile" class="btn btn-primary float-right" style="margin-top:10px">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- CKEditor & Script -->
<script src="<?= base_url('assets/admin/ckeditor/ckeditor.js') ?>"></script>
<script src="<?= base_url('assets/admin/page/profile.js') ?>"></script>

