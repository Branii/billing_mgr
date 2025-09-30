<?php

class Controller
{

  protected  $view;

  public function view($viewName, $data = [])
  {
    $this->view = new View($viewName, $data);
    return $this->view;
  }

//   public function getPermissionSidebars(string $email = '')
//   {
//     $result = [];
//     $response = (new Model())->getPermissionSidebar();
//     $result['title'] = json_decode($response['side_bar_title'], true);
//     $result['menu']  = json_decode($response['side_bar_menu'], true);
//     $result['permissions'] = $this->getUserPermissions($email);
//     $result['status'] = 'success';
//     $result['message'] = 'Permissions fetched successfully';
//     return $result;
//   }

//   public function getUserPermissions(string $email)
//   {
//     $result = (new Model())->getUserPermissions($email);
//     return json_decode($result, true) ?? [];
//   }

}
