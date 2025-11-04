<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
  <div class="page-content">
    <div class="row">
      <div class="col-12 col-md-12 d-flex">
        <div class="card radius-10 w-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <span class="d-flex align-items-center gap-2 btn btn-warning btn-sm"><a href="<?= base_url("level") ?>" class="text-white"><i class="bx bx-arrow-back"></i> Back</a></span>
            </div>
            <div class="mt-2 d-flex align-items-center justify-content-between">
              <h5 class="mb-0">Access <?= $level['nm_level'] ?></h5>

            </div>
            <hr>
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table id="accessTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                      <tr>
                        <th>Menu</th>
                        <th>Sub Menu</th>
                        <th>Access</th>
                        <th>Create</th>
                        <th>Update</th>
                        <th>Delete</th>
                      </tr>
                    </thead>
                    <tbody>

                      <?php foreach ($groups as $group) : ?>
                        <tr>
                          <td><?= $group['nm_menu_groups'] ?></td>
                          <td></td>
                          <td>
                            <div class="form-check form-switch">
                              <input class="form-check-input" onclick="saveGroupAccess(<?= $group['id_menu_groups_access'] ?>)" type="checkbox" role="switch" id="access_group_<?= $group['id_menu_groups_access'] ?>" <?= $group['access_group'] == 1 ? 'checked' : '' ?>>
                            </div>
                          </td>
                          <td></td>
                          <td></td>
                          <td></td>
                        </tr>

                        <?php foreach ($details as $detail) : ?>
                          <?php if ($detail['id_menu_groups'] == $group['id_menu_groups']) : ?>
                            <tr>
                              <td></td>
                              <td><?= $detail['nm_menu_details'] . " | " . $detail['kd_menu_details'] ?></td>
                              <td>
                                <div class="form-check form-switch">
                                  <input class="form-check-input" onclick="saveDetailAccess(<?= $detail['id_menu_details_access'] ?>)" type="checkbox" role="switch" id="access_detail_<?= $detail['id_menu_details_access'] ?>" <?= $detail['access_detail'] == 1 ? 'checked' : '' ?>>
                                </div>
                              </td>
                              <td>
                                <div class="form-check form-switch">
                                  <input class="form-check-input" onclick="saveDetailAccess(<?= $detail['id_menu_details_access'] ?>)" type="checkbox" role="switch" id="create_action_<?= $detail['id_menu_details_access'] ?>" <?= $detail['create_action'] == 1 ? 'checked' : '' ?>>
                                </div>
                              </td>
                              <td>
                                <div class="form-check form-switch">
                                  <input class="form-check-input" onclick="saveDetailAccess(<?= $detail['id_menu_details_access'] ?>)" type="checkbox" role="switch" id="update_action_<?= $detail['id_menu_details_access'] ?>" <?= $detail['update_action'] == 1 ? 'checked' : '' ?>>
                                </div>
                              </td>
                              <td>
                                <div class="form-check form-switch">
                                  <input class="form-check-input" onclick="saveDetailAccess(<?= $detail['id_menu_details_access'] ?>)" type="checkbox" role="switch" id="delete_action_<?= $detail['id_menu_details_access'] ?>" <?= $detail['delete_action'] == 1 ? 'checked' : '' ?>>
                                </div>
                              </td>
                            </tr>
                          <?php endif ?>
                        <?php endforeach ?>
                      <?php endforeach ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!--End Row-->
  </div>
</div>



<?= $this->endSection(); ?>

<?= $this->section('script'); ?>

<script>
  const saveGroupAccess = (id_menu_groups_access) => {
    const checked = $('#access_group_' + id_menu_groups_access).is(':checked');
    const id_level = '<?= $level['id_level'] ?>';

    const url = '<?= base_url() ?>level/saveGroupAccess';

    const params = {
      id_menu_groups_access: id_menu_groups_access,
      isChecked: checked,
      id_level: id_level
    }

    // showLoading();

    $.ajax({
      url: url,
      method: 'POST',
      data: params
    }).done(function(data, textStatus, jqXHR) {
      const payload = JSON.parse(data);

      if (payload['status'] == 'error') {
        showAlert(payload['message'], payload['status']);
        return;
      }

      // hideLoading();

      window.location.reload();
    });
  }

  const saveDetailAccess = (id_menu_details_access) => {
    const access_checked = $('#access_detail_' + id_menu_details_access).is(':checked');
    const create_checked = $('#create_action_' + id_menu_details_access).is(':checked');
    const update_checked = $('#update_action_' + id_menu_details_access).is(':checked');
    const delete_checked = $('#delete_action_' + id_menu_details_access).is(':checked');

    const params = {
      id_menu_details_access: id_menu_details_access,
      isCheckedAccess: access_checked,
      isCheckedCreate: create_checked,
      isCheckedUpdate: update_checked,
      isCheckedDelete: delete_checked,
    }

    const url = '<?= base_url() ?>level/saveDetailAccess';

    // showLoading();

    $.ajax({
      url: url,
      method: 'POST',
      data: params
    }).done(function(data, textStatus, jqXHR) {
      const payload = JSON.parse(data);

      if (payload['status'] == 'error') {
        showAlert(payload['message'], payload['status']);
        return;
      }

      // hideLoading();

      window.location.reload();
    })

  }
</script>

<?= $this->endSection() ?>