<?php

function getAccessFeature($id_level, $code)
{
  $db      = \Config\Database::connect();

  return $db->table('ref_menu_details_access a')
    ->select('a.active as access_detail, a.create_action, a.update_action, a.delete_action')
    ->join('ref_menu_details b', 'a.id_menu_details = b.id_menu_details')
    ->where('a.id_level', $id_level)
    ->where('b.kd_menu_details', $code)
    ->where('b.active', 1)
    ->get()
    ->getRowArray();
}
