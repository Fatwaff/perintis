<div class="sidebar-wrapper" data-simplebar="true">
  <div class="sidebar-header">
    <div>
      <img src="<?= base_url() ?>assets/images/survei.png" class="logo-icon" alt="logo icon">
    </div>
    <div>
      <h4 class="logo-text" style="color: black;">Perintis</h4>
    </div>
    <div class="toggle-icon ms-auto" style="color: black;"><i class='bx bx-menu'></i>
    </div>
  </div>
  <!--navigation-->
  <ul class="metismenu" id="menu">
    <li>
      <a href="<?= base_url() ?>dashboard">
        <div class="parent-icon"><i class='bx bx-home-alt'></i>
        </div>
        <div class="menu-title">Dashboard</div>
      </a>
    </li>
    <?php
    $db = \Config\Database::connect();
    $id_level = session('id_level');
    $group = $db->query("SELECT b.* FROM ref_menu_groups_access a left join ref_menu_groups b using(id_menu_groups) where a.id_level = $id_level and a.active = 1 AND b.active = 1 ORDER BY b.position")->getResultArray();
    $detail = $db->query("SELECT b.* FROM ref_menu_details_access a left join ref_menu_details b using(id_menu_details) where a.id_level = $id_level and a.active = 1 AND b.active = 1 ORDER BY b.position")->getResultArray();
    ?>
    <?php foreach ($group as $grp) : ?>
      <li>
        <a href="javascript:;" class="has-arrow">
          <div class="parent-icon"><i class='<?= $grp['icon'] ?>'></i>
          </div>
          <div class="menu-title"><?= $grp['nm_menu_groups'] ?></div>
        </a>
        <ul>
          <?php foreach ($detail as $dtl) : ?>
            <?php if ($dtl['id_menu_groups'] == $grp['id_menu_groups']) : ?>
              <li>
                <a href="<?= base_url() . $dtl['url'] ?>" class="d-flex justify-content-between">
                  <div>
                    <i class='bx bx-radio-circle'></i><?= $dtl['nm_menu_details'] ?>
                  </div>
                </a>
              </li>
            <?php endif ?>
          <?php endforeach ?>
        </ul>
      </li>
    <?php endforeach ?>
  </ul>
  <!--end navigation-->
</div>