<?php

namespace app\common\validate;

use think\Validate;

/**
 * 后台角色-校验
 * User: Yacon
 * Date: 2022-07-20
 * Time: 13:25
 */
class AdminRole extends Validate
{
  protected $rule = [
    'name' => 'require',
    'menus' => 'require',
    'serial_number' => '',
      'dsc'=>'require'
  ];

  protected $field = [
    'name' => '名称',
    'menus' => '菜单uuid数组',
      'dsc'=>'描述'
  ];

  protected $message = [];

  protected $scene = [
    'list' => [],
    'save' => ['name', 'menus','dsc'],
    'edit' => [],
  ];
}
